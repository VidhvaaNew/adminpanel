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

Route::get('dashboard', [App\Http\Controllers\CRM\DashboardController::class,'index']);
Route::post('get/userCount', [App\Http\Controllers\CRM\LeadsController::class,'getUserCount']);
Route::get('staff/enquires', [App\Http\Controllers\CRM\LeadsController::class,'staffEnquires']);
Route::get('staff/enquiry/list', [App\Http\Controllers\CRM\LeadsController::class,'staffEnquiryList']);
Route::post('enquiry/description/storeUpdate', [App\Http\Controllers\CRM\LeadsController::class,'addDescription']);
Route::post('enquiry/description/delete', [App\Http\Controllers\CRM\LeadsController::class,'deleteDescription']);

Route::post('enquiry/status/store', [App\Http\Controllers\CRM\LeadsController::class,'statusUpdate']);

Route::get('store/function', [App\Http\Controllers\CRM\DashboardController::class,'store']);
Route::get('contacts/store/{id}', [App\Http\Controllers\CRM\DashboardController::class,'store'])->name('contacts.store');
