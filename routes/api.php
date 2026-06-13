<?php

use App\Http\Controllers\API\ProductController as APIProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::get('/products', [APIProductController::class, 'index']);