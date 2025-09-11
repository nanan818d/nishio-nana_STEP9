<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); //ID
            $table->unsignedBigInteger('user_id'); //FK元のカラム（ユーザーID）
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); //外部キー制約
            $table->unsignedBigInteger('company_id'); //FK元のカラム（会社ID）
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade'); //外部キー制約
            $table->string('product_name', 255); //商品名
            $table->integer('price'); //金額
            $table->integer('stock'); //在庫数
            $table->string('description', 255); //説明
            $table->string('img_path', 255); //画像
            $table->timestamp('created_at')->nullable(); //作成日
            $table->timestamp('updated_at')->nullable(); //更新日
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['company_id']);
        });
    
        Schema::dropIfExists('products');
    }
};
