<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{

    public function index():View
    {
        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index' , compact('coupons'));
    }
    public function create():View
    {
        return view('admin.coupons.create');
    }

    public function store(CouponRequest $request)
    {

        $request->validate([

        ]);
        Coupon::create([
            'name' => $request->name,
            'code' => $request->code,
            'amount' => $request->amount,
            'percentage' => $request->percentage,
            'expired_at' =>  convertShamsiToGregorianDate($request->expired_at),
            'max_percentage_amount' => $request->max_percentage_amount,
        ]);
        alert()->success('کوپن ایجاد شد', 'باتشکر');
        return redirect()->back();
    }

    public function show($id)
    {

    }
    public function edit($id)
    {
        //
    }


    public function update(CouponRequest $request, $id)
    {

    }

    public function destroy(Coupon $coupons)
    {
        $coupons->delete();
        alert()->warning('کوپن مورد نظر حذف شد', 'باتشکر');
        return redirect()->route('admin.coupons.index');
    }
}
