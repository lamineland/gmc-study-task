<?php

use App\Http\Controllers\ProgressController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/progress', [ProgressController::class, 'show']);
Route::patch('/tasks/{task}/done', [TaskController::class, 'markDone']);
Route::apiResource('tasks', TaskController::class);
