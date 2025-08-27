<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        return [
            'image_id' => 'required|exists:product_image,id'
        ];
    }
}
