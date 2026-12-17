<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionOrderResource;
use App\Models\PromotionOrder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PromotionOrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = PromotionOrder::query()
            ->with(['author:id,name,email', 'book.author:id,name', 'promotionPlan'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return PromotionOrderResource::collection($orders);
    }
}
