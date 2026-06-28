<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFlowAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    private $category;

    private $tag;

    protected function setUp(): void
    {
        parent::setUp();
        // テスト用の共通初期データ作成
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
        $this->category = Category::create(['content' => '商品のお届けについて']);
        $this->tag = Tag::create(['name' => '質問']);
    }

    /**
     * 基本: お問い合わせフォーム入力ページ・サンクスページ表示
     */
    public function test_public_pages_display()
    {
        // 入力ページ（/）が正常に表示され、カテゴリ・タグがビュー変数として渡され表示されること
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewHas('categories');
        $response->assertViewHas('tags');
        $response->assertSee('商品のお届けについて');
        $response->assertSee('質問');

        // サンクスページ（/thanks）が正常に表示されること
        $response = $this->get('/thanks');
        $response->assertStatus(200);
    }

    /**
     * 基本: 管理画面アクセス制御 (認証チェック)
     */
    public function test_admin_access_control()
    {
        // 未認証ユーザーは /login にリダイレクトされること
        $response = $this->get('/admin');
        $response->assertStatus(302);
        $response->assertRedirect('/login');

        // 認証されたユーザーのみが管理ダッシュボードを表示できること
        $response = $this->actingAs($this->user)->get('/admin');
        $response->assertStatus(200);
    }

    /**
     * 基本: お問い合わせフォーム確認ページ表示
     */
    public function test_contact_confirm_page_flow()
    {
        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'user@example.com',
            'tel' => '09012345678',
            'address' => '東京都渋谷区',
            'category_id' => $this->category->id,
            'detail' => '確認用のお問い合わせ内容です。',
            'tag_ids' => [$this->tag->id],
        ];

        // バリデーション通過時にお問い合わせフォーム確認ページが表示され、入力内容が画面に表示されること
        $response = $this->post('/contacts/confirm', $data);
        $response->assertStatus(200);
        $response->assertSee('山田');
        $response->assertSee('user@example.com');
        $response->assertSee('商品のお届けについて');

        // バリデーションエラー時はリダイレクトされエラーが返ること
        $invalidData = array_merge($data, ['first_name' => '']);
        $response = $this->post('/contacts/confirm', $invalidData);
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['first_name']);
    }

    /**
     * 基本: お問い合わせ送信
     */
    public function test_contact_store_and_tag_record()
    {
        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'user@example.com',
            'tel' => '09012345678',
            'address' => '東京都渋谷区',
            'category_id' => $this->category->id,
            'detail' => '保存テスト内容',
            'tag_ids' => [$this->tag->id],
        ];

        // バリデーション通過時にcontactsテーブルにレコードが保存され、タグがcontact_tagテーブルに記録され、/thanksへリダイレクト
        $response = $this->post('/contacts', $data);
        $response->assertStatus(302);
        $response->assertRedirect('/thanks');

        $this->assertDatabaseHas('contacts', ['email' => 'user@example.com']);
        $this->assertDatabaseHas('contact_tag', ['tag_id' => $this->tag->id]);
    }

    /**
     * 基本: 管理画面 検索・ページネーション
     */
    public function test_admin_search_and_pagination()
    {
        // 検索フィルタが機能し、結果が7件ごとにページネーションされること
        Contact::factory()->count(10)->create([
            'category_id' => $this->category->id,
            'gender' => 1,
        ]);

        $response = $this->actingAs($this->user)->get('/admin?gender=1');
        $response->assertStatus(200);

        // 7件ずつのページネーションを確認するため、ビュー変数を確認
        $contacts = $response->original->getData()['contacts'];
        $this->assertEquals(7, $contacts->perPage());
    }

    /**
     * 基本: 管理機能 お問い合わせ詳細
     */
    public function test_admin_contact_detail_show()
    {
        $contact = Contact::create([
            'first_name' => '詳細',
            'last_name' => 'テスト',
            'gender' => 2,
            'email' => 'detail@example.com',
            'tel' => '0312345678',
            'address' => '東京都',
            'detail' => '詳細画面の検証',
            'category_id' => $this->category->id,
        ]);

        // 指定したお問い合わせがカテゴリ情報付きで詳細ページに表示されること
        $response = $this->actingAs($this->user)->get("/admin/contacts/{$contact->id}");
        $response->assertStatus(200);
        $response->assertSee('詳細');
        $response->assertSee('商品のお届けについて');
    }

    /**
     * 基本: 管理機能 お問い合わせ削除
     */
    public function test_admin_contact_delete()
    {
        $contact = Contact::create([
            'first_name' => '削除',
            'last_name' => '対象',
            'gender' => 3,
            'email' => 'delete@example.com',
            'tel' => '0312345678',
            'address' => '東京都',
            'detail' => '削除される内容',
            'category_id' => $this->category->id,
        ]);

        // レコードが正常に削除され、/admin にリダイレクトされること
        $response = $this->actingAs($this->user)->delete("/admin/contacts/{$contact->id}");
        $response->assertStatus(302);
        $response->assertRedirect('/admin');

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    /**
     * 基本: タグ管理 タグCRUD・認証制御
     */
    public function test_tag_crud_and_auth_control()
    {
        // --- 1. 未認証ユーザーの拒否テスト ---
        $response = $this->post('/admin/tags', ['name' => '不審なタグ']);
        $response->assertRedirect('/login');

        // --- 2. 認証済みユーザーによるCRUD操作テスト ---
        // C: 作成
        $response = $this->actingAs($this->user)->post('/admin/tags', ['name' => '新規要望タグ']);
        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('tags', ['name' => '新規要望タグ']);

        $targetTag = Tag::where('name', '新規要望タグ')->first();

        // R: 編集画面表示
        $response = $this->actingAs($this->user)->get("/admin/tags/{$targetTag->id}/edit");
        $response->assertStatus(200);

        // U: 更新
        $response = $this->actingAs($this->user)->put("/admin/tags/{$targetTag->id}", ['name' => '更新済み要望タグ']);
        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('tags', ['name' => '更新済み要望タグ']);

        // D: 削除
        $response = $this->actingAs($this->user)->delete("/admin/tags/{$targetTag->id}");
        $response->assertRedirect('/admin');
        $this->assertDatabaseMissing('tags', ['id' => $targetTag->id]);
    }
}
