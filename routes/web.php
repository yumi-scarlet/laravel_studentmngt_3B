<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::view('about', 'about')->name('about');

    // Student Management Routes
    route::get('students', [\App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
    route::get('students/create', [\App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
    route::get('students/edit', [\App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
    route::get('students/delete', [\App\Http\Controllers\StudentController::class, 'delete'])->name('students.delete');

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');

    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});
