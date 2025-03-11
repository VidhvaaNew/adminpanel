<?php


/*
|--------------------------------------------------------------------------
| Aspirant Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    dd('Welcome to Aspirant routes.');
});

Route::get('dashboard', 'Direct\DashboardController@index');

//LIVE ONLINE EXAM
Route::get('online/dashboard', 'Direct\OnlineDashboardController@index');

//LIVE ONLINE EXAM
Route::get('online/code/view', 'Direct\OnlineExamController@index');
Route::get('online/code/create', 'Direct\OnlineExamController@create');
Route::post('online/code/store', 'Direct\OnlineExamController@store');
Route::get('online/code/edit/{code}', 'Direct\OnlineExamController@edit');
Route::post('online/code/update', 'Direct\OnlineExamController@update');

//LIVE ONLINE EXAM QUESTION
Route::get('online/question/view/one', 'Direct\OnlineQuestionController@index');
Route::get('online/question/view/two', 'Direct\OnlineQuestionController@viewTwo');
Route::get('online/question/view/print', 'Direct\OnlineQuestionController@viewPrint');
Route::get('online/question/getExamCodes', 'Direct\OnlineQuestionController@getExamCodes');
Route::get('online/question/create/{code}/{langCode}', 'Direct\OnlineQuestionController@create');
Route::post('online/question/store', 'Direct\OnlineQuestionController@store');
Route::get('online/question/edit/{code}', 'Direct\OnlineQuestionController@edit');
Route::post('online/question/update', 'Direct\OnlineQuestionController@update');