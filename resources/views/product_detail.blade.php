@extends('layouts.app')

@section('title', '商品詳細')

@section('content')

<div class="container">
    <h1>商品詳細</h1>

        <div class="container">
            <p>商品名: {{ $product->product_name }}</p>
            <p>説明: {{ $product->description }}</p>
            <p>画像: 
            @if($product->img_path)
            <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="img-fluid">
            @endif
            </p>

            <p>金額: ¥{{ $product->price }}</p>
            <p>会社: {{ $product->company->company_name ?? '会社情報なし' }}</p>


            <!-- いいねボタン -->
            <div class="mb-3">
                <button id="like-btn" class="border-0 bg-transparent"
                    data-product-id="{{ $product->id }}">
                    <i id="heart-icon"
                    class="{{ $product->likedBy(Auth::user()) ? 'fas fa-heart text-danger' : 'far fa-heart text-secondary' }}">
                    </i><!--Font Awesomeのハートアイコン -->
                </button>
            </div>

            <script>
            const likeBtn = document.getElementById('like-btn');
            const heartIcon = document.getElementById('heart-icon');

            likeBtn.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const isLiked = heartIcon.classList.contains('liked');
                const url = isLiked ? `/products/${productId}/unlike` : `/products/${productId}/like`;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (isLiked) {
                        heartIcon.classList.remove('fas', 'liked');
                        heartIcon.classList.add('far');
                    } else {
                        heartIcon.classList.remove('far');
                        heartIcon.classList.add('fas', 'liked');
                    }
                });
            });
            </script>
        </div>

    <!-- カートに追加ボタン -->
    <div class="d-flex gap-2 mt-3">

        <a href="{{ route('purchase.show', $product->id) }}" class="btn btn-success">カートに追加する</a>

        <a href="{{ route('product.index') }}" class="btn btn-secondary">戻る</a>
    </div>

</div>

@endsection
