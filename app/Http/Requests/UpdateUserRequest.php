<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // 認証済みユーザーなら許可する（必要に応じて制御可）
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(), 
            //メールは必須で、メール形式で255文字以内、ユニーク（重複していない） Auth::id()はログインユーザーのIDを取得
            'name_kanji' => 'nullable|string|max:255',
            'name_kana' => 'nullable|string|max:255',
        ];
    }

}
