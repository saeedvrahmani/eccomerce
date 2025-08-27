<?php

namespace App\Http\Controllers\Admin;

use App\Services\products\ProductAttributeService;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;
use App\Http\Controllers\Controller;

class ProductAttributeController extends Controller
{
    protected ProductAttributeService $attributeService;
    public  function __construct(ProductAttributeService $attributeService)
    {
        $this->attributeService = $attributeService;
    }
    public function store($attributes, $product)
    {
       $this->attributeService->store($attributes,$product);
    }

    public function update($attributeIds)
    {
       $this->attributeService->updateAttributes($attributeIds);
    }

    public function change($attributes, $product)
    {
   $this->attributeService->change($attributes,$product);
    }
}
