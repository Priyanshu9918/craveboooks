<?php

namespace App\Http\Controllers\Api\V1\Author;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionPlanResource;
use App\Models\PromotionPlan;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PromotionPlanController extends Controller
{
    public function index(StripeCheckoutService $checkout): AnonymousResourceCollection
    {
        return PromotionPlanResource::collection(
            PromotionPlan::query()->orderBy('sort_order')->get(),
        )->additional([
            'payment_mode' => $checkout->enabled() ? 'stripe' : 'demo',
        ]);
    }
}
