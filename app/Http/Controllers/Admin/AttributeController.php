<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attribute;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\AttributeRequest;

class AttributeController extends Controller
{

    public function index()
    {
        $attributes = Attribute::latest()->paginate(20);
        return view('admin.attributes.index' , compact('attributes'));
    }

    public function create()
    {
        return view('admin.attributes.create');
    }

    public function store(AttributeRequest $request):RedirectResponse
    {
        $request->validated();

        Attribute::create([
            'name' => $request->name
        ]);

        alert()->success('ویژگی مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.attributes.index');
    }


    public function show(Attribute $attribute)
    {
        return view('admin.attributes.show' , compact('attribute'));
    }

    public function edit(Attribute $attribute)
    {
        return view('admin.attributes.edit' , compact('attribute'));
    }


    public function update(AttributeRequest $request, Attribute $attribute):RedirectResponse
    {
        $request->validated();

        $attribute->update([
            'name' => $request->name
        ]);

        alert()->success('ویژگی مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.attributes.index');
    }


    public function destroy($id)
    {

    }
}
