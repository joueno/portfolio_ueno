<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| HOME (simple portfolio homepage)
|--------------------------------------------------------------------------
*/
Route::get('/', [ProjectController::class, 'featured']);

/*
|--------------------------------------------------------------------------
| PROJECTS (basic CRUD pages)
|--------------------------------------------------------------------------
*/
Route::get('/projects', function () {
    return view('projects.index', [
        'projects' => \App\Models\Project::latest()->get()
    ]);
});

Route::get('/projects/create', function () {
    return view('projects.create');
});

Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{project}/edit', function ($project) {
    return view('projects.edit', [
        'project' => \App\Models\Project::findOrFail($project)
    ]);
});

Route::put('/projects/{project}', [ProjectController::class, 'update']);
Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| DASHBOARD (RESTORED DEFAULT BREEZE)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (BREEZE DEFAULT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';