<?php

namespace App\Resource;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'brand_id' => $this->brand_id,
            'category_id' => $this->category_id,
            'primary_image' => $fileNameImage['fileNamePrimaryImage'],
            'description' => $this->description,
            'is_active' => $this->is_active,
            'delivery_amount' => $this->delivery_amount,
            'delivery_amount_per_product' => $this->delivery_amount_per_product,
        ];
    }
}
