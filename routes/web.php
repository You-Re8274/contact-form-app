<?php

use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\TagController as AdminTagController; // コントローラーの読み込みを追加
use App\Http\Controllers\ContactController; // コントローラーのインポート
use Illuminate\Support\Facades\Route; // 👈 追記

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
    // 💡 追記：CSVエクスポート用のルート（404対策）

    // 管理画面用のコントローラーとcsvExportメソッドを紐付けます
    Route::get('/contacts/export', [AdminContactController::class, 'csvExport'])->name('admin.contacts.export');

    // 💡 追記：詳細表示と削除のルート
    Route::get('/admin/contacts/{id}', [AdminContactController::class, 'show'])->name('admin.show');
    Route::delete('/admin/contacts/{id}', [AdminContactController::class, 'destroy'])->name('admin.destroy');

    // 💡 追記：タグ管理用のルート
    Route::post('/admin/tags', [AdminTagController::class, 'store'])->name('admin.tags.store');
    Route::get('/admin/tags/{id}/edit', [AdminTagController::class, 'edit'])->name('admin.tags.edit');
    Route::put('/admin/tags/{id}', [AdminTagController::class, 'update'])->name('admin.tags.update'); // 👈 💡この1行をここに追記します！
    Route::delete('/admin/tags/{id}', [AdminTagController::class, 'destroy'])->name('admin.tags.destroy');
});

// トップページはContactControllerのindexメソッドに繋ぐ
Route::get('/', [ContactController::class, 'index'])->name('contact.index');

// 💡 追記：確認画面に進むときのルート（POST）
Route::post('/contacts/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');

// 💡 追記：確認画面から実際に送信（完了画面へ）するときのルート（POST）
Route::post('/contacts', [ContactController::class, 'store'])->name('contact.store');
// 一番下に追加
Route::get('/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');
