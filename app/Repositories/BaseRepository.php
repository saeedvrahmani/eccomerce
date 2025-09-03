<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    protected int $cacheTtl = 3600;

    public function __construct()
    {

    }

    public function query(): Builder
    {
        return $this->model->newQuery();
    }

    public function forModel(string $modelClass):BaseRepository
    {
        $this->model = new $modelClass;
        return $this;
    }

    public function paginate(int $prePage = 15)
    {
        return $this->model->latest()->paginate($prePage);
    }

    public function all()
    {
        $key = config('cache_keys.' . $this->model->getTable() . '_list', $this->model->getTable() . '_list');
        return $this->cacheGetOrSet($key, function () {
            return $this->model->all();
        });
    }

    public function find($id)
    {
        $key = config('cache_keys.' . $this->model->getTable() . '_item', $this->model->getTable() . '_item_%d');
        $key = sprintf($key, $id);
        return $this->cacheGetOrSet($key, function () use ($id) {
            return $this->model->findOrFail($id);
        });
    }

    public function create(array $input)
    {
        $this->clearListCache();
        return $this->model->create($input);
    }

    public function store(array $input)
    {
        $this->clearListCache();
        return $this->model->create($input);
    }

    public function update(int $id, array $input)
    {

        $model = $this->find($id);
        $model->update($input);
        $this->clearListCache();
        $this->clearItemCache($id);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->find($id);
        $deleted = $model->delete();
        $this->clearListCache();
        $this->clearItemCache($id);
        return $deleted;
    }

    public function updateModel(Model $model, array $input): bool
    {
        $updated = $model->update($input);
        $this->clearListCache();
        $this->clearItemCache($model->id);
        return $updated;
    }

    protected function cacheGetOrSet(string $key, callable $callback)
    {
        return Cache::remember($key, $this->cacheTtl, $callback);
    }

    protected function cacheForget(string $key): void
    {
        Cache::forget($key);
    }

    protected function clearListCache()
    {
        $key = config('cache_keys.' . $this->model->getTable() . '_list', $this->model->getTable() . '_list');
        $this->cacheForget($key);
    }

    protected function clearItemCache($id)
    {
        $key = config('cache_keys.' . $this->model->getTable() . '_item', $this->model->getTable() . '_item_%d');
        $this->cacheForget(sprintf($key, $id));
    }
}
