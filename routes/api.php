<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('plan-open', [App\Http\Controllers\Aspirant\PlanGeneralOpenController::class, 'viewStore']);
Route::post('plan-combo-first', 'Aspirant\PlanGeneralOpenController@viewComboFirst');
Route::post('plan-combo-open', 'Aspirant\PlanGeneralOpenController@viewComboStore');
Route::post('bible-plan-open', 'Bible\WebsitePlanOpenController@viewStore');
Route::get('tnpsc-user-detail', 'Api\PointsController@getUserList');
Route::post('gcs-file-upload', 'Api\FileController@uploadFileToCloud');
Route::group(['prefix' => 'prayer/v1'], function()
{
    Route::get('sendbulkmessage', [App\Http\Controllers\Bible\DmWhatsappBulkController::class, 'sendData']);   
});


Route::get('prayer/v1/schedule/move-csi-answers', [App\Http\Controllers\Api\BibleScheduleExamMoveController::class, 'mergeResult']); 
Route::get('aspirant/move-leaderboard-results', [App\Http\Controllers\Api\AspirantModelLeaderController::class, 'moveResult']); 

Route::post('chat/registration', [App\Http\Controllers\Chat\RegistrationController::class, 'userRegistration']);
Route::post('chat/otp-check', [App\Http\Controllers\Chat\RegistrationController::class, 'userOtpCheck']);
Route::post('chat/login', [App\Http\Controllers\Chat\RegistrationController::class, 'userLogin']);
Route::post('chat/update-profile-image', [App\Http\Controllers\Chat\ProfileController::class, 'uploadUserProfileImage']);
Route::get('chat/dashboard', [App\Http\Controllers\Chat\DashboardController::class, 'getUserMessages']);
Route::post('chat/user-chat-details', [App\Http\Controllers\Chat\UserChatHistoryController::class, 'getUserMessages']);
Route::get('chat/view-image', [App\Http\Controllers\Chat\UserChatHistoryController::class, 'viewImage']);
Route::post('chat/send-message', [App\Http\Controllers\Chat\SendMessageController::class, 'sendMessage']);


//SCHOOL
Route::post('student/signup', [App\Http\Controllers\Dotnet\UserController::class, 'userRegistration']);
Route::post('student/login', [App\Http\Controllers\Dotnet\UserController::class, 'userLogin']);
Route::get('student/get-exams', [App\Http\Controllers\Dotnet\PlanExamController::class, 'getExamDetail']);
Route::post('student/get-instruction', [App\Http\Controllers\Dotnet\PlanInstructionController::class, 'getInsDetail']);
Route::post('student/get-questions', [App\Http\Controllers\Dotnet\PlanQuestionController::class, 'getQuestionDetail']);
Route::post('student/store-result', [App\Http\Controllers\Dotnet\ExamResultController::class, 'storeResult']);