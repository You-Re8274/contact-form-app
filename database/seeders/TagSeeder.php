<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder; // インポートを忘れずに

class TagSeeder extends Seeder
{
    public function run(): void
    {
        // シーディング要件の固定データ5件
        $tags = [
            ['name' => '質問'],
            ['name' => '要望'],
            ['name' => '不具合報告'],
            ['name' => 'ご意見'],
            ['name' => 'その他'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
