<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API reguler telah digantikan oleh Web API
// Lihat routes/web.php untuk endpoint Web API dengan prefix 'web-api'

// Redirect semua request API ke Web API
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'API reguler telah digantikan oleh Web API. Silakan gunakan endpoint dengan prefix /web-api/ sebagai gantinya.'
    ], 404);
});
