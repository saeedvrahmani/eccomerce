<?php

namespace App\Http\Controllers\home;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\View\View;
use App\Services\CommentService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CommentRequest;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    protected CommentService $commentService;
    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }
    public function store(CommentRequest $request, Product $product): RedirectResponse
    {
        if (Auth::check()) {
            try {
                $this->commentService->storeCommentAndRate($request, $product);
                alert()->success('نظر شما با موفقیت ثبت شد', 'باتشکر');
                return redirect()->back();
            } catch (\Exception $ex) {
                alert()->error('مشکل در ثبت نظر', $ex->getMessage())->persistent('حله');
                return redirect()->back();
            }
        } else {
            alert()->error('برای ثبت نظر ابتدا وارد شوید', 'دقت کنید')->persistent('حله');
            return redirect()->back();
        }
    }
    public function usersProfileIndex():View
    {
        $comments = Comment::where('user_id', auth()->id())->where('approved', 1)->get();
        return view('home.users_profile.comments', compact('comments'));
    }
}
