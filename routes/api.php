<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



// Route::middleware(['auth', 'admin_or_agent'])->group(function () {
//     Route::get('/messages', [ChatController::class, 'index']);
//     Route::post('/messages', [ChatController::class, 'store']);
// });

