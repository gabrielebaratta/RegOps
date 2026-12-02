<?php

use App\Http\Controllers\DesignPhaseController;
use App\Http\Controllers\DevelopmentSoftwareController;
use App\Http\Controllers\HazardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammingLanguageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PullRequestController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\SoftwareSystemController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutRolesController;
use App\Http\Controllers\Auth\ChangeTemporaryPasswordController;
use App\Http\Controllers\Auth\TemporaryPasswordNotificationController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', [ProjectController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/dashboard/favorite-project', [ProjectController::class, 'favoriteProject'])->name('dashboard.favoriteProject');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/roles', [AboutRolesController::class, 'index'])->name('roles');
Route::get('/roles/settings', [AboutRolesController::class, 'settings'])->name('roles.settings');

Route::post('/temporary-password-notification', [TemporaryPasswordNotificationController::class, 'store'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('temporary-password.send');

Route::get('/password/change-temporary', [ChangeTemporaryPasswordController::class, 'showChangeForm'])->name('password.change-temporary');
Route::post('/password/change-temporary', [ChangeTemporaryPasswordController::class, 'change'])->name('password.update-temporary');

Route::post('/projects/{project}/toggle-favorite', [ProjectController::class, 'toggleFavorite'])->name('projects.toggleFavorite');

Route::prefix("projects")->middleware(['auth'])->group(function () {
    Route::get("/", [ProjectController::class, 'index'])->name("project.index");
    Route::post("/", [ProjectController::class, 'create'])->name("project.create");

    Route::prefix("/{id}")->group(function () {
        Route::post("/team", [TeamController::class, 'store'])->name("project.team.store");
        Route::get("/git", [ProjectController::class, 'gitShow'])->name("project.git");
        Route::get("/software_system", [SoftwareSystemController::class, 'index'])->name("project.software.system");
        Route::post("/software_system", [SoftwareSystemController::class, 'store'])->name("project.software.system.store");
        Route::post("/git/token", [ProjectController::class, 'generateToken'])->name("project.git.token");
        Route::prefix("/{version?}")->group(function () {
            Route::get("/", [ProjectController::class, 'show'])->name("project.show");
            Route::post("/design_phases/", [DesignPhaseController::class, 'store'])->name("project.design-phases.store");
            Route::post("/programming-languages/", [ProgrammingLanguageController::class, 'store'])->name("project.programming-languages.store");
            Route::post("/development_software/", [DevelopmentSoftwareController::class, 'store'])->name("project.development-software.store");

            Route::get("/tests/", [TestController::class, 'index'])->name("project.test.index");
            Route::get("/tests/{testId}", [TestController::class, 'show'])->name("project.test.show");
            Route::post("/tests/{testId}", [TestController::class, 'update'])->name("project.test.update");

            Route::get("/hazards/", [HazardController::class, 'index'])->name("project.hazard.index");

            Route::get("/pull_request/{pullRequestId}", [PullRequestController::class, 'approve'])->name("project.pullRequest.approve");
            Route::get("/pull_request/", [PullRequestController::class, 'index'])->name("project.pullRequest.index");

            Route::get("/requirement/", [RequirementController::class, 'index'])->name("project.requirement.index");
            Route::get("/requirement/{requirementId}", [RequirementController::class, 'show'])->name("project.requirement.show");
            Route::post("/requirement/{requirementId}", [RequirementController::class, 'update'])->name("project.requirement.update");

            Route::get("/audit/", [ProjectController::class, 'audit'])->name("project.audit");

            Route::prefix("/system/")->group(function () {
                //Route::get("/{systemId}", [SystemController::class, 'show'])->name("project.system.show");
                Route::post("/", [SystemController::class, 'store'])->name("project.system.store");
            });

            Route::prefix("/pdf")->group(function () {
                Route::get("/software_development_maintenance_plan", [ProjectController::class, 'printSDMP'])->name("project.SDMP.print");
                Route::get("/software_requirement_list", [ProjectController::class, 'printSRL'])->name("project.SRL.print");
                Route::get("/software_architecture_description", [ProjectController::class, 'printSAD'])->name("project.SAD.print");
            });

        });
    });
});


require __DIR__.'/auth.php';
