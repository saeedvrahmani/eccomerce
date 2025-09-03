<?php

namespace App\Services\products;


use App\Models\Product;
use App\Models\Category;
use App\Services\TagService;
use App\Services\BrandService;
use Illuminate\Support\Facades\DB;
use App\Services\Base\BaseService;
use App\Repositories\BaseRepository;
use App\Http\Requests\ProductRequest;
use Illuminate\Database\Eloquent\Collection;
use App\Http\Requests\UpdateCategoryRequest;

class ProductService extends BaseService
{
    protected BaseRepository $repo;
    protected ProductImageService $productImageService;
    protected ProductVariationService $productVariationService;
    protected ProductAttributeService $productAttributeService;
    protected TagService $tagService;
    protected BrandService $brandService;

    public function __construct(
        BaseRepository       $repo,
        ProductImageService     $productImageService,
        ProductVariationService $productVariationService,
        ProductAttributeService $productAttributeService,
        BrandService            $brandService,
        TagService              $tagService
    )
    {

        $this->productImageService = $productImageService;
        $this->productAttributeService = $productAttributeService;
        $this->productVariationService = $productVariationService;
        $this->brandService = $brandService;
        $this->tagService = $tagService;
        $this->repo =$repo->forModel(Product::class);
    }

    public function getCreateFormData(): array
    {
        list($brands, $tags) = $this->getBrandAndTag();

        $categories = Category::where('parent_id', '!=', 0)->get();

        return [
            'brands' => $brands,
            'tags' => $tags,
            'categories' => $categories
        ];
    }

    public function storeProductWithRelations(ProductRequest $request): Product
    {
        $validated = $request->validated();
        $fileNameImage = $this->productImageService->upload($request['primary_image'], $request['images']);
        $product = $this->create(array_merge($validated, ['primary_image' => $fileNameImage['fileNamePrimaryImage']]
        ));
        $this->productImageService->store($fileNameImage, $product);
        $this->productAttributeService->store($request['attribute_ids'], $product);
        $this->productVariationService->store($request['variation_values'], $request['category_id'], $product);
        $product->tags()->attach($request['tag_ids']);
        return $product;
    }

    public function updateProductWithRelations($product, $request): void
    {

        DB::beginTransaction();
        $this->update($product, $request);
        $this->productAttributeService->updateAttributes($request['attribute_values']);
        $this->productVariationService->updateProductVariation($request['variation_values']);
        $product = $this->repo->find($product);
        $product->tags()->sync($request['tag_ids']);
        DB::commit();

    }

    public function create(array $input): Product
    {
        return $this->repo->create([
            'name' => $input['name'],
            'brand_id' => $input['brand_id'],
            'category_id' => $input['category_id'],
            'primary_image' => $input['primary_image'],
            'description' => $input['description'],
            'is_active' => $input['is_active'],
            'delivery_amount' => $input['delivery_amount'],
            'delivery_amount_per_product' => $input['delivery_amount_per_product'],
        ]);
    }


    public function update($product, array $input): void
    {
        $this->repo->update($product, [
            'name' => $input['name'],
            'brand_id' => $input['brand_id'],
            'description' => $input['description'],
            'is_active' => $input['is_active'],
            'delivery_amount' => $input['delivery_amount'],
            'delivery_amount_per_product' => $input['delivery_amount_per_product'],
        ]);
    }

    public function UpdateCategoryId($product, UpdateCategoryRequest $request): void
    {
        $product->update([
            'category_id' => $request->category_id
        ]);
    }

    public function getShowData(Product $product): array
    {
        $productAttributes = $product->attributes()->with('attribute')->get();
        $productVariations = $product->variations;
        $images = $product->images;
        return array($productAttributes, $productVariations, $images);
    }

    public function getEditData(Product $product): array
    {
        list($brands, $tags) = $this->getBrandAndTag();
        $productAttributes = $product->attributes()->with('attribute')->get();
        $productVariations = $product->variations;
        return [$brands, $tags, $productAttributes, $productVariations];
    }

    public function updateCategory(Product $product, UpdateCategoryRequest $request): void
    {
        $request->validated();
        DB::beginTransaction();
        $this->UpdateCategoryId($product, $request);
        $this->productAttributeService->change($request->attribute_ids, $product);
        $category = $this->repo->find($request->category_id);
        $this->productVariationService->change($request->variation_values, $category, $product);
        DB::commit();
    }

    public function getBrandAndTag(): array
    {
        $brands = $this->brandService->all();
        $tags = $this->tagService->all();
        return array($brands, $tags);
    }

    public function getActive(int $limit = null):Collection
    {
      return  $this->repo->query()
            ->where('is_active', 1)
            ->get()
            ->take($limit);
    }
}
