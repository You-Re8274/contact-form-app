<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // 💡 括弧内は、一括登録（Mass Assignment）を許可するフィールドです
    protected $fillable = [
        'last_name',
        'first_name',
        'gender',
        'email',
        'tel',
        'address',
        'building', // 💡 building_name から building に修正
        'category_id',
        'detail',
    ];

    /**
     * 💡 カテゴリとのリレーション（多対1）
     * 1つのお問い合わせは1つのカテゴリに属する
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 💡 タグとのリレーション（多対多）
     * 1つのお問い合わせは複数のタグを持つ
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'contact_tag');
    }
}
