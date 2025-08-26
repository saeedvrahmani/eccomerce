<?php

namespace App\Services;

use App\Models\Attribute;
use App\Repositories\AttributeRepository;
use App\Repositories\BaseRepository;
use App\Services\Base\BaseService;

class AttributeService extends BaseService
{
    protected BaseRepository $repo;

    public function __construct(AttributeRepository $repo)
    {
        parent::__construct($repo);
        $this->repo = $repo;
    }

    public function paginate($prePage)
    {
        return $this->repo->paginate($prePage);
    }

    public function create(array $input): Attribute
    {
        return $this->repo->create($input);
    }
    public function update(Attribute $attribute, array $input)
    {
        return $this->repo->updateModel($attribute, $input);
    }
}
