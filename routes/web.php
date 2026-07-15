<?php

use App\Http\Controllers\GroupsController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/groups', [GroupsController::class, 'index'])->name('groups.index');
Route::get('/groups/{id}', [GroupsController::class, 'show'])->name('groups.show');

Route::get('/students', function () {
    return view('students.index');
})->name('students.index');
