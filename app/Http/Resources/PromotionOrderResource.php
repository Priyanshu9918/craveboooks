<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'promotion_date' => $this->promotion_date?->toDateString(),
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'payment_provider' => $this->payment_provider,
            'payment_reference' => $this->payment_reference,
            'confirmed_at' => $this->confirmed_at?->toISOString(),
            'book' => $this->whenLoaded('book', fn (): BookResource => BookResource::make($this->book)),
            'plan' => $this->whenLoaded('promotionPlan', fn (): PromotionPlanResource => PromotionPlanResource::make($this->promotionPlan)),
            'author' => $this->whenLoaded('author', fn (): array => [
                'id' => $this->author->id,
                'name' => $this->author->name,
                'email' => $this->author->email,
            ]),
        ];
    }
}
