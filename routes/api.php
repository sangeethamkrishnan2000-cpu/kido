<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

///te::post('user/create', [User::controller, 'createUser']);
// Route::get('/users', [UserController::class, 'index']);
// Route::delete('/users/{user}', [UserController::class, 'destroy']);
// Route::put('/users/{user}', [UserController::class, 'update']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/branches', [ListController::class, 'listBranches']);
Route::get('/branches/{branch_id}/desks', [ListController::class, 'listDesks']);