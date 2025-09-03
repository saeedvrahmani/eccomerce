<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProductImageRequest;
use App\Http\Requests\AddProductImageRequest;
use App\Services\products\ProductImageService;

class ProductImageController extends Controller
{
    protected ProductImageService $productImageService;

    public function __construct(ProductImageService $productImageService)
    {

        $this->productImageService = $productImageService;

    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit_images', compact('product'));
    }

    public function destroy( Request  $request)
    {
        $image = $this->productImageService->findImage($request->image_id);
        $filename = public_path(env('PRODUCT_IMAGES_UPLOAD_PATH') . '/' . $image->image);
        if (file_exists($filename)) {
            unlink($filename);
        }
        $image->delete();
        alert()->success('تصویر محصول مورد نظر حدف شد', 'باتشکر');
        return redirect()->back();
    }

    public function setPrimary(ProductImageRequest $request, Product $product): RedirectResponse
    {
        $request->validated();
        $this->productImageService->setPrimaryImage($request['image_id'], $product);
        alert()->success('ویرایش تصویر اصلی محصول با موفقیت انجام شد', 'باتشکر');
        return redirect()->back();
    }
    public function add(AddProductImageRequest $request, Product $product): RedirectResponse
    {

        $request->validated();
        try {
            $this->productImageService->add($request, $product);

        } catch (\Exception $ex) {
            DB::rollBack();
            alert()->error('مشکل در ایجاد محصول', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('ویرایش تصویر اصلی محصول با موفقیت انجام شد', 'باتشکر');
        return redirect()->route('admin.products.index');
    }


}


