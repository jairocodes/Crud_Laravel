<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [studentController::class, 'index'])->name('students.index');
Route::get('/students/create', [studentController::class, 'create'])->name('students.create');
Route::post('/students', [studentController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [studentController::class, 'edit'])->name('students.edit');
Route::delete('/students/{id}', [studentController::class, 'destroy'])->name('students.destroy');
Route::put('/students/{id}', [studentController::class, 'update'])->name('students.update');

