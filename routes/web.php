<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::prefix("projects")->middleware(['auth'])->group(function () {
    Route::get("/", [ProjectController::class, 'index'])->name("project.index");
    Route::post("/", [ProjectController::class, 'create'])->name("project.create");

    Route::prefix("/{id}")->group(function () {
        Route::get("/", [ProjectController::class, 'show'])->name("project.show");

        Route::prefix("/system/")->group(function () {
            Route::get("/{systemId}", [SystemController::class, 'show'])->name("project.system.show"); //TODO systemCOntroller show
            Route::post("/", [SystemController::class, 'store'])->name("project.system.store");
        });
    });
});

require __DIR__.'/auth.php';
