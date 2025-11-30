<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Services\UserService;

//main page
Route::get('/', function () {  
    return Inertia\Inertia::render('Welcome');
});


Route::group(['middleware' => ['auth']], function () {
    //lab

    Route::get('/home', function (Request $request) {
        return Inertia\Inertia::render('Home', ['role' => UserService::getRole()]);
    });


    Route::get('/experiments', function (Request $request) {
        $statuses = env('MIX_EXPERIMENT_STATUSES');
        $statuses = explode(",", $statuses);
        $statuses = array_map('trim', $statuses);
        return Inertia\Inertia::render('Experiments', [
            'statuses' => $statuses,
            'role' => UserService::getRole()
        ]);
    });

    Route::get('/prints', function () {
        return Inertia\Inertia::render('Prints', ['role' => UserService::getRole()]);
    });
});


Route::group(['middleware' => [\Spatie\Permission\Middleware\RoleMiddleware::using('admin'), 'auth']], function () {
    Route::get('/admin', function () {
        return Inertia\Inertia::render('Admin', ['role' => UserService::getRole()]);
    });
});

Auth::routes();





require_once "api.php";