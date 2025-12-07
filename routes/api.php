<?php

use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/report/generate', [ReportController::class, 'generate']);
Route::get('test', function (Request $request) {
    return response()->json(['message' => 'API is working']);
});