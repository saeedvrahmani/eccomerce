<?php

namespace App\Services;


use AllowDynamicProperties;
use App\Models\Banner;
use App\Services\Base\BaseService;
use App\Repositories\BaseRepository;
use App\Repositories\BannerRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Services\products\ProductImageService;

#[AllowDynamicProperties] class BannerService extends BaseService
{
    protected BaseRepository $repo;
    protected ProductImageService $productImageService;

    public function __construct(BaseRepository $repo, ProductImageService $productImageService)
    {
        $this->repo = $repo->forModel(Banner::class);
        $this->productImageService = $productImageService;
        $this->bannerUploadPath = public_path(env('BANNER_IMAGES_UPLOAD_PATH'));
    }

    public function create(array $input): Model
    {
        $fileNameImage = $this->productImageService->uploadBannerImage($input);

        return $this->repo->create([
            'image' => $fileNameImage,
            'title' => $input['title'],
            'text' => $input['text'],
            'priority' => $input['priority'],
            'is_active' => $input['is_active'],
            'type' => $input['type'],
            'button_text' => $input['button_text'],
            'button_link' => $input['button_link'],
            'button_icon' => $input['button_icon'],
        ]);
    }

    public function updateModel(Model $banner, array $input): bool
    {

        $fileNameImage = $banner->image;
        if (!empty($input['image'])) {
            $filename = $this->bannerUploadPath . '/' . $banner->image;
            if (file_exists($filename)) {
                unlink($filename);
            }
            $fileNameImage = $this->productImageService->uploadBannerImage($input);
        }
        return $this->repo->updateModel($banner, [
            'image' => $fileNameImage,
            'title' => $input['title'],
            'text' => $input['text'],
            'priority' => $input['priority'],
            'is_active' => $input['is_active'],
            'type' => $input['type'],
            'button_text' => $input['button_text'],
            'button_link' => $input['button_link'],
            'button_icon' => $input['button_icon'],
        ]);
    }

    public function delete($banner): void
    {
        $uploadPath = $this->bannerUploadPath;
        if ($banner->image && file_exists($uploadPath . '/' . $banner->image)) {
            unlink($uploadPath . '/' . $banner->image);
        }
        $this->repo->delete($banner);
    }
    /**
     * @param string $type
     * @return \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection
     */
    public function getActiveByType(string $type):Collection
    {
     return   $this->repo->query()
            ->where('type', $type)
            ->where('is_active', 1)
            ->orderBy('priority')
            ->get();
    }
}
