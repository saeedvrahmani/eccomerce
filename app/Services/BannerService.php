<?php

namespace App\Services;


use App\Models\Banner;
use App\Repositories\BannerRepository;
use App\Repositories\BaseRepository;
use App\Services\Base\BaseService;
use App\Services\products\ProductImageService;
use Illuminate\Database\Eloquent\Model;

class BannerService extends BaseService
{
    protected BaseRepository $repo;
    protected $productImageService;

    public function __construct(BannerRepository $repo, ProductImageService $productImageService)
    {
        parent::__construct($repo);
        $this->repo = $repo;
        $this->productImageService = $productImageService;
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

    public function updateModel(Banner $banner, array $input): bool
    {

        if ($input->has('image')) {
            $fileNameImage = $this->productImageService->uploadBannerImage($input);
        }
        return $this->repo->update($banner, [
            'image' => $input->has('image') ? $fileNameImage : $banner->image,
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


}
