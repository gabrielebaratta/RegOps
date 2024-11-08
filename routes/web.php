<?php

use App\Http\Controllers\DesignPhaseController;
use App\Http\Controllers\DevelopmentSoftwareController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammingLanguageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\TeamController;
use App\Models\Project;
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
        Route::post("/team", [TeamController::class, 'store'])->name("project.team.store");
        Route::get("/git", [ProjectController::class, 'gitShow'])->name("project.git");
        Route::get("/git/token", [ProjectController::class, 'generateToken'])->name("project.git.token");
        Route::prefix("/{version?}")->group(function () {
            Route::get("/", [ProjectController::class, 'show'])->name("project.show");
            Route::post("/design_phases/", [DesignPhaseController::class, 'store'])->name("project.design-phases.store");
            Route::post("/programming-languages/", [ProgrammingLanguageController::class, 'store'])->name("project.programming-languages.store");
            Route::post("/development_software/", [DevelopmentSoftwareController::class, 'store'])->name("project.development-software.store");



            Route::prefix("/system/")->group(function () {
                //Route::get("/{systemId}", [SystemController::class, 'show'])->name("project.system.show");
                Route::post("/", [SystemController::class, 'store'])->name("project.system.store");
            });

            //TODO genera pdf prova; Reimpostare i link
            Route::prefix("/pdf")->group(function () {
                Route::get("/a", [ProjectController::class, 'print'])->name("project.print");
                Route::get("/", function ($id){
                    return view("pdf-template.Software-Development-Maintenance-Plan", ['project' => Project::findOrFail($id)]);
                });
            });

        });
    });
});

require __DIR__.'/auth.php';
