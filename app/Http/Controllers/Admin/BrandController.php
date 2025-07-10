<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::latest()->paginate(20);
        return view('admin.brands.index', compact('brands'));
    }
    public function create()
    {
        return view('admin.brands.create');
    }
    public function store(BrandRequest $request): string
    {
        $request->validated();
        Brand::create([
            'name' => $request->name,
            'is_active' => $request->is_active,
        ]);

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

    public function update(BrandRequest $request, Brand $brand):RedirectResponse
    {
        $request->validated();
        $brand->update([
            'name' => $request->name,
            'is_active' => $request->is_active,
        ]);

        alert()->success('برند مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.brands.index');
    }

    public function destroy($id)
    {

    }
}
