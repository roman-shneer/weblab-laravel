<?php

use Illuminate\Support\Facades\Route;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;



//main page
Route::get('/', function () {  
    return Inertia\Inertia::render('Welcome');
});


Route::group(['middleware' => ['auth']], function () { 
    //lab
    Route::get('/home', function () {    
        return Inertia\Inertia::render('Home', []);
    })->middleware('auth');


    Route::get('/experiments', function () {    
        $statuses = env('MIX_EXPERIMENT_STATUSES');
        $statuses = explode(",", $statuses);
        $statuses = array_map('trim', $statuses);
        return Inertia\Inertia::render('Experiments', [
            'statuses' => $statuses,      
        ]);
    })->middleware('auth');

    Route::get('/prints', function () {    
        return Inertia\Inertia::render('Prints', []);
    })->middleware('auth');
});


Route::group(['middleware' => [\Spatie\Permission\Middleware\RoleMiddleware::using('admin')]], function () { 
    Route::get('/admin', function () {
        return Inertia\Inertia::render('Admin', []);
    })->middleware('auth');
});

Auth::routes();





require_once "api.php";