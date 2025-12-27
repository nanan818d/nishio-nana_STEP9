<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreProductRequest;
use App\Models\Company;
use App\Models\Sale;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;



class ProductController extends Controller
{

    // 一覧画面表示（他人の商品）
    public function index()
    {
        $userId = Auth::id();
        $products = Product::getOtherProduct($userId);
        return view('product_index', compact('products'));
    }


    // 検索処理
    public function search(Request $request)
    {
        $query = Product::query();


    $userId = Auth::id();        
    // ログインユーザー以外の商品を対象にする
    $query = Product::where('user_id', '!=', $userId);

        // 商品名検索（部分一致）
    if (!empty($request->product_name)) {
        $query->where('product_name', 'LIKE', '%' . $request->product_name . '%');
    }

    // 最低価格
    if (!empty($request->min_price)) {
        $query->where('price', '>=', $request->min_price);
    }

    // 最高価格
    if (!empty($request->max_price)) {
        $query->where('price', '<=', $request->max_price);
    }

    // 検索結果取得
    $products = $query->get();

    return view('product_index', compact('products'))->with('success', '検索結果を表示しました。');
    }



    //商品詳細画面を表示（購入用）
    public function show($id)
    {
        // 指定されたIDの商品と登録者の情報を取得
        $product = product::with('user')->findOrFail($id); //詳細画面は１つの商品を示すので$product(単数形)
        return view('product_detail', compact('product'));
    
        //会社名取得
        $product = Product::with('company','likes')->findOrFail($id); // リレーションもロード
        $company = $product->company;
    
        return view('products.show', compact('product', 'company'));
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
            $path = $request->file('img_path')->store('images', 'public');  // public ディスクの images フォルダに保存
            $data['img_path'] = $path;  // ← "images/xxxx.jpg" が保存される
        }
    
        $data['user_id'] = auth()->id();
        $data['company_id'] = $request->company_id; // フォームから選択された会社ID
    
        Product::create($data);
    
        return redirect()->route('mypage')->with('success', '商品を登録しました。');
    }


    // 出品商品編集画面表示
    public function mypageEdit($id)
    {
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->findOrFail($id);
        $companies = Company::all(); // 会社情報を選択する場合

        return view('exhibit_product_edit', compact('product', 'companies'));
    }

    // 出品商品編集処理
    public function mypageUpdate(UpdateProductRequest $request, $id)
    {
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->findOrFail($id);
    
        $data = $request->validated();
    
        if ($request->hasFile('img_path')) {  //出品商品編集画像アップロード
            // 古い画像があれば削除
            if ($product->img_path && Storage::disk('public')->exists($product->img_path)) {
                Storage::disk('public')->delete($product->img_path);
            }
            // 新しい画像を保存 
            $path = $request->file('img_path')->store('images', 'public');
            $data['img_path'] = $path;
        }

        // DBに保存
        $product->update($data);

        return redirect()->route('mypage.products.show', $product->id)->with('success', '商品内容を更新しました。');
    }


    // 出品商品削除処理（出品商品編集画面）
    public function mypageDestroy($id)
    {
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->findOrFail($id);
        $product->delete();
    }
}
