<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use App\Http\Requests\BannerRequest;
use App\Http\Controllers\Controller;
use App\Services\BannerService;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{

    protected BannerService $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index()
    {
        $banners = $this->bannerService->paginate(15);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(BannerRequest $request)
    {
        try {
            $this->bannerService->create($request->validated());
        } catch (\Exception $ex) {
            alert()->error('مشکل در ایجاد بنر', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('بنر مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.banners.index');
    }


    public function show($id)
    {
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        try {
            $this->bannerService->updateModel($banner,$request->validated());
        }catch (\Exception $ex){
            alert()->error('مشکل در ایجاد بنر', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('بنر مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.banners.index');
    }
    public function destroy(Banner $banner)
    {
        $banner->delete();
        Storage::delete($banner);
        alert()->success('بنر مورد نظر حذف شد', 'باتشکر');
        return redirect()->route('admin.banners.index');
    }
}
