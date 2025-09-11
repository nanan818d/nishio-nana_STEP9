@extends('layouts.app')

@section('title', '商品一覧')

@section('content')

<div class="container">
        <h1>商品一覧</h1>

        <form action="{{ route('search') }}" method="GET" class="my-3">
            <div class="row align-items-center">
                <div class="col-4">
                    <input type="text" name="title" class="form-control" placeholder="タイトルで検索" value="{{ request('title') }}">
                </div>
                <div class="col-4">
                    <input type="date" name="created_at" class="form-control" value="{{ request('created_at') }}">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">検索</button>
                </div>
            </div>
        </form>
        
        <table class="table table-bordered">
            <thead> 
                <tr>
                    <th>商品番号</th>
                    <th>商品名</th>
                    <th>商品説明</th>
                    <th>画像</th>
                    <th>料金</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td> <!-- 商品番号 -->
                    <td>{{ $product->product_name }}</td>  <!-- 商品名 -->
                    <td>{{ $product->description }}</td>  <!-- 商品説明 -->
                    <td>
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" width="100">
                        @else
                        画像なし
                        @endif
                    </td>
                    <td>{{ $product->price }}</td>  <!-- 料金 -->
                    <td>
                        <div class="d-flex gap-2">
                        <a href="{{ route('exhibit.product.detail', $product->id) }}" class="btn btn-primary" style="white-space: nowrap;">詳細</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">商品が登録されていません。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>

@endsection
