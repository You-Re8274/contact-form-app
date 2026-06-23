<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController; // コントローラーの読み込みを追加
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

//トップページはContactControllerのindexメソッドに繋ぐ
Route::get('/', [ContactController::class, 'index'])->name('contact.index');
