<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/groups', function () {
    return view('groups');
})->name('groups.index');

Route::get('/students', function () {
    return view('students');
})->name('students.index');
