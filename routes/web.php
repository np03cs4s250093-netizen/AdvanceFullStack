<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::view('login', 'auth.login')->middleware('guest:web')->name('login');
Route::post('login', [SessionController::class, 'store'])->middleware(['guest:web', 'throttle:10,1'])->name('login.store');

Route::get('students/data', [StudentController::class, 'data'])->name('students.data');
Route::resource('students', StudentController::class);

Route::middleware('auth:web')->group(function (): void {
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('courses', CourseController::class);
});
