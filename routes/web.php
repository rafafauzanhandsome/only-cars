<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\welcomecontroller;
use App\Http\Controllers\Aboutcontroller;
use App\Http\Controllers\Contactcontroller;
use App\Http\Controllers\mobilcontroller;
use App\Http\Controllers\galerycontroller;
use App\Http\Controllers\EventController;



Route::resource('/home', homecontroller::class);
Route::resource('/welcome', welcomecontroller::class);
Route::resource('/about', Aboutcontroller::class);
Route::resource('/contact', Contactcontroller::class);
Route::resource('/mobil', mobilcontroller::class);
Route::resource('galery', galerycontroller::class);
Route::resource('mobil', MobilController::class);
Route::resource('galery', GaleryController::class);
Route::resource('events', EventController::class);
Route::get('/', [MobilController::class, 'index'])->name('welcome');
