@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h1>アカウント情報編集</h1>
    <form method="POST" action="{{ route('user_update') }}">
        @csrf
        @method('PUT')
        <!-- ユーザー情報フォーム -->
        <div class="mb-3">
        <label class="form-label">ユーザー名</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
        </div>

        <div class="mb-3">
        <label class="form-label">Eメール</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
        </div>

        <div class="mb-3">
        <label class="form-label">名前</label>
        <input type="text" name="name_kanji" class="form-control" value="{{ $user->name_kanji }}">
        </div>

        <div class="mb-3">
        <label class="form-label">カナ</label>
        <input type="text" name="name_kana" class="form-control" value="{{ $user->name_kana }}">
        </div>

        <!-- 送信ボタン -->
        <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">更新</button>
    </form>
</div>
@endsection