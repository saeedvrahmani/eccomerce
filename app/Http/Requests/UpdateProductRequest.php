<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class  UpdateProductRequest extends FormRequest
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
//            'primary_image' => 'required',
//            'images' => 'required',
//            'images.*' => '',
//            'category_id' => 'required',
//            'attribute_ids' => 'integer',
//            'attribute_ids.*' => 'required',
            'attribute_values' =>'nullable',
            'variation_values' => 'required',
            'variation_values.*' => 'required',
            'variation_values.price.*' => 'integer',
            'variation_values.quantity.*' => 'integer',
            'delivery_amount' => 'required|integer',
            'delivery_amount_per_product' => 'nullable|integer',
            'variation_values.*.sale_price' => 'nullable|integer|min:0',
            'variation_values.*.date_on_sale_from' =>'nullable|date',
            'variation_values.*.date_on_sale_to' =>'nullable|date|after_or_equal:variation_values.*.date_on_sale_from',
        ];
    }
}
