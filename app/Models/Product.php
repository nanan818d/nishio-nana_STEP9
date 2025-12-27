<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    use HasFactory;   //Laravelがテーブル名を products と自動的に解釈//
    
    //public static function getExceptMine($userId)   //自分以外のユーザーIDの取得
    //{
        //return self::with('user')
        //    ->where('user_id', '!=', $userId)
        //    ->get();
    //}

    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price',
        'stock',
        'description',
        'img_path',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public static function getOwnProduct($userId)  //ログインユーザーの商品のみ取得
    {
        return self::where('user_id', $userId)->get();
    }

    public static function getOtherProduct($userId)  //ログインユーザー以外の商品の取得
    {
        return self::where('user_id', '!=', $userId)->with('user')->get();
    }

    // いいね機能
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // ログインユーザーがいいね済みか判定
    public function likedBy($user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }
    

    // 会社名
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}
