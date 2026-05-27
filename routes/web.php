<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


use App\Http\Controllers\UserController;
use App\Models\Career;

Route::get('/', function () {
    $careers = Career::all();
    return view('register', compact('careers'));
    });

Route::get('/register', [App\Http\Controllers\UserController::class, 'create'])->name('register');
Route::post('/register', [App\Http\Controllers\UserController::class, 'store']);
