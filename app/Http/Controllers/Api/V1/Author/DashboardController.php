<?php

namespace App\Http\Controllers\Api\V1\Author;

use App\Http\Controllers\Controller;
use App\Models\PromotionOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $author = $request->user();

        return response()->json([
            'books_count' => $author->books()->count(),
            'promotions_count' => $author->promotionOrders()
                ->where('status', PromotionOrder::STATUS_CONFIRMED)
                ->count(),
            'upcoming_count' => $author->promotionOrders()
                ->where('status', PromotionOrder::STATUS_CONFIRMED)
                ->whereDate('promotion_date', '>=', today())
                ->count(),
            'total_spend' => $author->promotionOrders()
                ->where('status', PromotionOrder::STATUS_CONFIRMED)
                ->sum('amount'),
        ]);
    }
}
