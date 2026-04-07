<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/posts', [HomeController::class,'beranda'])
->name('home');
Route::get('/posts/{posts:slug}', [HomeController::class,'show'])
->name('home.show');