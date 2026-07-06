<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;


Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');

Route::get('/classroom', [ClassroomController::class, 'index'])->name('classroom.index');
Route::get('/classroom/create', [ClassroomController::class, 'create'])->name('classroom.create');
Route::post('/classroom/store', [ClassroomController::class, 'store'])->name('classroom.store');
Route::get('/classroom/{id}/edit', [ClassroomController::class, 'edit'])->name('classroom.edit');
Route::put('/classroom/{id}', [ClassroomController::class, 'update'])->name('classroom.update');
Route::delete('/classroom/{id}', [ClassroomController::class, 'destroy'])->name('classroom.destroy');

Route::get('/subject',[SubjectController::class,'index']);
Route::post('/subject/store',[SubjectController::class,'store']);
Route::get('/subject/edit/{id}',[SubjectController::class,'edit']);
Route::post('/subject/update/{id}',[SubjectController::class,'update']);
Route::get('/subject/delete/{id}',[SubjectController::class,'destroy']);

Route::get('/student',[StudentController::class,'index']);
Route::post('/student/store',[StudentController::class,'store']);
Route::get('/student/edit/{id}',[StudentController::class,'edit']);
Route::post('/student/update/{id}',[StudentController::class,'update']);
Route::get('/student/delete/{id}',[StudentController::class,'destroy']);

Route::get('/attendance', [AttendanceController::class,'index']);
Route::post('/attendance/load', [AttendanceController::class,'loadStudents']);
Route::post('/attendance/store', [AttendanceController::class,'store']);
Route::get('/attendance/edit/{id}', [AttendanceController::class, 'edit']);
Route::post('/attendance/update/{id}', [AttendanceController::class, 'update']);
Route::get('/attendance/delete/{id}', [AttendanceController::class, 'destroy']);

