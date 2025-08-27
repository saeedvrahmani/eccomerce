<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\View\View;
use App\Services\BrandService;
use App\Http\Requests\BrandRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
    protected BrandService $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index(): View
    {
        $brands = $this->brandService->paginate(20);
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(BrandRequest $request): string
    {
        $this->brandService->create($request->validated());
        alert()->success('برند مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.brands.index');
    }


    public function show(Brand $brand): View
    {
        return view('admin.brands.show', compact('brand'));
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(BrandRequest $request, $brandId): RedirectResponse
    {
//        dd($request);
        $this->brandService->update($brandId, $request->validated());
        alert()->success('برند مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.brands.index');
    }

}
