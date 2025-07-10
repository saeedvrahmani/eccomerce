<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{

    public function index(Comment $comments):View
    {
        $comments = Comment::latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }
    public function create()
    {

    }
    public function store(Request $request)
    {
        //
    }
    public function show(Comment $comment):View
    {

        return view('admin.comments.show', compact('comment'));
    }
    public function edit($id)
    {
    }
    public function destroy(Comment $comment):RedirectResponse
    {
       $comment->delete();
       alert()->success('کامنت مورد نظر حذف گردید', 'باتشکر');
        return redirect()->route('admin.comments.index');
    }

    public function changeApprove(Comment $comment):RedirectResponse
    {
        if ($comment->getRawOriginal('approved')) {
            $comment->update([
                'approved' => 0,
            ]);
        } else {
            $comment->update([
                'approved' => 1,
            ]);
        }
        alert()->success('کامنت مورد نظر تغییر کرد', 'باتشکر');
        return redirect()->route('admin.comments.index');
    }
}
