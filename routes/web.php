<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/groups', function () {
    return view('groups');
})->name('groups.index');

Route::get('/students', function () {
    return view('students');
})->name('students.index');
