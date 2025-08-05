<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', function () {
    return response()->json(['status' => 'ok']);
})->name('health');
Route::get('/', fn() => Auth::check() ? redirect()->action('DashboardController@index') : view('auth.login'));

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::prefix('dashboard')->group(function () {
        Route::get('', 'DashboardController@index')->name('dashboard.index');
        Route::get('api/stats', 'DashboardController@indexStatsApi')->name('dashboard.indexStatsApi');

        Route::get('api/check/{website}', 'WebsiteController@checkApi')->name('website.check');
        Route::resource('website', 'WebsiteController');

        Route::resource('user', 'UserController')->middleware('super-admin');
    });

});
