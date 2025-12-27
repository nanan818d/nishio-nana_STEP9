<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PurchaseController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//一覧画面の表示
Route::get('/home', [ProductController::class, 'index'])->name('product.index')->middleware('auth');

//商品詳細画面表示（購入用詳細）
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show')->middleware('auth');

//いいね機能 即時反映版
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/like', [LikeController::class, 'like'])->name('product.like');
    Route::post('/products/{product}/unlike', [LikeController::class, 'unlike'])->name('product.unlike');
});




// 購入確認画面
Route::get('/purchase/{id}', [PurchaseController::class, 'show'])->name('purchase.show')->middleware('auth');

// 購入処理（API）
Route::post('/purchase/{id}', [PurchaseController::class, 'purchase'])->name('purchase.store')->middleware('auth');



//マイページの表示
Route::get('/mypage', [ProductController::class, 'mypage'])->name('mypage');

//問い合わせフォームの表示
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');

//問い合わせフォーム送信
Route::post('/contact',[ContactController::class,'submitForm'])->name('contact.submit');

//出品商品詳細画面表示
Route::get('/mypage/products/{id}', [ProductController::class, 'mypageShow'])->name('mypage.products.show');

//出品商品編集画面表示
Route::get('/mypage/products/edit/{id}', [ProductController::class, 'mypageEdit'])->name('mypage.products.edit');

//出品商品削除
Route::delete('/mypage/products/{id}', [ProductController::class, 'destroy'])->name('mypage.products.destroy');

//出品商品編集処理
Route::put('/mypage/products/update/{id}', [ProductController::class, 'mypageUpdate'])->name('mypage.products.update');



//検索処理
Route::get('/search', [ProductController::class, 'search'])->name('search');

//削除機能
Route::delete('/home/{id}', [ProductController::class, 'destroy'])->name('destroy');

//商品新規登録画面表示
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
//新規登録処理
Route::post('/product/store', [ProductController::class, 'store'])->name('store');




//アカウント編集画面表示
Route::get('/user/edit', [UserController::class, 'userEdit'])->name('user_edit')->middleware('auth');
//アカウント編集処理
Route::put('/user/update', [UserController::class, 'userUpdate'])->name('user_update')->middleware('auth');

