<?php

use App\Models\User;
use App\Helper\Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Notifications\NewNotification;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Web\Frontend\HomeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

// Route::resource( '/users', UserController::class );

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/send-notify', function () {

    $user = User::first();
    $user2 = User::find(3);
    $user->notify(new NewNotification("Hello", $user2, 1));
});

Route::get('/fcm', function () {

    return Helper::getFcsToken();

});

Route::get('/setup', function () {

    // Clear Cache
    Artisan::call('cache:clear');

    // Optimize
    Artisan::call('optimize');

    // Migrate and Seed
    Artisan::call('migrate --seed');

    return response()->json(['message' => 'Maintenance tasks completed']);
});

Auth::routes();

// Route::get('/home', [HomeController::class, 'index'])->name('home');
