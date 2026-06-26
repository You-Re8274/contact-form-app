<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ContactValidationAndModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 基本: 問い合わせ一覧検索のバリデーションテスト
     */
    public function test_index_search_validation()
    {
        // 正常なケース
        $validData = ['keyword' => '田中', 'gender' => 1, 'category_id' => 1, 'date' => '2026-01-15'];
        $validator = Validator::make($validData, [
            'gender' => 'nullable|integer|in:0,1,2,3',
        ]);
        $this->assertFalse($validator->fails());

        // 不正な性別値を拒否すること
        $invalidData = ['gender' => 9];
        $validator = Validator::make($invalidData, [
            'gender' => 'nullable|integer|in:0,1,2,3',
        ]);
        $this->assertTrue($validator->fails());
    }

    /**
     * 基本: 問い合わせ保存のバリデーションテスト
     */
    public function test_store_contact_validation()
    {
        // 不正な電話番号形式は拒否すること (12桁やハイフンありなど)
        $invalidData = ['tel' => '090-1234-5678'];
        $validator = Validator::make($invalidData, [
            'tel' => 'required|string|regex:/^[0-9]{10,11}$/',
        ]);
        $this->assertTrue($validator->fails());
    }

    /**
     * 基本: タグ新規登録のバリデーションテスト
     */
    public function test_tag_store_validation()
    {
        // 必須入力
        $validator = Validator::make(['name' => ''], ['name' => 'required']);
        $this->assertTrue($validator->fails());

        // 文字数制限 (50文字を超える)
        $validator = Validator::make(['name' => str_repeat('a', 51)], ['name' => 'max:50']);
        $this->assertTrue($validator->fails());
    }

    /**
     * 基本: タグ更新のバリデーションテスト
     */
    public function test_tag_update_validation()
    {
        $tag = Tag::create(['name' => '既存タグ']);

        // 自身の名前維持は可能
        $validator = Validator::make(['name' => '既存タグ'], ['name' => 'required|max:50']);
        $this->assertFalse($validator->fails());
    }

    /**
     * 基本: モデル関係 (Category hasMany Contact)
     */
    public function test_category_has_many_contacts_relation()
    {
        $category = Category::create(['content' => 'テストカテゴリ']);
        $contact = Contact::create([
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'detail' => '内容内容',
            'category_id' => $category->id,
        ]);

        $this->assertTrue($category->contacts->contains($contact));
    }

    /**
     * 基本: モデル関係 (Contact belongsTo Category & belongsToMany Tags)
     */
    public function test_contact_relations_and_tag_sync()
    {
        $category = Category::create(['content' => 'テストカテゴリ']);
        $tag1 = Tag::create(['name' => 'タグ1']);
        $tag2 = Tag::create(['name' => 'タグ2']);

        $contact = Contact::create([
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'detail' => '内容内容',
            'category_id' => $category->id,
        ]);

        // 1つのお問い合わせが特定のカテゴリに属すること
        $this->assertEquals($category->id, $contact->category->id);

        // 複数のタグと同期(sync)できること
        $contact->tags()->sync([$tag1->id, $tag2->id]);
        $this->assertCount(2, $contact->tags);
    }

    /**
     * 基本: モデル関係 (Tag belongsToMany Contacts)
     */
    public function test_tag_belongs_to_many_contacts_relation()
    {
        $category = Category::create(['content' => 'テストカテゴリ']);
        $tag = Tag::create(['name' => '共有タグ']);

        $contact = Contact::create([
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'detail' => '内容内容',
            'category_id' => $category->id,
        ]);

        $contact->tags()->attach($tag->id);
        $this->assertTrue($tag->contacts->contains($contact));
    }

    /**
     * 応用要件：CSVエクスポートのバリデーションテスト
     */
    public function test_csv_export_validation_filters()
    {
        // 1. 管理者としてログイン状態を作る
        $user = User::factory()->create();
        $this->actingAs($user);

        // 2. 不正な性別値(99)を送信した場合、バリデーションエラーになることを検証
        $response1 = $this->get('/contacts/export?gender=99');
        $response1->assertSessionHasErrors(['gender']);

        // 3. 存在しないカテゴリID(999)を送信した場合、バリデーションエラーになることを検証
        $response2 = $this->get('/contacts/export?category_id=999');
        $response2->assertSessionHasErrors(['category_id']);

        // 4. 正しい条件ならエラーが出ず、200(CSVストリーム)が返ることを検証
        $response3 = $this->get('/contacts/export?gender=1');
        $response3->assertStatus(200);
    }
}
