<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class ProductRepository extends BaseRepository
{
public function __construct(Product $model)
{
    parent::__construct($model);
}
public function paginate(int $prePage =20)
{
    return Product::latest()->paginate($prePage);
}
public function activeProducts():bool
{
    return $this->model->where('is_active' , '1')->get();
}
}
