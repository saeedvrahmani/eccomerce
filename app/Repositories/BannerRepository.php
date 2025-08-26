<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Model;

class BannerRepository extends BaseRepository
{
protected Model $model;
public function __construct(Banner $model)
{
    parent::__construct($model);
}
}
