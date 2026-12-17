<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\PromotionOrder;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'authors_count' => User::query()->where('role', User::ROLE_AUTHOR)->count(),
            'books_count' => Book::query()->count(),
            'orders_count' => PromotionOrder::query()->count(),
            'pending_inquiries_count' => ContactInquiry::query()->where('status', ContactInquiry::STATUS_PENDING)->count(),
            'subscribers_count' => NewsletterSubscriber::query()->count(),
        ]);
    }
}
