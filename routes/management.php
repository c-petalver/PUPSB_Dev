<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Management\SchoolYearController;
use App\Http\Controllers\Management\SemesterController;
use App\Http\Controllers\Management\YearLevelController;
use App\Http\Controllers\Management\EducationLevelController;
use App\Http\Controllers\Management\ProgramController;
use App\Http\Controllers\Management\TemplateController;
use App\Http\Middleware\CheckAdminSession;

// Use the actual middleware class instead of alias
Route::middleware(['web', CheckAdminSession::class])
    ->prefix('management')
    ->name('management.')
    ->group(function () {
        // School Years
        Route::get('/school-years', [SchoolYearController::class, 'index'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':SchoolYear_Manage')
            ->name('school-years.index');
        Route::post('/school-years', [SchoolYearController::class, 'store'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':SchoolYear_Manage')
            ->name('school-years.store');
        Route::put('/school-years/{id}', [SchoolYearController::class, 'update'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':SchoolYear_Manage')
            ->name('school-years.update');
        Route::delete('/school-years/{id}', [SchoolYearController::class, 'destroy'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':SchoolYear_Manage')
            ->name('school-years.delete');
        // Data migration route for school years
        Route::post('/school-years/{id}/migrate', [SchoolYearController::class, 'migrateData'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':SchoolYear_Manage')
            ->name('school-years.migrate');

        // Semesters
        Route::get('/semesters', [SemesterController::class, 'index'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Semester_Manage')
            ->name('semesters.index');
        Route::post('/semesters', [SemesterController::class, 'store'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Semester_Manage')
            ->name('semesters.store');
        Route::put('/semesters/{id}', [SemesterController::class, 'update'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Semester_Manage')
            ->name('semesters.update');
        Route::delete('/semesters/{id}', [SemesterController::class, 'destroy'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Semester_Manage')
            ->name('semesters.delete');

        // Year Levels (no permission restriction requested)
        Route::get('/year-levels', [YearLevelController::class, 'index'])->name('year-levels.index');
        Route::post('/year-levels', [YearLevelController::class, 'store'])->name('year-levels.store');
        Route::put('/year-levels/{id}', [YearLevelController::class, 'update'])->name('year-levels.update');
        Route::delete('/year-levels/{id}', [YearLevelController::class, 'destroy'])->name('year-levels.delete');

        // Education Levels (no permission restriction requested)
        Route::get('/education-levels', [EducationLevelController::class, 'index'])->name('education-levels.index');
        Route::post('/education-levels', [EducationLevelController::class, 'store'])->name('education-levels.store');
        Route::put('/education-levels/{id}', [EducationLevelController::class, 'update'])->name('education-levels.update');
        Route::delete('/education-levels/{id}', [EducationLevelController::class, 'destroy'])->name('education-levels.delete');

        // Programs
        Route::get('/programs', [ProgramController::class, 'index'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.index');
        // AJAX search for programs
        Route::get('/programs/search', [ProgramController::class, 'search'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.search');
        Route::post('/programs', [ProgramController::class, 'store'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.store');
        Route::put('/programs/{id}', [ProgramController::class, 'update'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.update');
        Route::delete('/programs/{id}', [ProgramController::class, 'destroy'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.delete');
        Route::post('/programs/check-duplicate', [ProgramController::class, 'checkDuplicate'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.check-duplicate');
        Route::get('/programs/debug', [ProgramController::class, 'debug'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Program_Manage')
            ->name('programs.debug');

        // Templates
        Route::get('/templates', [TemplateController::class, 'index'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Template_Manage')
            ->name('templates.index');
        Route::post('/templates', [TemplateController::class, 'store'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Template_Manage')
            ->name('templates.store');
        Route::put('/templates/{id}', [TemplateController::class, 'update'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Template_Manage')
            ->name('templates.update');
        Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])
            ->middleware(\App\Http\Middleware\CheckPermission::class . ':Template_Manage')
            ->name('templates.delete');
    });
