<?php

namespace App\Repositories;


use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{


    public function all();

    public function forModel(string $modelClass);

    public function query();

    public function find($id);

    public function create(array $input);

    public function store(array $input);

    public function update(int $id, array $input);

    public function delete($id);

    public function updateModel(Model $model, array $input);
}
