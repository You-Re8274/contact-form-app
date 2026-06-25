<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * タグの追加
     */
    public function store(Request $request)
    {
        $request->validate([
            // 💡 修正：max:255 から max:50 に変更して仕様書（varchar(50)）と合わせます
            'name' => 'required|string|max:50|unique:tags,name',
        ], [
            'name.required' => 'タグ名を入力してください。',
            'name.unique' => 'そのタグ名は既に登録されています。',
        ]);

        Tag::create(['name' => $request->name]);

        return redirect()->route('admin.index')->with('success', 'タグを追加しました。');
    }

    /**
     * 💡 修正：タグの編集画面を表示
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);

        // 💡 変更：JSONではなく、タグ編集用のビューファイルを返します
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * 💡 追記：タグの更新処理
     */
    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            // 💡 修正：ここも max:255 から max:50 に変更します
            'name' => 'required|string|max:50|unique:tags,name,' . $tag->id,
        ], [
            'name.required' => 'タグ名を入力してください。',
            'name.unique' => 'そのタグ名は既に登録されています。',
        ]);

        $tag->update(['name' => $request->name]);

        return redirect()->route('admin.index')->with('success', 'タグを更新しました。');
    }

    /**
     * タグの削除
     */
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->route('admin.index')->with('success', 'タグを削除しました。');
    }
}