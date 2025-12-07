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

    Route::get('/prints', function (Request $request) {
        return Inertia\Inertia::render('Prints', ['role' => UserService::getRole()]);
    });
});

#\Spatie\Permission\Middleware\RoleMiddleware::using(role: 'admin')
Route::group(['middleware' => ['auth', 'admin.requests']], function () {
    #echo "middleware ok<hr>";

    Route::get('/admin_users', function (Request $request) {
        #echo "Inside route";
        return Inertia\Inertia::render('Admin', [
            'role' => 'admin'
            #'role' => UserService::getRole()
        ]);
    });
});
Auth::routes();


require_once "api.php";