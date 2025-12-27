@extends('layouts.app')

@section('title', '商品一覧')

@section('content')


<div class="container">
        <h2>商品一覧</h2>

        <form action="{{ route('search') }}" method="GET" class="my-3">
            <div class="d-flex justify-content-center align-items-center gap-3">

            {{-- 商品名 --}}
            <input type="text" name="product_name" class="form-control w-auto"
                placeholder="商品名を入力" value="{{ request('product_name') }}" style="min-width: 180px;">

            {{-- 最低価格 --}}
            <input type="number" name="min_price" class="form-control w-auto"
                placeholder="最低価格" value="{{ request('min_price') }}" style="width: 120px;">

            <span>〜</span>

            {{-- 最高価格 --}}
            <input type="number" name="max_price" class="form-control w-auto"
                placeholder="最高価格" value="{{ request('max_price') }}" style="width: 120px;">

            {{-- ボタン --}}
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;" >検索</button>

            </div>
        </form>
        
        <table class="table table-bordered">
            <thead> 
                <tr>
                    <th>商品番号</th>
                    <th>商品名</th>
                    <th>商品説明</th>
                    <th>画像</th>
                    <th>料金(￥)</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td> <!-- 商品番号 -->
                    <td>{{ $product->product_name }}</td>  <!-- 商品名 -->
                    <td>{{ $product->description }}</td>  <!-- 商品説明 -->
                    <td>
                        @if($product->img_path)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" width="100">
                        @else
                        画像なし
                        @endif
                    </td>
                    <td>{{ $product->price }}</td>  <!-- 料金 -->
                    <td>
                        <div class="d-flex gap-2">
                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-success" style="white-space: nowrap;">詳細</a>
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
