<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UpdateUserRequest; //バリデーション用のファイルの読み込み

class UserController extends Controller
{
    public function show()
    {
    return view('mypage'); // これで resources/views/mypage.blade.php を返します
    }

    //アカウント編集画面の表示
    public function user_edit()
    {
    $user = auth()->user(); //$userがログインユーザーであることを定義
    return view('user_edit', compact('user'));
    }

    //アカウント編集処理
    public function user_update(UpdateUserRequest $request) //user_updateという関数 上記のUpdateUserRequestの条件を使用
    {
        $user = auth()->user(); //$userがログインユーザーであることを定義

        $user->updateProfile($request->validated()); //ユーザー情報を更新

        return redirect()->route('user_edit')->with('success', 'アカウント情報を更新しました。');
    }
}
