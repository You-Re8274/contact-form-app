<?php

use App\Http\Controllers\Api\ContactController as ApiContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 💡 認証不要（Sanctumなし）の公開APIとして、CRUDの全5ルートを一括定義します
Route::apiResource('contacts', ApiContactController::class);
