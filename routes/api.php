<?php

use App\Http\Controllers\Api\V1\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Api\V1\Admin\ContactInquiryController as AdminContactInquiryController;
use App\Http\Controllers\Api\V1\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\NewsletterSubscriberController;
use App\Http\Controllers\Api\V1\Admin\PromotionOrderController as AdminPromotionOrderController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Author\BookController as AuthorBookController;
use App\Http\Controllers\Api\V1\Author\DashboardController as AuthorDashboardController;
use App\Http\Controllers\Api\V1\Author\PromotionOrderController as AuthorPromotionOrderController;
use App\Http\Controllers\Api\V1\Author\PromotionPlanController;
use App\Http\Controllers\Api\V1\ContactInquiryController;
use App\Http\Controllers\Api\V1\NewsletterSubscriptionController;
use App\Http\Controllers\Api\V1\PublicBookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/books', [PublicBookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [PublicBookController::class, 'show'])->name('books.show');
    Route::post('/newsletter-subscriptions', [NewsletterSubscriptionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('newsletter-subscriptions.store');
    Route::post('/contact-inquiries', [ContactInquiryController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contact-inquiries.store');
    Route::prefix('auth')->name('auth.')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login');
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'current'])->name('auth.me');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::prefix('author')->name('author.')->middleware('role:author')->group(function (): void {
            Route::get('/dashboard', AuthorDashboardController::class)->name('dashboard');
            Route::apiResource('books', AuthorBookController::class)
                ->only(['index', 'store', 'show', 'update', 'destroy']);
            Route::get('/promotion-plans', [PromotionPlanController::class, 'index'])->name('promotion-plans.index');
            Route::get('/promotion-orders', [AuthorPromotionOrderController::class, 'index'])->name('promotion-orders.index');
            Route::post('/promotion-orders', [AuthorPromotionOrderController::class, 'store'])->name('promotion-orders.store');
            Route::post('/promotion-orders/confirm-checkout', [AuthorPromotionOrderController::class, 'confirmCheckout'])
                ->name('promotion-orders.confirm-checkout');
        });

        Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/authors', [AdminAuthorController::class, 'index'])->name('authors.index');
            Route::get('/promotion-orders', [AdminPromotionOrderController::class, 'index'])->name('promotion-orders.index');
            Route::get('/contact-inquiries', [AdminContactInquiryController::class, 'index'])->name('contact-inquiries.index');
            Route::post('/contact-inquiries/{contactInquiry}/reply', [AdminContactInquiryController::class, 'reply'])
                ->middleware('throttle:10,1')
                ->name('contact-inquiries.reply');
            Route::get('/newsletter-subscribers', [NewsletterSubscriberController::class, 'index'])
                ->name('newsletter-subscribers.index');
        });
    });
});
