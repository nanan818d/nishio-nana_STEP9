@extends('layouts.app')

@section('title', '出品商品新規登録')

@section('content')

<div class="container">
    <h1>商品登録</h1>
        
        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="product_name">商品名</label>
                <input type="text" name="product_name" id="product_name" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="price">価格</label>
                <input type="text" name="price" id="price" class="form-control">
            </div>

            <div class="form-group">
                <label for="description">商品説明</label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label for="stock">在庫数</label>
                <input type="text" name="stock" id="stock" class="form-control">
            </div>

            <div class="form-group">
                <label for="img_path">商品画像</label>
                <input type="file" name="img_path" id="img_path" class="form-control">
            </div>

            <div class="form-group">
                <label for="company_id">会社</label>
                <select name="company_id" id="company_id" class="form-control" required>
                    <option value="">会社を選択してください</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">登録</button>
        </form>
</div>



@endsection
