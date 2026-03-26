<?php

use Illuminate\Support\Facades\Auth;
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
Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Enrollamiento del 2FA (el usuario vincula su app autenticadora)
    Route::get('/2fa/setup',  'Auth\TwoFactorController@setup')->name('2fa.setup');
    Route::post('/2fa/enable','Auth\TwoFactorController@enable')->name('2fa.enable');
    Route::post('/2fa/disable','Auth\TwoFactorController@disable')->name('2fa.disable');

    // Pagos
    Route::get('/payments/confirm',  'PaymentController@showPaymentForm')->name('payments.confirm');
    Route::post('/payments/process', 'PaymentController@processPayment')->name('payments.process');
});


Route::get('/home', 'HomeController@index')->name('home');
