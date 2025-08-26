<?php

namespace App\Http\Controllers\home;

use App\Models\Banner;
use App\Models\Product;
use Illuminate\View\View;
use App\Http\Controllers\Controller;


class HomeController extends Controller
{
    public function index():View
    {
        $sliders = Banner::where('type', 'slider')
            ->where('is_active', 1)
            ->orderBy('priority')
            ->get();

        $indexTopbanner = Banner::where('type', 'index-top')
            ->where('is_active', 1)
            ->orderBy('priority')
            ->get();

        $indexBottombanner = Banner::where('type', 'index-bottom')
            ->where('is_active', 1)
            ->orderBy('priority')
            ->get();
        $products = Product::where('is_active', 1)
            ->get()
            ->take(5);
        return view('home.index', compact('sliders', 'indexTopbanner', 'indexBottombanner', 'products'));
    }
}
