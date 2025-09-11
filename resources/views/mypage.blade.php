@extends('layouts.app')

@section('content')

<div class="container">
        <h1>マイページ</h1>

        <div class="d-flex mb-3">
            <a href="{{ route('user_edit') }}" class="ms-auto">アカウント編集</a>
            <span class="white-space-nowrap">ユーザー名: {{ Auth::user()->name }}</span>
            <span class="white-space-nowrap">Eメール: {{ Auth::user()->email }}</span>
        </div>

        <div class="d-flex mb-3">
            <span class="white-space-nowrap">名前: {{ Auth::user()->name_kanji }}</span>
            <span class="white-space-nowrap">カナ: {{ Auth::user()->name_kana }}</span>
        </div>

        <div class="d-flex mb-3">
            <a href="{{ route('product.create') }}" class="btn btn-success mb-3">新規登録</a>
        </div>

        <h2>＜出品商品＞</h2>
        
        <table class="table table-bordered">
            <thead> 
                <tr>
                    <th>商品番号</th>
                    <th>商品名</th>
                    <th>商品説明</th>
                    <th>料金(¥)</th>        
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('mypage.products.show', $product->id) }}" class="btn btn-primary" style="white-space: nowrap;">詳細</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">登録されている商品がありません。</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <h2>＜購入した商品＞</h2>
        
        <table class="table table-bordered">
            <thead> 
                <tr>
                    <th>商品名</th>
                    <th>商品説明</th>
                    <th>料金(¥)</th>     
                    <th>個数</th>   
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->product->product_name }}</td>
                    <td>{{ $sale->product->description }}</td>
                    <td>{{ $sale->product->price }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('exhibit.product.detail', $sale->product->id) }}" class="btn btn-primary" style="white-space: nowrap;">詳細</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">購入履歴がありません。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>

@endsection
