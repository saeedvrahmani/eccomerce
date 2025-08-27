<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\View\View;
use App\Services\CategoryService;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategotyRequest;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService =$categoryService;
    }
    public function index(): View
    {
        $categories = $this->categoryService->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {

        ['parentCategories' =>$parentCategories,'attributes'=> $attributes] = $this->categoryService->getData();

        return view('admin.categories.create',
            compact('parentCategories', 'attributes'));
    }

    public function store(CategotyRequest $request)
    {
        try {
            $this->categoryService->create($request->validated());
        } catch (\Exception $ex) {
            alert()->error('مشکل در ایجاد دسته بندی', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('دسته بندی مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.categories.index');
    }

    public function show(Category $category): View
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        ['parentCategories' =>$parentCategories, 'attributes' =>$attributes] = $this->categoryService->getData();
        return view('admin.categories.edit', compact('category', 'parentCategories', 'attributes'));
    }

    public function update(CategotyRequest $request, Category $category)
    {
        try {
          $this->categoryService->updateModel($category , $request->validated());
        } catch (\Exception $ex) {
            alert()->error('مشکل در ویرایش دسته بندی', $ex->getMessage())->persistent('حله');
            return redirect()->back();
        }
        alert()->success('دسته بندی مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.categories.index');
    }

    public function getCategoryAttributes(Category $category): array
    {
        return $this->categoryService->getCategoryAttributes($category);
    }

}
