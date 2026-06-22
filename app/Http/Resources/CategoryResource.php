<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'category_id' => $this->id,
            'category_parent_id' => $this->parent_id,
            'category_type' => $this->type ? $this->type : null,
            'category_sector' => isset($this->sector) ? $this->sector : null,
            'category_name' => $this->translation->name,
            'category_details' => $this->translation->details,
            'category_img' =>  $this->getFirstMediaUrl('categories') ?:  null,
            'category_img_thumbnail' => $this->getFirstMediaUrl('categories', 'thumb') ?:  null,
            'category_is_active' => isset($this->is_active) ? $this->is_active : null,
            'children' => CategoryResource::collection($this->whenLoaded('sub_categories')),
        ];
    }
}


