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
     * 💡 追記：確認画面の表示
     */
    public function confirm(Request $request)
    {
        // 💡 フォームからの入力をすべて取得して「$validated」という変数に入れる
        $validated = $request->all();

        // 2. 💡 選択されたカテゴリIDから、カテゴリの情報をデータベースから1件取得する
        $category = null;
        if ($request->filled('category_id')) {
            $category = Category::find($request->input('category_id'));
        }

        // 3. 💡 compact に 'category' を追加してビューに送る
        return view('contact.confirm', compact('validated', 'category'));
    }

    /**
     * 💡 追記：送信処理（DB保存 ＆ 完了画面へ）
     */
    public function store(Request $request)
    {
        // データベースへ保存する処理などをここに書きます
        // Contact::create($request->all());

        return view('contact.thanks'); // 完了画面へ
    }
}