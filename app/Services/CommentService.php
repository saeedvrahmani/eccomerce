<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\ProductRate;
use App\Services\Base\BaseService;
use Illuminate\Support\Facades\DB;
use App\Repositories\BaseRepository;

class CommentService extends BaseService
{
    protected BaseRepository $repo;
    public function __construct(BaseRepository $repo)
    {
        $this->repo = $repo->forModel(Comment::class);
    }
    public function storeCommentAndRate($request, $product): void
    {
        DB::beginTransaction();
        try {
            $this->repo->create([
               'text' => $request->text,
               'user_id' => auth()->id(),
               'product_id' => $product->id,
            ]);
            $this->storeOrUpdateRate($request,$product);
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            throw $e;
        }
    }
    private function storeOrUpdateRate($request , $product): void
    {
        if ($product->rates()->where('user_id' , auth()->id())->exsits()){
            $product->rates()->where('user_id' , auth()->id())->first()->update([
                'rate' => $request->rate,
            ]);
        }else{
            ProductRate::create([
                'rate' => $request->rate,
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ]);
        }
    }

}
