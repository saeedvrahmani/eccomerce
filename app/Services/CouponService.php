<?php

namespace App\Services;

use App\Models\Coupon;
use App\Repositories\BaseRepository;
use App\Repositories\CouponRepository;
use App\Services\Base\BaseService;
use Illuminate\Database\Eloquent\Model;

class CouponService extends BaseService
{
    protected BaseRepository $repo ;
public function __construct(CouponRepository $repo)
{
    parent::__construct($repo);
    $this->repo = $repo;
}

public function store(array $input): Model
{
  $coupon = $this->repo->create([
        'name' => $input['name'],
        'code' => $input['code'],
        'amount' => $input['amount'],
        'percentage' => $input['percentage'],
        'expired_at' =>  convertShamsiToGregorianDate($input['expired_at']),
        'max_percentage_amount' => $input['max_percentage_amount'],
    ]);
    return $coupon;
}
}
