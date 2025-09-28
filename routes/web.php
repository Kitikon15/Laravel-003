<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\Admin\AdminController;

// Public routes
Route::get('/', [PublicController::class, 'index']);
Route::get('/test', [PublicController::class, 'index']);
Route::get('/academic', [PublicController::class, 'academic'])->name('academic');
Route::get('/curriculum', [PublicController::class, 'curriculum'])->name('curriculum');
Route::get('/showcase', [PublicController::class, 'showcase'])->name('showcase');

// Authentication (simple session based)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Program management (single program) - requires authentication
Route::middleware('auth')->group(function () {
	// show edit form for the single program
	Route::get('program', [ProgramController::class, 'edit'])->name('program.edit');
	// update the single program
	Route::post('program', [ProgramController::class, 'update'])->name('program.update');
	
	// Admin routes
	Route::prefix('admin')->name('admin.')->group(function () {
		Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
		
		// News routes
		Route::get('/news', [AdminController::class, 'newsIndex'])->name('news.index');
		Route::get('/news/create', [AdminController::class, 'newsCreate'])->name('news.create');
		Route::post('/news', [AdminController::class, 'newsStore'])->name('news.store');
		Route::get('/news/{news}/edit', [AdminController::class, 'newsEdit'])->name('news.edit');
		Route::put('/news/{news}', [AdminController::class, 'newsUpdate'])->name('news.update');
		Route::delete('/news/{news}', [AdminController::class, 'newsDestroy'])->name('news.destroy');
		
		// Videos routes
		Route::get('/videos', [AdminController::class, 'videosIndex'])->name('videos.index');
		Route::get('/videos/create', [AdminController::class, 'videosCreate'])->name('videos.create');
		Route::post('/videos', [AdminController::class, 'videosStore'])->name('videos.store');
		Route::get('/videos/{video}/edit', [AdminController::class, 'videosEdit'])->name('videos.edit');
		Route::put('/videos/{video}', [AdminController::class, 'videosUpdate'])->name('videos.update');
		Route::delete('/videos/{video}', [AdminController::class, 'videosDestroy'])->name('videos.destroy');
		
		// Achievements routes
		Route::get('/achievements', [AdminController::class, 'achievementsIndex'])->name('achievements.index');
		Route::get('/achievements/create', [AdminController::class, 'achievementsCreate'])->name('achievements.create');
		Route::post('/achievements', [AdminController::class, 'achievementsStore'])->name('achievements.store');
		Route::get('/achievements/{achievement}/edit', [AdminController::class, 'achievementsEdit'])->name('achievements.edit');
		Route::put('/achievements/{achievement}', [AdminController::class, 'achievementsUpdate'])->name('achievements.update');
		Route::delete('/achievements/{achievement}', [AdminController::class, 'achievementsDestroy'])->name('achievements.destroy');
		
		// Faculty routes
		Route::get('/faculty', [AdminController::class, 'facultyIndex'])->name('faculty.index');
		Route::get('/faculty/create', [AdminController::class, 'facultyCreate'])->name('faculty.create');
		Route::post('/faculty', [AdminController::class, 'facultyStore'])->name('faculty.store');
		Route::get('/faculty/{faculty}/edit', [AdminController::class, 'facultyEdit'])->name('faculty.edit');
		Route::put('/faculty/{faculty}', [AdminController::class, 'facultyUpdate'])->name('faculty.update');
		Route::delete('/faculty/{faculty}', [AdminController::class, 'facultyDestroy'])->name('faculty.destroy');
	});
});