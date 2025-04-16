<?php


/*
|--------------------------------------------------------------------------
|  Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    dd('Welcome to crm routes.');
});

Route::get('dashboard', [App\Http\Controllers\CRM\DashboardController::class,'index']);
Route::get('store/function', [App\Http\Controllers\CRM\DashboardController::class,'store']);
Route::get('contacts/store', [App\Http\Controllers\CRM\DashboardController::class,'store'])->name('contacts.store');