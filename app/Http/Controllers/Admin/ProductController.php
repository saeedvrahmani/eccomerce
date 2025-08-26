<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProductRequest;
use App\Services\products\ProductService;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\products\ProductAttributeService;
use App\Services\products\ProductVariationService;

class ProductController extends Controller
{
    protected ProductVariationService $productVariationService;
    protected ProductAttributeService $productAttributeService;

    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function index(): View
    {
        $products = $this->productService->paginate(20);
        return view('admin.products.index', compact('products'));
    }
    public function create(): View
    {
        list($brands, $tags, $categories) = $this->productService->getCreateFormData();
        return view('admin.products.create', compact('brands', 'tags', 'categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();
            $this->productService->storeProductWithRelations($request);
            DB::commit();
        } catch (\Exception $ex) {
            DB::rollBack();
            alert()->error('مشکل در ایجاد محصول', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('محصول مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.products.index');
    }

    public function show(Product $product): View
    {
        list($productAttributes, $productVariations, $images) = $this->productService->getShowData($product);
        return view('admin.products.show',
            compact('product',
                'productAttributes',
                'productVariations',
                'images'));
    }

    public function edit(Product $product): View
    {
        list($brands, $tags, $productAttributes, $productVariations) = $this->productService->getEditData($product);
        return view('admin.products.edit', compact(
            'product',
            'brands',
            'tags',
            'productAttributes',
            'productVariations'));
    }

    public function update(UpdateProductRequest $request, Product $product):RedirectResponse
    {
        try {
        $request->validated();
        $this->productService->updateProductWithRelations($product, $request);
        } catch (\Exception $ex) {
            DB::rollBack();
            alert()->error('مشکل در ویرایش محصول', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('محصول مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.products.index');
    }

    public function editCategory(Request $request, Product $product): View
    {
        $categories = Category::where('parent_id', '!=', 0)->get();
        return view('admin.products.edit_category', compact('product', 'categories'));
    }

    public function updateCategory(UpdateCategoryRequest $request, Product $product): RedirectResponse
    {

        try {
            $this->productService->updateCategory($product, $request);
        } catch (\Exception $ex) {
            DB::rollBack();
            alert()->error('مشکل در ایجاد محصول', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('محصول مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.products.index');
    }

}
