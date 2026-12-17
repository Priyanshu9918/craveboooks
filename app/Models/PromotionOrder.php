<?php

namespace App\Models;

use Database\Factories\PromotionOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'author_id',
    'book_id',
    'promotion_plan_id',
    'order_number',
    'promotion_date',
    'amount',
    'currency',
    'status',
    'payment_provider',
    'payment_reference',
    'confirmed_at',
    'stripe_checkout_session_id',
    'stripe_payment_intent_id',
])]
class PromotionOrder extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const PAYMENT_PROVIDER_DEMO = 'demo';

    public const PAYMENT_PROVIDER_STRIPE = 'stripe';

    /** @use HasFactory<PromotionOrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'promotion_date' => 'date',
            'amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class)->withTrashed();
    }

    public function promotionPlan(): BelongsTo
    {
        return $this->belongsTo(PromotionPlan::class);
    }
}
