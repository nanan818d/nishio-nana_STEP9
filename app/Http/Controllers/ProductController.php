<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreProductRequest;
use App\Models\Company;
use App\Models\Sale;




class ProductController extends Controller
{

    // 一覧画面表示（他人の商品）
    public function index()
    {
        $userId = Auth::id();
        $products = Product::getOtherProduct($userId);
        return view('product_index', compact('products'));
    }

    //商品詳細画面を表示（購入用）
    public function show($id)
    {
        // 指定されたIDの商品と登録者の情報を取得
        $product = product::with('user')->findOrFail($id); //詳細画面は１つの商品を示すので$product(単数形)
        return view('product_detail', compact('product'));
    }


    // マイページ画面表示（自分の商品）
    public function mypage()
    {
        $userId = Auth::id();
        //  出品した商品
        $products = Product::getOwnProduct($userId);
        // 購入した商品
        $sales = Sale::with('product')
        ->where('user_id', $userId)
        ->get();

        return view('mypage', compact('products', 'sales'));
    }

    // 出品商品詳細画面（マイページからアクセス）
    public function mypageShow($id)
    {
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->findOrFail($id);
        return view('exhibit_product_detail', compact('product'));
    }

    // 出品商品削除処理（出品商品詳細画面）
    public function destroy($id)
    {
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->findOrFail($id);
        $product->delete();

        return redirect()->route('mypage')->with('success', '商品を削除しました。');
    }



    // 商品新規登録画面を表示
    public function create()
    {
        $companies = Company::all();
        return view('exhibit_product_create', compact('companies'));
    }

    //新規登録処理
    public function store(StoreProductRequest $request)  //バリデーションは別ファイルで
    {
        $data = $request->validated();
    
        if ($request->hasFile('img_path')) {
            $path = $request->file('img_path')->store('public/images');
            $data['img_path'] = basename($path);
        }
    
        $data['user_id'] = auth()->id();
        $data['company_id'] = $request->company_id; // フォームから選択された会社ID
    
        Product::create($data);
    
        return redirect()->route('mypage')->with('success', '商品を登録しました。');
    }


}
