<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;    

Route::get('/test', action: function (Request $request) {
    return response()->json(data: ['message' => 'api is not workig!']);
});

Route::apiResource('/categories', CategoryController::class);