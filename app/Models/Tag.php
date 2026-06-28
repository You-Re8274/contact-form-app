<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    // 💡 画面からのデータ保存・更新を許可する設定（これを追加します）
    protected $fillable = ['name'];

    /**
     * リレーション設定：このタグがどのお問い合わせに紐付いているか
     * ※もしすでに他の場所でContactモデルとの紐付けが必要な場合、これがあると動きます
     */
    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'contact_tag');
    }
}
