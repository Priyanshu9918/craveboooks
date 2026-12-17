<?php

namespace App\Services;

use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\StripeClient;

class StripeCheckoutService
{
    public function enabled(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    public function createCheckoutSession(
        PromotionOrder $order,
        Book $book,
        PromotionPlan $plan,
        User $author,
    ): CheckoutSession {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $orderDate = $order->promotion_date->toDateString();

        return $this->client()->checkout->sessions->create([
            'mode' => 'payment',
            'allowed_payment_method_types' => ['card'],
            'customer_email' => $author->email,
            'client_reference_id' => $order->order_number,
            'success_url' => $baseUrl.'/author/orders?checkout=success&order='.rawurlencode($order->order_number).'&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $baseUrl.'/author/checkout?plan='.$plan->id.'&book='.$book->id.'&date='.$orderDate.'&cancelled=1',
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($plan->currency),
                    'unit_amount' => (int) round((float) $plan->price * 100),
                    'product_data' => [
                        'name' => mb_substr($plan->name.': '.$book->title, 0, 250),
                        'description' => 'Book promotion for '.$orderDate,
                    ],
                ],
            ]],
            'metadata' => [
                'order_id' => (string) $order->id,
                'author_id' => (string) $author->id,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => (string) $order->id,
                    'author_id' => (string) $author->id,
                ],
            ],
        ], [
            'idempotency_key' => 'checkout-session-'.$order->order_number,
        ]);
    }

    public function retrieveCheckoutSession(string $sessionId): CheckoutSession
    {
        return $this->client()->checkout->sessions->retrieve($sessionId);
    }

    public function syncOrderStatus(PromotionOrder $order): void
    {
        if (! $this->enabled()
            || $order->payment_provider !== PromotionOrder::PAYMENT_PROVIDER_STRIPE
            || $order->status !== PromotionOrder::STATUS_PENDING
            || blank($order->stripe_checkout_session_id)) {
            return;
        }

        $session = $this->retrieveCheckoutSession($order->stripe_checkout_session_id);

        if (! $this->confirmPaidOrder($order, $session)
            && $session->status === CheckoutSession::STATUS_EXPIRED) {
            $this->markPendingOrder($order, PromotionOrder::STATUS_EXPIRED);
        }
    }

    public function confirmPaidOrder(PromotionOrder $order, CheckoutSession $session): bool
    {
        if ($order->payment_provider !== PromotionOrder::PAYMENT_PROVIDER_STRIPE
            || $session->id !== $order->stripe_checkout_session_id
            || (string) data_get($session, 'metadata.order_id') !== (string) $order->id
            || (string) data_get($session, 'metadata.author_id') !== (string) $order->author_id
            || (string) $session->client_reference_id !== (string) $order->order_number
            || $session->payment_status !== CheckoutSession::PAYMENT_STATUS_PAID
            || (int) $session->amount_total !== (int) round((float) $order->amount * 100)
            || strtolower((string) $session->currency) !== strtolower($order->currency)) {
            return false;
        }

        if ($order->status === PromotionOrder::STATUS_CONFIRMED) {
            return true;
        }

        $paymentIntent = $session->payment_intent;
        $paymentIntentId = is_string($paymentIntent) ? $paymentIntent : ($paymentIntent->id ?? null);

        PromotionOrder::query()
            ->whereKey($order->id)
            ->where('payment_provider', PromotionOrder::PAYMENT_PROVIDER_STRIPE)
            ->where('status', '!=', PromotionOrder::STATUS_CONFIRMED)
            ->update([
                'status' => PromotionOrder::STATUS_CONFIRMED,
                'payment_reference' => $paymentIntentId ?: $session->id,
                'stripe_payment_intent_id' => $paymentIntentId,
                'confirmed_at' => now(),
                'updated_at' => now(),
            ]);

        $order->refresh();

        return $order->status === PromotionOrder::STATUS_CONFIRMED;
    }

    public function markPendingOrder(PromotionOrder $order, string $status): void
    {
        PromotionOrder::query()
            ->whereKey($order->id)
            ->where('status', PromotionOrder::STATUS_PENDING)
            ->update([
                'status' => $status,
                'updated_at' => now(),
            ]);

        $order->refresh();
    }

    private function client(): StripeClient
    {
        return new StripeClient((string) config('services.stripe.secret'));
    }
}
