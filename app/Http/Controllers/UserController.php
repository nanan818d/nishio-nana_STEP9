<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UpdateUserRequest; //バリデーション用のファイルの読み込み
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show()
    {
    return view('mypage'); // これで resources/views/mypage.blade.php を返します
    }

    //アカウント編集画面の表示
    public function userEdit()
    {
    $user = auth()->user(); //$userがログインユーザーであることを定義
    return view('user_edit', compact('user'));
    }

    //アカウント編集処理
    public function userUpdate(UpdateUserRequest $request) //user_updateという関数 上記のUpdateUserRequestの条件を使用
    {
        $user = Auth::user();
    
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'name_kanji' => 'nullable|string|max:255',
            'name_kana' => 'nullable|string|max:255',
        ]);

        $user->update($request->only('name','email','name_kanji','name_kana'));

        return redirect()->route('mypage')->with('success', 'アカウント情報を更新しました。');
    }

}
