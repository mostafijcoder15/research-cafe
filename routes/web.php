<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AjaxCafeAdminController;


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
    // return redirect('http://research_applicant.test/login');
});

Route::get('/register-cafe', [App\Http\Controllers\HomeController::class,'signupFormCafe'])->name('signup-form-cafe');
Route::get('/register-cafe-demo', [App\Http\Controllers\HomeController::class,'signupFormCafeDemo'])->name('signup-form-cafe');


// Research Cafe
// Route::group(['prefix'=>'cafe'], function(){
    Route::get('become-a-member', [App\Http\Controllers\HomeController::class,'becomeMemberSignup'] )->name('become-a-member');
    Route::get('sign-up', [App\Http\Controllers\HomeController::class,'sign_up'] )->name('sign-up');
    Route::get('welcome-portal', [App\Http\Controllers\HomeController::class,'welcomeResearchCafe'] )->name('welcome-portal');
    Route::get('/password/reset', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPwEmailRequestForm']);
    Route::post('/password/email',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'sendCafeResetLinkEmail'])->name('password.cafe_request');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'passwordResetForm']);
    Route::post('password/reset',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPassword']);
//     Route::get('/login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'showCafeLoginForm'])->name('cafe-login');
// });

Route::post('/cafe-signin', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'cafeLogin'])->name('cafe-signin');
Route::post('/cafe/admin-signin', [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLogin'])->name('cafe-admin-signin');
Route::get('/admin', [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLoginForm'])->name('admin-login-form');


Route::group(['middleware' => ['cafe.auth']], function() {

        Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeController::class,'cafeLogout'])->name('cafe.logout');

        Route::get('/profile',
                [App\Http\Controllers\ResearchCafeController::class,'researchCafeProfile'])
                ->name('cafe-profile');

        Route::get('/dashboard',
                [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
                ->name('cafe-dashboard');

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

        Route::get('reserve-a-seat',
                [App\Http\Controllers\ResearchCafeController::class,'researchReserveSeat'])
                ->name('cafe-reserve-a-seat');
        Route::get('create-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateWorkshop'])
                ->name('cafe-create-workshop');
        Route::get('create-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateCourse'])
                ->name('cafe-create-course');
        Route::get('manage-event-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageEventDetails'])
                ->name('cafe-manage-event-details');
        Route::get('my-community',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCommunity'])
                ->name('cafe-my-community');
        Route::get('my-community-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCommunityDetails'])
                ->name('cafe-my-community-details');
        Route::get('header-resource-modal', 
                [App\Http\Controllers\ResearchCafeController::class,'header_resource_modal'])
                ->name('header-resource-modal');
        Route::get('book-service-modal', 
                [App\Http\Controllers\ResearchCafeController::class,'book_service_modal'])
                ->name('book-service-modal');
        Route::get('consult-mentor-modal', 
                [App\Http\Controllers\ResearchCafeController::class,'consult_mentor_modal'])
                ->name('consult-mentor-modal');
        Route::get('consult-peer-modal', 
                [App\Http\Controllers\ResearchCafeController::class,'consult_peer_modal'])
                ->name('consult-peer-modal');

});


Route::group([
    'middleware' => ['admin.auth'],
    'prefix' => 'admin',
], function () {
        Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeAdminController::class,'cafeAdminLogout'])->name('admin.logout');

        Route::get('/dashboard',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCafeDashboardAdmin'])
                ->name('cafe-admin-dashboard');
        // Route::get('event-details',
        //         [App\Http\Controllers\ResearchCafeAdminController::class,'researchEventDetailsAdmin'])
        //         ->name('admin-cafe-event-details');
        Route::get('event-details-new/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchEventDetailsNewAdmin'])
                ->name('admin.cafe-event-details-new');
        Route::get('all-event',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchAllEventAdmin'])
                ->name('admin-cafe-all-event');
        Route::get('all-course',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchAllCourseAdmin'])
                ->name('admin-cafe-all-course');
        Route::get('all-workshop',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchAllWorkshopAdmin'])
                ->name('admin-cafe-all-workshop');
        Route::get('question-category',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchQuestionCategoryAdmin'])
                ->name('admin-cafe-question-category');
        Route::get('question-list',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchQuestionListAdmin'])
                ->name('admin-cafe-question-list');
        Route::get('question-answer',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchQuestionAnswerAdmin'])
                ->name('admin-cafe-question-answer');
        Route::get('my-event',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyEventAdmin'])
                ->name('admin-cafe-my-event');
        Route::get('my-workshop',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyWorkshopAdmin'])
                ->name('admin-cafe-my-workshop');
        Route::get('my-course',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCourseAdmin'])
                ->name('admin-cafe-my-course');
        Route::get('my-service',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyServiceAdmin'])
                ->name('admin-cafe-my-service');

        Route::get('manage-event',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageEventAdmin'])
                ->name('admin.manage-event');
        Route::get('manage-workshop',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageWorkshopAdmin'])
                ->name('admin-cafe-manage-workshop');
        Route::get('manage-course',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageCourseAdmin'])
                ->name('admin-cafe-manage-course');
        Route::get('manage-service',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageServiceAdmin'])
                ->name('admin-cafe-manage-service');
        Route::get('moderator',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchModeratorAdmin'])
                ->name('admin-cafe-moderator');
        Route::get('reserve-a-seat',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchReserveSeatAdmin'])
                ->name('admin-cafe-reserve-a-seat');
        Route::get('registered-member-list',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchRegisteredMemberListAdmin'])
                ->name('admin.cafe-registered-member-list');

        Route::delete('delete-reg-member',
                [App\Http\Controllers\ResearchCafeAdminController::class,'deleteRegMember'])
                ->name('admin.delete_reg_member');

        Route::get('member-profile/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMemberProfileAdmin'])
                ->name('admin.cafe-member-profile');
        //Event
        Route::get('create-event',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCreateEventAdmin'])
                ->name('admin.create-event');

        Route::get('event/edit/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'editEventAdmin'])
                ->name('admin.edit-event');

        Route::get('/search-member/{search_terms}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'searchMember']);

        Route::get('/search-company/{search_terms}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'searchCompany']);

        Route::get('/search-member-number/{search_terms}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'searchByMemberNo']);

        Route::get('create-workshop',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCreateWorkshopAdmin'])
                ->name('admin-cafe-create-workshop');
        Route::get('create-course',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCreateCourseAdmin'])
                ->name('admin-cafe-create-course');
        Route::get('manage-event-details/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageEventDetailsAdmin'])
                ->name('admin-cafe-manage-event-details');
        Route::get('my-community',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCommunityAdmin'])
                ->name('admin-cafe-my-community');
        Route::get('my-community-details',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');

        Route::get('my-community-details',
                [App\Http\Controllers\AjaxCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');

});

// Cafe Ajax
Route::get('ajax/{name}',[
        App\Http\Controllers\AjaxController::class,'get'
])->name('ajax-get');

Route::post('ajax/{name}',[
        App\Http\Controllers\AjaxController::class,'post'
])->name('ajax-post');

// Both Ajax
Route::get('admin/ajax-admin/{name}',[
        AjaxCafeAdminController::class,'get'
])->name('admin.ajax-get');

Route::post('admin/ajax-admin/{name}',[
       AjaxCafeAdminController::class,'post'
])->name('admin.ajax-post');

Route::get('modal/{name}',[
        App\Http\Controllers\ModalController::class,'get'
])->name('modal-get');
Route::post('modal/{name}',[
        App\Http\Controllers\ModalController::class,'post'
])->name('modal-post');
//Route::get('ajax/{name}','AjaxController@get')->name('ajax-get');
//Route::post('ajax/{name}','AjaxController@post')->name('ajax-post');
Route::get('sub-content/{name}', [
        App\Http\Controllers\Applicant\SubContentController::class, 'get'
])->name('sub-content');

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





