<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController; // コントローラーの読み込みを追加
use App\Http\Controllers\Admin\ContactController as AdminContactController; //コントローラーのインポート
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// ログインしている人（auth）だけがアクセスできるグループを作る
Route::middleware(['auth'])->group(function () {

    // 管理画面トップ（お問い合わせ検索・一覧）
    Route::get('/admin', [AdminContactController::class, 'index'])->name('admin.index');

});

//トップページはContactControllerのindexメソッドに繋ぐ
Route::get('/', [ContactController::class, 'index'])->name('contact.index');
