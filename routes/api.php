<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExperimentsController;
use App\Http\Controllers\PrintsController;

//request - grouped tasks per exp_number
Route::get('/tasks_grouped', [ExperimentsController::class, 'getAll'])->name('tasks.getAll')->middleware('auth');

//get all tasks for a given exp_number
Route::get('/tasks',[ExperimentsController::class, 'getForExpNumber'])->name('tasks.exp.number')->middleware('auth');

//get single task
Route::get('/task/{id}', [ExperimentsController::class, 'getOne'])->name('task')->middleware('auth');

//save single task
Route::post('/task', [ExperimentsController::class, 'save'])->name('task.save')->middleware('auth');

//delete single task
Route::delete('/task', [ExperimentsController::class, 'delete'])->name('task.delete')->middleware('auth');

//save print
Route::post("/print_save", [PrintsController::class, 'save'])->name('print.save')->middleware('auth');


Route::post("/print_delete", [PrintsController::class, 'delete'])->name('print.delete')->middleware('auth');

Route::get('/get_prints',[PrintsController::class, 'getAll'])->name('print.getAll')->middleware('auth');

Route::post('/import_prints',[PrintsController::class, 'import'])->name('print.import')->middleware('auth');
Route::post('/print_delete_all',[PrintsController::class, 'deleteAll'])->name('print.deleteAll')->middleware('auth');