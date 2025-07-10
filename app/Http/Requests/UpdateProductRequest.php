<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{     public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'name' => 'required',
            'brand_id' => 'required',
            'is_active' => 'required',
            'tag_ids' =>  'required',
            'description' => 'required',
            'primary_image' => 'required',
            'images' => 'required',
            'images.*' => '',
            'category_id' => 'required',
            'attribute_ids' => 'required',
            'attribute_ids.*' => 'required',
            'variation_values' => 'required',
            'variation_values.*.*' => 'required',
            'variation_values.price.*' => 'integer',
            'variation_values.quantity.*' => 'integer',
            'delivery_amount' => 'required|integer',
            'delivery_amount_per_product' => 'nullable|integer',
        ];
    }
}
