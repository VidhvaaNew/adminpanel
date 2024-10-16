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
    dd('Welcome to cron routes.');
});

Route::get('test', 'Aspirant\AutoNotificationController@index');
Route::get('group4-notification', 'Cronjob\AutoNotificationController@sendOne');
Route::get('test-sms', 'Cronjob\BulkSmsController@sendOne');

Route::get('free-task', 'Cronjob\FreeDailyTaskController@changeDate');
Route::get('panel-open', 'Cronjob\PanelOpenController@openPanel');

Route::get('group4-mail', 'Cronjob\GroupFourEmailController@sendOne');
Route::get('aptitude-notification', 'Cronjob\AutoNotificationController@sendAptitude');
Route::get('awareness-notification', 'Cronjob\AutoNotificationController@sendAwareness');

Route::get('plan-expire-caffairs', 'Cronjob\PlanExpireController@expirePlan');

Route::get('panel-open-gt', 'Cronjob\PanelOpenController@planAutoOpenGT');
Route::get('panel-open-mt', 'Cronjob\PanelOpenController@planAutoOpenMaths');
Route::get('panel-open-gs', 'Cronjob\PanelOpenController@planAutoOpenGS');
Route::get('panel-open-mk', 'Cronjob\PanelOpenController@planAutoOpenMock');
Route::get('panel-open-combo', 'Cronjob\PanelOpenController@planAutoOpenCombo');
Route::get('panel-open-womens', 'Cronjob\PanelOpenController@planAutoOpenWomensDay');

Route::get('panel-open-ind', [App\Http\Controllers\Cronjob\PanelOpenController::class, 'planAutoOpenIND']);
Route::get('panel-pending-ind', [App\Http\Controllers\Cronjob\AspirantPendingController::class, 'planInd']);

Route::get('bible-open-agpl', [App\Http\Controllers\Cronjob\BiblePlanOpenController::class, 'augustPlan']);
Route::get('bible-pending-plag', [App\Http\Controllers\Cronjob\BiblePendingController::class, 'planAugust']);

Route::get('plan-auto-open-ind', [App\Http\Controllers\Cronjob\AspirantPlanAutoOpenController::class, 'openIndependece']);
