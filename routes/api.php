<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::apiResource('todos', TodoController::class);
Route::patch('todos/{id}/complete', [TodoController::class, 'complete']);