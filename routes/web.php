<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Domain\User\UserService;


//main page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/home');
    }
    // return Inertia\Inertia::render('Welcome');
    return view('welcome');
})->name('welcome');


Route::group(['middleware' => ['auth']], function () {
    //lab

    Route::get('/home', function (Request $request) {
        return Inertia\Inertia::render('Home', ['role' => UserService::getRole()]);
    });


    Route::get('/experiments', function (Request $request) {
        $statuses = json_decode(env('MIX_EXPERIMENT_STATUSES'), true);

        return Inertia\Inertia::render('Experiments', [
            'statuses' => $statuses,
            'role' => UserService::getRole()
        ]);
    });

    Route::get('/prints', function (Request $request) {
        return Inertia\Inertia::render('Prints', ['role' => UserService::getRole()]);
    });
});
Route::get('/tips_prints', function (Request $request) {
    return Inertia\Inertia::render('TipsPrints', ['role' => UserService::getRole()]);
});
Route::get('/tips_experiments', function (Request $request) {
    $statuses = json_decode(env('MIX_EXPERIMENT_STATUSES'), true);
    return Inertia\Inertia::render('TipsExperiments', [
        'statuses' => $statuses,
        'role' => UserService::getRole()
    ]);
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