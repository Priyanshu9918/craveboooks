<?php

namespace App\Models;

use Database\Factories\PromotionPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'price', 'currency', 'features', 'is_featured', 'sort_order'])]
class PromotionPlan extends Model
{
    /** @use HasFactory<PromotionPlanFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'features' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function promotionOrders(): HasMany
    {
        return $this->hasMany(PromotionOrder::class);
    }
}
