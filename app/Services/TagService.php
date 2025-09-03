<?php

namespace App\Services;

use App\Models\Tag;
use App\Repositories\BaseRepository;
use App\Repositories\TagRepository;
use App\Services\Base\BaseService;

class TagService extends BaseService
{
protected BaseRepository $repo;
    public function __construct(BaseRepository $repo)
    {

        $this->repo = $repo->forModel(Tag::class);
    }
}
