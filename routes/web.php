<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Student module routes
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/form/store', [StudentController::class, 'createForm'])->name('students.form.store');
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/student/{id}', [StudentController::class, 'showGrades'])->name('student.show');

    // Subject module routes
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/form/store', [SubjectController::class, 'createForm'])->name('subjects.form.store');
    Route::post('/subjects/store', [SubjectController::class, 'store'])->name('subjects.store');

    // Faculty module routes
    Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty.index');
    Route::get('/faculty/form/store', [FacultyController::class, 'createForm'])->name('faculty.form.store');
    Route::post('/faculty/store', [FacultyController::class, 'store'])->name('faculty.store');

    // Department module routes
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/form/store', fn () => view('modules.departments.create'))->name('departments.form.store');
    Route::post('/departments/store', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/department/{id}', [DepartmentController::class, 'showInfo'])->name('department.show');

    // Grade module routes
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/form/store', [GradeController::class, 'createForm'])->name('grades.form.store');
    Route::post('/grades/store', [GradeController::class, 'store'])->name('grades.store');
});
