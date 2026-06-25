<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use Faker\Factory;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('ja_JP');

        $categories = Category::all();
        $tags = Tag::all();

        for ($i = 0; $i < 20; $i++) {
            // 💡 調整：10桁（03XXXXXXXX）か11桁（090XXXXXXXX）をランダムに生成するロジック
            $telLength = $faker->randomElement([9, 10]); // 最初の0を除いた桁数
            $tel = '0' . $faker->numerify(str_repeat('#', $telLength));

            $contact = Contact::create([
                'last_name' => $faker->lastName,
                'first_name' => $faker->firstName,
                'gender' => $faker->randomElement([1, 2, 3]),
                'email' => $faker->safeEmail,
                'tel' => $tel,
                'address' => $faker->prefecture . $faker->city . $faker->streetAddress,
                'building' => $faker->randomElement([$faker->secondaryAddress, null]), // 💡 修正：building_name から building へテーブル仕様書通りに修正
                'detail' => $faker->realText(100),
                'category_id' => $categories->random()->id,
            ]);

            $randomTags = $tags->random(rand(1, 3))->pluck('id')->toArray();
            $contact->tags()->attach($randomTags);
        }
    }
}