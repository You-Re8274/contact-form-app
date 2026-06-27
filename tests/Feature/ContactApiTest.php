<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    use RefreshDatabase;

    private $category;

    private $tag;

    protected function setUp(): void
    {
        parent::setUp();
        // テスト用のマスタデータを事前に用意
        $this->category = Category::create(['content' => '製品に関するお問い合わせ']);
        $this->tag = Tag::create(['name' => '至急']);
    }

    /**
     * API: 1. 一覧取得 (GET /api/contacts)
     */
    public function test_api_index_returns_all_contacts()
    {
        Contact::factory()->count(3)->create([
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data'); // 💡 第2引数に 'data' を指定して、データの中身をカウントさせる
    }

    /**
     * API: 2. 新規作成 (POST /api/contacts) 成功ケース
     */
    public function test_api_store_creates_contact_with_tags()
    {
        $data = [
            'first_name' => 'API',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'api_user@example.com',
            'tel' => '09099998888',
            'address' => '大阪府大阪市',
            'category_id' => $this->category->id,
            'detail' => 'APIからの新規投稿テストです。',
            'tag_ids' => [$this->tag->id],
        ];

        // 認証なし（公開API）でPOST送信して201が返ることを検証
        $response = $this->postJson('/api/v1/contacts', $data);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Contact created successfully');

        $this->assertDatabaseHas('contacts', ['email' => 'api_user@example.com']);
        $this->assertDatabaseHas('contact_tag', ['tag_id' => $this->tag->id]);
    }

    /**
     * API: バリデーションエラー時の検証 (POST /api/v1/contacts)
     */
    public function test_api_store_validation_fails()
    {
        // 必須項目を空にした不正なデータ
        $invalidData = ['first_name' => ''];

        $response = $this->postJson('/api/v1/contacts', $invalidData);

        // APIなのでリダイレクトせず、422エラーとJSONエラーメッセージが返ることを検証
        $response->assertStatus(422)
            ->assertJsonStructure(['errors' => ['first_name']]);
    }

    /**
     * API: 3. 詳細取得 (GET /api/contacts/{id})
     */
    public function test_api_show_returns_single_contact()
    {
        $contact = Contact::factory()->create([
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(200)
            ->assertJsonPath('id', $contact->id);
    }

    /**
     * API: 4. データ更新 (PUT /api/contacts/{id})
     */
    public function test_api_update_modifies_contact()
    {
        $contact = Contact::factory()->create([
            'category_id' => $this->category->id,
            'first_name' => '変更前',
        ]);

        $updateData = [
            'first_name' => '変更後',
        ];

        $response = $this->putJson("/api/v1/contacts/{$contact->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('data.first_name', '変更後');

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'first_name' => '変更後',
        ]);
    }

    /**
     * API: 5. データ削除 (DELETE /api/contacts/{id})
     */
    public function test_api_destroy_deletes_contact()
    {
        $contact = Contact::factory()->create([
            'category_id' => $this->category->id,
        ]);

        $response = $this->deleteJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Contact deleted successfully');

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }
}
