<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// Student Masterlist CRUD
Route::get('/listmaster', [StudentController::class, 'studmasterlist'])->name('student.list');
Route::post('/student/add', [StudentController::class, 'addstudent'])->name('student.add');
Route::get('/student/edit/{index}', [StudentController::class, 'editstudent'])->name('student.edit');
Route::post('/student/update/{index}', [StudentController::class, 'updatestudent'])->name('student.update');
Route::delete('/student/delete/{index}', [StudentController::class, 'deletestudent'])->name('student.delete');
