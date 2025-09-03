<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'text' => 'required|max:7000|min:10',
            'rate' => 'required|digits_between:0,5',
        ];
    }
}
