<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * 管理画面：お問い合わせ一覧（検索・ページネーション付き）
     */
    public function index(Request $request)
    {
        // 1. 検索用にカテゴリ一覧を取得
        $categories = Category::all();

        // 2. お問い合わせのクエリを作成（リレーションも一緒にロード）
        $query = Contact::with(['category', 'tags']);

        // 3. 検索フィルタの処理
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

        // 4. 要件：最新順に「7件ごと」にページネーションする
        $contacts = $query->latest()->paginate(7);

        // 5. 管理画面のビューにデータを渡して表示
        return view('admin.index', compact('contacts', 'categories'));
    }
}