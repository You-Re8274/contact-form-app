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
            'name' => 'required|string|max:255|unique:tags,name',
        ], [
            'name.required' => 'タグ名を入力してください。',
            'name.unique' => 'そのタグ名は既に登録されています。',
        ]);

        Tag::create(['name' => $request->name]);

        return redirect()->route('admin.index')->with('success', 'タグを追加しました。');
    }

    /**
     * タグの編集画面（※簡易的にデータを返す、または編集用ビューがあればそちらへ）
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        // 🌟 編集用ビューが用意されていない場合は、一旦JSONでデータ確認できるようにします
        return response()->json($tag);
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