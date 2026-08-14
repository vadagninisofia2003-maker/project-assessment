<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;


// Home page
Route::get('/', function () {
    return view('welcome');
});


// Public project pages
Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects.index');


// Authentication
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'Login']);

Route::post('/logout', [AuthController::class, 'logout']);


// Authenticated project actions
Route::get('/projects/create', [ProjectController::class, 'create'])
    ->middleware('auth');

Route::post('/projects', [ProjectController::class, 'store'])
    ->middleware('auth');


// Project details
// This must come AFTER /projects/create,
// otherwise "create" would be treated as a project ID.
Route::get('/projects/{pid}', [ProjectController::class, 'show']);


// Edit and update projects
Route::get('/projects/{pid}/edit', [ProjectController::class, 'edit'])
    ->middleware('auth');

Route::put('/projects/{pid}', [ProjectController::class, 'update'])
    ->middleware('auth');