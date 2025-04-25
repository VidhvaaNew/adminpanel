<?php

Route::get('/', function () {
    dd('Welcome to bible routes.');
});

//COMMON
Route::get('get-exam', [App\Http\Controllers\Bible\BoardController::class, 'getExam']);
Route::get('get-plan', [App\Http\Controllers\Bible\BoardController::class, 'getPlan']);
Route::get('get-exam-codes', [App\Http\Controllers\Bible\BoardController::class, 'getExamCodes']);
Route::get('get-exam-dates', [App\Http\Controllers\Bible\BoardController::class, 'getExamDate']);

Route::get('dashboard', [App\Http\Controllers\Bible\DashboardController::class, 'index']);
Route::get('get-today-subscribe', [App\Http\Controllers\Bible\DashboardController::class, 'getTodaySubscription'] );
Route::get('get-last-whatsapp', [App\Http\Controllers\Bible\DashboardController::class, 'getLastMsgDetail'] );
Route::get('material/dashboard', [App\Http\Controllers\Bible\MaterialController::class, 'index']);


//dailyquote
Route::get('material/dailyquote', [App\Http\Controllers\Bible\MaterialController::class, 'dailyquoteindex']);
Route::get('material/dailyquote/entry', [App\Http\Controllers\Bible\MaterialController::class, 'dailyquotecreate']);
Route::post('material/dailyquote/store', [App\Http\Controllers\Bible\MaterialController::class, 'dailyquotestore']);
Route::get('material/dailyquote/edit/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailyquoteedit']);
Route::post('material/dailyquote/update/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailyquoteupdate']);

//dailysermon
Route::get('material/dailysermon', [App\Http\Controllers\Bible\MaterialController::class, 'dailysermonindex']);
Route::get('material/dailysermon/entry', [App\Http\Controllers\Bible\MaterialController::class, 'dailysermoncreate']);
Route::post('material/dailysermon/store', [App\Http\Controllers\Bible\MaterialController::class, 'dailysermonstore']);
Route::get('material/dailysermon/edit/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailysermonedit']);
Route::post('material/dailysermon/update/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailysermonupdate']);

//dailysaint
Route::get('material/dailysaint', [App\Http\Controllers\Bible\MaterialController::class, 'dailysaintindex']);
Route::get('material/dailysaint/entry', [App\Http\Controllers\Bible\MaterialController::class, 'dailysaintcreate']);
Route::post('material/dailysaint/store', [App\Http\Controllers\Bible\MaterialController::class, 'dailysaintstore']);
Route::get('material/dailysaint/edit/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailysaintedit']);
Route::post('material/dailysaint/update/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailysaintupdate']);

//dailygood
Route::get('material/dailygood', [App\Http\Controllers\Bible\MaterialController::class, 'dailygoodindex']);
Route::get('material/dailygood/entry', [App\Http\Controllers\Bible\MaterialController::class, 'dailygoodcreate']);
Route::post('material/dailygood/store', [App\Http\Controllers\Bible\MaterialController::class, 'dailygoodstore']);
Route::get('material/dailygood/edit/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailygoodedit']);
Route::post('material/dailygood/update/{id}', [App\Http\Controllers\Bible\MaterialController::class, 'dailygoodupdate']);

//LIVE ONLINE EXAM
Route::get('online/dashboard', [App\Http\Controllers\Bible\OnlineDashboardController::class, 'index']);
Route::get('online/code/view', [App\Http\Controllers\Bible\OnlineExamController::class, 'index']);
Route::get('online/code/create', [App\Http\Controllers\Bible\OnlineExamController::class, 'create']);
Route::post('online/code/store', [App\Http\Controllers\Bible\OnlineExamController::class, 'store']);
Route::get('online/code/edit/{code}', [App\Http\Controllers\Bible\OnlineExamController::class, 'edit']);
Route::post('online/code/update', [App\Http\Controllers\Bible\OnlineExamController::class, 'update']);

//LIVE ONLINE EXAM QUESTION
Route::get('online/question/view/one', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'index']);
Route::get('online/question/view/two', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'viewTwo']);
Route::get('online/question/view/print', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'viewPrint']);
Route::get('online/question/getExamCodes', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'getExamCodes']);
Route::get('online/question/create/{code}/{langCode}', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'create']);
Route::post('online/question/store', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'store']);
Route::get('online/question/edit/{code}', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'edit']);
Route::post('online/question/update', [App\Http\Controllers\Bible\OnlineQuestionController::class, 'update']);

//USER
Route::get('user/dashboard', [App\Http\Controllers\Bible\UserController::class, 'index']);
Route::get('user/chart', [App\Http\Controllers\Bible\UserController::class, 'getLastDaysData']);
Route::get('user/today', [App\Http\Controllers\Bible\UserController::class, 'getTodayUser']);
Route::get('user/today/download', [App\Http\Controllers\Bible\UserController::class, 'downloadTodayUser']);
Route::get('user/date/one', [App\Http\Controllers\Bible\UserController::class, 'viewDateOne']);
Route::get('user/date/two', [App\Http\Controllers\Bible\UserController::class, 'viewDateTwo']);
Route::get('user/date/download', [App\Http\Controllers\Bible\UserController::class, 'downloadDateUser']);
Route::get('user/date/exist/one', [App\Http\Controllers\Bible\UserController::class, 'viewDateExistingOne']);
Route::get('user/date/exist/two', [App\Http\Controllers\Bible\UserController::class, 'viewDateExistTwo']);
Route::get('user/date/exist/download', [App\Http\Controllers\Bible\UserController::class, 'downloadDateExistingUser']);


//DIGITAL MARKETING
Route::get('digital/dashboard', [App\Http\Controllers\Bible\DmDashboardController::class, 'index']);
Route::get('accounts/get-chart', [App\Http\Controllers\Bible\DmDashboardController::class, 'getAccountUsersData'] );
Route::get('digital/mongo/enquiry/one', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'index']);
Route::post('digital/mongo/enquiry/two', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'view']);
Route::get('digital/mongo/enquiry/register/one', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'registerindex']);
Route::post('digital/mongo/enquiry/register/two', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'registerview']);
Route::get('digital/mongo/enquiry/notregister/one', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'notregisterindex']);
Route::post('digital/mongo/enquiry/notregister/two', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'notregisterview']);
Route::get('digital/app/not/download/one', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'appindex']);
Route::post('digital/app/not/download/two', [App\Http\Controllers\Bible\MongoEnquiryController::class, 'appview']);

Route::get('digital/razor/failed/one', [App\Http\Controllers\Bible\DmPaidWebController::class, 'razorPayFailedOne']);
Route::post('digital/razor/failed/two', [App\Http\Controllers\Bible\DmPaidWebController::class, 'razorPayFailedTwo']);
Route::get('digital/app/failed/one', [App\Http\Controllers\Bible\DmPaidWebController::class, 'appFailedOne']);
Route::post('digital/app/failed/two', [App\Http\Controllers\Bible\DmPaidWebController::class, 'appFailedTwo']);


Route::get('digital/Whatsapp/send/one', [App\Http\Controllers\Bible\WhatsappSendController::class,'index'] );
Route::post('digital/Whatsapp/send/two', [App\Http\Controllers\Bible\WhatsappSendController::class,'sendData'] );
Route::get('digital/autoopen/view/one', [App\Http\Controllers\Bible\DmAutoOpenResultController::class,'index'] );
Route::get('digital/autoopen/view/two', [App\Http\Controllers\Bible\DmAutoOpenResultController::class,'viewTwo'] );

Route::get('digital/node-notification/send/one', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendOne']);
Route::post('digital/node-notification/send/two', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendTwo']);
Route::post('digital/node-notification/send/three', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendThree']);

Route::get('digital/node-whatsapp/send/one', [App\Http\Controllers\Bible\NodeWhatsappSendController::class,'sendOne']);
Route::post('digital/node-whatsapp/send/two', [App\Http\Controllers\Bible\NodeWhatsappSendController::class,'sendTwo']);
Route::post('digital/node-whatsapp/send/three', [App\Http\Controllers\Bible\NodeWhatsappSendController::class,'sendThree']);


//PLAN 
Route::get('plan/dashboard', [App\Http\Controllers\Bible\PlanDashboardController::class, 'index'])->name('
plan.dashboard');
Route::get('plan/get-chart', [App\Http\Controllers\Bible\PlanDashboardController::class, 'getPlanData']);
Route::get('plan/detail/view', [App\Http\Controllers\Bible\PlanController::class, 'index']);
Route::get('plan/detail/entry', [App\Http\Controllers\Bible\PlanController::class, 'create']);
Route::get('plan/detail/edit/{id}', [App\Http\Controllers\Bible\PlanController::class, 'edit']);
Route::post('plan/detail/store', [App\Http\Controllers\Bible\PlanController::class, 'store']);
Route::get('plan/detail/view-indv/{id}', [App\Http\Controllers\Bible\PlanAdController::class, 'viewIndividual']);
Route::get('plan/detail/status/{id}/{code}', [App\Http\Controllers\Bible\PlanController::class, 'changeStatus']);
Route::get('plan/detail/lbstatus/{id}/{code}', [App\Http\Controllers\Bible\PlanController::class, 'changeResultStatus']);
Route::post('plan/detail/update', [App\Http\Controllers\Bible\PlanController::class, 'update']);

Route::get('plan/subscribe/view/one', [App\Http\Controllers\Bible\PlanSubscribedUserController::class, 'index']);
Route::post('plan/subscribe/view/two', [App\Http\Controllers\Bible\PlanSubscribedUserController::class, 'view']);
Route::get('plan/subscribe/download/{planCode}', [App\Http\Controllers\Bible\PlanSubscribedUserController::class, 'downloadExcel']);
Route::get('plan/subscribe/view-all/{planCode}', [App\Http\Controllers\Bible\PlanSubscribeOpenController::class, 'view']);
Route::get('plan/subscribe/view-register/{planCode}', [App\Http\Controllers\Bible\PlanSubscribeOpenController::class, 'viewOne']);

Route::get('plan/exam/result/one', [App\Http\Controllers\Bible\PlanExamResultController::class, 'index']);
Route::post('plan/exam/result/two', [App\Http\Controllers\Bible\PlanExamResultController::class, 'viewResult']);
Route::get('plan/exam/result/individual/{planCode}/{examCode}/{userCode}/{examType}', [App\Http\Controllers\Bible\PlanExamResultController::class, 'viewIndividual']);
Route::get('plan/exam/result/excel/{planCode}/{examCode}/{examType}/{examDate}', [App\Http\Controllers\Bible\PlanExamResultController::class, 'downloadExcel']);

Route::get('plan/detail/ad/{id}', [App\Http\Controllers\Bible\PlanAdController::class, 'index']);
Route::get('plan/ad/entry/two', [App\Http\Controllers\Bible\PlanAdController::class, 'viewTwo']);
Route::post('plan/ad/entry/store', [App\Http\Controllers\Bible\PlanAdController::class, 'store']);

//PLAN EXAM
Route::get('plan/exam/view/one', [App\Http\Controllers\Bible\PlanExamController::class, 'index'] );
Route::get('plan/exam/view/two', [App\Http\Controllers\Bible\PlanExamController::class, 'viewTwo']);
Route::get('plan/exam/view/two-direct/{code}', [App\Http\Controllers\Bible\PlanExamController::class, 'viewTwoDirect'] );
Route::get('plan/exam/edit/{planCode}/{examType}/{examId}', [App\Http\Controllers\Bible\PlanExamController::class, 'edit']);
Route::get('plan/exam/add/{planCode}', [App\Http\Controllers\Bible\PlanExamController::class, 'add']);
Route::post('plan/exam/update', [App\Http\Controllers\Bible\PlanExamController::class, 'update']);
Route::post('plan/exam/store', [App\Http\Controllers\Bible\PlanExamController::class, 'store']);

//PLAN REGISTERED USERS
Route::get('plan/reg-user/one', [App\Http\Controllers\Bible\PlanRegisterUserController::class, 'index']);
Route::get('plan/reg-user/two', [App\Http\Controllers\Bible\PlanRegisterUserController::class, 'viewUser'] );
Route::get('plan/reg-user/chart', [App\Http\Controllers\Bible\PlanRegisterUserController::class, 'getChartUserData']);

//NOTIFICATION DASHBOARD
Route::get('notification/dashboard', [App\Http\Controllers\Bible\NotificationDashboardController::class, 'index'] );
Route::get('notification/get-chart', [App\Http\Controllers\Bible\NotificationDashboardController::class, 'getNotificationUsersData']);

//EXAM INSTRUCTION
Route::get('plan/instr/view/one', [App\Http\Controllers\Bible\ExamInstructionController::class, 'index'] );
Route::get('plan/instr/view/two', [App\Http\Controllers\Bible\ExamInstructionController::class, 'viewTwo']);
Route::get('plan/instr/edit/{planCode}/{lnCode}/{exType}/{insId}', [App\Http\Controllers\Bible\ExamInstructionController::class, 'edit'] );
Route::post('plan/instr/update', [App\Http\Controllers\Bible\ExamInstructionController::class, 'update'] );
Route::get('plan/instr/add', [App\Http\Controllers\Bible\ExamInstructionController::class, 'add'] );
Route::post('plan/instr/store', [App\Http\Controllers\Bible\ExamInstructionController::class, 'store'] );

//SLIDER DETAIL
Route::get('slider/view', [App\Http\Controllers\Bible\SliderController::class, 'index'] );
Route::get('slider/edit/{imgCode}', [App\Http\Controllers\Bible\SliderController::class, 'edit'] );
Route::post('slider/update', [App\Http\Controllers\Bible\SliderController::class, 'update']);
Route::get('slider/create', [App\Http\Controllers\Bible\SliderController::class, 'create'] );
Route::post('slider/store', [App\Http\Controllers\Bible\SliderController::class, 'store']);

//SCHEDULED EXAM
Route::get('schedule/dashboard', [App\Http\Controllers\Bible\ScheduleDashboardController::class, 'index']);
Route::get('schedule/chart', [App\Http\Controllers\Bible\ScheduleDashboardController::class, 'getFreeUsersData'] );

//SCHEDULED EXAM
Route::get('schedule/code/view', [App\Http\Controllers\Bible\ScheduleExamController::class, 'index']);
Route::get('schedule/code/create', [App\Http\Controllers\Bible\ScheduleExamController::class, 'create']);
Route::post('schedule/code/store', [App\Http\Controllers\Bible\ScheduleExamController::class, 'store'] );
Route::get('schedule/code/edit/{code}', [App\Http\Controllers\Bible\ScheduleExamController::class, 'edit']);
Route::post('schedule/code/update', [App\Http\Controllers\Bible\ScheduleExamController::class, 'update']);

//SCHEDULED EXAM QUESTION
Route::get('schedule/question/view/one', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'index'] );
Route::get('schedule/question/view/two', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'viewTwo']);
Route::get('schedule/question/view/print', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'viewPrint'] );
Route::get('schedule/question/getExamCodes', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'getExamCodes'] );
Route::get('schedule/question/create/{code}/{langCode}', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'create'] );
Route::post('schedule/question/store', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'store']);
Route::get('schedule/question/edit/{code}', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'edit'] );
Route::post('schedule/question/update', [App\Http\Controllers\Bible\ScheduleExamQuestionController::class, 'update'] );

//NOTIFICATION
Route::get('notification/send/one', [App\Http\Controllers\Bible\PushNotificationController::class, 'index']);
Route::post('notification/send/two', [App\Http\Controllers\Bible\PushNotificationController::class, 'viewTwo'] );
Route::post('notification/send/three', [App\Http\Controllers\Bible\PushNotificationController::class, 'sendNotification'] );
Route::get('whatsapp-send-new', [App\Http\Controllers\Bible\NotifyRegisterController::class, 'dataSend'] );



//NOTIFICATION

Route::get('notification/send/dashboard', [App\Http\Controllers\Bible\PushNotificationController::class, 'index'] );

//PLAN OPEN ALL
Route::get('enquiry/all/view', 'Bible\PlanOpenController@viewOne');
Route::get('enquiry/all/add', 'Bible\PlanOpenController@viewStore');
//WHATSAPP USERS
Route::get('whatsapp/view/one', [App\Http\Controllers\Bible\DmWhatsappController::class,'index']);
Route::post('whatsapp/view/two',  [App\Http\Controllers\Bible\DmWhatsappController::class,'getDetail']);
Route::get('whatsapp/view/image',  [App\Http\Controllers\Bible\DmWhatsappController::class,'viewImage']);
Route::post('whatsapp/send-reply',  [App\Http\Controllers\Bible\DmWhatsappController::class,'sendReply']);

Route::get('whatsapp/send/individual/one', [App\Http\Controllers\Bible\DmWhatsappAppController::class,'index']);
Route::post('whatsapp/send/individual/two', [App\Http\Controllers\Bible\DmWhatsappAppController::class,'sendMessage']);

//DAILY TASK APPEARED USERS
Route::get('digital/user/view', [App\Http\Controllers\Bible\DmUserController::class,'index']);
Route::post('digital/user/get-detail', [App\Http\Controllers\Bible\DmUserController::class,'getDetail']);
Route::post('digital/user/get-plan-detail',  [App\Http\Controllers\Bible\DmUserController::class,'getPlanDetail']);
Route::post('digital/user/get-plan-result',  [App\Http\Controllers\Bible\DmUserController::class,'getPlanResults']);

Route::get('whatsapp/may-26-exam', [App\Http\Controllers\Bible\DmNewWhatsappController::class,'sendMessage']);
Route::get('digital/paid/check', [App\Http\Controllers\Bible\DmEnquiryController::class,'viewPending'] );
Route::get('notify/one', [App\Http\Controllers\Bible\NotifyController::class,'index'] );


//30 days exam
Route::get('challenge/exam/view-two', [App\Http\Controllers\Bible\ChallengeController::class,'viewTwo']);


Route::get('notify/one', [App\Http\Controllers\Bible\NotifyController::class,'index'] );

/*Route::get('exams/dashboard', [App\Http\Controllers\Bible\ExamDashboardController::class,'index'] );
// firebase 
Route::get('exams/fb-result', [App\Http\Controllers\Bible\FirebaseExamResultController::class,'selectPlan']);
// TO COMPARE SCHEDULE WITH EXAM RESULT
Route::get('exams/result-compare', [App\Http\Controllers\Bible\ExamCheckResultController::class,'checkPlan']);
Route::get('exams/check-result', [App\Http\Controllers\Bible\ExamCheckResultController::class,'compareExamResult']);

// TO DISQUALIFY USERS
Route::get('bible/exams/disqualify', [App\Http\Controllers\Bible\DisqualifiedController::class,'viewOne']);
Route::get('bible/exams/disqualify-result', [App\Http\Controllers\Bible\DisqualifiedController::class,'viewTwo']);
//TO AJAX CALL TO UPDATE USERS DATA
Route::post('/toupdate-skipped', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateSuser']);
Route::post('/toupdate-missed', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateMuser']);
Route::post('/toupdate-nattend', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateNAuser']);*/


//log details
Route::get('logdetails/adminwise', [App\Http\Controllers\Bible\LogController::class,'adminwiseindex']);
Route::get('logdetails/userwise', [App\Http\Controllers\Bible\LogController::class,'userwiseindex']);
Route::get('logdetails/adminwise/viewadmin', [App\Http\Controllers\Bible\LogController::class,'viewadmin']);
Route::post('logdetails/adminwise/viewuser', [App\Http\Controllers\Bible\LogController::class,'viewuser']);
// Route::get('logdetails/adminwise', 'Aspirant\LogController@adminwiseindex');
// Route::get('logdetails/userwise', 'Aspirant\LogController@userwiseindex');
// Route::get('logdetails/adminwise/viewadmin', 'Aspirant\LogController@viewadmin');
// Route::post('logdetails/adminwise/viewuser', 'Aspirant\LogController@viewuser');


Route::get('notify/one', [App\Http\Controllers\Bible\NotifyController::class,'index'] );

/*Route::get('exams/dashboard', [App\Http\Controllers\Bible\ExamDashboardController::class,'index'] );
// firebase 
Route::get('exams/fb-result', [App\Http\Controllers\Bible\FirebaseExamResultController::class,'selectPlan']);
// TO COMPARE SCHEDULE WITH EXAM RESULT
Route::get('exams/result-compare', [App\Http\Controllers\Bible\ExamCheckResultController::class,'checkPlan']);
Route::get('exams/check-result', [App\Http\Controllers\Bible\ExamCheckResultController::class,'compareExamResult']);

// TO DISQUALIFY USERS
Route::get('bible/exams/disqualify', [App\Http\Controllers\Bible\DisqualifiedController::class,'viewOne']);
Route::get('bible/exams/disqualify-result', [App\Http\Controllers\Bible\DisqualifiedController::class,'viewTwo']);
//TO AJAX CALL TO UPDATE USERS DATA
Route::post('/toupdate-skipped', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateSuser']);
Route::post('/toupdate-missed', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateMuser']);
Route::post('/toupdate-nattend', [App\Http\Controllers\Bible\DisqualifiedController::class,'updateNAuser']);*/


//log details
Route::get('logdetails/adminwise', [App\Http\Controllers\Bible\LogController::class,'adminwiseindex']);
Route::get('logdetails/userwise', [App\Http\Controllers\Bible\LogController::class,'userwiseindex']);
Route::get('logdetails/adminwise/viewadmin', [App\Http\Controllers\Bible\LogController::class,'viewadmin']);
Route::post('logdetails/adminwise/viewuser', [App\Http\Controllers\Bible\LogController::class,'viewuser']);
// Route::get('logdetails/adminwise', 'Aspirant\LogController@adminwiseindex');
// Route::get('logdetails/userwise', 'Aspirant\LogController@userwiseindex');
// Route::get('logdetails/adminwise/viewadmin', 'Aspirant\LogController@viewadmin');
// Route::post('logdetails/adminwise/viewuser', 'Aspirant\LogController@viewuser');


//Dashboard Material
Route::get('dashboard/material', [App\Http\Controllers\Bible\DashboardMaterialController::class, 'index']);
Route::get('dashboard/material/entry', [App\Http\Controllers\Bible\DashboardMaterialController::class, 'dashboardMaterialcreate']);
Route::post('dashboard/material/storeUpdate', [App\Http\Controllers\Bible\DashboardMaterialController::class, 'dashMaterialStoreUpdate']);
Route::get('dashboard/material/edit/{id}', [App\Http\Controllers\Bible\DashboardMaterialController::class, 'dashboardMaterialedit']);
Route::post('dashboard/material/update/{id}', [App\Http\Controllers\Bible\DashboardMaterialController::class, 'dailygoodupdate']);

//Prayer Material
Route::get('prayer/material', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'index']);
Route::get('prayer/material/entry', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'dashboardMaterialcreate']);
Route::post('prayer/material/storeUpdate', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'dashMaterialStoreUpdate']);
Route::get('prayer/material/edit/{id}', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'edit']);
Route::post('prayer/material/update/{id}', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'dailygoodupdate']);

Route::get('dashboard/materials/{type}', [App\Http\Controllers\Bible\PrayerMaterialController::class, 'getMaterials']);

//Node - Push Notification - 08/2/25 - Vasanth
Route::get('digital/node-notification/send/one', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendOne']);
Route::post('digital/node-notification/send/two', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendTwo']);
Route::post('digital/node-notification/send/three', [App\Http\Controllers\Bible\NodePushNotificationController::class,'sendThree']);


//whatsapp view -for womens day
Route::get('digital/whatsapp/view/one', [App\Http\Controllers\Bible\WhatsappViewController::class,'index']);
Route::get('digital/whatsapp/view/get-last-whatsapp', [App\Http\Controllers\Bible\WhatsappViewController::class,'getLastMsgDetail']);
Route::get('digital/whatsapp/view/get-ind-whatsapp', [App\Http\Controllers\Bible\WhatsappViewController::class,'getIndMsgDetail']);
Route::post('digital/whatsapp/view/send-reply', [App\Http\Controllers\Bible\WhatsappViewController::class,'sendReply']);

Route::get('plan/get-summary', [App\Http\Controllers\Bible\ExamSummaryController::class,'sendNotification']);

//LENT DAY
Route::get('lent-day/compare-results', [App\Http\Controllers\Bible\LentDayCompareController::class,'index']);
Route::get('lent-day/move-results', [App\Http\Controllers\Bible\LentDayCompareController::class,'changeAnswers']);
Route::get('lent-day/csi-move-results', [App\Http\Controllers\Bible\LentDayCompareController::class,'changeAnswersCSI']);