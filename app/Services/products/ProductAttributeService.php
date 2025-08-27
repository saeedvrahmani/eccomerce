<?php

namespace App\Services\products;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Repositories\BaseRepository;
use App\Repositories\ProductAttributeRepository;
use App\Services\Base\BaseService;

class ProductAttributeService extends BaseService
{
    protected BaseRepository $repo;

public function __construct(ProductAttributeRepository $repo)
{
    parent::__construct($repo);
}

    public function store(array $attributeIds, Product $product): void
    {
        foreach ($attributeIds as $attributeId => $value) {
            ProductAttribute::create([
                'product_id' => $product->id,
                'attribute_id' => $attributeId,
                'value' => $value,
            ]);
        }
    }

    public function updateAttributes($attributeIds)
    {
        foreach ($attributeIds as $key => $value) {
            $productAttribute = ProductAttribute::findOrFail($key);
            $productAttribute->update([
                'value' => $value
            ]);
        }
    }

    public function change($attributes, $product)
    {
        ProductAttribute::where('product_id', $product->id)->delete();
        foreach ($attributes as $key => $value) {
            ProductAttribute::create([
                'product_id' => $product->id,
                'attribute_id' => $key,
                'value' => $value
            ]);
        }
    }
}
