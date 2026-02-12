<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\admin\categoricontroller;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\siswa\bookcontroller;
use App\Http\Controllers\StudentController;
use App\Models\book;

Route::resource('categories', categoricontroller::class);

Route::resource('bookes', bookcontroller::class);

Route::resource('classroom', ClassroomController::class);

Route::resource('student', StudentController::class);
