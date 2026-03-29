<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExperimentsController;
use App\Http\Controllers\PrintsController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\DB;

Route::group(['middleware' => ['auth']], function () { 
    //request - grouped tasks per exp_number
    Route::get('/tasks_grouped', [ExperimentsController::class, 'getAll'])->name('tasks.getAll');

    //get all tasks for a given exp_number
    Route::get('/tasks',[ExperimentsController::class, 'getForExpNumber'])->name('tasks.exp.number');

    //get single task
    Route::get('/task/{id}', [ExperimentsController::class, 'getOne'])->name('task');

    //save single task
    Route::post('/task', [ExperimentsController::class, 'save'])->name('task.save');

    //delete single task
    Route::delete('/task', [ExperimentsController::class, 'delete'])->name('task.delete');

    Route::delete('/api/tasks_delete_all',[ExperimentsController::class, 'deleteAll'])->name('task.deleteAll');

    //save print
    Route::post("/print_save", [PrintsController::class, 'save'])->name('print.save');


    Route::post("/print_delete", [PrintsController::class, 'delete'])->name('print.delete');

    Route::get('/get_prints',[PrintsController::class, 'getAll'])->name('print.getAll');

    Route::post('/import_prints',[PrintsController::class, 'import'])->name('print.import');

    Route::post('/import_tasks',[ExperimentsController::class, 'import'])->name('tasl.import');
    Route::post('/api/print_delete_all',[PrintsController::class, 'deleteAll'])->name('print.deleteAll');


    Route::get('/get_quota',[PrintsController::class, 'getQuota'])->name('print.getQuota');
    Route::get('/get_exp_number', [PrintsController::class, 'getExpNumber'])->name('print.getExpNumber');

    Route::post('/export_tasks',[ExperimentsController::class, 'exportUserData'])->name('task.exportUserData');
});


Route::group(['middleware' => ['auth', 'admin.requests']], function () {

    Route::post('/api/users',[AdminController::class, 'getUsers'])->name('admin.getUsers');
    Route::post('/api/admin_user_save',[AdminController::class, 'saveUser'])->name('admin.saveUser');
    Route::post('/api/admin_user_images',[AdminController::class,'showUserImages'])->name('admin.showUserImages');
    Route::post('/api/admin_user_image_delete',[AdminController::class, 'deleteUserImage'])->name('admin.deleteUserImage');

});
