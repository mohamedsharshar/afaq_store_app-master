<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'order_id' => $this->id,
            'order_num' => (string) $this->order_num,
            'price_before_discount' => (float) ($this->price_before_discount ?? 0),
            'discount_type' => $this->discount_type,
            'discount' => (float) ($this->discount ?? 0),
            'total_price' => (float) ($this->total_price ?? 0),
            'payment_stats' => (string) $this->payment_stats,
            'status' => (string) $this->status,
            'address' => $this->address ?? null,
            'payment_type' => $this->payment_type ?? null,
            'client_notes' => $this->client_notes ?? null,
            'created_at' => $this->created_at,
            // 'order_details' => $this->whenLoaded('orderDetails', function () {
            //     return $this->orderDetails->map(function ($detail) {
            //         return [
            //             'id' => $detail->id,
            //             'parent_id' => $detail->parent_id,
            //             'product_id' => $detail->product_id,
            //             'price' => (float) $detail->price,
            //             'amount' => (int) $detail->amount,
            //             'total_price' => (float) $detail->total_price,
            //             'status' => (string) $detail->status,
            //             'product' => $detail->relationLoaded('product') && $detail->product
            //                 ? new ProductResource($detail->product)
            //                 : null,
            //         ];
            //     });
            'order_details' => $this->whenLoaded('orderDetails', function () {
                $originalDetails = $this->orderDetails->where('is_alternative', false);
                $alternativeDetails = $this->orderDetails->where('is_alternative', true);

                return $originalDetails->map(function ($detail) use ($alternativeDetails) {
                    $alternatives = $alternativeDetails->where('replaced_id', $detail->id);

                    return [
                        'id' => $detail->id,
                        'parent_id' => $detail->parent_id,
                        'product_id' => $detail->product_id,
                        'price' => (float) $detail->price,
                        'amount' => (int) $detail->amount,
                        'total_price' => (float) $detail->total_price,
                        'status' => (string) $detail->status,
                        'is_alternative' => (bool) $detail->is_alternative,
                        'replaced_id' => $detail->replaced_id,
                        'product' => $detail->relationLoaded('product') && $detail->product
                            ? new ProductResource($detail->product)
                            : null,
                        'alternatives' => $alternatives->map(function ($alternative) {
                            return [
                                'id' => $alternative->id,
                                'parent_id' => $alternative->parent_id,
                                'product_id' => $alternative->product_id,
                                'price' => (float) $alternative->price,
                                'amount' => (int) $alternative->amount,
                                'total_price' => (float) $alternative->total_price,
                                'status' => (string) $alternative->status,
                                'is_alternative' => (bool) $alternative->is_alternative,
                                'replaced_id' => $alternative->replaced_id,
                                'product' => $alternative->relationLoaded('product') && $alternative->product
                                    ? new ProductResource($alternative->product)
                                    : null,
                            ];
                        })->values(),
                    ];
                })->merge(
                    $alternativeDetails->whereNull('replaced_id')->map(function ($alternative) {
                        return [
                            'id' => $alternative->id,
                            'parent_id' => $alternative->parent_id,
                            'product_id' => $alternative->product_id,
                            'price' => (float) $alternative->price,
                            'amount' => (int) $alternative->amount,
                            'total_price' => (float) $alternative->total_price,
                            'status' => (string) $alternative->status,
                            'is_alternative' => (bool) $alternative->is_alternative,
                            'replaced_id' => $alternative->replaced_id,
                            'product' => $alternative->relationLoaded('product') && $alternative->product
                                ? new ProductResource($alternative->product)
                                : null,
                            'alternatives' => [],
                        ];
                    })
                )->values();
            }),
        ];
    }
}


