<?php


/*
|--------------------------------------------------------------------------
| Question Bank Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    dd('Welcome to Question Bank routes.');
});

Route::get('dashboard', [App\Http\Controllers\Qbank\DashboardController::class, 'index']);

//SUBJECTS
Route::get('subject/dashboard', [App\Http\Controllers\Qbank\Subject\DashboardController::class, 'index']);
Route::get('subject/entry', [App\Http\Controllers\Qbank\Subject\SubjectController::class, 'index']);
Route::post('subject/store', [App\Http\Controllers\Qbank\Subject\SubjectController::class, 'store']);
Route::get('subject/view', [App\Http\Controllers\Qbank\Subject\SubjectController::class, 'view']);
Route::get('subject/edit/{code}', [App\Http\Controllers\Qbank\Subject\SubjectController::class, 'edit']);
Route::post('subject/update', [App\Http\Controllers\Qbank\Subject\SubjectController::class, 'update']);

//CHAPTERS
Route::get('chapter/dashboard', [App\Http\Controllers\Qbank\Chapter\DashboardController::class, 'index']);
Route::get('chapter/entry', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'index']);
Route::post('chapter/store', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'store']);
Route::get('chapter/view/one', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'viewOne']);
Route::get('chapter/view/two', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'viewTwo']);
Route::get('chapter/edit/{code}', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'edit']);
Route::post('chapter/update', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'update']);
Route::get('get-chapters', [App\Http\Controllers\Qbank\Chapter\ChapterController::class, 'getChapters']);

//CHAPTERS
Route::get('bank/dashboard', [App\Http\Controllers\Qbank\Bank\DashboardController::class, 'index']);
Route::get('bank/entry', [App\Http\Controllers\Qbank\Bank\BankController::class, 'index']);
Route::post('bank/store', [App\Http\Controllers\Qbank\Bank\BankController::class, 'store']);
Route::get('bank/view/one', [App\Http\Controllers\Qbank\Bank\BankController::class, 'viewOne']);
Route::get('bank/view/two', [App\Http\Controllers\Qbank\Bank\BankController::class, 'viewTwo']);
Route::get('bank/edit/{code}', [App\Http\Controllers\Qbank\Bank\BankController::class, 'edit']);
Route::post('bank/update', [App\Http\Controllers\Qbank\Bank\BankController::class, 'update']);

//QUESTION
Route::get('question/dashboard', [App\Http\Controllers\Qbank\Question\DashboardController::class, 'index']);
Route::get('question/entry/one', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'index']);
Route::get('question/get-codes', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'getCodes']);
Route::get('question/entry/two', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'indexOne']);
Route::post('question/store', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'store']);
Route::get('question/view/one', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'viewOne']);
Route::get('question/view/two', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'viewTwo']);
Route::get('question/edit/{code}', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'edit']);
Route::post('question/update', [App\Http\Controllers\Qbank\Question\QuestionController::class, 'update']);

//QUESTION MOVE 
Route::get('question/move/one', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'index']);
Route::get('question/move/two', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'moveTwo']);
Route::get('question/move/three', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'moveThree']);
Route::post('question/move/four', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'moveFour']);
Route::get('question/move/view-detail', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'moveDetail']);

//LIVE DB
Route::get('prod/get-exam', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'getExam']);
Route::get('prod/get-target-categories', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'getTargetCategory']);
Route::get('prod/get-codes', [App\Http\Controllers\Qbank\Move\QuestionMoveController::class, 'getExamCodes']);

Route::get('question/year-add/one', [App\Http\Controllers\Qbank\Question\YearAddController::class, 'index']);
Route::get('question/year-add/two', [App\Http\Controllers\Qbank\Question\YearAddController::class, 'view']);
Route::get('question/year-add/change/{code}/{newyear}', [App\Http\Controllers\Qbank\Question\YearAddController::class, 'getChange']);