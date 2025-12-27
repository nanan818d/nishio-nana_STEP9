@extends('layouts.app')

@section('title', 'お問い合わせ')

@section('content')
<div class="container">
<h1>お問い合わせフォーム</h1>

    {{-- バリデーションエラーの表示 --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- 成功・エラーメッセージ --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif   
    

    <form action="{{ route('contact.submit') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="name"  class="form-label">名前</label>
            <input type="text" id="name" name="name"  class="form-control">
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email"  class="form-label">メールアドレス</label>
            <input type="email" id="email" name="email"  class="form-control">
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="message">お問い合わせ内容</label>
            <textarea id="message" name="message" class="form-control"></textarea>
            @error('message')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">送信</button>
            <a href="{{ route('product.index') }}" class="btn btn-secondary">戻る</a>
        </div>
    </form>
</div>


@endsection
