@extends('layouts.app')

@section('title', '出品商品詳細')

@section('content')

<!--ここにコンテンツを入れていく-->
<!-- CSRF トークンをJavaScriptで使用するためのメタタグ -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Font Awesomeの読み込み -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<!-- 外部JavaScriptファイルの読み込み -->
<script src="{{ asset('js/like.js') }}"></script>



<div class="container">
        <h1>出品商品詳細</h1>
        <div class="container">
            <p>商品名: {{ $product->product_name }}</p>
            <p>説明: {{ $product->description }}</p>
            @if($product->img_path)
            <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="img-fluid">

            @endif
            <p>金額: ¥{{ $product->price }}</p>

        <a href="{{ route('mypage.products.edit', $product->id) }}" class="btn btn-primary">編集</a>
        <form action="{{ route('mypage.products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('本当に削除しますか？');">削除する</button>
        </form>
        <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>
</div>


@endsection
