<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//import controller BookController
use App\Http\Controllers\Api\BookController;

//books
Route::apiResource('/books', BookController::class);
