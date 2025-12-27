@extends('layouts.app')

@section('content')

        <h1>マイページ</h1>

        <div class="row mb-2">
            <div class="col-12 text-start">
                <a href="{{ route('user_edit') }}" class="btn btn-primary btn-sm">
                    アカウント編集
                </a>
            </div>
        </div>
        
        <div class="row mb-2">
            <div class="col-6 text-start">
                <span>ユーザー名：{{ Auth::user()->name }}</span>
            </div>
            <div class="col-6 text-center">
                <span>名前：{{ Auth::user()->name_kanji }}</span>
            </div>
        </div>


        <div class="row mb-3">
            <div class="col-6 text-start">
                <span>Eメール：{{ Auth::user()->email }}</span>
            </div>
            <div class="col-6 text-center">
                <span>カナ：{{ Auth::user()->name_kana }}</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 text-end">
                <a href="{{ route('product.create') }}" class="btn btn-primary">
                    新規登録
                </a>
            </div>
        </div>



        <h3>＜出品商品＞</h3>
        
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
                            <a href="{{ route('mypage.products.show', $product->id) }}" class="btn btn-success" style="white-space: nowrap;">詳細</a>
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

        <h3>＜購入した商品＞</h3>
        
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
