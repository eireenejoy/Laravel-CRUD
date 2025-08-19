<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;

// Show task list (default home page)
Route::get('/', [TaskController::class, 'index']);

// User authentication routes
Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);

// Task routes (protected with auth middleware to prevent other users from accessing)
Route::post('/tasks', [TaskController::class, 'addTask'])->middleware('auth'); // Create a new task
Route::get('/edit/{task}', [TaskController::class, 'editTask'])->middleware('auth'); // Show edit form
Route::put('/edit/{task}', [TaskController::class, 'updateTask'])->middleware('auth'); // Update task
Route::delete('/tasks/{task}', [TaskController::class, 'deleteTask'])->middleware('auth'); // Delete task

