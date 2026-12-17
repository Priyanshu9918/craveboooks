<?php

namespace App\Http\Controllers\Api\V1\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromotionOrderRequest;
use App\Http\Resources\PromotionOrderResource;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Services\StripeCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PromotionOrderController extends Controller
{
    public function index(Request $request, StripeCheckoutService $checkout): AnonymousResourceCollection
    {
        $orders = $request->user()
            ->promotionOrders()
            ->with(['book.author:id,name', 'promotionPlan'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        foreach ($orders as $order) {
            if ($order->payment_provider !== PromotionOrder::PAYMENT_PROVIDER_STRIPE
                || $order->status !== PromotionOrder::STATUS_PENDING) {
                continue;
            }

            try {
                $checkout->syncOrderStatus($order);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return PromotionOrderResource::collection($orders);
    }

    public function store(StorePromotionOrderRequest $request, StripeCheckoutService $checkout): JsonResponse
    {
        $author = $request->user();
        $book = $author->books()->findOrFail($request->integer('book_id'));
        $plan = PromotionPlan::query()->findOrFail($request->integer('promotion_plan_id'));
        $stripeEnabled = $checkout->enabled();

        $order = DB::transaction(fn (): PromotionOrder => $author->promotionOrders()->create([
            'book_id' => $book->id,
            'promotion_plan_id' => $plan->id,
            'order_number' => 'CB-'.Str::upper((string) Str::ulid()),
            'promotion_date' => $request->validated('promotion_date'),
            'amount' => $plan->price,
            'currency' => $plan->currency,
            'status' => $stripeEnabled ? PromotionOrder::STATUS_PENDING : PromotionOrder::STATUS_CONFIRMED,
            'payment_provider' => $stripeEnabled
                ? PromotionOrder::PAYMENT_PROVIDER_STRIPE
                : PromotionOrder::PAYMENT_PROVIDER_DEMO,
            'payment_reference' => $stripeEnabled ? null : 'DEMO-'.Str::uuid(),
            'confirmed_at' => $stripeEnabled ? null : now(),
        ]));

        $checkoutUrl = null;

        if ($stripeEnabled) {
            try {
                $session = $checkout->createCheckoutSession($order, $book, $plan, $author);

                if (! filled($session->url)) {
                    throw new \RuntimeException('Stripe did not return a hosted Checkout URL.');
                }

                $order->update(['stripe_checkout_session_id' => $session->id]);
                $checkoutUrl = $session->url;
            } catch (Throwable $exception) {
                report($exception);
                $order->update(['status' => PromotionOrder::STATUS_FAILED]);

                return response()->json([
                    'message' => 'Stripe could not start checkout. Please try again in a moment.',
                ], 502);
            }
        }

        $order->load(['book.author:id,name', 'promotionPlan', 'author']);

        return response()->json([
            'data' => PromotionOrderResource::make($order)->resolve($request),
            'checkout_url' => $checkoutUrl,
            'payment_mode' => $stripeEnabled ? 'stripe' : 'demo',
        ], 201);
    }

    public function confirmCheckout(Request $request, StripeCheckoutService $checkout): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:255'],
        ]);

        $order = $request->user()
            ->promotionOrders()
            ->where('stripe_checkout_session_id', $validated['session_id'])
            ->firstOrFail();

        if (! $checkout->enabled()) {
            return response()->json(['message' => 'Stripe checkout is not configured.'], 503);
        }

        if ($order->status !== PromotionOrder::STATUS_CONFIRMED) {
            try {
                $checkout->syncOrderStatus($order);
            } catch (Throwable $exception) {
                report($exception);

                return response()->json([
                    'message' => 'We could not verify the payment yet. Please refresh this page shortly.',
                ], 502);
            }
        }

        $order->refresh()->load(['book.author:id,name', 'promotionPlan', 'author']);

        return PromotionOrderResource::make($order)->response();
    }
}
