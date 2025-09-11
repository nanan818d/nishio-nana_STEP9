<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//一覧画面の表示
Route::get('/home', [ProductController::class, 'index'])->name('product.index')->middleware('auth');

//商品詳細画面表示（購入用詳細）
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show')->middleware('auth');

//購入
Route::middleware('auth')->group(function ()
    {
        Route::get('/purchase/{id}/confirm', [PurchaseController::class, 'confirm'])->name('purchase.confirm');
        Route::post('/purchase/{id}', [PurchaseController::class, 'store'])->name('purchase.store');
    });




//マイページの表示
Route::get('/mypage', [ProductController::class, 'mypage'])->name('mypage');

//問い合わせフォームの表示
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');

//出品商品詳細画面表示
Route::get('/mypage/products/{id}', [ProductController::class, 'mypageShow'])->name('mypage.products.show');

//出品商品編集画面表示
Route::get('/mypage/products/edit/{id}', [ProductController::class, 'mypageEdit'])->name('mypage.products.edit');

//出品商品削除
Route::delete('/mypage/products/{id}', [ProductController::class, 'destroy'])->name('mypage.products.destroy');


//検索処理
Route::get('/search', [ProductController::class, 'search'])->name('search');

//削除機能
Route::delete('/home/{id}', [ProductController::class, 'destroy'])->name('destroy');

//商品新規登録画面表示
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
//新規登録処理
Route::post('/product/store', [ProductController::class, 'store'])->name('store');




//アカウント編集画面表示
Route::get('/user/edit', [UserController::class, 'user_edit'])->name('user_edit')->middleware('auth');
//アカウント編集処理
Route::put('/user/update', [UserController::class, 'user_update'])->name('user_update')->middleware('auth');

