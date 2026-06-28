<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'gender' => $this->faker->randomElement([1, 2, 3]),
            'email' => $this->faker->safeEmail,
            'tel' => '090'.$this->faker->numerify('########'),
            'address' => $this->faker->address,
            'building' => $this->faker->secondaryAddress,
            'detail' => $this->faker->realText(50),
            // 💡 修正：Category::factory() をやめ、最初にあるカテゴリのIDを入れるか、無ければ作成するようにします
            'category_id' => fn () => Category::first()?->id ?? Category::create(['content' => 'その他'])->id,
        ];
    }
}
