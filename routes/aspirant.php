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

Route::get('dashboard', 'Aspirant\DashboardController@index');
Route::get('bookback/view', 'Aspirant\BookBackController@index');
Route::get('get-today-subscribe', 'Aspirant\DashboardController@getTodaySubscription');
Route::get('get-last-whatsapp', [App\Http\Controllers\Aspirant\DashboardController::class, 'getLastMsgDetail'] );
Route::post('getuser-coupon', [App\Http\Controllers\Aspirant\PlanOpenController::class, 'getCoupon'] );
Route::get('user-chart', [App\Http\Controllers\Aspirant\DashboardController::class, 'getLastDaysData']);
Route::get('register-wrong-users', [App\Http\Controllers\Aspirant\RegisterWrongController::class, 'index']);
Route::get('ipl-marks', [App\Http\Controllers\Aspirant\IplController::class, 'index']);
Route::get('ipl-not-register-users', [App\Http\Controllers\Aspirant\IplRegisterController::class, 'index']);
Route::get('ipl-register-users', [App\Http\Controllers\Aspirant\IplRegisterController::class, 'registeredUser']);

//COMMON
Route::get('get-exam', 'Aspirant\BoardController@getExam');
Route::get('get-subject', 'Aspirant\BoardController@getSubject');
Route::get('get-chapter', 'Aspirant\BoardController@getChapter');
Route::get('get-exam-codes', 'Aspirant\BoardController@getExamCodes');
Route::get('get-general-subject', 'Aspirant\GeneralChapterController@getGeneralSubject');
Route::get('get-general-chapter', 'Aspirant\GeneralChapterController@getGeneralChapter');
Route::get('get-general-old-subject', 'Aspirant\GeneralChapterOldController@getGeneralOldSubject');
Route::get('get-general-old-chapter', 'Aspirant\GeneralChapterOldController@getGeneralOldChapter');

//QUESTION MOVE IN THE SAME DATABASE
Route::get('plan/question/same/move/one', [App\Http\Controllers\Aspirant\QuestionMoveSameController::class, 'index']);
Route::post('plan/question/same/move/two', [App\Http\Controllers\Aspirant\QuestionMoveSameController::class, 'moveOne']);
Route::get('get-direct-exam-codes', [App\Http\Controllers\Aspirant\QuestionMoveSameController::class, 'getExamCodes']);

Route::get('user/dashboard', 'Aspirant\UserController@index');
Route::get('user/chart', 'Aspirant\UserController@getLastDaysData');
Route::get('user/today', 'Aspirant\UserController@getTodayUser');
Route::get('user/today/download', 'Aspirant\UserController@downloadTodayUser');
Route::get('user/date/one', 'Aspirant\UserController@viewDateOne');
Route::get('user/date/two', 'Aspirant\UserController@viewDateTwo');
Route::get('user/date/download', 'Aspirant\UserController@downloadDateUser');
Route::get('user/date/exist/one', 'Aspirant\UserController@viewDateExistingOne');
Route::get('user/date/exist/two', 'Aspirant\UserController@viewDateExistTwo');
Route::get('user/date/exist/download', 'Aspirant\UserController@downloadDateExistingUser');

//SCHEDULED EXAM
Route::get('schedule/dashboard', 'Aspirant\ScheduleDashboardController@index');
Route::get('schedule/chart', 'Aspirant\ScheduleDashboardController@getFreeUsersData');

Route::get('schedule/user/change-date-one', 'Aspirant\ScheduleUserController@index');
Route::get('schedule/user/change-date-two', 'Aspirant\ScheduleUserController@changeDateView');
Route::post('schedule/user/change-date-three', 'Aspirant\ScheduleUserController@changeDate');

Route::get('schedule/user/date/one', 'Aspirant\ScheduleUserController@viewDateOne');
Route::get('schedule/user/date/two', 'Aspirant\ScheduleUserController@viewDateTwo');

Route::get('schedule/reg-user/one', 'Aspirant\ScheduleRegUserController@index');
Route::get('schedule/reg-user/two', 'Aspirant\ScheduleRegUserController@viewUser');
Route::get('schedule/reg-user/chart', 'Aspirant\ScheduleRegUserController@getChartUserData');


Route::get('schedule/result/one', 'Aspirant\ScheduleResultController@index');
Route::post('schedule/result/two', 'Aspirant\ScheduleResultController@viewResult');
Route::get('schedule/result/getPlan', 'Aspirant\ScheduleResultController@getPlan');
Route::get('schedule/result/getExamDates', 'Aspirant\ScheduleResultController@getExamDate');
Route::get('schedule/result/individual/{planCode}/{examCode}/{userCode}', 'Aspirant\ScheduleResultController@viewIndividualResult');
Route::get('schedule/result/download/{planCode}/{examCode}', 'Aspirant\ScheduleResultController@downloadExcel');

//SCHEDULED EXAM
Route::get('schedule/code/view', 'Aspirant\ScheduleExamController@index');
Route::get('schedule/code/create', 'Aspirant\ScheduleExamController@create');
Route::post('schedule/code/store', 'Aspirant\ScheduleExamController@store');
Route::get('schedule/code/edit/{code}', 'Aspirant\ScheduleExamController@edit');
Route::post('schedule/code/update', 'Aspirant\ScheduleExamController@update');

//SCHEDULED EXAM QUESTION
Route::get('schedule/question/view/one', 'Aspirant\ScheduleExamQuestionController@index');
Route::get('schedule/question/view/two', 'Aspirant\ScheduleExamQuestionController@viewTwo');
Route::get('schedule/question/view/print', 'Aspirant\ScheduleExamQuestionController@viewPrint');
Route::get('schedule/question/getExamCodes', 'Aspirant\ScheduleExamQuestionController@getExamCodes');
Route::get('schedule/question/create/{code}/{langCode}', 'Aspirant\ScheduleExamQuestionController@create');
Route::post('schedule/question/store', 'Aspirant\ScheduleExamQuestionController@store');
Route::get('schedule/question/edit/{code}', 'Aspirant\ScheduleExamQuestionController@edit');
Route::post('schedule/question/update', 'Aspirant\ScheduleExamQuestionController@update');

Route::get('schedule/question/new-edit', 'Aspirant\ScheduleExamEditController@index');

//SCHEDULE EXAM CUMULATIVE RESULTS
Route::get('schedule/cumulative/one', 'Aspirant\ScheduleCumulativeController@index');
Route::post('schedule/cumulative/two', 'Aspirant\ScheduleCumulativeController@viewResult');
Route::get('schedule/cumulative/download/{planCode}', 'Aspirant\ScheduleCumulativeController@downloadResult');

//CHECK EXAM
Route::get('schedule/exam/check/one', 'Aspirant\ScheduleExamCheckController@index');
Route::post('schedule/exam/check/two', 'Aspirant\ScheduleExamCheckController@checkExamAll');


//LIVE ONLINE EXAM
Route::get('online/dashboard', 'Aspirant\OnlineDashboardController@index');

//LIVE ONLINE EXAM
Route::get('online/code/view', 'Aspirant\OnlineExamController@index');
Route::get('online/code/create', 'Aspirant\OnlineExamController@create');
Route::post('online/code/store', 'Aspirant\OnlineExamController@store');
Route::get('online/code/edit/{code}', 'Aspirant\OnlineExamController@edit');
Route::post('online/code/update', 'Aspirant\OnlineExamController@update');

//LIVE ONLINE EXAM QUESTION
Route::get('online/question/view/one', 'Aspirant\OnlineQuestionController@index');
Route::get('online/question/view/two', 'Aspirant\OnlineQuestionController@viewTwo');
Route::get('online/question/view/print', 'Aspirant\OnlineQuestionController@viewPrint');
Route::get('online/question/getExamCodes', 'Aspirant\OnlineQuestionController@getExamCodes');
Route::get('online/question/create/{code}/{langCode}', 'Aspirant\OnlineQuestionController@create');
Route::post('online/question/store', 'Aspirant\OnlineQuestionController@store');
Route::get('online/question/edit/{code}', 'Aspirant\OnlineQuestionController@edit');
Route::post('online/question/update', 'Aspirant\OnlineQuestionController@update');

//DAILY TASK
Route::get('daily/dashboard', 'Aspirant\DailyDashboardController@index');

//DAILY TASK CODE
Route::get('daily/code/view', 'Aspirant\DailyExamController@index');
Route::get('daily/code/create', 'Aspirant\DailyExamController@create');
Route::post('daily/code/store', 'Aspirant\DailyExamController@store');
Route::get('daily/code/edit/{code}', 'Aspirant\DailyExamController@edit');
Route::post('daily/code/update', 'Aspirant\DailyExamController@update');

//DAILY TASK EXAM QUESTION
Route::get('daily/question/view/one', 'Aspirant\DailyQuestionController@index');
Route::get('daily/question/view/two', 'Aspirant\DailyQuestionController@viewTwo');
Route::get('daily/question/view/print', 'Aspirant\DailyQuestionController@viewPrint');
Route::get('daily/question/getExamCodes', 'Aspirant\DailyQuestionController@getExamCodes');
Route::get('daily/question/create/{code}/{langCode}', 'Aspirant\DailyQuestionController@create');
Route::post('daily/question/store', 'Aspirant\DailyQuestionController@store');
Route::get('daily/question/edit/{code}', 'Aspirant\DailyQuestionController@edit');
Route::post('daily/question/update', 'Aspirant\DailyQuestionController@update');

//QUESTION MOVE
Route::get('question/move/one', 'Aspirant\QuestionMoveController@index');
Route::get('question/move/get-old-code', 'Aspirant\QuestionMoveController@getExamCode');
Route::post('question/move/two', 'Aspirant\QuestionMoveController@viewOne');
Route::post('question/move/three', 'Aspirant\QuestionMoveController@moveQuestion');

//PLAN DASHBOARD
Route::get('plan/dashboard', 'Aspirant\PlanDashboardController@index');
Route::get('plan/get-chart', 'Aspirant\PlanDashboardController@getPlanData');

//PLAN
Route::get('plan/detail/view', 'Aspirant\PlanController@index');
Route::get('plan/detail/entry', 'Aspirant\PlanController@create');
Route::get('plan/detail/edit/{id}', 'Aspirant\PlanController@edit');
Route::post('plan/detail/store', 'Aspirant\PlanController@store');
Route::get('plan/detail/view-indv/{id}', 'Aspirant\PlanAdController@viewIndividual');
Route::get('plan/detail/status/{id}/{code}', 'Aspirant\PlanController@changeStatus');
Route::get('plan/detail/lbstatus/{id}/{code}', 'Aspirant\PlanController@changeResultStatus');
Route::post('plan/detail/update', 'Aspirant\PlanController@update');

//PLAN ADVERTISEMENT
Route::get('plan/detail/ad/{id}', 'Aspirant\PlanAdController@index');
Route::post('plan/ad/entry/two', 'Aspirant\PlanAdController@viewTwo');
Route::post('plan/ad/entry/store', 'Aspirant\PlanAdController@store');

//PLAN EXAM
Route::get('plan/exam/view/one', 'Aspirant\PlanExamController@index');
Route::get('plan/exam/view/two', 'Aspirant\PlanExamController@viewTwo');
Route::get('plan/exam/view/two-direct/{code}', 'Aspirant\PlanExamController@viewTwoDirect');
Route::get('plan/exam/edit/{planCode}/{examType}/{examId}', 'Aspirant\PlanExamController@edit');
Route::get('plan/exam/add/{planCode}', 'Aspirant\PlanExamController@add');
Route::post('plan/exam/update', 'Aspirant\PlanExamController@update');
Route::post('plan/exam/store', 'Aspirant\PlanExamController@store');

//EXAM INSTRUCTION
Route::get('plan/instr/view/one', 'Aspirant\ExamInstructionController@index');
Route::get('plan/instr/view/two', 'Aspirant\ExamInstructionController@viewTwo');
Route::get('plan/instr/edit/{ctCode}/{exCode}/{exType}/{insId}', 'Aspirant\ExamInstructionController@edit');
Route::post('plan/instr/update', 'Aspirant\ExamInstructionController@update');
Route::get('plan/instr/add', 'Aspirant\ExamInstructionController@add');
Route::post('plan/instr/store', 'Aspirant\ExamInstructionController@store');

//PLAN SUBSCRIPTION
Route::get('plan/subscribe/view/one', 'Aspirant\PlanSubscribedUserController@index');
Route::post('plan/subscribe/view/two', 'Aspirant\PlanSubscribedUserController@view');
Route::get('plan/subscribe/download/{planCode}', 'Aspirant\PlanSubscribedUserController@downloadExcel');
Route::get('plan/subscribe/view-all/{planCode}', 'Aspirant\PlanSubscribeOpenController@view');
Route::get('plan/subscribe/view-register/{planCode}', 'Aspirant\PlanSubscribeOpenController@viewOne');

Route::get('enquiry', 'Aspirant\PlanSubscribeOpenController@viewCampaign');
Route::get('enquiry_view', 'Aspirant\PlanSubscriptionManualController@view');

//PLAN RENEWAL
Route::get('plan/renew/entry', 'Aspirant\PlanRenewController@viewOne');
Route::get('plan/renew/store', 'Aspirant\PlanRenewController@store');

//PLAN REGISTERED USERS
Route::get('plan/reg-user/one', 'Aspirant\PlanRegisterUserController@index');
Route::get('plan/reg-user/two', 'Aspirant\PlanRegisterUserController@viewUser');
Route::get('plan/reg-user/chart', 'Aspirant\PlanRegisterUserController@getChartUserData');

//PLAN NOT REGISTERED USERS
Route::get('plan/not-reg-user/viewOne', 'Aspirant\PlanRegisterUserController@notRegisterOne');
Route::get('plan/not-reg-user/viewTwo', 'Aspirant\PlanRegisterUserController@notRegisterTwo');
Route::get('plan/not-reg-user/download/{planCode}/{examCode}/{examType}', 'Aspirant\PlanRegisterUserController@downloadNotExcel');

//PLAN NOTIFICATION
Route::get('plan/notify/one', 'Aspirant\PlanNotificationController@index');
Route::get('plan/notify/two', 'Aspirant\PlanNotificationController@viewUser');

//PLAN RESULT
Route::get('plan/exam/result/one', 'Aspirant\PlanExamResultController@index');
Route::post('plan/exam/result/two', 'Aspirant\PlanExamResultController@viewResult');
Route::get('plan/exam/result/individual/{planCode}/{examCode}/{userCode}/{examType}', 'Aspirant\PlanExamResultController@viewIndividual');
Route::get('plan/exam/result/excel/{planCode}/{examCode}/{examType}/{examDate}', 'Aspirant\PlanExamResultController@downloadExcel');


//ACCOUNTS
Route::get('accounts/dashboard', 'Aspirant\AccountsController@index');
Route::get('accounts/get-chart', 'Aspirant\AccountsController@getAccountUsersData');

//PAID USERS
Route::get('accounts/plan/user/one', 'Aspirant\PaidUserController@index');
Route::post('accounts/plan/user/two', 'Aspirant\PaidUserController@view');
Route::get('accounts/plan/user/download/{planCode}', 'Aspirant\PaidUserController@downloadPaidUser');
Route::get('plan/users_list/{id}', [App\Http\Controllers\Aspirant\ExamUsersController::class,'planUserLists']);

//TRANSACTION DETAILS
Route::get('accounts/transaction/one', 'Aspirant\AccountsTransactionController@index');
Route::post('accounts/transaction/two', 'Aspirant\AccountsTransactionController@view');
Route::get('accounts/transaction/download/{planCode}', 'Aspirant\AccountsTransactionController@downloadPaidUser');

//RAZOR PAY
Route::get('accounts/razor/one', 'Aspirant\AccountsRazorController@index');
Route::get('accounts/razor/two', 'Aspirant\AccountsRazorController@view');

Route::get('accounts/razor/check/one', 'Aspirant\AccountsRazorController@getRazorOne');
Route::get('accounts/razor/check/two', 'Aspirant\AccountsRazorController@getRazorTwo');
Route::get('accounts/razor/capture/{payId}', 'Aspirant\AccountsRazorController@storeCapture');


//NOTIFICATION
Route::get('notification/send/one', 'Aspirant\PushNotificationController@index');
Route::post('notification/send/two', 'Aspirant\PushNotificationController@viewTwo');
Route::post('notification/send/three', 'Aspirant\PushNotificationController@sendNotification');



//NOTIFICATION OPEN
Route::get('notification/open/one', 'Aspirant\PushOpenNotificationController@index');
Route::post('notification/open/two', 'Aspirant\PushOpenNotificationController@view');

//NOTIFICATION DASHBOARD
Route::get('notification/dashboard', 'Aspirant\NotificationDashboardController@index');
Route::get('notification/get-chart', 'Aspirant\NotificationDashboardController@getNotificationUsersData');

//SLIDER DETAIL
Route::get('slider/view', 'Aspirant\SliderController@index');
Route::get('slider/edit/{imgCode}', 'Aspirant\SliderController@edit');
Route::post('slider/update', 'Aspirant\SliderController@update');
Route::get('slider/create', 'Aspirant\SliderController@create');
Route::post('slider/store', 'Aspirant\SliderController@store');

//PLAN OPEN
Route::get('enquiry/view', 'Aspirant\PlanSubscriptionManualController@index');
Route::get('enquiry/add', 'Aspirant\PlanSubscriptionManualController@store');

//PLAN OPEN ALL
Route::get('enquiry/all/view', 'Aspirant\PlanOpenController@viewOne');
Route::get('enquiry/all/add', 'Aspirant\PlanOpenController@viewStore');

//PLAN RESULT MOVE
Route::get('plan/result/move/one', 'Aspirant\PlanResultMoveController@index');
Route::get('plan/result/move/two', 'Aspirant\PlanResultMoveController@viewTwo');
Route::post('plan/result/move/three', 'Aspirant\PlanResultMoveController@moveResult');

//SHUFFLE
Route::get('test/exam', 'Aspirant\TestExamController@index');
Route::get('notification/indiv-send', 'Aspirant\PushSubscribeController@sendIndividual');

//Route::get('notification/leader', 'Aspirant\PushLeaderController@sendIndividual');
//Route::get('notification/leader-100', 'Aspirant\PushLeaderController@sendTop100');

//UNIVERSITY QUESTION CHECK
Route::get('question/check/one', 'Aspirant\QuestionCheckController@index');
Route::post('question/check/two', 'Aspirant\QuestionCheckController@check');

//IMAGE UPLOAD
Route::get('image/view', 'Aspirant\S3SampleController@index');
Route::post('image/upload', 'Aspirant\S3SampleController@imageUploadPost');
Route::get('test/excel', 'Aspirant\UserController@downloadToday');

//MATERIAL DASHBOARD
Route::get('material/dashboard', 'Aspirant\MaterialController@index');

//MATERIAL BOOK BACK QUESTION
Route::get('material/book/view/one', 'Aspirant\MaterialBookController@viewOne');
Route::get('material/book/view/two', 'Aspirant\MaterialBookController@viewTwo');
Route::get('material/book/view/pdf/{code}', 'Aspirant\MaterialBookController@viewPdf');

//MATERIAL GENERAL SUBJECT
Route::get('material/general/subject/entry', 'Aspirant\GeneralSubjectController@index');
Route::post('material/general/subject/store', 'Aspirant\GeneralSubjectController@store');
Route::get('material/general/subject/view/one', 'Aspirant\GeneralSubjectController@viewOne');
Route::get('material/general/subject/view/two', 'Aspirant\GeneralSubjectController@viewTwo');
Route::get('material/general/subject/edit/{gnCode}', 'Aspirant\GeneralSubjectController@edit');
Route::post('material/general/subject/update', 'Aspirant\GeneralSubjectController@update');

//MATERIAL GENERAL CHAPTER
Route::get('material/general/chapter/entry', 'Aspirant\GeneralChapterController@index');
Route::post('material/general/chapter/store', 'Aspirant\GeneralChapterController@store');
Route::get('material/general/chapter/view/one', 'Aspirant\GeneralChapterController@viewOne');
Route::get('material/general/chapter/view/two', 'Aspirant\GeneralChapterController@viewTwo');
Route::get('material/general/chapter/view/pdf/{transId}', 'Aspirant\GeneralChapterController@viewPdf');
Route::get('material/general/chapter/edit/{transId}', 'Aspirant\GeneralChapterController@edit');
Route::post('material/general/chapter/update', 'Aspirant\GeneralChapterController@update');

//MATERIAL GENERAL OLD CHAPTER
Route::get('material/general/chapter/old/entry', 'Aspirant\GeneralChapterOldController@index');
Route::post('material/general/chapter/old/store', 'Aspirant\GeneralChapterOldController@store');
Route::get('material/general/chapter/old/view/one', 'Aspirant\GeneralChapterOldController@viewOne');
Route::get('material/general/chapter/old/view/two', 'Aspirant\GeneralChapterOldController@viewTwo');
Route::get('material/general/chapter/old/view/pdf/{transId}', 'Aspirant\GeneralChapterOldController@viewPdf');
Route::get('material/general/chapter/old/edit/{transId}', 'Aspirant\GeneralChapterOldController@edit');
Route::post('material/general/chapter/old/update', 'Aspirant\GeneralChapterOldController@update');

//MATERIAL MODEL EXAM CODE
Route::get('material/model/code/view', 'Aspirant\MaterialModelController@index');
Route::get('material/model/code/create', 'Aspirant\MaterialModelController@create');
Route::post('material/model/code/store', 'Aspirant\MaterialModelController@store');
Route::get('material/model/code/edit/{code}', 'Aspirant\MaterialModelController@edit');
Route::post('material/model/code/update', 'Aspirant\MaterialModelController@update');

//DAILY CURRENT CATEGORY
Route::get('daily/current/category/entry','Aspirant\DailyCurrentCategoryController@entry');
Route::post('daily/current/category/store','Aspirant\DailyCurrentCategoryController@store');
Route::get('daily/current/category/view','Aspirant\DailyCurrentCategoryController@view');
Route::get('daily/current/category/edit/{catCode}','Aspirant\DailyCurrentCategoryController@edit');
Route::post('daily/current/category/update','Aspirant\DailyCurrentCategoryController@update');
Route::get('daily/current/category/status/{catCode}','Aspirant\DailyCurrentCategoryController@changeStatus');


//Daily Current Affairs Entry
Route::get('daily/current/entry','Aspirant\DailyCurrentController@entry');
Route::post('daily/current/store','Aspirant\DailyCurrentController@store');
Route::get('daily/current/view/one','Aspirant\DailyCurrentController@viewOne');
Route::post('daily/current/view/two','Aspirant\DailyCurrentController@viewTwo');
Route::post('daily/current/active/all','Aspirant\DailyCurrentController@activeAll');
Route::post('daily/current/in-active/all','Aspirant\DailyCurrentController@inactiveAll');
Route::get('daily/current/edit/{curCode}','Aspirant\DailyCurrentController@edit');
Route::get('daily/current/status/{curCode}','Aspirant\DailyCurrentController@changeStatus');
Route::post('daily/current/update','Aspirant\DailyCurrentController@update');
Route::post('daily/current/status-update','Aspirant\DailyCurrentController@statusUpdate');

//10 Questions Move
Route::get('question/move/code/one', 'Aspirant\QuestionMoveTestController@viewOne');
Route::post('question/move/code/two','Aspirant\QuestionMoveTestController@viewTwo');
Route::post('question/move/code/three','Aspirant\QuestionMoveTestController@viewThree');

//RAZORPAY PAYMENT REPLY
Route::get('payment/success', 'Aspirant\PaymentController@razorPayReply');

//DIGITAL MARKETING
Route::get('digital/dashboard', 'Aspirant\DmDashboardController@index');

//DIGITAL ENQUIRED USERS
Route::get('digital/enquiry/one', 'Aspirant\DmEnquiryController@index');
Route::post('digital/enquiry/two', 'Aspirant\DmEnquiryController@view');

//DIGITAL ENQUIRED PAID USERS
Route::get('digital/paid/one', 'Aspirant\DmEnquiryController@viewOnePaid');
Route::post('digital/paid/two', 'Aspirant\DmEnquiryController@viewTwoPaid');
Route::get('digital/paid/check', 'Aspirant\DmEnquiryController@viewPending');

//DIGITAL DAILY CURRENT AFFAIRS USERS
Route::get('digital/ca/one', 'Aspirant\DmDcAffairsController@viewOne');
Route::post('digital/ca/two', 'Aspirant\DmDcAffairsController@viewTwo');

//DAILY TASK APPEARED USERS
Route::get('digital/daily/exam/user', 'Aspirant\DmDailyExamUserController@index');
Route::get('digital/daily/exam/chart', 'Aspirant\DmDailyExamUserController@getDailyUserData');

//DAILY TASK APPEARED USERS
Route::get('digital/daily/exam/free-one', 'Aspirant\FreeDailyTaskReportController@viewOne');
Route::post('digital/daily/exam/free-report', 'Aspirant\FreeDailyTaskReportController@index');

//DAILY TASK APPEARED USERS
Route::get('digital/user/view', 'Aspirant\DmUserController@index');
Route::post('digital/user/get-detail', 'Aspirant\DmUserController@getDetail');
Route::post('digital/user/get-plan-detail', 'Aspirant\DmUserController@getPlanDetail');

Route::get('digital/multiple/user/view', 'Aspirant\DmMultipleUserController@index');
Route::post('digital/multiple/user/get-detail', 'Aspirant\DmMultipleUserController@getDetailMultiple');

Route::get('digital/Whatsapp/send/one', [App\Http\Controllers\Aspirant\WhatsappSendController::class,'index'] );
Route::post('digital/Whatsapp/send/two', [App\Http\Controllers\Aspirant\WhatsappSendController::class,'sendData'] );
Route::get('digital/Whatsapp/enquiry-detail', [App\Http\Controllers\Aspirant\WhatsappEnquiryController::class,'index'] );

Route::get('exam/question/check/one', [App\Http\Controllers\Aspirant\ExamQuestionCheckController::class,'index'] );
Route::get('exam/question/check/two', [App\Http\Controllers\Aspirant\ExamQuestionCheckController::class,'viewData'] );

Route::get('staff/dashboard', 'Aspirant\StaffController@dashboard');

//STAFF PANEL OPEN AND LOCK
Route::get('staff/state/one', 'Aspirant\StaffController@index');
Route::post('staff/state/two', 'Aspirant\StaffController@changeState');

//STAFF LOGIN DETAILS
Route::get('staff/login/one', 'Aspirant\StaffLoginController@index');
Route::post('staff/login/two', 'Aspirant\StaffLoginController@view');

//WORK FROM HOME DASHBOARD
Route::get('wfh/dashboard', 'Aspirant\WfhDashboardController@index');

//WORK ALLOCATION
Route::get('wfh/allocate/entry', 'Aspirant\WorkAllocationController@entry');
Route::post('wfh/allocate/store', 'Aspirant\WorkAllocationController@store');

Route::get('wfh/allocate/view/one', 'Aspirant\WorkAllocationController@viewOne');
Route::post('wfh/allocate/view/two', 'Aspirant\WorkAllocationController@viewTwo');

//MONTHLY CURRENT AFFAIRS
Route::get('monthly/current/entry', 'Aspirant\MonthlyCurrentController@entry');
Route::post('monthly/current/store', 'Aspirant\MonthlyCurrentController@store');

//USER EXCEL DETAILS
Route::get('guest/excel/view', 'Aspirant\UserExcelController@index');
//Route::get('guest/send/sms', 'Aspirant\UserExcelController@sendSms');
//Route::get('guest/send/note', 'Aspirant\UserExcelController@sendNote');

Route::get('guest/check-mail', 'Aspirant\MailOnlyController@sendMail');
Route::get('guest/send-ind-mail', 'Aspirant\MailOnlyController@sendINDMail');
Route::get('guest/womens-day-mail', 'Aspirant\MailOnlyController@sendWomensDayMail');

Route::get('guest/plan-change', 'Aspirant\TestExamController@changePlanDate');



Route::get('check-payment', 'Aspirant\TestLiveController@chechPayment');
Route::get('check-daily', 'Aspirant\TestLiveController@checkDaily');
Route::get('check-daily-notify', 'Aspirant\TestLiveController@checkDailyNotify');

Route::get('ivr-dashboard', 'Aspirant\IVRController@index');

//subjects
Route::get('subjects/', 'Aspirant\SubjectController@index');
Route::get('subjects/Add', 'Aspirant\SubjectController@add');
Route::post('subjects/store', 'Aspirant\SubjectController@store');
Route::get('subjects/edit/{id}', 'Aspirant\SubjectController@edit');
Route::post('subjects/update/{id}', 'Aspirant\SubjectController@update');

//Chapters
Route::get('chapters/', 'Aspirant\ChapterController@index');
Route::get('chapters/Add', 'Aspirant\ChapterController@add');
Route::get('chapters/search', 'Aspirant\ChapterController@search');
Route::post('chapters/checkexamcode', 'Aspirant\ChapterController@checkexamcode');
Route::post('chapters/store', 'Aspirant\ChapterController@store');
Route::get('chapters/edit/{id}', 'Aspirant\ChapterController@edit');
Route::post('chapters/update/{id}', 'Aspirant\ChapterController@update');
Route::post('chapters/search/viewchapters', 'Aspirant\ChapterController@viewchapters');

//PRACTICE EXAM
Route::get('practice/code/view/one', 'Aspirant\PracticeController@indexOne');
Route::get('practice/code/view/two', 'Aspirant\PracticeController@indexTwo');
Route::get('practice/code/create', 'Aspirant\PracticeController@create');
Route::post('practice/code/store', 'Aspirant\PracticeController@store');
Route::get('practice/code/edit/{code}', 'Aspirant\PracticeController@edit');
Route::post('practice/code/update', 'Aspirant\PracticeController@update');
Route::get('practice/get-subjects', 'Aspirant\PracticeController@getSubjects');

//log details
Route::get('logdetails/adminwise', 'Aspirant\LogController@adminwiseindex');
Route::get('logdetails/userwise', 'Aspirant\LogController@userwiseindex');
Route::get('logdetails/adminwise/viewadmin', 'Aspirant\LogController@viewadmin');
Route::post('logdetails/adminwise/viewuser', 'Aspirant\LogController@viewuser');

//WHATSAPP USERS
Route::get('whatsapp/view/one', 'Aspirant\DmWhatsappController@index');
Route::get('whatsapp/view/two', 'Aspirant\DmWhatsappController@getDetail');
Route::get('whatsapp/view/three', 'Aspirant\DmWhatsappController@viewReply');
Route::get('whatsapp/view/image', 'Aspirant\DmWhatsappController@viewImage');
Route::get('whatsapp/check/status', 'Aspirant\DmWhatsappController@checkMsgStatus');
Route::get('whatsapp/view/audio', 'Aspirant\DmWhatsappController@viewAudio');
Route::get('whatsapp/view/video', 'Aspirant\DmWhatsappController@viewVideo');

Route::post('whatsapp/send-reply', 'Aspirant\DmWhatsappController@sendReply');


Route::get('whatsapp/send/individual/one', 'Aspirant\DmWhatsappAppController@index');
Route::post('whatsapp/send/individual/two', 'Aspirant\DmWhatsappAppController@sendMessage');

Route::get('wha-new-test', 'Aspirant\TestWhatsappController@sendWomensTestData');
//Route::get('republic-test', 'Aspirant\TestWhatsappController@sendRepublicMessage');
//Route::get('check-winners', 'Aspirant\TestWhatsappController@checkWinners');
//Route::get('send-winners', 'Aspirant\TestWhatsappController@sendRepublicWinners');

//Route::get('send-yadhava-users', 'Aspirant\DmWhatsappGopiController@sendGopiData');
//Route::get('send-mangai-users', 'Aspirant\DmWhatsappMangaiController@sendGopiData');
//Route::get('send-holy-users', 'Aspirant\DmWhatsappHolyController@sendGopiData');

Route::get('send-bible-users', 'Aspirant\DmWhatsappBibleController@sendBibleData');
Route::get('send-currentaffairsquiz-users', 'Aspirant\DmWhatsappTestingController@sendQuizData');

Route::get('check-campaign', 'Aspirant\PlanCreateController@updatePayment');
Route::get('view-campaign', 'Aspirant\PlanCreateController@viewPayment');

//DIGITAL ENQUIRED USERS
Route::get('digital/mongo/enquiry/one', 'Aspirant\MongoEnquiryController@index');
Route::post('digital/mongo/enquiry/two', 'Aspirant\MongoEnquiryController@view');

Route::get('digital/mongo/enquiry/register/one', 'Aspirant\MongoEnquiryController@registerindex');
Route::post('digital/mongo/enquiry/register/two', 'Aspirant\MongoEnquiryController@registerview');

Route::get('digital/mongo/enquiry/notregister/one', 'Aspirant\MongoEnquiryController@notregisterindex');
Route::post('digital/mongo/enquiry/notregister/two', 'Aspirant\MongoEnquiryController@notregisterview');


Route::get('digital/mongo/enquiry/download/one', 'Aspirant\MongoTestController@ViewOne');
Route::post('digital/mongo/enquiry/download/two', 'Aspirant\MongoTestController@viewTwo');
Route::get('digital/mongo/enquiry/last-data', 'Aspirant\MongoTestController@getLastEnquiry');

Route::get('digital/mongo/enquiry/upload/one', 'Aspirant\MongoTestController@uploadOne');
Route::post('digital/mongo/enquiry/upload/two', 'Aspirant\MongoTestController@uploadTwo');

Route::get('digital/lead/view/one', 'Aspirant\DmLeadController@viewOne');
Route::post('digital/lead/view/two', 'Aspirant\DmLeadController@viewTwo');

Route::get('digital/razor/one', 'Aspirant\DmPaidWebController@index');
Route::get('digital/razor/two', 'Aspirant\DmPaidWebController@callDataNew');

Route::get('digital/qr/one', 'Aspirant\DmQrPaymentController@viewOne');
Route::post('digital/qr/two', 'Aspirant\DmQrPaymentController@viewTwo');

Route::get('upi/test', [App\Http\Controllers\Aspirant\UpiCollectController::class,'index'] );
Route::get('upi/direct', [App\Http\Controllers\Aspirant\UpiCollectController::class,'directUpi'] );
Route::get('upi/whatsapp-test', [App\Http\Controllers\Aspirant\UpiCollectController::class,'sendWhatsAppData'] );
Route::get('upi/low-amount', [App\Http\Controllers\Aspirant\UpiCollectController::class,'lowAmount'] );

Route::get('digital/razor/paid/one', [App\Http\Controllers\Aspirant\DmPaidWebController::class,'viewOne']);
Route::get('digital/razor/paid/two', [App\Http\Controllers\Aspirant\DmPaidWebController::class,'viewTwo']);

Route::get('digital/razor/unpaid/one', [App\Http\Controllers\Aspirant\DmUnpaidWebController::class,'viewOne']);
Route::get('digital/razor/unpaid/two', [App\Http\Controllers\Aspirant\DmUnpaidWebController::class,'viewTwo']);

Route::get('digital/check-subscribe/one', [App\Http\Controllers\Aspirant\CheckSubscribeController::class,'index'] );
Route::post('digital/check-subscribe/two', [App\Http\Controllers\Aspirant\CheckSubscribeController::class,'checkData'] );

Route::get('digital/other-plan/one', [App\Http\Controllers\Aspirant\DmOtherPlanController::class,'index'] );
Route::post('digital/other-plan/two', [App\Http\Controllers\Aspirant\DmOtherPlanController::class,'checkData'] );

Route::get('digital/email/send/one', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'index'] );
Route::post('digital/email/send/two', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'sendData'] );
//VR Code
Route::get('digital/email/send/three', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'index1'] );//for tnpsc mail
Route::post('digital/email/send/three/mail', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'sendData1']); //for tnpsc mail
Route::post('digital/email/send/mail', [App\Http\Controllers\Aspirant\DmEmailSendController::class,'sendData2']);
// VR code ends
//Route::get('send-yadhava-users', 'Aspirant\DmWhatsappGopiController@sendGopiData');

Route::get('send-independence-regno', [App\Http\Controllers\Aspirant\DmWhatsappIndController::class,'sendGopiData'] );

Route::get('plan/not-reg-user/one', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndOne']);
Route::get('plan/not-reg-user/two', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndTwo']);
Route::get('plan/not-reg-user/three', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndThree']);

Route::get('plan/not-reg-user/four', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndFour']);
Route::get('plan/not-reg-user/five', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndFive']);
Route::get('plan/not-reg-user/six', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndSix']);

Route::get('plan/not-reg-user/seven', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndSeven']);
Route::get('plan/not-reg-user/eight', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndEight']);
Route::get('plan/not-reg-user/nine', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndNine']);
Route::get('plan/not-reg-user/ten', [App\Http\Controllers\Aspirant\PlanRegisterUserController::class,'notRegisterIndTen']);

Route::get('plan/exam/result/deviation/one', [App\Http\Controllers\Aspirant\DeviationController::class,'viewOne']);
Route::post('plan/exam/result/deviation/two', [App\Http\Controllers\Aspirant\DeviationController::class,'viewTwo']);
Route::get('plan/exam/result/deviation/change-mark/{planCode}/{examCode}/{userCode}/{examType}', [App\Http\Controllers\Aspirant\DeviationController::class,'changeMarks']);
Route::post('plan/exam/result/deviation/final-change', [App\Http\Controllers\Aspirant\DeviationController::class,'finalChange']);
Route::get('plan/exam/result/re-arrange', [App\Http\Controllers\Aspirant\DeviationController::class,'reArrange']);

Route::get('note-send-individual', [App\Http\Controllers\Aspirant\SendNotifyController::class,'index']);
//Route::get('e-certificate', [App\Http\Controllers\Aspirant\WhatsappTestController::class,'index']);
//Route::get('admin-send', [App\Http\Controllers\Aspirant\WhatsappTestController::class,'sendNotification']);
//Route::get('get-summary', [App\Http\Controllers\Aspirant\SendNotifyController::class,'getSummary']);
//Route::get('get-all-summary', [App\Http\Controllers\Aspirant\SendNotifyController::class,'getAllSummary']);
//Route::get('change-marks', [App\Http\Controllers\Aspirant\SendNotifyController::class,'changeMarks']);



Route::get('firebase-result', [App\Http\Controllers\Aspirant\FirebaseExamResultController::class,'viewTwo']);

//Store Schedule Exam Result data to Schedule Exam Plan Result
Route::get('exam/schedule/result', 'Aspirant\ScheduleExamResultController@index');
Route::post('exam/schedule/result/list', 'Aspirant\ScheduleExamResultController@viewResult');
Route::get('exam/users', [App\Http\Controllers\Aspirant\ExamUsersController::class,'index']);
Route::get('exam/users/buttons-list', [App\Http\Controllers\Aspirant\ExamUsersController::class,'usersLimitCount']);

//Daily Current Affair Details
Route::get('exam/currentaffair', 'Aspirant\CurrentAffairDetailsController@index');
Route::post('exam/currentaffair/details', 'Aspirant\CurrentAffairDetailsController@getDetails');
Route::post('exam/currentaffair/statusChange', 'Aspirant\CurrentAffairDetailsController@changeStatus');

//Leader Board Details
Route::get('leader/board/view', [App\Http\Controllers\Aspirant\LeaderBoardController::class,'index']);
Route::post('leader/board/movedata', [App\Http\Controllers\Aspirant\LeaderBoardController::class,'moveData']);
Route::get('leader/board/check-one', [App\Http\Controllers\Aspirant\LeaderBoardController::class,'checkOne']);
Route::post('leader/board/check-two', [App\Http\Controllers\Aspirant\LeaderBoardController::class,'checkTwo']);
Route::post('exam/currentaffair/statusChange', 'Aspirant\CurrentAffairDetailsController@changeStatus');

//COUPON
Route::get('digital/coupon/dashboard', 'Aspirant\CouponController@index');
Route::get('digital/coupon/generate-coupon', 'Aspirant\CouponController@viewOne');
Route::post('digital/coupon/get-coupon', 'Aspirant\CouponController@generateCoupon');

Route::get('digital/coupon-details','Aspirant\CouponController@viewCoupon');

Route::get('digital/coupon-credits', [App\Http\Controllers\Aspirant\CouponController::class,'couponCredits']);
Route::post('change/amount/status', [App\Http\Controllers\Aspirant\CouponController::class,'changeAmountStatus']);
Route::get('/user/details/{user_id}', [App\Http\Controllers\Aspirant\CouponController::class,'showUserDetails'])->name('user.details');

Route::get('/export-users/{type}', [App\Http\Controllers\Aspirant\CouponController::class,'excelExport'])->name('export.users');

// USER ATTENDENCE
Route::get('digital/user', 'Aspirant\UserAttendenceController@viewOne');
Route::post('digital/user/attendence', 'Aspirant\UserAttendenceController@userAttedence');

//Node - Push Notification - 15/01/25 - Balamurugan
Route::get('digital/node-notification/send/one', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'sendOne']);
Route::post('digital/node-notification/send/two', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'sendTwo']);
Route::post('digital/node-notification/send/three', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'sendThree']);

//whatsapp view -for womens day
Route::get('digital/whatsapp/view/one', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'index']);
Route::get('digital/whatsapp/view/get-last-whatsapp', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'getLastMsgDetail']);
Route::get('digital/whatsapp/view/get-ind-whatsapp', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'getIndMsgDetail']);
Route::post('digital/whatsapp/view/send-reply', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'sendReply']);

Route::get('digital/whatsapp/view/new', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'indexNew']);
Route::get('digital/whatsapp/view/mobile', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'viewMobileOne']);
Route::get('digital/whatsapp/view/mobile-two', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'viewMobileTwo']);
Route::get('digital/whatsapp/view/get-ind-detail', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'getIndMsgDetailOne']);

//whatsapp view -for womens day -duplicate
Route::get('digital/whatsapp/view/one1', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'indexNew']);
Route::get('digital/whatsapp/view/get-last-whatsapp1', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'getLastMsgDetail']);
Route::get('digital/whatsapp/view/get-ind-whatsapp1', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'getIndMsgDetail']);
Route::post('digital/whatsapp/view/send-reply1', [App\Http\Controllers\Aspirant\WhatsappViewController::class,'sendReply']);

Route::get('digital/whatsapp/view/individual', [App\Http\Controllers\Aspirant\WhatsappReplyController::class,'index']);

//App Not Installed Users
Route::get('appnotinstalled/users', 'Aspirant\AppNotInstalledController@index');
Route::post('appnotinstalled/users/list', 'Aspirant\AppNotInstalledController@store');
Route::get('appnotinstalled/download/{planCode}/{paymentStatus}/{appStatus}/{from_date_time}/{to_date_time}', 'Aspirant\AppNotInstalledController@downloadExcel');

//FaceBook Enquiry Users
Route::get('facebook/enquiry', 'Aspirant\FacebookEnquiryController@index');
Route::post('facebook/enquiry/list', 'Aspirant\FacebookEnquiryController@store');
Route::get('facebook/enquiry/download/{planCode}/{from_date_time}/{to_date_time}/{msgData}', 'Aspirant\FacebookEnquiryController@downloadExcel');
Route::post('facebook/enquiry/update-status', 'Aspirant\FacebookEnquiryController@statusUpdate');

//Node - text message node - 18/02/25 - vasantharaman
Route::get('digital/text-msg', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'index']);
Route::post('digital/text-msg/send', [App\Http\Controllers\Aspirant\NodePushNotificationController::class,'msgSend']);

Route::get('upi/create-order', [App\Http\Controllers\Aspirant\UpiController::class,'createOrder']);

Route::get('enquiry/download/excel/{type}/{planCode}/{from_date_time}/{to_date_time}', 'Aspirant\MongoEnquiryController@downloadExcel');

//App Not Installed Users
Route::get('app/installed/users', 'Aspirant\AppInstalledController@index');
Route::post('app/installed/users/list', 'Aspirant\AppInstalledController@store');
Route::get('app/installed/download/{planCode}/{paymentStatus}/{from_date_time}/{to_date_time}', 'Aspirant\AppInstalledController@downloadExcel');

Route::get('digital/demo-exam-users', [App\Http\Controllers\Aspirant\DemoExamController::class,'index']);

Route::get('whatsapp-pay', [App\Http\Controllers\Aspirant\WhatsappPayController::class,'index']);
Route::get('whatsapp-survey', [App\Http\Controllers\Aspirant\WhatsappPayController::class,'getSurvey']);
Route::get('whatsapp-option', [App\Http\Controllers\Aspirant\WhatsappPayController::class,'getInteractive']);

Route::get('whatsapp-step1', [App\Http\Controllers\Aspirant\WhatsappPayController::class,'getStep2']);

Route::get('log-user', [App\Http\Controllers\Aspirant\UserViewController::class,'viewUser']);
Route::post('log-user-view-data', [App\Http\Controllers\Aspirant\UserViewController::class,'viewLogData']);
Route::post('get/user/details', 'Aspirant\ExamUsersController@userData');



//Image upload to s3 bucket
 Route::get('digital/imageupload/send', [App\Http\Controllers\Aspirant\DmUserController::class,'uploadImage']);
 Route::post('digital/imageupload/s3', [App\Http\Controllers\Aspirant\DmUserController::class,'getImageUrl']);

  //PDF upload to s3 bucket
 Route::get('digital/pdf/upload', [App\Http\Controllers\Aspirant\DmUserController::class,'viewPdf']);
 Route::post('digital/pdf/upload/s3', [App\Http\Controllers\Aspirant\DmUserController::class,'uploadPdf']);


 //LIVE ONLINE EXAM
Route::get('model/dashboard', 'Aspirant\ModelDashboardController@index');
Route::get('model/code/view', 'Aspirant\ModelExamController@index');
Route::get('model/code/create', 'Aspirant\ModelExamController@create');
Route::post('model/code/store', 'Aspirant\ModelExamController@store');
Route::get('model/code/edit/{code}', 'Aspirant\ModelExamController@edit');
Route::post('model/code/update', 'Aspirant\ModelExamController@update');

//LIVE ONLINE EXAM QUESTION
Route::get('model/question/view/one', 'Aspirant\ModelQuestionController@index');
Route::get('model/question/view/two', 'Aspirant\ModelQuestionController@viewTwo');
Route::get('model/question/view/print', 'Aspirant\ModelQuestionController@viewPrint');
Route::get('model/question/getExamCodes', 'Aspirant\ModelQuestionController@getExamCodes');
Route::get('model/question/create/{code}/{langCode}', 'Aspirant\ModelQuestionController@create');
Route::post('model/question/store', 'Aspirant\ModelQuestionController@store');
Route::get('model/question/edit/{code}', 'Aspirant\ModelQuestionController@edit');
Route::post('model/question/update', 'Aspirant\ModelQuestionController@update');
