@extends('layouts.app')

@section('content')

{{--  成功メッセージの表示 --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

{{-- フォーム開始 --}}
    <h1>アカウント編集</h1>
    <form method="POST" action="{{ route('user_update') }}">
        @csrf
        <!-- ユーザー情報フォーム -->
        <label>名前</label>
        <input type="text" name="name" value="{{ $user->name }}">

        <label>メール</label>
        <input type="email" name="email" value="{{ $user->email }}">

        <!-- 送信ボタン -->
        <button type="submit">更新</button>
    </form>

@endsection