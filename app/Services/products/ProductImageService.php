<?php

namespace App\Services\products;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\BaseRepository;
use App\Services\Base\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageService extends BaseService
{
    public string $productUploadPath;
    public string $bannerUploadPath;

    public function __construct(BaseRepository $repo)
    {
        $this->bannerUploadPath = public_path(env('BANNER_IMAGES_UPLOAD_PATH'));
        $this->productUploadPath = public_path(env('PRODUCT_IMAGES_UPLOAD_PATH'));
        $this->repo = $repo->forModel(ProductImage::class);
    }

    public function upload($primaryImage, array $images): array
    {
        $fileNamePrimaryImage = $this->storeFile($primaryImage, $this->productUploadPath);

        $fileNameImages = array_map(function ($image) {
            return $this->storeFile($image, $this->productUploadPath);
        }, $images);

        return ['fileNamePrimaryImage' => $fileNamePrimaryImage, 'fileNameImages' => $fileNameImages];
    }

    public function store(array $fileNameImage, $product): void
    {
        foreach ($fileNameImage['fileNameImages'] as $fileNameImage) {
            $this->repo->create([
                'product_id' => $product->id,
                'image' => $fileNameImage
            ]);
        }
    }

    public function uploadBannerImage(array $request): string
    {

        return $this->storeFile($request['image'], $this->bannerUploadPath);
    }


    public function add($request, $product)
    {
        $images = $product->images()->first();
        $image = $product->primary_image;
        if ($request->primary_image == null && $request->images == null && !$images->image && !$image) {
            return redirect()->back()->withErrors(['msg' => 'تصویر یا تصاویر محصول الزامی هست']);
        }
        DB::beginTransaction();
        if ($request->has('primary_image')) {
            $filename = $this->productUploadPath . '/' . $image;
            if (file_exists($filename)) {
                unlink($filename);
            }
            $fileNamePrimaryImage = $this->storeFile($request->primary_image, $this->productUploadPath);

            $product->update([
                'primary_image' => $fileNamePrimaryImage
            ]);
        }
        if ($request->has('images')) {
            foreach ($request->images as $image) {
                $fileNameImage = $this->storeFile($image, $this->productUploadPath);
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $fileNameImage
                ]);
            }
        }
        DB::commit();
    }
    public function setPrimaryImage($image_id, Product $product): void
    {
        DB::transaction(function () use ($product, $image_id) {
            $currentPrimary = $product->primary_image;
            $newPrimaryImage = $product->images()->findOrFail($image_id);
            $newImageValue = $newPrimaryImage->image;
            $newPrimaryImage->update([
                'image' => $currentPrimary
            ]);
            $product->update([
                'primary_image' => $newImageValue
            ]);
        });
    }
    public function findImage($image_id)
    {
        $productImage = ProductImage::findOrFail($image_id);
        return $productImage;
    }
    public function storeFile($file, string $path): string
    {
        $fileName = generateFileName($file->getClientOriginalName());
        $file->move($path, $fileName);
        return $fileName;
    }
}

