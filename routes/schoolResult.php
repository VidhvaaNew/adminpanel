<?php


/*
|--------------------------------------------------------------------------
| School Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    dd('Welcome to School Result routes.');
});

Route::get('dashboard', [App\Http\Controllers\SchoolResult\DashboardController::class,'index']);

//Exam Dashboard
Route::get('exam/dashboard', [App\Http\Controllers\SchoolResult\ExamDashboardController::class,'index']);

//Exam Result lists
Route::get('result', [App\Http\Controllers\SchoolResult\SchoolExamResultController::class,'index']);
Route::post('result/list', [App\Http\Controllers\SchoolResult\SchoolExamResultController::class,'getResult']);
