<?php

namespace App\Services\products;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Services\CategoryService;
use App\Services\Base\BaseService;
use App\Repositories\BaseRepository;
use App\Repositories\ProductVariationRepository;
use Illuminate\Database\Eloquent\Model;

class ProductVariationService extends BaseService
{
    protected BaseRepository  $repo;
    protected CategoryService $categoryService ;
    public function __construct(BaseRepository $repo ,CategoryService $categoryService)
    {
        $this->repo = $repo->forModel(ProductVariation::class);
        $this->categoryService =$categoryService;
    }
    public function store(array $variations, $category, $product): void
    {
        $category = $this->categoryService->find($category);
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

    public function updateProductVariation( $variationIds): void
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

    public function delete($product):void
    {
         $this->repo->delete($product);
    }

    public function change(array $variations, Category $category, $product): void
    {
        $this->delete($product);
        $category->attributes()->wherePivot('is_variation', 1)->first()->id;
        $this->store($variations, $category, $product);
    }

}
