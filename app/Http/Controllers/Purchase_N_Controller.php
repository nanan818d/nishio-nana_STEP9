<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Purchase_N_Controller extends Controller
{
    // カートに追加（確認画面へ遷移）
    public function confirm($id)
    {
        $product = Product::findOrFail($id);
        return view('purchase_confirm', compact('product'));
    }

    // 購入処理
    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // 在庫チェック
        if ($product->stock < $request->quantity) {
            return back()->with('error', '在庫が足りません');
        }

        // sales に保存
        Sale::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
        ]);

        // 在庫を減らす
        $product->decrement('stock', $request->quantity);

        return redirect()->route('mypage')->with('success', '購入が完了しました！');
    }
}

