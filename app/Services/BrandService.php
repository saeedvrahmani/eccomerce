<?php

namespace App\Services;

use App\Models\Brand;
use App\Repositories\BaseRepository;
use App\Repositories\BrandRepository;
use App\Services\Base\BaseService;

class BrandService extends BaseService
{
protected BaseRepository $repo;
    public function __construct(BaseRepository $repo)
    {
        $this->repo = $repo->forModel(Brand::class);
    }
}
