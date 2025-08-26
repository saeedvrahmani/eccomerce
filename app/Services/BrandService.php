<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use App\Repositories\BrandRepository;
use App\Services\Base\BaseService;

class BrandService extends BaseService
{
protected BaseRepository $repo;
    public function __construct(BrandRepository $repo)
    {
        parent::__construct($repo);
        $this->repo = $repo;
    }
}
