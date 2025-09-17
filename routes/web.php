<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = User::all();
    return $user;
});

Route::get('users/export', [UserController::class, 'export']);
