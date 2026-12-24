<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/api/tasks');
Route::redirect('/tasks', '/api/tasks');
