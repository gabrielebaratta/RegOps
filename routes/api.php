<?php

use App\Http\Controllers\GitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix("/git")->group(function () {
    //V1
    Route::prefix("/v1")->group(function () {
        //Project
        Route::prefix("/{id}")->middleware(['auth:sanctum'])->group(function () {
            //GIT CONNECTION ENDPOINT
            Route::post("/tag", [GitController::class, 'tag'])->name("api.git.v1.tag");
            Route::get("/prova", [GitController::class, 'prova'])->name("api.git.v1.prova");
        });
    });
});
