<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use Faker\Factory; // 日本語Fakerを使うために必要

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('ja_JP');

        // ランダムに選ぶために、あらかじめ全データを取得しておく
        $categories = Category::all();
        $tags = Tag::all();

        // 20件のダミーデータを作成
        for ($i = 0; $i < 20; $i++) {
            $contact = Contact::create([
                'last_name' => $faker->lastName,
                'first_name' => $faker->firstName,
                'gender' => $faker->randomElement([1, 2, 3]), // バリデーション: 1,2,3
                'email' => $faker->safeEmail,
                'tel' => $faker->numerify('0##########'),  // バリデーション: ハイフンなし10〜11桁
                'address' => $faker->prefecture . $faker->city . $faker->streetAddress,
                'building_name' => $faker->randomElement([$faker->secondaryAddress, null]), // nullable
                'detail' => $faker->realText(100), // バリデーション: 最大120文字なので100文字程度で生成
                'category_id' => $categories->random()->id, // 既存カテゴリからランダムに紐付け
            ]);

            // 要件: 既存のtagsからランダムに1〜3件を選択して、中間テーブルに紐付ける
            $randomTags = $tags->random(rand(1, 3))->pluck('id')->toArray();
            $contact->tags()->attach($randomTags); // これでcontact_tagテーブルにレコードが自動作成されます
        }
    }
}