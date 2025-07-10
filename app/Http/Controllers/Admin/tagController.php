<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TagController extends Controller
{

    public function index():view
    {
        $tags = Tag::latest()->paginate(20);
        return view('admin.tags.index' , compact('tags'));
    }

    public function create():View
    {
        return view('admin.tags.create');
    }

    public function store(TagRequest $request):RedirectResponse
    {
        $request->validated();

        Tag::create([
            'name' => $request->name
        ]);

        alert()->success('تگ مورد نظر ایجاد شد', 'باتشکر');
        return redirect()->route('admin.tags.index');
    }

    public function show(Tag $tag):View
    {
        return view('admin.tags.show' , compact('tag'));
    }

    public function edit(Tag $tag):View
    {
        return view('admin.tags.edit' , compact('tag'));
    }

    public function update(TagRequest $request, Tag $tag):RedirectResponse
    {
        $request->validated();

        $tag->update([
            'name' => $request->name
        ]);

        alert()->success('تگ مورد نظر ویرایش شد', 'باتشکر');
        return redirect()->route('admin.tags.index');
    }


    public function destroy($id)
    {

    }
}
