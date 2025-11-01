<?php

use Illuminate\Support\Facades\Route;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;



//main page
Route::get('/', function () {
    $uid = Auth::id();

    if ($uid != null) {
        print_r($uid);
        return redirect()->to('/home');
    }
    return Inertia\Inertia::render('Welcome');
});
//lab
Route::get('/home', function () {
    $uid = Auth::id();//TOPO use $uid to get user settings
    if ($uid== null) {        
        return redirect()->to('/');
    }
    return Inertia\Inertia::render('Home', []);
})->middleware('auth');


Route::get('/experiments', function () {
    $uid = Auth::id();//TODO use $uid to get user settings
    if ($uid== null) {        
        return redirect()->to('/');
    }
    $statuses = env('MIX_EXPERIMENT_STATUSES');
    $statuses = explode(",", $statuses);
    $statuses = array_map('trim', $statuses);
    return Inertia\Inertia::render('Experiments', [
        'statuses' => $statuses,
      

    ]);
})->middleware('auth');

Route::get('/prints', function () {
    $uid = Auth::id();//TODO use $uid to get user settings
    if ($uid == null) {        
        return redirect()->to('/');
    }
    return Inertia\Inertia::render('Prints', []);
})->middleware('auth');


Auth::routes();
/*TODO delete
Route::get('/setting', function () {
    $uid = Auth::id();
   // $userEnc = Setting::factory()->is_user_encrypted($uid);
    return Inertia\Inertia::render('Settings', [
       // 'encrypted' => !empty($userEnc),
       // 'encrypted_example' => $userEnc
    ]);
})->middleware('auth');*/




require_once "api.php";