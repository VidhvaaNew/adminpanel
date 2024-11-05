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
    dd('Welcome to School routes.');
});

Route::get('dashboard', 'School\DashboardController@index');

Route::get('user/dashboard', 'School\UserController@index');
Route::get('user/chart', 'School\UserController@getLastDaysData');
Route::get('user/today', 'School\UserController@getTodayUser');
Route::get('user/today/download', 'School\UserController@downloadTodayUser');
Route::get('user/date/one', 'School\UserController@viewDateOne');
Route::get('user/date/two', 'School\UserController@viewDateTwo');
Route::get('user/date/download', 'School\UserController@downloadDateUser');
Route::get('user/date/exist/one', 'School\UserController@viewDateExistingOne');
Route::get('user/date/exist/two', 'School\UserController@viewDateExistTwo');
Route::get('user/date/exist/download', 'School\UserController@downloadDateExistingUser');

//COMMON
Route::get('getGroup', 'School\DailyTaskController@getGroup');
Route::get('getDailyCodes', 'School\DailyTaskController@getExamCode');
Route::get('getOnlineCodes', 'School\OnlineExamController@getExamCode');
Route::get('getModelCodes', 'School\ModelExamController@getExamCode');
Route::get('getDemoCodes', 'School\DemoController@getExamCode');

Route::get('daily/dashboard', 'School\DailyTaskController@index');
Route::get('daily/exam/entry', 'School\DailyTaskController@entry');
Route::post('daily/exam/store', 'School\DailyTaskController@store');
Route::get('daily/exam/view/one', 'School\DailyTaskController@viewOne');
Route::get('daily/exam/view/two', 'School\DailyTaskController@viewTwo');
Route::get('daily/exam/edit/{examCode}', 'School\DailyTaskController@edit');
Route::post('daily/exam/update', 'School\DailyTaskController@update');
Route::get('daily/exam/change-status/{examCode}', 'School\DailyTaskController@changeStatus');

Route::get('daily/question/view/one', 'School\DailyQuestionController@viewOne');
Route::get('daily/question/view/two', 'School\DailyQuestionController@viewTwo');
Route::get('daily/question/edit/{examCode}', 'School\DailyQuestionController@edit');
Route::post('daily/question/update', 'School\DailyQuestionController@update');
Route::get('daily/question/create/{examCode}', 'School\DailyQuestionController@create');
Route::post('daily/question/store', 'School\DailyQuestionController@store');

//ONLINE
Route::get('online/dashboard', 'School\OnlineExamController@index');
Route::get('online/exam/entry', 'School\OnlineExamController@entry');
Route::post('online/exam/store', 'School\OnlineExamController@store');
Route::get('online/exam/view/one', 'School\OnlineExamController@viewOne');
Route::get('online/exam/view/two', 'School\OnlineExamController@viewTwo');
Route::get('online/exam/edit/{examCode}', 'School\OnlineExamController@edit');
Route::post('online/exam/update', 'School\OnlineExamController@update');
Route::get('online/exam/change-status/{examCode}', 'School\OnlineExamController@changeStatus');

Route::get('online/question/view/one', 'School\OnlineQuestionController@viewOne');
Route::get('online/question/view/two', 'School\OnlineQuestionController@viewTwo');
Route::get('online/question/edit/{examCode}', 'School\OnlineQuestionController@edit');
Route::post('online/question/update', 'School\OnlineQuestionController@update');
Route::get('online/question/create/{examCode}', 'School\OnlineQuestionController@create');
Route::post('online/question/store', 'School\OnlineQuestionController@store');

//MODEL
Route::get('model/dashboard', 'School\ModelExamController@index');
Route::get('model/exam/entry', 'School\ModelExamController@entry');
Route::post('model/exam/store', 'School\ModelExamController@store');
Route::get('model/exam/view/one', 'School\ModelExamController@viewOne');
Route::get('model/exam/view/two', 'School\ModelExamController@viewTwo');
Route::get('model/exam/edit/{examCode}', 'School\ModelExamController@edit');
Route::post('model/exam/update', 'School\ModelExamController@update');
Route::get('model/exam/change-status/{examCode}', 'School\ModelExamController@changeStatus');

Route::get('model/question/view/one', 'School\ModelQuestionController@viewOne');
Route::get('model/question/view/two', 'School\ModelQuestionController@viewTwo');
Route::get('model/question/edit/{examCode}', 'School\ModelQuestionController@edit');
Route::post('model/question/update', 'School\ModelQuestionController@update');
Route::get('model/question/create/{examCode}', 'School\ModelQuestionController@create');
Route::post('model/question/store', 'School\ModelQuestionController@store');

//ACTIVITY
Route::get('activity/dashboard', 'School\ActivityController@index');
Route::get('activity/exam/entry', 'School\ActivityController@entry');
Route::post('activity/exam/store', 'School\ActivityController@store');
Route::get('activity/exam/view/one', 'School\ActivityController@viewOne');
Route::get('activity/exam/view/two', 'School\ActivityController@viewTwo');
Route::get('activity/exam/edit/{examCode}', 'School\ActivityController@edit');
Route::post('activity/exam/update', 'School\ActivityController@update');
Route::get('activity/exam/change-status/{examCode}', 'School\ActivityController@changeStatus');

//DEMO
Route::get('demo/dashboard', 'School\DemoController@index');
Route::get('demo/exam/entry', 'School\DemoController@entry');
Route::post('demo/exam/store', 'School\DemoController@store');
Route::get('demo/exam/view/one', 'School\DemoController@viewOne');
Route::get('demo/exam/view/two', 'School\DemoController@viewTwo');
Route::get('demo/exam/edit/{examCode}', 'School\DemoController@edit');
Route::post('demo/exam/update', 'School\DemoController@update');
Route::get('demo/exam/change-status/{examCode}', 'School\DemoController@changeStatus');

Route::get('demo/question/view/one', 'School\DemoQuestionController@viewOne');
Route::get('demo/question/view/two', 'School\DemoQuestionController@viewTwo');
Route::get('demo/question/edit/{examCode}', 'School\DemoQuestionController@edit');
Route::post('demo/question/update', 'School\DemoQuestionController@update');
Route::get('demo/question/create/{examCode}', 'School\DemoQuestionController@create');
Route::post('demo/question/store', 'School\DemoQuestionController@store');

Route::get('question-move', 'School\QuestionMoveController@viewOne');
Route::get('question-split-move', 'School\QuestionMoveController@viewTwo');
Route::get('question-indiv-move', 'School\QuestionMoveController@viewThree');


Route::get('notification/dashboard', 'School\NotificationDashboardController@index');
Route::get('notification/transfer/one', 'School\NotificationController@viewOne');
Route::post('notification/transfer/two', 'School\NotificationController@viewTwo');
Route::post('notification/transfer/three', 'School\NotificationController@viewThree');

Route::get('plan/dashboard', 'School\PlanDashboardController@index');
Route::get('plan/get-chart', 'School\PlanDashboardController@getPlanData');

Route::get('plan/exam/view/one', 'School\PlanExamController@index');
Route::get('plan/exam/view/two', 'School\PlanExamController@viewTwo');
Route::get('plan/exam/view/three/{planCode}', 'School\PlanExamController@viewThree');
Route::get('plan/exam/edit/{planCode}/{examType}/{examId}', 'School\PlanExamController@edit');
Route::post('plan/exam/update', 'School\PlanExamController@update');
Route::get('plan/exam/add/{planCode}', 'School\PlanExamController@add');
Route::post('plan/exam/store', 'School\PlanExamController@store');
Route::get('plan/exam/get-exam-codes', 'School\PlanExamController@getPlanExamCodes');

Route::get('plan/excel/one', 'School\ExcelController@index');
Route::post('plan/excel/two', 'School\ExcelController@getData');

//Auto Notification
Route::get('noti-one', 'School\NotificationAutoController@index');





