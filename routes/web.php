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

Route::get('/', [App\Http\Controllers\LoginController::class,'index']);
Route::get('login', [App\Http\Controllers\LoginController::class,'index']);
Route::post('login-check', [App\Http\Controllers\LoginController::class,'loginCheck']);
Route::get('login-mode', [App\Http\Controllers\LoginController::class,'getMode']);
Route::get('logout', [App\Http\Controllers\LoginController::class,'logout']);
Route::get('change-app-mode', [App\Http\Controllers\LoginController::class,'changeAppMode']);



Route::get('result/merge', 'LoginController@mergeResult');
Route::post('willing-form', 'WillingFormController@submitWillingForm');
Route::get('view-pdf', 'Aspirant\PdfViewController@index');




Route::post('whatsapp-reply', 'Aspirant\WhatsappController@getData');
Route::post('whatsapp-biblereply', 'Bible\WhatsappController@getData');


//50 Days qualified
Route::get('digital/50days-exam-pass', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysQualifiedUser']);
Route::post('digital/qualified50days/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysQualifiedSend']);
// 50 Days Failed
Route::get('digital/50days-exam-fail', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysFailedUser']);
Route::post('digital/failed50days/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysFailedSend']);
// 50 Days Skipped
Route::get('digital/50days-exam-skip', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysSkippedUser']);
Route::post('digital/skipped50days/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'notification50DaysSkippedSend']);
// PlanExpiry
Route::get('digital/plan-expiry', [App\Http\Controllers\Aspirant\ExamExpiryController::class,'planExpiry']);
Route::post('digital/plan-expiry-send', [App\Http\Controllers\Aspirant\ExamExpiryController::class,'planExpirySend']);
//Exams DashBoard
Route::get('aspirant/exams/dashboard', 'Aspirant\ExamDashboardController@index');
// firebase 
Route::get('aspirant/exams/fb-result', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'selectPlan']);
// ajax call to get sh_code
Route::get('aspirant/schedule/result/getsh-code', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'getExamDate']);
// TO COMPARE SCHEDULE WITH EXAM RESULT
Route::get('aspirant/exams/result-compare', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlan']);
Route::get('aspirant/exams/check-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult']);
// TO COMPARE SCHEDULE WITH FB
Route::get('aspirant/exams/fb_result-com', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlanFb']);
Route::get('aspirant/exams/checkfb-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult1']);
// TO DISQUALIFY USERS
Route::get('aspirant/exams/disqualify', [App\Http\Controllers\Aspirant\DisqualifiedController::class,'viewOne']);
Route::get('aspirant/exams/disqualify-result', [App\Http\Controllers\Aspirant\DisqualifiedController::class,'viewTwo']);
//TO AJAX CALL TO UPDATE USERS DATA
Route::post('/toupdate-skipped', [App\Http\Controllers\Aspirant\DisqualifiedController::class,'updateSuser']);
Route::post('/toupdate-missed', [App\Http\Controllers\Aspirant\DisqualifiedController::class,'updateMuser']);
Route::post('/toupdate-nattend', [App\Http\Controllers\Aspirant\DisqualifiedController::class,'updateNAuser']);
//Exams DashBoard
Route::get('aspirant/exams/dashboard', 'Aspirant\ExamDashboardController@index');

// firebase 
Route::get('aspirant/exams/fb-result', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'selectPlan']);
// ajax call to get sh_code
Route::get('aspirant/schedule/result/getsh-code', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'getExamDate']);
// TO COMPARE SCHEDULE WITH EXAM RESULT
Route::get('aspirant/exams/result-compare', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlan']);
Route::get('aspirant/exams/check-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult']);
// TO COMPARE SCHEDULE WITH FB
Route::get('aspirant/exams/fb_result-com', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlanFb']);
Route::get('aspirant/exams/checkfb-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult1']);
//AJAX CALL FOR UPDATE MARKS
Route::get('aspirant/result/update', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'updateMark']);
//AJAX CALL FOR SEND NOTIFICATION TO UPDATE MARKS
Route::get('aspirant/send/notification', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'getAllSummary']);

// AJAX CALL THROUGH USER
Route::post('aspirant/digital/user/get-result', [App\Http\Controllers\Aspirant\DmUserController::class,'getResult']);
Route::post('aspirant/digital/user/get-log', [App\Http\Controllers\Aspirant\DmUserController::class,'getLog']);

//SUPPORT DASHBOARD
Route::get('aspirant/support/dashboard', 'Aspirant\SupportDashboardController@index');
// SUPPORT TICKET
Route::get('aspirant/support/user-ticket', 'Aspirant\UserTicketController@viewOne');
Route::get('aspirant/support/get-ticket', 'Aspirant\UserTicketController@viewTwo');

//Exams DashBoard
Route::get('aspirant/exams/dashboard', 'Aspirant\ExamDashboardController@index');
// firebase 
Route::get('aspirant/exams/fb-result', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'selectPlan']);
// ajax call to get sh_code
Route::get('aspirant/schedule/result/getsh-code', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'getExamDate']);
// TO COMPARE SCHEDULE WITH EXAM RESULT
Route::get('aspirant/exams/result-compare', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlan']);
Route::get('aspirant/exams/check-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult']);
// TO COMPARE SCHEDULE WITH FB
Route::get('aspirant/exams/fb_result-com', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'checkPlanFb']);
Route::get('aspirant/exams/checkfb-result', [App\Http\Controllers\Aspirant\ExamCheckResultController::class,'compareExamResult1']);
//WATSAPP NOTIFICATION 
Route::get('aspirant/digital/watsapp-msg', [App\Http\Controllers\Aspirant\NodeWatsappController::class,'nodeWatsAppData'] );
Route::post('aspirant/digital/watsapp-msg/send', [App\Http\Controllers\Aspirant\NodeWatsappController::class,'nodeWatsAppSend'] );
//BIBLE WATSAPP  NOTIFICATION 
Route::get('bible/digital/watsapp-msg', [App\Http\Controllers\Bible\NodeWatsappController::class,'nodeWatsAppData'] );
Route::post('bible/digital/watsapp-msg/send', [App\Http\Controllers\Bible\NodeWatsappController::class,'nodeWatsAppSend'] );
// Ajax request for get coupon
Route::post('/getuser-coupon', [App\Http\Controllers\Aspirant\PlanOpenController::class,'getCoupon']);
// CRON FOR MODEL EXAM 

Route::get('move_toppers_details', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'cronModelExam'] );

Route::get('/whatsapp-direct-send', [App\Http\Controllers\Aspirant\WhatsappDirectController::class,'index']);
Route::post('/whatsapp-direct-send-msg', [App\Http\Controllers\Aspirant\WhatsappDirectController::class,'sendMessage']);

Route::get('/whatsapp-direct-send', [App\Http\Controllers\Aspirant\WhatsappDirectController::class,'index']);




Route::get('/route-cache', function() {
    Artisan::call('route:cache');
    return "Route Cache is cleared";
});

Route::get('/view-cache', function() {
    Artisan::call('view:cache');
    return "View Cache is cleared";
});