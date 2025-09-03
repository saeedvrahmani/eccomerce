<?php

namespace App\Http\Controllers\home;

use App\Models\Banner;
use App\Models\Product;
use App\Services\BannerService;
use App\Services\products\ProductImageService;
use App\Services\products\ProductService;
use Illuminate\View\View;
use App\Http\Controllers\Controller;


class HomeController extends Controller
{
    protected BannerService $bannerService;
    protected ProductService $productService;

    public function __construct(BannerService $bannerService, ProductService $productService)
    {
        $this->bannerService = $bannerService;
        $this->productService = $productService;
    }

    public function index(): View
    {
        $sliders = $this->bannerService->getActiveByType('slider');
        $indexTopBanner = $this->bannerService->getActiveByType('index-top');
        $indexBottomBanner = $this->bannerService->getActiveByType('index-bottom');
        $products = $this->productService->getActive(5);
        return view('home.index', compact('sliders', 'indexTopBanner', 'indexBottomBanner', 'products'));
    }
}
