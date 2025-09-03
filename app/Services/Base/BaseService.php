<?php

namespace App\Services\Base;


use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseService
{
    protected BaseRepository $repo;

//    public function __construct(BaseRepository $repo)
//    {
//        $this->repo = $repo;
//    }

    public function paginate($prePage)
    {
        return $this->repo->paginate($prePage);
    }

    public function all()
    {
        return $this->repo->all();
    }

    public function find($id)
    {
        return $this->repo->find($id);
    }

    public function create(array $input): Model
    {
        return $this->repo->create($input);
    }

    public function update(int $id, array $input)
    {
        return $this->repo->update($id, $input);
    }

    public function updateModel(Model $model, array $input): bool
    {
        return $this->repo->updateModel($model , $input);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }
}
