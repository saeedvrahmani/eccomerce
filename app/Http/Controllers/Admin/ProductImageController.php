<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Services\products\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductImageRequest;
use App\Http\Requests\AddProductImageRequest;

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

        $image = ProductImage::FindOrFail($request->image_id);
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
        $productImage = ProductImage::findOrFail($request['image_id']);
        $product->update([
            'primary_image' => $productImage->image
        ]);
        alert()->success('ویرایش تصویر اصلی محصول با موفقیت انجام شد', 'باتشکر');
        return redirect()->back();
    }
    public function add(AddProductImageRequest $request, Product $product): RedirectResponse
    {
        $request->validated();
        $images = $product->images()->first()->image;
        $image = $product->primary_image;

        if ($request->primary_image == null && $request->images == null&& !$images && !$image) {
            return redirect()->back()->withErrors(['msg' => 'تصویر یا تصاویر محصول الزامی هست']);
        }
        try {
            DB::beginTransaction();
            if ($request->has('primary_image')) {
                $filename = public_path(env('PRODUCT_IMAGES_UPLOAD_PATH') . '/' . $image);
                if (file_exists($filename)) {
                    unlink($filename);
                }
                $fileNamePrimaryImage = generateFileName($request->primary_image->getClientOriginalName());
                $request->primary_image->move(public_path(env('PRODUCT_IMAGES_UPLOAD_PATH')), $fileNamePrimaryImage);

                $product->update([
                    'primary_image' => $fileNamePrimaryImage
                ]);
            }
            if ($request->has('images')) {
                foreach ($request->images as $image) {
                    $fileNameImage = generateFileName($image->getClientOriginalName());
                    $image->move(public_path(env('PRODUCT_IMAGES_UPLOAD_PATH')), $fileNameImage);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $fileNameImage
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $ex) {
            DB::rollBack();
            alert()->error('مشکل در ایجاد محصول', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('ویرایش تصویر اصلی محصول با موفقیت انجام شد', 'باتشکر');
        return redirect()->route('admin.products.index');
    }
}


