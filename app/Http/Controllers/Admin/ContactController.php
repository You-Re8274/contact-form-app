<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag; // 👈 Tagモデルのインポートを追加
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * 管理画面：お問い合わせ一覧（検索・ページネーション付き）
     */
    public function index(Request $request)
    {
        // 💡 追記：仕様書に基づいた検索フィルターのバリデーション
        $request->validate([
            'keyword' => 'nullable|string|max:255',
            'gender' => 'nullable|integer|in:0,1,2,3', // 💡 全選択(0)を含むin制約
            'category_id' => 'nullable|integer|exists:categories,id',
            'date' => 'nullable|date',
        ]);

        $categories = Category::all();
        $tags = Tag::all(); // 👈 💡 追記：ビューに渡すためにタグ全件を取得

        $query = Contact::with(['category', 'tags']);

        // 検索フィルタ処理
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        $contacts = $query->latest()->paginate(7);

        // 💡 compactに 'tags' を追加してビューに送る
        return view('admin.index', compact('contacts', 'categories', 'tags'));
    }

    /**
     * 💡 追記要件：お問い合わせ詳細表示
     */
    /**
     * 💡 修正：お問い合わせ詳細表示（詳細画面用ビューを返す）
     */
    public function show($id)
    {
        // カテゴリとタグの情報も一緒にデータベースから取得
        $contact = Contact::with(['category', 'tags'])->findOrFail($id);

        // 💡 変更：JSONではなく、管理画面用の詳細ビューファイルを返します
        return view('admin.show', compact('contact'));
    }

    /**
     * 💡 追記要件：お問い合わせ削除
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.index')->with('success', 'お問い合わせを削除しました。');
    }
}
