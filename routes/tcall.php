<?php


/*
|--------------------------------------------------------------------------
| Tele Calling Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    dd('Welcome to Telecalling routes.');
});

Route::get('dashboard', [App\Http\Controllers\tcall\DashboardController::class, 'index']);
Route::get('inbound/calls', [App\Http\Controllers\tcall\InboundController::class, 'index']);
Route::post('inbound/calls/update', [App\Http\Controllers\tcall\InboundController::class, 'updateAjaxStatus']);
Route::post('inbound/calls/ajax/update', [App\Http\Controllers\tcall\InboundController::class, 'updateCompletedAjaxStatus']);

Route::get('inbound/calls/complete/one', [App\Http\Controllers\tcall\CallCompleteController::class, 'viewOne']);
Route::get('inbound/calls/complete/two', [App\Http\Controllers\tcall\CallCompleteController::class, 'viewTwo']);

Route::get('report/agent/one', [App\Http\Controllers\tcall\ReportAgentController::class, 'viewOne']);
Route::get('report/agent/two', [App\Http\Controllers\tcall\ReportAgentController::class, 'viewTwo']);

Route::get('agent/transfer/entry', [App\Http\Controllers\tcall\CallTransferController::class, 'viewOne']);