<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Domain\User\UserService;
use App\Http\Controllers\AuthController;
//main page
Route::get('/', function () {
    return Inertia\Inertia::render(
        'Home',
        [
            'role' => UserService::getRole(),
            'auth' => Auth::check()
        ]
    );
})->name('home');
Route::get('/tips_prints', function (Request $request) {
    return Inertia\Inertia::render('TipsPrints', [
        'role' => UserService::getRole(),
        'auth' => Auth::check()
    ]);
});
Route::get('/tips_experiments', function (Request $request) {
    $statuses = json_decode(env('MIX_EXPERIMENT_STATUSES'), true);
    return Inertia\Inertia::render('TipsExperiments', [
        'statuses' => $statuses,
        'role' => UserService::getRole(),
        'auth' => Auth::check()
    ]);
});

Route::group(['middleware' => ['auth']], function () {
    //lab
    Route::get('/experiments', function (Request $request) {
        $statuses = json_decode(env('MIX_EXPERIMENT_STATUSES'), true);

        return Inertia\Inertia::render('Experiments', [
            'statuses' => $statuses,
            'role' => UserService::getRole(),
            'auth' => Auth::check()
        ]);
    });

    Route::get('/prints', function (Request $request) {
        return Inertia\Inertia::render('Prints', [
            'role' => UserService::getRole(),
            'auth' => Auth::check()
        ]);
    });
});

#\Spatie\Permission\Middleware\RoleMiddleware::using(role: 'admin')
Route::group(['middleware' => ['auth', 'admin.requests']], function () {
    #echo "middleware ok<hr>";

    Route::get('/admin_users', function (Request $request) {
        #echo "Inside route";
        return Inertia\Inertia::render('Admin', [
            'role' => 'admin',
            'auth' => Auth::check()
            #'role' => UserService::getRole()
        ]);
    });
});

//auth block
Route::middleware(['web'])->group(function () {

    Route::post('/login-api', [AuthController::class, 'loginApi']);
    Route::post('/register-api', [AuthController::class, 'registerApi']);
    Route::post('/reset-password-api', [AuthController::class, 'resetApi']);
    Route::get('/password/reset/{token}', function (Request $request, $token) {
        return Inertia\Inertia::render('ResetPassword', [
            'token' => $token,
            'email' => $request->email, // Laravel передает email в query string ссылки
        ]);
    })->name('password.reset');
    Route::post('/change-password-api', [AuthController::class, 'passwordUpdate'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth');
});

//Auth::routes();


require_once "api.php";