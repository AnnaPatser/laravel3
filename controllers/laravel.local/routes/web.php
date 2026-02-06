<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//2
Route::get('/user', [UserController::class, 'show']);

//3
Route::get('/user/all', [UserController::class, 'all']);

//4
Route::get('/user/{name}', [UserController::class, 'showByName']);

//5
Route::get('/city/{name}', [UserController::class, 'showCity']);