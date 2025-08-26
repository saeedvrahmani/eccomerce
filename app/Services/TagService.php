<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use App\Repositories\TagRepository;
use App\Services\Base\BaseService;

class TagService extends BaseService
{
protected BaseRepository $repo;
    public function __construct(TagRepository $repo)
    {
        parent::__construct($repo);
        $this->repo = $repo;
    }
}
