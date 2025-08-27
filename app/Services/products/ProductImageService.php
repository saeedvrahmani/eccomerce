<?php

namespace App\Services\products;

use App\Models\ProductImage;
use App\Services\Base\BaseService;

class ProductImageService extends BaseService
{
    protected string $productUploadPath;
    protected string $bannerUploadPath;
    public function __construct()
    {
        $this->bannerUploadPath =public_path(env('BANNER_IMAGES_UPLOAD_PATH'));
        $this->productUploadPath = public_path(env('PRODUCT_IMAGES_UPLOAD_PATH'));
    }

    public function upload($primaryImage,array $images): array
    {
        $fileNamePrimaryImage = $this->storeFile($primaryImage , $this->productUploadPath);

        $fileNameImages =array_map(function ($image){
            return $this->storeFile($image,$this->productUploadPath);
        },$images);

        return ['fileNamePrimaryImage' => $fileNamePrimaryImage, 'fileNameImages' => $fileNameImages];
    }
    public function store(array $fileNameImage, $product): void
    {
        foreach ($fileNameImage['fileNameImages'] as $fileNameImage) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => $fileNameImage
            ]);
        }
    }
    public function uploadBannerImage(array $request): string
    {
     return $this->storeFile($request['image'],$this->bannerUploadPath);
    }

    public function storeFile($file , string $path): string
    {
        $fileName = generateFileName($file->getClientOriginalName());
        $file->move($path, $fileName);
        return $fileName;
    }
}

