<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // 認証済みユーザーだけに制限する場合はチェックを追加
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'product_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'img_path' => 'nullable|image|max:2048', // 2MBまでの画像
            'company_id' => 'required|exists:companies,id',
            'stock' => 'required|integer|min:0',
        ];
    }

        // カスタムメッセージを追加したい場合
        public function messages()
        {
            return [
                'product_name.required' => '商品名は必須です。',
                'price.integer' => '価格は整数で入力してください。',
                'img_path.image' => '画像ファイルを選択してください。',
            ];
        }
}

