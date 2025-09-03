<?php

namespace App\Http\Requests;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
            return [
                'image' => 'nullable|mimes:jpg,jpeg,png,svg',
                'priority' => 'required|integer',
                'is_active' => 'boolean',
                'type' => 'required',
                'title' => 'nullable|string|max:300',
                'text' => 'nullable|string',
                'button_text' => 'nullable',
                'button_link' => 'nullable',
                'button_icon' => 'nullable',
            ];
        }



//    public function prepareForValidation()
//    {
//        $bannerId = $this->route('banner');
//        dd($bannerId);
//        if ($bannerId) {
//            $banner = Banner::find($bannerId);
//            $this->merge([
//                '_need_image' => $banner && $banner->image ? false : true,
//            ]);
//        } else {
//            $this->merge([
//                '_need_image' => true,
//            ]);
//        }
//        return $banner;
//    }
}
