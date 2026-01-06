<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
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

Route::get('/clear-all', function() {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    return "All is cleared";
});

Route::get('/', function () {
    return redirect('https://researchadmission.com/login');
//      return redirect('http://research_applicant.test/login');
});

Route::get('/register-cafe', [App\Http\Controllers\HomeController::class,'signupFormCafe'])->name('signup-form-cafe');
Route::get('/register-cafe-demo', [App\Http\Controllers\HomeController::class,'signupFormCafeDemo'])->name('signup-form-cafe');


// Route::get('dashboard-demo',
//         [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
//         ->name('cafe-dashboard');
// Route::get('event-details',
//         [App\Http\Controllers\ResearchCafeController::class,'researchEventDetails'])
//         ->name('cafe-event-details');
// Route::get('event-details-new',
//         [App\Http\Controllers\ResearchCafeController::class,'researchEventDetailsNew'])
//         ->name('cafe-event-details-new');
// Route::get('all-event',
//         [App\Http\Controllers\ResearchCafeController::class,'researchAllEvent'])
//         ->name('cafe-all-event');
// Route::get('all-course',
//         [App\Http\Controllers\ResearchCafeController::class,'researchAllCourse'])
//         ->name('cafe-all-course');
// Route::get('all-workshop',
//         [App\Http\Controllers\ResearchCafeController::class,'researchAllWorkshop'])
//         ->name('cafe-all-workshop');
// Route::get('question-category',
//         [App\Http\Controllers\ResearchCafeController::class,'researchQuestionCategory'])
//         ->name('cafe-question-category');
// Route::get('question-list',
//         [App\Http\Controllers\ResearchCafeController::class,'researchQuestionList'])
//         ->name('cafe-question-list');
// Route::get('question-answer',
//         [App\Http\Controllers\ResearchCafeController::class,'researchQuestionAnswer'])
//         ->name('cafe-question-answer');
// Route::get('my-event',
//         [App\Http\Controllers\ResearchCafeController::class,'researchMyEvent'])
//         ->name('cafe-my-event');
// Route::get('my-workshop',
//         [App\Http\Controllers\ResearchCafeController::class,'researchMyWorkshop'])
//         ->name('cafe-my-workshop');
// Route::get('my-course',
//         [App\Http\Controllers\ResearchCafeController::class,'researchMyCourse'])
//         ->name('cafe-my-course');
// Route::get('my-service',
//         [App\Http\Controllers\ResearchCafeController::class,'researchMyService'])
//         ->name('cafe-my-service');
// Route::get('manage-event',
//         [App\Http\Controllers\ResearchCafeController::class,'researchManageEvent'])
//         ->name('cafe-manage-event');
// Route::get('manage-workshop',
//         [App\Http\Controllers\ResearchCafeController::class,'researchManageWorkshop'])
//         ->name('cafe-manage-workshop');
// Route::get('manage-course',
//         [App\Http\Controllers\ResearchCafeController::class,'researchManageCourse'])
//         ->name('cafe-manage-course');
// Route::get('manage-service',
//         [App\Http\Controllers\ResearchCafeController::class,'researchManageService'])
//         ->name('cafe-manage-service');
// Route::get('moderator',
//         [App\Http\Controllers\ResearchCafeController::class,'researchModerator'])
//         ->name('cafe-moderator');
// Route::get('reserve-a-seat',
//         [App\Http\Controllers\ResearchCafeController::class,'researchReserveSeat'])
//         ->name('cafe-reserve-a-seat');
// Route::get('registered-member-list',
//         [App\Http\Controllers\ResearchCafeController::class,'researchRegisteredMemberList'])
//         ->name('cafe-registered-member-list');
// Route::get('member-profile',
//         [App\Http\Controllers\ResearchCafeController::class,'researchMemberProfile'])
//         ->name('cafe-member-profile');
// Route::get('create-event',
//         [App\Http\Controllers\ResearchCafeController::class,'researchCreateEvent'])
//         ->name('cafe-create-event');
// Route::get('create-workshop',
//         [App\Http\Controllers\ResearchCafeController::class,'researchCreateWorkshop'])
//         ->name('cafe-create-workshop');
// Route::get('create-course',
//         [App\Http\Controllers\ResearchCafeController::class,'researchCreateCourse'])
//         ->name('cafe-create-course');

// Research Cafe
Route::group(['prefix'=>'cafe'], function(){
    Route::get('become-a-member', [App\Http\Controllers\HomeController::class,'becomeMemberSignup'] )->name('become-a-member');
    Route::get('sign-up', [App\Http\Controllers\HomeController::class,'sign_up'] )->name('sign-up');
    Route::get('welcome-portal', [App\Http\Controllers\HomeController::class,'welcomeResearchCafe'] )->name('welcome-portal');
    Route::get('/password/reset', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPwEmailRequestForm']);
    Route::post('/password/email',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'sendCafeResetLinkEmail'])->name('password.cafe_request');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'passwordResetForm']);
    Route::post('password/reset',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPassword']);
//     Route::get('/login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'showCafeLoginForm'])->name('cafe-login');
});

Route::post('/cafe-signin', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'cafeLogin'])->name('cafe-signin');

Route::group(['middleware' => ['researchcafe']], function() {
        Route::get('/profile',
                [App\Http\Controllers\ResearchCafeController::class,'researchCafeProfile'])
                ->name('cafe-profile');
        Route::get('/dashboard',
                [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
                ->name('cafe-dashboard');
        Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeController::class,'cafeLogout'])->name('cafe-logout');
        Route::get('event-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchEventDetails'])
                ->name('cafe-event-details');
        Route::get('event-details-new',
                [App\Http\Controllers\ResearchCafeController::class,'researchEventDetailsNew'])
                ->name('cafe-event-details-new');
        Route::get('all-event',
                [App\Http\Controllers\ResearchCafeController::class,'researchAllEvent'])
                ->name('cafe-all-event');
        Route::get('all-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchAllCourse'])
                ->name('cafe-all-course');
        Route::get('all-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchAllWorkshop'])
                ->name('cafe-all-workshop');
        Route::get('question-category',
                [App\Http\Controllers\ResearchCafeController::class,'researchQuestionCategory'])
                ->name('cafe-question-category');
        Route::get('question-list',
                [App\Http\Controllers\ResearchCafeController::class,'researchQuestionList'])
                ->name('cafe-question-list');
        Route::get('question-answer',
                [App\Http\Controllers\ResearchCafeController::class,'researchQuestionAnswer'])
                ->name('cafe-question-answer');
        Route::get('my-event',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyEvent'])
                ->name('cafe-my-event');
        Route::get('my-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyWorkshop'])
                ->name('cafe-my-workshop');
        Route::get('my-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCourse'])
                ->name('cafe-my-course');
        Route::get('my-service',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyService'])
                ->name('cafe-my-service');
        Route::get('manage-event',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageEvent'])
                ->name('cafe-manage-event');
        Route::get('manage-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageWorkshop'])
                ->name('cafe-manage-workshop');
        Route::get('manage-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageCourse'])
                ->name('cafe-manage-course');
        Route::get('manage-service',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageService'])
                ->name('cafe-manage-service');
        Route::get('moderator',
                [App\Http\Controllers\ResearchCafeController::class,'researchModerator'])
                ->name('cafe-moderator');
        Route::get('reserve-a-seat',
                [App\Http\Controllers\ResearchCafeController::class,'researchReserveSeat'])
                ->name('cafe-reserve-a-seat');
        Route::get('registered-member-list',
                [App\Http\Controllers\ResearchCafeController::class,'researchRegisteredMemberList'])
                ->name('cafe-registered-member-list');
        Route::get('member-profile',
                [App\Http\Controllers\ResearchCafeController::class,'researchMemberProfile'])
                ->name('cafe-member-profile');
        Route::get('create-event',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateEvent'])
                ->name('cafe-create-event');
        Route::get('create-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateWorkshop'])
                ->name('cafe-create-workshop');
        Route::get('create-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateCourse'])
                ->name('cafe-create-course');

});


Route::get('modal/{name}','ModalController@get')->name('modal-get');
Route::post('modal/{name}','ModalController@post')->name('modal-post');
Route::get('ajax/{name}','AjaxController@get')->name('ajax-get');
Route::post('ajax/{name}','AjaxController@post')->name('ajax-post');
Route::get('sub-content/{name}', [App\Http\Controllers\Applicant\SubContentController::class, 'get'])->name('sub-content');

// Cron Jobs
Route::group([
	'middleware'=>['check.cron-job-token'],
	'namespace'=>'Applicant',
	'prefix'=>'cron-job',
	'as'=>'cron-job.'
], function(){

	Route::get(
        'admission-proposal-reminder',
        [App\Http\Controllers\Applicant\CronJobController::class, 'admission_proposal_reminder']
    );

});


Route::group([
	'middleware'=>['subscription.cron-job-token'],
	'namespace'=>'Applicant',
	'prefix'=>'cron-job',
	'as'=>'cron-job.'
], function(){

	Route::get(
        'yearly-subscription-payment',
        [App\Http\Controllers\Applicant\CronJobController::class, 'yearly_subscription_payment']
    );

});





