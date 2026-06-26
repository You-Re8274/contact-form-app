<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * 1. 一覧取得 (GET /api/contacts)
     */
    public function index()
    {
        // 💡 N+1問題を徹底排除するため、with() でリレーションを Eager Loading します
        $contacts = Contact::with(['category', 'tags'])->get();

        return response()->json($contacts, 200);
    }

    /**
     * 2. 新規作成 (POST /api/contacts)
     */
    public function store(Request $request)
    {
        // 💡 API用のバリデーションチェック
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:1,2,3',
            'email' => 'required|email|max:255',
            'tel' => 'required|string|regex:/^[0-9]{10,11}$/',
            'address' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'detail' => 'required|string|max:120',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:tags,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // データの保存
        $contact = Contact::create($request->only([
            'first_name',
            'last_name',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'category_id',
            'detail',
        ]));

        // 💡 中間テーブル（タグ）の連動保存
        if ($request->has('tag_ids')) {
            $contact->tags()->sync($request->input('tag_ids'));
        }

        return response()->json([
            'message' => 'Contact created successfully',
            'data' => $contact->load(['category', 'tags']),
        ], 201); // 💡 211 から 201 に修正
    }

    /**
     * 3. 詳細取得 (GET /api/contacts/{id})
     */
    public function show($id)
    {
        $contact = Contact::with(['category', 'tags'])->find($id);

        if (! $contact) {
            return response()->json(['message' => 'Contact not found'], 404);
        }

        return response()->json($contact, 200);
    }

    /**
     * 4. データの更新 (PUT /api/contacts/{id})
     */
    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);

        if (! $contact) {
            return response()->json(['message' => 'Contact not found'], 404);
        }

        // 更新時のバリデーション
        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'gender' => 'sometimes|required|in:1,2,3',
            'email' => 'sometimes|required|email|max:255',
            'tel' => 'sometimes|required|regex:/^[0-9]{10,11}$/',
            'address' => 'sometimes|required|string|max:255',
            'category_id' => 'sometimes|required|exists:categories,id',
            'detail' => 'sometimes|required|string|max:120',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:tags,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // データの更新
        $contact->update($request->only([
            'first_name',
            'last_name',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'category_id',
            'detail',
        ]));

        // 💡 タグ中間テーブルの更新（sync）
        if ($request->has('tag_ids')) {
            $contact->tags()->sync($request->input('tag_ids'));
        }

        return response()->json([
            'message' => 'Contact updated successfully',
            'data' => $contact->load(['category', 'tags']),
        ], 200);
    }

    /**
     * 5. データの削除 (DELETE /api/contacts/{id})
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);

        if (! $contact) {
            return response()->json(['message' => 'Contact not found'], 404);
        }

        // 関連する中間テーブルの紐付けを解除してから削除
        $contact->tags()->detach();
        $contact->delete();

        return response()->json(['message' => 'Contact deleted successfully'], 200);
    }
}
