<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    TeacherController, ClassroomController, SectionController,
    SubjectController, ClassTimeController, RoutineController
};

Route::get('/', function () {
    return redirect()->route('teachers.index'); // default page
});
Route::get('/routine/generate', [RoutineController::class, 'generate'])->name('routine.generate');
Route::get('/routines/auto-generate', [App\Http\Controllers\RoutineController::class, 'autoGenerate'])
    ->name('routines.autoGenerate');

Route::resource('teachers', TeacherController::class);
Route::resource('classrooms', ClassroomController::class);
Route::resource('sections', SectionController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('class-times', ClassTimeController::class);
Route::resource('routines', RoutineController::class)->names('routines');
