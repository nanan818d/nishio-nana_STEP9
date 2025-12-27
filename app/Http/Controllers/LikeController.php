<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // ①いいねを追加
    public function like(Request $request, Product $product)
    {
        $user = Auth::user();

        if (!$product->likedBy($user)) {
            Like::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
            ]);
        }

        return response()->json([
            'likes_count' => $product->likes()->count(),
        ]);
    }

    // ②いいねを削除
    public function unlike(Request $request, Product $product)
    {
        $user = Auth::user();

        if ($product->likedBy($user)) {
            Like::where('product_id', $product->id)
                ->where('user_id', $user->id)
                ->delete();
        }

        return response()->json([
            'likes_count' => $product->likes()->count(),
        ]);
    }
}