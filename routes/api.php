<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::as('api.')
    ->group(function () {
        Route::apiResource('blogs', BlogController::class);
        Route::apiResource('tickets', TicketController::class);
    });
