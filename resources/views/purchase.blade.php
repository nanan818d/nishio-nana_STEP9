@extends('layouts.app')

@section('title', '商品購入')

@section('content')

    <div class="container">
        <h1>購入確認</h1>

        <div class="card mb-3">
            <img src="{{ asset($product->img_path) }}" alt="{{ $product->product_name }}" class="card-img-top" style="max-width:200px;">
            <div class="card-body">
                <h5>{{ $product->product_name }}</h5>
                <p>{{ $product->description }}</p>
                <p>価格: {{ number_format($product->price) }}円</p>
                <p>在庫: {{ $product->stock }}</p>
            </div>
        </div>

        <form action="{{ route('purchase.store', $product->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="quantity">数量</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">購入する</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">キャンセル</a>
        </form>
    </div>

@endsection
