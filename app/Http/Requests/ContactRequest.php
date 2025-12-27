<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize()
    {
        // 認可が不要なら true にしてOK
        return true;
    }

    public function rules()
    {
        return [
            'name'    => 'required|string|max:50',
            'email'   => 'required|email',
            'message' => 'required|string|max:1000',
        ];
    }
    
    public function messages()
    {
        return [
            'name.required'    => 'お名前は必須です。',
            'email.required'   => 'メールアドレスは必須です。',
            'email.email'      => '有効なメールアドレスを入力してください。',
            'message.required' => 'お問い合わせ内容を入力してください。',
        ];
    }
}


