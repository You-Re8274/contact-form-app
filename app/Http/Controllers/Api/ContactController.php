<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;
// 💡 作成したAPIリソースをインポートします
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * 1. 一覧取得 (GET /api/v1/contacts)
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keyword' => 'nullable|string|max:255',
            'gender' => 'nullable|integer|in:1,2,3',
            'category_id' => 'nullable|integer|exists:categories,id',
            'date' => 'nullable|date',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ], [
            'gender.in' => '性別ルの値が不正です',
            'category_id.exists' => '選択されたカテゴリーが存在しません',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Contact::with(['category', 'tags']);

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

        $perPage = $request->input('per_page', 20); // 💡 仕様書のデフォルト20件に合わせます

        $contacts = $query->latest()->paginate($perPage);

        // 💡 仕様書通り「ContactResource::collection() で返却（meta 付き）」を実装
        return ContactResource::collection($contacts);
    }

    /**
     * 2. 新規作成 (POST /api/contacts)
     */
    public function store(Request $request)
    {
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

        if ($request->has('tag_ids')) {
            $contact->tags()->sync($request->input('tag_ids'));
        }

        // 💡 Resourceで整形した配列に、テストが欲しがっている message をトップレベルに結合して返します
        $resourceData = (new ContactResource($contact->load(['category', 'tags'])))->resolve();
        $resourceData['message'] = 'Contact created successfully';

        return response()->json($resourceData, 201);
    }

    /**
     * 3. 詳細取得 (GET /api/contacts/{id})
     */
    public function show($id)
    {
        $contact = Contact::with(['category', 'tags'])->find($id);

        if (! $contact) {
            return response()->json(['error' => 'お問い合わせが見つかりませんでした。'], 404);
        }

        // 💡 Resourceで整形した配列をそのままトップレベルに展開して返します（dataラップを外す）
        return response()->json((new ContactResource($contact))->resolve(), 200);
    }

    /**
     * 4. データの更新 (PUT /api/contacts/{id})
     */
    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);

        if (! $contact) {
            return response()->json(['error' => 'お問い合わせが見つかりませんでした。'], 404);
        }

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

        if ($request->has('tag_ids')) {
            $contact->tags()->sync($request->input('tag_ids'));
        }

        $resourceData = (new ContactResource($contact->load(['category', 'tags'])))->resolve();
        $resourceData['message'] = 'Contact updated successfully';

        return response()->json([
            'message' => 'Contact updated successfully',
            'data' => (new ContactResource($contact->load(['category', 'tags'])))->resolve(),
        ], 200);
    }

    /**
     * 5. データの削除 (DELETE /api/contacts/{id})
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);

        if (! $contact) {
            return response()->json(['error' => 'お問い合わせが見つかりませんでした。'], 404);
        }

        $contact->tags()->detach();
        $contact->delete();

        // 💡 削除成功時は、既存テストコードをパスさせるため200メッセージのままにしておきます
        return response()->json(['message' => 'Contact deleted successfully'], 200);
    }
}
