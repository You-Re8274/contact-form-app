<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder; // インポートを忘れずに

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // シーディング要件の固定データ5件
        $categories = [
            ['content' => '商品のお届けについて'],
            ['content' => '商品の交換について'],
            ['content' => '商品トラブル'],
            ['content' => 'ショップへのお問い合わせ'],
            ['content' => 'その他'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
