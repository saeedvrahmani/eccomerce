<?php

namespace App\Http\Controllers\Home;

use Cart;
use App\Services\CartService;
use Illuminate\Http\Request;
use App\Http\Requests\CartRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }
    public function add(CartRequest $request): RedirectResponse
    {
        $result = $this->cartService->addToCart($request->validated());
        if ($result === false) {
            alert()->error('تعداد وارد شده از محصول درست نمی‌باشد', 'دقت کنید');
        } elseif ($result === 'exists') {
            alert()->warning('محصول مورد نظر قبلاً در سبد خرید شما بوده است', 'دقت کنید');
        } else {
            alert()->success('محصول مورد نظر به سبد خرید اضافه شد', 'باتشکر');
        }
        return redirect()->back();
    }
    public function index():View
    {
        return view('home.cart.index');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'qtybutton' => 'required'
        ]);
        $result = $this->cartService->updateCart($request);
        if($result ===false){
            alert()->error('تعداد وارد شده از محصول درست نمی باشد', 'دقت کنید');
        }else{
            alert()->success('سبد خرید شما ویرایش شد', 'باتشکر');
        }
        return redirect()->back();
    }
    public function remove($rowId): RedirectResponse
    {
        $this->cartService->delete($rowId);
        alert()->success('محصول مورد نظر از سبد خرید شما حذف شد', 'باتشکر');
        return redirect()->back();
    }
    public function clear()
    {
        Cart::clear();
        alert()->warning('سبد خرید شما پاک شد', 'دقت کنید');
        return redirect()->back();
    }
    public function checkCoupon(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required',
        ]);
        if (!auth()->check()) {
            alert()->error('ابتدا باید لاگین شوید');
            return redirect()->back();
        }
        $result = checkCoupon($request->code);

        if (array_key_exists('error', $result)) {
            alert()->error($result['error']);
        } else {
            alert()->success($result['success']);
        }
        return redirect()->back();
    }
}
