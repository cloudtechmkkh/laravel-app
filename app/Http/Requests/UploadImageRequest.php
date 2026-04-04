<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadImageRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => ['image', 'mimes:jpeg,png,jpg', 'max:2048']
        ];
    }

    public function message()
    {
        return [
            'image' => '指定されたファイルは画像ではありません。',
            'mimes' => '指定された拡張子(jpeg, png, jpg)のファイルを選択してください。',
            'max' => 'ファイルサイズは2MB以下にしてください。'
        ];
    }
}
