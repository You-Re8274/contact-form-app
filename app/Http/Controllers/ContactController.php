<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Http\Request; // 👈 忘れずにインポート

class ContactController extends Controller
{
    /**
     * 入力画面
     */
    public function index()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('contact.index', compact('categories', 'tags'));
    }

    /**
     * 💡 修正：確認画面の表示（バリデーション付き）
     */
    public function confirm(Request $request)
    {
        // 💡 仕様書と100%一致するようにバリデーションルールを修正・追加
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:1,2,3',
            'email' => 'required|email|max:255',
            'tel' => 'required|string|regex:/^[0-9]{10,11}$/', // 💡 修正：正規表現を追加
            'address' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'detail' => 'required|string|max:120', // 💡 修正：max:120 を追加
            'tag_ids' => 'nullable|array', // 💡 追記：タグ配列のチェック
            'tag_ids.*' => 'integer|exists:tags,id', // 💡 追記：タグID単体のチェック
        ], [
            // 💡 仕様書の「エラーメッセージ: a〜j」の文言へ1言1句、完全一致させます
            'first_name.required' => '姓を入力してください',
            'last_name.required' => '名を入力してください',
            'gender.required' => '性別を選択してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスはメール形式で入力してください', // 💡 修正
            'tel.required' => '電話番号を入力してください',
            'address.required' => '住所を入力してください',
            'category_id.required' => 'お問い合わせの種類を選択してください',
            'detail.required' => 'お問い合わせ内容を入力してください',
            'detail.max' => 'お問い合わせ内容は120文字以内で入力してください', // 💡 修正
        ]);

        // 2. 選択されたカテゴリIDから、カテゴリの情報をデータベースから1件取得
        $category = null;
        if (isset($validated['category_id'])) {
            $category = Category::find($validated['category_id']);
        }

        // 💡 もしフォームからタグも送られてきている場合は、確認画面で表示できるように引き継ぐ
        $tags = collect();
        if ($request->filled('tag_ids')) {
            $tags = Tag::whereIn('id', $request->input('tag_ids'))->get();
        }

        // 3. チェック済みのデータを確認画面（ビュー）に送る
        return view('contact.confirm', compact('validated', 'category', 'tags'));
    }

    /**
     * 送信処理（DB保存 ＆ 完了画面へ）
     */
    public function store(Request $request)
    {
        // 1. お問い合わせデータをデータベースに安全に保存
        $contact = Contact::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'gender' => $request->input('gender'),
            'email' => $request->input('email'),
            'tel' => $request->input('tel'),
            'address' => $request->input('address'),
            'building' => $request->input('building'),
            'detail' => $request->input('detail'),
            'category_id' => $request->input('category_id'),
        ]);

        // 2. タグが選択されている場合は、中間テーブルに紐付けを保存する
        if ($request->has('tag_ids')) {
            $contact->tags()->sync($request->input('tag_ids'));
        }

        // 💡 修正：ビューを直接返すのではなく、サンクスページのURLへリダイレクト（302）させます！
        return redirect('/thanks');
    }

    /**
     * 💡 追記：サンクスページ（完了画面）の表示
     */
    public function thanks()
    {
        // URLが「/thanks」の状態でこのビューが綺麗に表示されます
        return view('contact.thanks');
    }
}
