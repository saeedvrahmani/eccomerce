<?php

namespace App\Repositories;

use App\Models\ProductVariation;
use Illuminate\Database\Eloquent\Model;

class ProductVariationRepository extends BaseRepository
{
    public function __construct(ProductVariation $model)
    {
        parent::__construct($model);
    }
}
