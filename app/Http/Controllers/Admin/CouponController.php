<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Services\CouponService;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    protected CouponService $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }
    public function index(): View
    {
        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index', compact('coupons'));
    }
    public function create(): View
    {
        return view('admin.coupons.create');
    }

    public function store(CouponRequest $request)
    {
        try {
            $this->couponService->store($request->validated());
        } catch (\Exception $e) {
            return alert()->error('خطا در ایجاد کوپن' . $e);
        }
        alert()->success('کوپن ایجاد شد', 'باتشکر');
        return redirect()->route('admin.coupons.index');
    }

    public function destroy(Coupon $coupons)
    {
        try {
            $this->couponService->delete($coupons);
        } catch (\Exception $e) {
            return alert()->error('مشکل در حذف کوپن', $e);
        }
        alert()->warning('کوپن مورد نظر حذف شد', 'باتشکر');
        return redirect()->route('admin.coupons.index');
    }
}
