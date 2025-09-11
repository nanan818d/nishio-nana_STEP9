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
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); //ID
            $table->unsignedBigInteger('user_id'); //FK元のカラム（ユーザーID）
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); //外部キー制約
            $table->unsignedBigInteger('product_id'); //FK元のカラム（商品ID）
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade'); //外部キー制約
            $table->bigInteger('quantity'); //個数
            $table->timestamp('created_at')->nullable(); //作成日
            $table->timestamp('updated_at')->nullable(); //更新日
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['product_id']);
        });
    
        Schema::dropIfExists('sales');
    }
};
