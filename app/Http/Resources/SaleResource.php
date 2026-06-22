<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'sale_id' => $this->id,
            'sale_name' => (string) ($this->translation->name ?? ''),
            'sale_details' => (string) ($this->translation->details ?? ''),
            'sale_price' => isset($this->price) ? $this->price : null,
            'sale_ends_at' => isset($this->ends_at) ? $this->ends_at : null,
            'sale_is_active' => isset($this->is_active) ? $this->is_active : null,
            'sale_image' => $this->getFirstMediaUrl('sale_images'),
            'sale_products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
