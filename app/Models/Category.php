<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // 💡 この行を追加して、contentへのデータ一括保存を許可します
    protected $fillable = [
        'content',
    ];

    /**
     * 💡 問い合わせとのリレーション（1対多）
     * テストコードの検証で必要になるため追記します
     */
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
