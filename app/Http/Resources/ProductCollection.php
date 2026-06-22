<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductCollection extends ResourceCollection
{
    public $collects = ProductResource::class;

    public function toArray($request): array
    {
        if (method_exists($this->resource, 'toArray')) {
            // When resource is a LengthAwarePaginator / Paginator
            return [
                'items' => $this->collection,
                'pagination' => [
                    'current_page' => $this->currentPage(),
                    'per_page' => $this->perPage(),
                    'from' => $this->firstItem(),
                    'to' => $this->lastItem(),
                    'total' => $this->total(),
                    'last_page' => $this->lastPage(),
                ],
                'links' => [
                    'first' => $this->url(1),
                    'last' => $this->url($this->lastPage()),
                    'prev' => $this->previousPageUrl(),
                    'next' => $this->nextPageUrl(),
                ],
            ];
        }

        return [
            'items' => $this->collection,
        ];
    }

    public function with($request): array
    {
        return [];
    }
}


