<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // 👈 カテゴリモデルを読み込む
use App\Models\Tag;      // 👈 タグモデルを読み込む

class ContactController extends Controller
{
    public function index()
    {
        // 1. データベースから全件データを取得する
        $categories = Category::all();
        $tags = Tag::all();

        // 2. viewの第2引数（compact）を使って、画面に変数を渡す
        return view('contact.index', compact('categories', 'tags'));

    }
}