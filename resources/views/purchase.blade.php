@extends('layouts.app')

@section('title', '購入画面')

@section('content')

    <div class="container">
        <h1>購入画面</h1>

        <div class="container">
            <p>商品名: {{ $product->product_name }}</p>
            <p>説明: {{ $product->description }}</p>
            
            @if($product->img_path)
            <p>
            <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="img-fluid">
            </p>
            @endif
            
            <form id="purchase-form">
                @csrf
                <div class="mb-3">
                    <label for="quantity"></label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width: 80px;">
                </div>

                <p>金額: ¥{{ $product->price }}</p>
                <p>残り: {{ $product->stock }}</p>
                <p>会社: {{ $product->company->company_name ?? '会社情報なし' }}</p>

                <div class="d-flex gap-2 mt-3">
                    <!-- モーダルを開くボタンに変更 -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">購入する</button>
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-secondary">戻る</a>
                </div>

            </form>
        </div>



<!-- 確認モーダル -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">購入確認</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
            </div>
            <div class="modal-body">
                <p>本当にこの商品を購入しますか？</p>
                <p>商品名: {{ $product->product_name }}</p>
                <p>数量: <span id="modalQuantity">1</span></p>
                <p>合計: ¥<span id="modalTotal">{{ $product->price }}</span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
                <button type="button" class="btn btn-primary" id="confirmPurchase">購入確定</button>
            </div>
        </div>
    </div>
</div>



<script>
const quantityInput = document.getElementById('quantity');
const modalQuantity = document.getElementById('modalQuantity');
const modalTotal = document.getElementById('modalTotal');
const productPrice = {{ $product->price }};
const productId = {{ $product->id }};

// 数量が変わったらモーダルに反映
quantityInput.addEventListener('input', () => {
    const qty = parseInt(quantityInput.value) || 1;
    modalQuantity.textContent = qty;
    modalTotal.textContent = (qty * productPrice).toLocaleString();
});

// モーダルの購入確定ボタン押下
document.getElementById('confirmPurchase').addEventListener('click', () => {
    const qty = parseInt(quantityInput.value) || 1;

    fetch(`/purchase/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: qty })
    })
    .then(res => res.json())
    .then(data => {
        if(data.order){
            alert('購入が完了しました！');
            window.location.href = '{{ route("product.index") }}';
        } else if(data.message){
            alert(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('購入に失敗しました。');
    });
});
</script>

@endsection

