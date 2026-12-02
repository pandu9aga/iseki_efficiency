<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/members', function () {
    return \App\Models\Member::all();
});

Route::post('/marshalling-scan', [\App\Http\Controllers\Api\ScanApiController::class, 'storeMarshallingScan']);
