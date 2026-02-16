<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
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
            'user_id' => $this->user_id,
            'amount' => $this->amount,
            'ruc' => $this->ruc,
            'invoiced_at' => $this->invoiced_at?->toDateTimeString(),
            'receipt_url' => $this->receipt_url,
            'category' => ExpenseCategoryResource::make($this->whenLoaded('category')),
        ];
    }
}
