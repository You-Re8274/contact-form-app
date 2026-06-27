<?php

use App\Http\Controllers\Api\ContactController as ApiContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 💡 プレフィックスに 'v1' を指定してグループ化します
Route::prefix('v1')->group(function () {
    // これにより URL が /api/v1/contacts になります
    Route::apiResource('contacts', ApiContactController::class);
});
