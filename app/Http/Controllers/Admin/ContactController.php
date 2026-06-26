<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag; // 👈 Tagモデルのインポートを追加
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    /**
     * 応用要件：CSVエクスポート機能（フィルタ条件付き・無指定時は新着順）
     */
    public function csvExport(Request $request)
    {
        // 1. テスト要件にある「CSVエクスポートバリデーション」を実施
        $request->validate([
            'keyword' => 'nullable|string|max:255',
            'gender' => 'nullable|integer|in:0,1,2,3',
            'category_id' => 'nullable|integer|exists:categories,id',
            'date' => 'nullable|date',
        ]);

        // 2. indexと同じクエリビルダを作成（Eager Loadingでカテゴリも取得）
        $query = Contact::with('category');

        // 3. フィルタ条件の適用（indexメソッドのロジックと完全同期）
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('gender') && $request->input('gender') != 0) {
            $query->where('gender', $request->input('gender'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        // 💡 「無指定時は新着順」の要件を満たすため、最新順ソートを指定
        $query->latest();

        // 4. ストリームレスポンスでCSV出力
        $response = new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // Excel文字化け防止BOM
            fwrite($handle, "\xEF\xBB\xBF");

            // ヘッダー行
            fputcsv($handle, [
                'ID',
                'お名前',
                '性別',
                'メールアドレス',
                '電話番号',
                '住所',
                '建物名',
                'お問い合わせ種類',
                '詳細',
                '登録日時',
            ]);

            // フィルタリングされた結果を100件ずつ処理
            $query->chunk(100, function ($contacts) use ($handle) {
                foreach ($contacts as $contact) {
                    $genderText = match ((int) $contact->gender) {
                        1 => '男性',
                        2 => '女性',
                        3 => 'その他',
                        default => '不明',
                    };

                    fputcsv($handle, [
                        $contact->id,
                        $contact->first_name.' '.$contact->last_name,
                        $genderText,
                        $contact->email,
                        $contact->tel,
                        $contact->address,
                        $contact->building,
                        $contact->category?->content ?? 'なし',
                        $contact->detail,
                        $contact->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        });

        // レスポンスヘッダー設定
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="contacts_'.date('YmdHis').'.csv"');

        return $response;
    }
}
