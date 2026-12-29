<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function(){
    Route::controller(StudentController::class)->group(function(){
        Route::get('/students-data', 'showTableIndex')->name('students.data');
        Route::get('/students-list', 'show')->name('student.list');
        Route::get('/add-student-page', 'index')->name('student.page');
        Route::post('/add-student', 'store')->name('student.store');

        Route::get('/edit-student/{id}', 'edit')->name('student.edit');
        Route::put('/edit-student/{id}', 'update')->name('student.update');
        
        Route::get('/student/{id}/trash', 'destroy')->name('student.delete');
        Route::get('/student-trash-page', 'showTrashData')->name('student.trash.page');
        Route::get('/student-trash-list', 'trashed')->name('student.trash.data');
        Route::get('/student/{id}/restore', 'restore')->name('student.restore');
        Route::get('/student/{id}/forceDelete', 'forceDelete')->name('student.forceDelete');

        Route::get('/student-view-page/{id}', 'studentViewPage')->name('student.view.page');

        // fillters
        Route::patch('/student/{id}/change-status', 'changeStatus')->name('student.status.change');
        Route::get('/students/export-excel', 'exportExcel')->name('students.export.excel');
        Route::get('/students/export-pdf', 'exportPdf')->name('students.export.pdf');
    });
});

require __DIR__.'/auth.php';
