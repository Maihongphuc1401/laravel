<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
 
     */
    public function rules(): array
    {
        return [
            'name' => 'required|unique:product',
            'detail' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'price_root' => ['required', 'numeric', 'min:0'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'=>"Tên không được để trống",
            "name.unique"=> "Tên sản phẩm không được để trống",
            "detail.required"=> "Không để trống chi tiết",
        ];
    }
}
