<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'product_id' => $this->id,
            'category_id' => $this->category_id,
            'product_type' => isset($this->type) ? $this->type : null,
            'product_name' => (string) @$this->translation->name,
            'product_description' => (string) ($this->translation->description ?? ''),
            'product_brand' => isset($this->brand) ? $this->brand : null,
            'product_unit' => isset($this->unit) ? $this->unit : null,
            'product_sku' => isset($this->sku) ? $this->sku : null,
            'product_barcode' => isset($this->barcode) ? $this->barcode : null,
            'product_img' => isset($this->img) ? $this->img : null,
            'product_img_thumbnail' => isset($this->img_thumbnail) ? $this->img_thumbnail : null,
            'product_selling_price' => isset($this->selling_price) ? $this->selling_price : null,
            'product_sale_price' => isset($this->sale_price) ? $this->sale_price : null,
            'product_price' => isset($this->price) ? $this->price : null,
            'product_stock_quantity' => isset($this->stock_quantity) ? $this->stock_quantity : null,
            'product_is_active' => isset($this->is_active) ? $this->is_active : null,
            'product_is_favorite' => Auth::guard('api')->user() ? is_favorite(Auth::guard('api')->user()->id, $this->id)  : 0,
            'product_discount' => (float)get_product_discount($this->id) ,
            'product_image' => $this->getFirstMediaUrl('product_images') ?: null,
            'product_images' => $this->getProductImages()
        ];
    }

    private function getProductImages(): array
    {
        try {
            return $this->getMedia('product_images')->map(function ($media) {
                return $media->getUrl();
            })->values()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}


