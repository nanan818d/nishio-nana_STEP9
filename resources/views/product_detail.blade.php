@extends('layouts.app')

@section('title', '購入商品詳細')

@section('content')

<div class="container">
    <h1>商品詳細</h1>

    <p>商品名: {{ $product->product_name }}</p>
    <p>説明: {{ $product->description }}</p>
    @if($product->img_path)
        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="img-fluid">
    @endif
    <p>金額: {{ $product->price }}円</p>

    <!-- カートに追加ボタン -->
    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">カートに追加</button>
    </form>

    <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
</div>

@endsection
