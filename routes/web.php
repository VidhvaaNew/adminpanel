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

Route::get('/', 'LoginController@index');
Route::get('login', 'LoginController@index');
Route::post('login-check', 'LoginController@loginCheck');
Route::get('login-mode', 'LoginController@getMode');
Route::get('logout', 'LoginController@logout');

Route::get('view-pdf', 'Aspirant\PdfViewController@index');
Route::post('digital/push_notification/send', [App\Http\Controllers\Aspirant\WhatsappSendController::class,'nodePushNotification'] );
Route::get('digital/push_notification', [App\Http\Controllers\Aspirant\WhatsappSendController::class,'nodePushNotification_Data'] );
Route::post('whatsapp-reply', 'Aspirant\WhatsappController@getData');
Route::post('whatsapp-biblereply', 'Bible\WhatsappController@getData');

Route::post('digital/push_notification/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'nodePushNotificationSend'] );
Route::get('digital/push_notification', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'nodePushNotificationData'] );
Route::get('digital/50days-exam-pass', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysQualifiedUser']);
Route::post('digital/qualified50days/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysQualifiedSend']);


Route::get('/route-cache', function() {
    Artisan::call('route:cache');
    return "Route Cache is cleared";
});

Route::get('/view-cache', function() {
    Artisan::call('view:cache');
    return "View Cache is cleared";
});