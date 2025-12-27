<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;

class PurchaseController extends Controller
{

    public function show($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('purchase', compact('product'));
    }

    
    public function purchase(Request $request, $id)
    {
        // product_idを基に購入された商品情報を取得
        $product = Product::findOrFail($id);

        $quantity = $request->input('quantity', 1);

        //購入個数が在庫を上回る場合、処理終了
        if ($product->stock < $quantity) {
            return response()->json(['message' => '在庫が不足しています。'], 400);
        }
        
        //トランスアクション開始
        DB::beginTransaction();
        try {
            //購入情報を注文テーブルに追加
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);

            //商品の在庫を購入個数分減らす
            $product->decrement('stock', $quantity);

            // トランスアクションをコミット（DB更新処理実行）
            DB::commit();

        } catch (\Exception $e) {
            // try内処理でエラーが発生した場合
            DB::rollBack();
            // DB更新処理ロールバック後、エラーメッセージを返却
            return response()->json([
                'message' => '購入に失敗しました。',
                'error' => $e->getMessage(),
            ], 500);
        }
    
        //try内処理が成功した場合、成功メッセージを返却
        return response()->json(['message' => '購入が完了しました。','order'=>$sale], 201);
    }


}
