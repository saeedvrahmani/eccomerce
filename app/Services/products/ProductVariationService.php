<?php

namespace App\Services\products;

use App\Models\Category;
use App\Services\CategoryService;
use App\Services\Base\BaseService;
use App\Repositories\BaseRepository;
use App\Repositories\ProductVariationRepository;

class ProductVariationService extends BaseService
{
    protected BaseRepository  $repo;
    protected CategoryService $categoryService ;
    public function __construct(ProductVariationRepository $repo ,CategoryService $categoryService)
    {
        parent::__construct($repo);
        $this->repo = $repo;
        $this->categoryService =$categoryService;
    }
    public function store(array $variations, Category $category, $product): void
    {
        $category = $this->categoryService->find($category->category_id);
        $variationAttribute = $category->attributes()->wherePivot('is_variation', 1)->first();
        $counter = count($variations['value']);
        for ($i = 0; $i < $counter; $i++) {
            $this->repo->create([
                'attribute_id' => $variationAttribute->id,
                'product_id' => $product->id,
                'value' => $variations['value'][$i],
                'price' => $variations['price'][$i],
                'quantity' => $variations['quantity'][$i],
                'sku' => $variations['sku'][$i]
            ]);
        }
    }

    public function update($variationIds)
    {
        foreach ($variationIds as $key => $value) {
            $productVariation = $this->repo->find($key);
            $productVariation->update([
                'price' => $value['price'],
                'quantity' => $value['quantity'],
                'sku' => $value['sku'],
                'sale_price' => $value['sale_price'],
                'date_on_sale_from' => convertShamsiToGregorianDate($value['date_on_sale_from']),
                'date_on_sale_to' => convertShamsiToGregorianDate($value['date_on_sale_to']),
            ]);
        }
    }

    public function delete(Product $product):void
    {
         $this->repo->delete($product);
    }

    public function change(array $variations, Category $category, $product)
    {
        $this->delete($product);
        $category->attributes()->wherePivot('is_variation', 1)->first()->id;
        $this->store($variations, $category, $product);
    }

}
