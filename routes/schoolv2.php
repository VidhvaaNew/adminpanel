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

Route::get('dashboard', 'SchoolNew\DashboardController@index');
Route::get('bookback/view', 'SchoolNew\BookBackController@index');
Route::get('get-today-subscribe', 'SchoolNew\DashboardController@getTodaySubscription');

//COMMON
Route::get('get-exam', 'SchoolNew\BoardController@getExam');
Route::get('get-subject', 'SchoolNew\BoardController@getSubject');
Route::get('get-chapter', 'SchoolNew\BoardController@getChapter');
Route::get('get-exam-codes', 'SchoolNew\BoardController@getExamCodes');
Route::get('get-general-subject', 'SchoolNew\GeneralChapterController@getGeneralSubject');
Route::get('get-general-chapter', 'SchoolNew\GeneralChapterController@getGeneralChapter');
Route::get('get-general-old-subject', 'SchoolNew\GeneralChapterOldController@getGeneralOldSubject');
Route::get('get-general-old-chapter', 'SchoolNew\GeneralChapterOldController@getGeneralOldChapter');

Route::get('user/dashboard', 'SchoolNew\UserController@index');
Route::get('user/chart', 'SchoolNew\UserController@getLastDaysData');
Route::get('user/today', 'SchoolNew\UserController@getTodayUser');
Route::get('user/today/download', 'SchoolNew\UserController@downloadTodayUser');
Route::get('user/date/one', 'SchoolNew\UserController@viewDateOne');
Route::get('user/date/two', 'SchoolNew\UserController@viewDateTwo');
Route::get('user/date/download', 'SchoolNew\UserController@downloadDateUser');
Route::get('user/date/exist/one', 'SchoolNew\UserController@viewDateExistingOne');
Route::get('user/date/exist/two', 'SchoolNew\UserController@viewDateExistTwo');
Route::get('user/date/exist/download', 'SchoolNew\UserController@downloadDateExistingUser');

//SCHEDULED EXAM
Route::get('schedule/dashboard', 'SchoolNew\ScheduleDashboardController@index');
Route::get('schedule/chart', 'SchoolNew\ScheduleDashboardController@getFreeUsersData');

Route::get('schedule/user/change-date-one', 'SchoolNew\ScheduleUserController@index');
Route::get('schedule/user/change-date-two', 'SchoolNew\ScheduleUserController@changeDateView');
Route::post('schedule/user/change-date-three', 'SchoolNew\ScheduleUserController@changeDate');

Route::get('schedule/user/date/one', 'SchoolNew\ScheduleUserController@viewDateOne');
Route::get('schedule/user/date/two', 'SchoolNew\ScheduleUserController@viewDateTwo');

Route::get('schedule/reg-user/one', 'SchoolNew\ScheduleRegUserController@index');
Route::get('schedule/reg-user/two', 'SchoolNew\ScheduleRegUserController@viewUser');
Route::get('schedule/reg-user/chart', 'SchoolNew\ScheduleRegUserController@getChartUserData');


Route::get('schedule/result/one', 'SchoolNew\ScheduleResultController@index');
Route::post('schedule/result/two', 'SchoolNew\ScheduleResultController@viewResult');
Route::get('schedule/result/getPlan', 'SchoolNew\ScheduleResultController@getPlan');
Route::get('schedule/result/getExamDates', 'SchoolNew\ScheduleResultController@getExamDate');
Route::get('schedule/result/individual/{planCode}/{examCode}/{userCode}', 'SchoolNew\ScheduleResultController@viewIndividualResult');
Route::get('schedule/result/download/{planCode}/{examCode}', 'SchoolNew\ScheduleResultController@downloadExcel');

//SCHEDULED EXAM
Route::get('schedule/code/view', 'SchoolNew\ScheduleExamController@index');
Route::get('schedule/code/create', 'SchoolNew\ScheduleExamController@create');
Route::post('schedule/code/store', 'SchoolNew\ScheduleExamController@store');
Route::get('schedule/code/edit/{code}', 'SchoolNew\ScheduleExamController@edit');
Route::post('schedule/code/update', 'SchoolNew\ScheduleExamController@update');

//SCHEDULED EXAM QUESTION
Route::get('schedule/question/view/one', 'SchoolNew\ScheduleExamQuestionController@index');
Route::get('schedule/question/view/two', 'SchoolNew\ScheduleExamQuestionController@viewTwo');
Route::get('schedule/question/view/print', 'SchoolNew\ScheduleExamQuestionController@viewPrint');
Route::get('schedule/question/getExamCodes', 'SchoolNew\ScheduleExamQuestionController@getExamCodes');
Route::get('schedule/question/create/{code}/{langCode}', 'SchoolNew\ScheduleExamQuestionController@create');
Route::post('schedule/question/store', 'SchoolNew\ScheduleExamQuestionController@store');
Route::get('schedule/question/edit/{code}', 'SchoolNew\ScheduleExamQuestionController@edit');
Route::post('schedule/question/update', 'SchoolNew\ScheduleExamQuestionController@update');

//SCHEDULE EXAM CUMULATIVE RESULTS
Route::get('schedule/cumulative/one', 'SchoolNew\ScheduleCumulativeController@index');
Route::post('schedule/cumulative/two', 'SchoolNew\ScheduleCumulativeController@viewResult');
Route::get('schedule/cumulative/download/{planCode}', 'SchoolNew\ScheduleCumulativeController@downloadResult');

//CHECK EXAM
Route::get('schedule/exam/check/one', 'SchoolNew\ScheduleExamCheckController@index');
Route::post('schedule/exam/check/two', 'SchoolNew\ScheduleExamCheckController@checkExamAll');


//LIVE ONLINE EXAM
Route::get('online/dashboard', 'SchoolNew\OnlineDashboardController@index');

//LIVE ONLINE EXAM
Route::get('online/code/view', 'SchoolNew\OnlineExamController@index');
Route::get('online/code/create', 'SchoolNew\OnlineExamController@create');
Route::post('online/code/store', 'SchoolNew\OnlineExamController@store');
Route::get('online/code/edit/{code}', 'SchoolNew\OnlineExamController@edit');
Route::post('online/code/update', 'SchoolNew\OnlineExamController@update');

//LIVE ONLINE EXAM QUESTION
Route::get('online/question/view/one', 'SchoolNew\OnlineQuestionController@index');
Route::get('online/question/view/two', 'SchoolNew\OnlineQuestionController@viewTwo');
Route::get('online/question/view/print', 'SchoolNew\OnlineQuestionController@viewPrint');
Route::get('online/question/getExamCodes', 'SchoolNew\OnlineQuestionController@getExamCodes');
Route::get('online/question/create/{code}/{langCode}', 'SchoolNew\OnlineQuestionController@create');
Route::post('online/question/store', 'SchoolNew\OnlineQuestionController@store');
Route::get('online/question/edit/{code}', 'SchoolNew\OnlineQuestionController@edit');
Route::post('online/question/update', 'SchoolNew\OnlineQuestionController@update');

//DAILY TASK
Route::get('daily/dashboard', 'SchoolNew\DailyDashboardController@index');

//DAILY TASK CODE
Route::get('daily/code/view', 'SchoolNew\DailyExamController@index');
Route::get('daily/code/create', 'SchoolNew\DailyExamController@create');
Route::post('daily/code/store', 'SchoolNew\DailyExamController@store');
Route::get('daily/code/edit/{code}', 'SchoolNew\DailyExamController@edit');
Route::post('daily/code/update', 'SchoolNew\DailyExamController@update');

//DAILY TASK EXAM QUESTION
Route::get('daily/question/view/one', 'SchoolNew\DailyQuestionController@index');
Route::get('daily/question/view/two', 'SchoolNew\DailyQuestionController@viewTwo');
Route::get('daily/question/view/print', 'SchoolNew\DailyQuestionController@viewPrint');
Route::get('daily/question/getExamCodes', 'SchoolNew\DailyQuestionController@getExamCodes');
Route::get('daily/question/create/{code}/{langCode}', 'SchoolNew\DailyQuestionController@create');
Route::post('daily/question/store', 'SchoolNew\DailyQuestionController@store');
Route::get('daily/question/edit/{code}', 'SchoolNew\DailyQuestionController@edit');
Route::post('daily/question/update', 'SchoolNew\DailyQuestionController@update');

//DEMO EXAM CODE
Route::get('demo/dashboard', 'SchoolNew\DemoDashboardController@index');
Route::get('demo/code/view', 'SchoolNew\DemoExamController@index');
Route::get('demo/code/create', 'SchoolNew\DemoExamController@create');
Route::post('demo/code/store', 'SchoolNew\DemoExamController@store');
Route::get('demo/code/edit/{code}', 'SchoolNew\DemoExamController@edit');
Route::post('demo/code/update', 'SchoolNew\DemoExamController@update');

//EXCEL IMPORT
Route::get('import/excel', 'SchoolNew\ImportExcelController@index');
Route::post('import/excel/store', 'SchoolNew\ImportExcelController@uploadExcel')->name('excel.upload');

//DAILY TASK EXAM QUESTION
Route::get('demo/question/view/one', 'SchoolNew\DemoQuestionController@index');
Route::get('demo/question/view/two', 'SchoolNew\DemoQuestionController@viewTwo');
Route::get('demo/question/view/print', 'SchoolNew\DemoQuestionController@viewPrint');
Route::get('demo/question/getExamCodes', 'SchoolNew\DemoQuestionController@getExamCodes');
Route::get('demo/question/create/{code}/{langCode}', 'SchoolNew\DemoQuestionController@create');
Route::post('demo/question/store', 'SchoolNew\DemoQuestionController@store');
Route::get('demo/question/edit/{code}', 'SchoolNew\DemoQuestionController@edit');
Route::post('demo/question/update', 'SchoolNew\DemoQuestionController@update');

//QUESTION MOVE
Route::get('question/move/one', 'SchoolNew\QuestionMoveController@index');
Route::get('question/move/get-old-code', 'SchoolNew\QuestionMoveController@getExamCode');
Route::post('question/move/two', 'SchoolNew\QuestionMoveController@viewOne');
Route::post('question/move/three', 'SchoolNew\QuestionMoveController@moveQuestion');

//PLAN DASHBOARD
Route::get('plan/dashboard', 'SchoolNew\PlanDashboardController@index');
Route::get('plan/get-chart', 'SchoolNew\PlanDashboardController@getPlanData');

//PLAN
Route::get('plan/detail/view/one', 'SchoolNew\PlanController@viewOne');
Route::get('plan/detail/view/two', 'SchoolNew\PlanController@viewTwo');
Route::get('plan/detail/entry', 'SchoolNew\PlanController@create');
Route::get('plan/detail/edit/{id}', 'SchoolNew\PlanController@edit');
Route::post('plan/detail/store', 'SchoolNew\PlanController@store');
Route::get('plan/detail/view-indv/{id}', 'SchoolNew\PlanAdController@viewIndividual');
Route::get('plan/detail/status/{id}/{code}', 'SchoolNew\PlanController@changeStatus');
Route::get('plan/detail/lbstatus/{id}/{code}', 'SchoolNew\PlanController@changeResultStatus');
Route::post('plan/detail/update', 'SchoolNew\PlanController@update');

//PLAN ADVERTISEMENT
Route::get('plan/detail/ad/{id}', 'SchoolNew\PlanAdController@index');
Route::get('plan/ad/entry/two', 'SchoolNew\PlanAdController@viewTwo');
Route::post('plan/ad/entry/store', 'SchoolNew\PlanAdController@store');

//PLAN EXAM
Route::get('plan/exam/view/one', 'SchoolNew\PlanExamController@index');
Route::get('plan/exam/view/two', 'SchoolNew\PlanExamController@viewTwo');
Route::get('plan/exam/view/two-direct/{code}', 'SchoolNew\PlanExamController@viewTwoDirect');
Route::get('plan/exam/edit/{planCode}/{examType}/{examId}', 'SchoolNew\PlanExamController@edit');
Route::get('plan/exam/add/{planCode}', 'SchoolNew\PlanExamController@add');
Route::post('plan/exam/update', 'SchoolNew\PlanExamController@update');
Route::post('plan/exam/store', 'SchoolNew\PlanExamController@store');

Route::get('plan/exam/today/view/one', 'SchoolNew\PlanTodayExamController@index');
Route::get('plan/exam/today/view/two', 'SchoolNew\PlanTodayExamController@viewTwo');

//EXAM INSTRUCTION
Route::get('plan/instr/view/one', 'SchoolNew\ExamInstructionController@index');
Route::get('plan/instr/view/two', 'SchoolNew\ExamInstructionController@viewTwo');
Route::get('plan/instr/edit/{ctCode}/{exCode}/{exType}/{insId}', 'SchoolNew\ExamInstructionController@edit');
Route::post('plan/instr/update', 'SchoolNew\ExamInstructionController@update');
Route::get('plan/instr/add', 'SchoolNew\ExamInstructionController@add');
Route::post('plan/instr/store', 'SchoolNew\ExamInstructionController@store');

//PLAN SUBSCRIPTION
Route::get('plan/subscribe/view/one', 'SchoolNew\PlanSubscribedUserController@index');
Route::post('plan/subscribe/view/two', 'SchoolNew\PlanSubscribedUserController@view');
Route::get('plan/subscribe/download/{planCode}', 'SchoolNew\PlanSubscribedUserController@downloadExcel');
Route::get('plan/subscribe/view-all/{planCode}', 'SchoolNew\PlanSubscribeOpenController@view');
Route::get('plan/subscribe/view-register/{planCode}', 'SchoolNew\PlanSubscribeOpenController@viewOne');

Route::get('enquiry', 'SchoolNew\PlanSubscribeOpenController@viewCampaign');
Route::get('enquiry_view', 'SchoolNew\PlanSubscriptionManualController@view');

//PLAN RENEWAL
Route::get('plan/renew/entry', 'SchoolNew\PlanRenewController@viewOne');
Route::get('plan/renew/store', 'SchoolNew\PlanRenewController@store');

//PLAN REGISTERED USERS
Route::get('plan/reg-user/one', 'SchoolNew\PlanRegisterUserController@index');
Route::get('plan/reg-user/two', 'SchoolNew\PlanRegisterUserController@viewUser');
Route::get('plan/reg-user/chart', 'SchoolNew\PlanRegisterUserController@getChartUserData');

//PLAN NOT REGISTERED USERS
Route::get('plan/not-reg-user/one', 'SchoolNew\PlanRegisterUserController@notRegisterOne');
Route::get('plan/not-reg-user/two', 'SchoolNew\PlanRegisterUserController@notRegisterTwo');

//PLAN NOTIFICATION
Route::get('plan/notify/one', 'SchoolNew\PlanNotificationController@index');
Route::get('plan/notify/two', 'SchoolNew\PlanNotificationController@viewUser');

//PLAN RESULT
Route::get('plan/exam/result/one', 'SchoolNew\PlanExamResultController@index');
Route::post('plan/exam/result/two', 'SchoolNew\PlanExamResultController@viewResult');
Route::get('plan/exam/result/individual/{planCode}/{examCode}/{userCode}/{examType}', 'SchoolNew\PlanExamResultController@viewIndividual');
Route::get('plan/exam/result/excel/{planCode}/{examCode}/{examType}/{examDate}', 'SchoolNew\PlanExamResultController@downloadExcel');


//ACCOUNTS
Route::get('accounts/dashboard', 'SchoolNew\AccountsController@index');
Route::get('accounts/get-chart', 'SchoolNew\AccountsController@getAccountUsersData');

//PAID USERS
Route::get('accounts/plan/user/one', 'SchoolNew\PaidUserController@index');
Route::post('accounts/plan/user/two', 'SchoolNew\PaidUserController@view');
Route::get('accounts/plan/user/download/{planCode}', 'SchoolNew\PaidUserController@downloadPaidUser');

//TRANSACTION DETAILS
Route::get('accounts/transaction/one', 'SchoolNew\AccountsTransactionController@index');
Route::post('accounts/transaction/two', 'SchoolNew\AccountsTransactionController@view');
Route::get('accounts/transaction/download/{planCode}', 'SchoolNew\AccountsTransactionController@downloadPaidUser');

//RAZOR PAY
Route::get('accounts/razor/one', 'SchoolNew\AccountsRazorController@index');
Route::get('accounts/razor/two', 'SchoolNew\AccountsRazorController@view');

Route::get('accounts/razor/check/one', 'SchoolNew\AccountsRazorController@getRazorOne');
Route::get('accounts/razor/check/two', 'SchoolNew\AccountsRazorController@getRazorTwo');
Route::get('accounts/razor/capture/{payId}', 'SchoolNew\AccountsRazorController@storeCapture');


//NOTIFICATION
Route::get('notification/send/one', 'SchoolNew\PushNotificationController@index');
Route::post('notification/send/two', 'SchoolNew\PushNotificationController@viewTwo');
Route::post('notification/send/three', 'SchoolNew\PushNotificationController@sendNotification');

//NOTIFICATION OPEN
Route::get('notification/open/one', 'SchoolNew\PushOpenNotificationController@index');
Route::post('notification/open/two', 'SchoolNew\PushOpenNotificationController@view');

//NOTIFICATION DASHBOARD
Route::get('notification/dashboard', 'SchoolNew\NotificationDashboardController@index');
Route::get('notification/get-chart', 'SchoolNew\NotificationDashboardController@getNotificationUsersData');

//SLIDER DETAIL
Route::get('slider/view', 'SchoolNew\SliderController@index');
Route::get('slider/edit/{imgCode}', 'SchoolNew\SliderController@edit');
Route::post('slider/update', 'SchoolNew\SliderController@update');
Route::get('slider/create', 'SchoolNew\SliderController@create');
Route::post('slider/store', 'SchoolNew\SliderController@store');

//PLAN OPEN
Route::get('enquiry/view', 'SchoolNew\PlanSubscriptionManualController@index');
Route::get('enquiry/add', 'SchoolNew\PlanSubscriptionManualController@store');

//PLAN OPEN ALL
Route::get('enquiry/all/view', 'SchoolNew\PlanOpenController@viewOne');
Route::get('enquiry/all/add', 'SchoolNew\PlanOpenController@viewStore');

//PLAN RESULT MOVE
Route::get('plan/result/move/one', 'SchoolNew\PlanResultMoveController@index');
Route::get('plan/result/move/two', 'SchoolNew\PlanResultMoveController@viewTwo');
Route::post('plan/result/move/three', 'SchoolNew\PlanResultMoveController@moveResult');

//SHUFFLE
Route::get('test/exam', 'SchoolNew\TestExamController@index');
Route::get('notification/indiv-send', 'SchoolNew\PushSubscribeController@sendIndividual');

//Route::get('notification/leader', 'SchoolNew\PushLeaderController@sendIndividual');
//Route::get('notification/leader-100', 'SchoolNew\PushLeaderController@sendTop100');

//UNIVERSITY QUESTION CHECK
Route::get('question/check/one', 'SchoolNew\QuestionCheckController@index');
Route::post('question/check/two', 'SchoolNew\QuestionCheckController@check');

//IMAGE UPLOAD
Route::get('image/view', 'SchoolNew\S3SampleController@index');
Route::post('image/upload', 'SchoolNew\S3SampleController@imageUploadPost');
Route::get('test/excel', 'SchoolNew\UserController@downloadToday');

//MATERIAL DASHBOARD
Route::get('material/dashboard', 'SchoolNew\MaterialController@index');

//MATERIAL BOOK BACK QUESTION
Route::get('material/book/view/one', 'SchoolNew\MaterialBookController@viewOne');
Route::get('material/book/view/two', 'SchoolNew\MaterialBookController@viewTwo');
Route::get('material/book/view/pdf/{code}', 'SchoolNew\MaterialBookController@viewPdf');

//MATERIAL GENERAL SUBJECT
Route::get('material/general/subject/entry', 'SchoolNew\GeneralSubjectController@index');
Route::post('material/general/subject/store', 'SchoolNew\GeneralSubjectController@store');
Route::get('material/general/subject/view/one', 'SchoolNew\GeneralSubjectController@viewOne');
Route::get('material/general/subject/view/two', 'SchoolNew\GeneralSubjectController@viewTwo');
Route::get('material/general/subject/edit/{gnCode}', 'SchoolNew\GeneralSubjectController@edit');
Route::post('material/general/subject/update', 'SchoolNew\GeneralSubjectController@update');

//MATERIAL GENERAL CHAPTER
Route::get('material/general/chapter/entry', 'SchoolNew\GeneralChapterController@index');
Route::post('material/general/chapter/store', 'SchoolNew\GeneralChapterController@store');
Route::get('material/general/chapter/view/one', 'SchoolNew\GeneralChapterController@viewOne');
Route::get('material/general/chapter/view/two', 'SchoolNew\GeneralChapterController@viewTwo');
Route::get('material/general/chapter/view/pdf/{transId}', 'SchoolNew\GeneralChapterController@viewPdf');
Route::get('material/general/chapter/edit/{transId}', 'SchoolNew\GeneralChapterController@edit');
Route::post('material/general/chapter/update', 'SchoolNew\GeneralChapterController@update');

//MATERIAL GENERAL OLD CHAPTER
Route::get('material/general/chapter/old/entry', 'SchoolNew\GeneralChapterOldController@index');
Route::post('material/general/chapter/old/store', 'SchoolNew\GeneralChapterOldController@store');
Route::get('material/general/chapter/old/view/one', 'SchoolNew\GeneralChapterOldController@viewOne');
Route::get('material/general/chapter/old/view/two', 'SchoolNew\GeneralChapterOldController@viewTwo');
Route::get('material/general/chapter/old/view/pdf/{transId}', 'SchoolNew\GeneralChapterOldController@viewPdf');
Route::get('material/general/chapter/old/edit/{transId}', 'SchoolNew\GeneralChapterOldController@edit');
Route::post('material/general/chapter/old/update', 'SchoolNew\GeneralChapterOldController@update');

//MATERIAL MODEL EXAM CODE
Route::get('material/model/code/view', 'SchoolNew\MaterialModelController@index');
Route::get('material/model/code/create', 'SchoolNew\MaterialModelController@create');
Route::post('material/model/code/store', 'SchoolNew\MaterialModelController@store');
Route::get('material/model/code/edit/{code}', 'SchoolNew\MaterialModelController@edit');
Route::post('material/model/code/update', 'SchoolNew\MaterialModelController@update');

//DAILY CURRENT CATEGORY
Route::get('daily/current/category/entry','SchoolNew\DailyCurrentCategoryController@entry');
Route::post('daily/current/category/store','SchoolNew\DailyCurrentCategoryController@store');
Route::get('daily/current/category/view','SchoolNew\DailyCurrentCategoryController@view');
Route::get('daily/current/category/edit/{catCode}','SchoolNew\DailyCurrentCategoryController@edit');
Route::post('daily/current/category/update','SchoolNew\DailyCurrentCategoryController@update');
Route::get('daily/current/category/status/{catCode}','SchoolNew\DailyCurrentCategoryController@changeStatus');

//Daily Current Affairs Entry
Route::get('daily/current/entry','SchoolNew\DailyCurrentController@entry');
Route::post('daily/current/store','SchoolNew\DailyCurrentController@store');
Route::get('daily/current/view/one','SchoolNew\DailyCurrentController@viewOne');
Route::post('daily/current/view/two','SchoolNew\DailyCurrentController@viewTwo');
Route::get('daily/current/edit/{curCode}','SchoolNew\DailyCurrentController@edit');
Route::get('daily/current/status/{curCode}','SchoolNew\DailyCurrentController@changeStatus');
Route::post('daily/current/update','SchoolNew\DailyCurrentController@update');
Route::post('daily/current/status-update','SchoolNew\DailyCurrentController@statusUpdate');

//10 Questions Move
Route::get('question/move/code/one', 'SchoolNew\QuestionMoveTestController@viewOne');
Route::post('question/move/code/two','SchoolNew\QuestionMoveTestController@viewTwo');
Route::post('question/move/code/three','SchoolNew\QuestionMoveTestController@viewThree');

//RAZORPAY PAYMENT REPLY
Route::get('payment/success', 'SchoolNew\PaymentController@razorPayReply');

//DIGITAL MARKETING
Route::get('digital/dashboard', 'SchoolNew\DmDashboardController@index');

//DIGITAL ENQUIRED USERS
Route::get('digital/enquiry/one', 'SchoolNew\DmEnquiryController@index');
Route::post('digital/enquiry/two', 'SchoolNew\DmEnquiryController@view');

//DIGITAL ENQUIRED PAID USERS
Route::get('digital/paid/one', 'SchoolNew\DmEnquiryController@viewOnePaid');
Route::post('digital/paid/two', 'SchoolNew\DmEnquiryController@viewTwoPaid');

//DIGITAL DAILY CURRENT AFFAIRS USERS
Route::get('digital/ca/one', 'SchoolNew\DmDcAffairsController@viewOne');
Route::post('digital/ca/two', 'SchoolNew\DmDcAffairsController@viewTwo');

//DAILY TASK APPEARED USERS
Route::get('digital/daily/exam/user', 'SchoolNew\DmDailyExamUserController@index');
Route::get('digital/daily/exam/chart', 'SchoolNew\DmDailyExamUserController@getDailyUserData');

//DAILY TASK APPEARED USERS
Route::get('digital/daily/exam/free-one', 'SchoolNew\FreeDailyTaskReportController@viewOne');
Route::post('digital/daily/exam/free-report', 'SchoolNew\FreeDailyTaskReportController@index');

//DAILY TASK APPEARED USERS
Route::get('digital/user/view', 'SchoolNew\DmUserController@index');
Route::post('digital/user/get-detail', 'SchoolNew\DmUserController@getDetail');
Route::post('digital/user/get-plan-detail', 'SchoolNew\DmUserController@getPlanDetail');

//WHATSAPP USERS
Route::get('whatsapp/view/one', 'SchoolNew\DmWhatsappController@index');
Route::post('whatsapp/view/two', 'SchoolNew\DmWhatsappController@getDetail');
Route::get('whatsapp/view/image', 'SchoolNew\DmWhatsappController@viewImage');
Route::post('whatsapp/send-reply', 'SchoolNew\DmWhatsappController@sendReply');


Route::get('staff/dashboard', 'SchoolNew\StaffController@dashboard');

//STAFF PANEL OPEN AND LOCK
Route::get('staff/state/one', 'SchoolNew\StaffController@index');
Route::post('staff/state/two', 'SchoolNew\StaffController@changeState');

//STAFF LOGIN DETAILS
Route::get('staff/login/one', 'SchoolNew\StaffLoginController@index');
Route::post('staff/login/two', 'SchoolNew\StaffLoginController@view');

//WORK FROM HOME DASHBOARD
Route::get('wfh/dashboard', 'SchoolNew\WfhDashboardController@index');

//WORK ALLOCATION
Route::get('wfh/allocate/entry', 'SchoolNew\WorkAllocationController@entry');
Route::post('wfh/allocate/store', 'SchoolNew\WorkAllocationController@store');

Route::get('wfh/allocate/view/one', 'SchoolNew\WorkAllocationController@viewOne');
Route::post('wfh/allocate/view/two', 'SchoolNew\WorkAllocationController@viewTwo');

//MONTHLY CURRENT AFFAIRS
Route::get('monthly/current/entry', 'SchoolNew\MonthlyCurrentController@entry');
Route::post('monthly/current/store', 'SchoolNew\MonthlyCurrentController@store');

//USER EXCEL DETAILS
Route::get('guest/excel/view', 'SchoolNew\UserExcelController@index');
//Route::get('guest/send/sms', 'SchoolNew\UserExcelController@sendSms');
//Route::get('guest/send/note', 'SchoolNew\UserExcelController@sendNote');

Route::get('guest/check-mail', 'SchoolNew\MailOnlyController@sendMail');

Route::get('guest/plan-change', 'SchoolNew\TestExamController@changePlanDate');

//Route::get('whatsapp/send', 'SchoolNew\WhatsappController@sendAptitudeData');

Route::get('check-payment', 'SchoolNew\TestLiveController@chechPayment');
Route::get('check-daily', 'SchoolNew\TestLiveController@checkDaily');
Route::get('check-daily-notify', 'SchoolNew\TestLiveController@checkDailyNotify');

Route::get('ivr-dashboard', 'SchoolNew\IVRController@index');

//subjects
Route::get('subjects/', 'SchoolNew\SubjectController@index');
Route::get('subjects/Add', 'SchoolNew\SubjectController@add');
Route::post('subjects/store', 'SchoolNew\SubjectController@store');
Route::get('subjects/edit/{id}', 'SchoolNew\SubjectController@edit');
Route::post('subjects/update/{id}', 'SchoolNew\SubjectController@update');

//Chapters
Route::get('chapters/', 'SchoolNew\ChapterController@index');
Route::get('chapters/Add', 'SchoolNew\ChapterController@add');
Route::get('chapters/search', 'SchoolNew\ChapterController@search');
Route::post('chapters/checkexamcode', 'SchoolNew\ChapterController@checkexamcode');
Route::post('chapters/store', 'SchoolNew\ChapterController@store');
Route::get('chapters/edit/{id}', 'SchoolNew\ChapterController@edit');
Route::post('chapters/update/{id}', 'SchoolNew\ChapterController@update');
Route::post('chapters/search/viewchapters', 'SchoolNew\ChapterController@viewchapters');

//log details
Route::get('logdetails/adminwise', 'SchoolNew\LogController@adminwiseindex');
Route::get('logdetails/userwise', 'SchoolNew\LogController@userwiseindex');
Route::get('logdetails/adminwise/viewadmin', 'SchoolNew\LogController@viewadmin');
Route::post('logdetails/adminwise/viewuser', 'SchoolNew\LogController@viewuser');

Route::get('wha-test', 'SchoolNew\TestWhatsappController@sendAptitudeData');
Route::get('wha-send', 'SchoolNew\TestWhatsappController@sendIndivMessage');

Route::get('/users/coupon', [App\Http\Controllers\SchoolNew\UserController::class,'userCouponDetails']);

Route::get('/digital/user/get-detail', [App\Http\Controllers\SchoolNew\UserController::class,'getDetail']);

Route::get('/show-exams', [App\Http\Controllers\SchoolNew\MoveController::class,'index']);
Route::get('/show-data', [App\Http\Controllers\SchoolNew\MoveController::class,'getData']);

