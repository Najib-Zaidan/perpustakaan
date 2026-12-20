<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuApiController;

Route::get('/buku', [BukuApiController::class, 'index']);

Route::post('/buku', [BukuApiController::class, 'store']);

Route::put('/buku/update/{id}', [BukuApiController::class, 'update']);

Route::delete('/buku/destroy/{id}', [BukuApiController::class, 'destroy']);
