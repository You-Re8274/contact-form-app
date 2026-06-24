<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Contact; // 👈 忘れずにインポート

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
        // 1. 💡 ここで入力チェック（バリデーション）を行います
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:1,2,3', // 👈 性別を選択必須（1=男性, 2=女性, 3=その他）に！
            'email' => 'required|email|max:255',
            'tel' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'detail' => 'required|string',
        ], [
            // 💡 未入力のときに表示する日本語メッセージ
            'gender.required' => '性別を選択してください。',
            'first_name.required' => '姓を入力してください。',
            'last_name.required' => '名を入力してください。',
            'email.required' => 'メールアドレスを入力してください。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'tel.required' => '電話番号を入力してください。',
            'address.required' => '住所を入力してください。',
            'category_id.required' => 'お問い合わせの種類を選択してください。',
            'detail.required' => 'お問い合わせ内容を入力してください。',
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

        // 3. 完了画面（サンクスページ）を表示
        return view('contact.thanks');
    }
}