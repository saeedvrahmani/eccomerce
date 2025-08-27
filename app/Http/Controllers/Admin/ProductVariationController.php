<?php

namespace App\Http\Controllers\Admin;


use App\Models\ProductVariation;
use App\Http\Controllers\Controller;
use App\Services\products\ProductVariationService;

class ProductVariationController extends Controller
{
    protected ProductVariationService $productVariationService;

    public function __construct(ProductVariationService $productVariationService)
    {
        $this->productVariationService = $productVariationService;
    }

    public function update(array $variationIds)
    {

        $this->productVariationService->updateProductVariation($variationIds);
    }

    public function change($variations, $attributeId, $product)
    {
        $this->productVariationService->delete($product->id);
        $this->productVariationService->store($variations, $attributeId, $product);
    }


}
