@extends('layouts.app')

@section('title', '出品商品編集')

@section('content')

<div class="container">
        <h1>出品商品編集</h1>
        {{-- バリデーションエラーメッセージの表示 --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ブログ編集フォーム --}}
        <form action="{{ route('mypage.products.update', $product->id ) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            {{-- 商品名入力フィールド --}}
            <div class="form-group">
                <label for="product_name">商品名</label>
                <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}">
            </div>

            {{-- 価格入力フィールド --}}
            <div class="form-group">
                <label for="price">価格</label>
                <input type="text" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}">
            </div>

            {{-- 商品説明入力フィールド --}}
            <div class="form-group">
                <label for="description">商品説明</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- 在庫数入力フィールド --}}
            <div class="form-group">
                <label for="stock">在庫数</label>
                <input type="text" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
            </div>

            {{-- 現在の画像の表示セクション --}}
            <div class="form-group d-flex align-items-center">
            @if($product->img_path)
                <label class="mr-2 mb-0">商品画像</label>
                <img src="{{ asset('storage/' . $product->img_path) }}" alt="Current Image" style="max-width: 200px; height: auto;" class="mr-2">
            @endif
            {{-- 新しい画像のアップロード --}}
                <input type="file" name="img_path" class="form-control-file">
            </div>


            {{-- 会社選択フィールド --}}
            <div class="form-group">
                <label for="company_id">会社</label>
                <select name="company_id" id="company_id" class="form-control" required>
                @if(isset($companies) && count($companies) > 0)
                    @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ old('company_id', $product->company_id) == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                    @endforeach
                @endif
                </select>
            </div>


            {{-- アクションボタン --}}
            <a href="{{ route('mypage.products.show', $product->id) }}" class="btn btn-secondary">戻る</a>
            <button type="submit" class="btn btn-primary">更新</button>
        </form>
        </div>

@endsection
