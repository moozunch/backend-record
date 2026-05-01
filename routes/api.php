<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KeystrokeSyncController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// URL yang terbentuk nanti adalah: http://127.0.0.1:8000/api/keystroke-sync
Route::post('/keystroke-sync', [KeystrokeSyncController::class, 'store']);
