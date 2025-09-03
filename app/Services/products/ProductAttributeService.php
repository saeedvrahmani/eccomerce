<?php

namespace App\Services\products;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Services\Base\BaseService;
use App\Repositories\BaseRepository;
use App\Repositories\ProductAttributeRepository;

class ProductAttributeService extends BaseService
{
    protected BaseRepository $repo;

public function __construct(BaseRepository $repo)
{
   $this->repo = $repo->forModel(ProductAttribute::class);
}

    public function store(array $attributeIds, Product $product): void
    {
        foreach ($attributeIds as $attributeId => $value) {
            $this->repo->create([
                'product_id' => $product->id,
                'attribute_id' => $attributeId,
                'value' => $value,
            ]);
        }
    }

    public function updateAttributes($attributeIds): void
    {
        foreach ($attributeIds as $key => $value) {
            $productAttribute = $this->repo->find($key);
            $productAttribute->update([
                'value' => $value
            ]);
        }
    }

    public function change($attributes, $product): void
    {
        $this->repo->query()->where('product_id', $product->id)->delete();
        foreach ($attributes as $key => $value) {
            $this->repo->create([
                'product_id' => $product->id,
                'attribute_id' => $key,
                'value' => $value
            ]);
        }
    }
}
