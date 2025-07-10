<?php

namespace App\Http\Controllers\home;

use App\Models\Category;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
   public function show(Category $category):View
   {
      $attributes = $category->attributes()->where('is_filter', 1)->with('values')->get();
      $variation = $category->attributes()->where('is_variation', 1)->with('variationValues')->first();
      $products = $category->products()->filter()->search()->get();

      return view('home.categories.show', compact(
          'attributes',
          'variation',
          'category',
          'products'));
   }
}
