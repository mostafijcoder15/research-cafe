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
 
Route::get('/register-cafe', [App\Http\Controllers\HomeController::class,'signupFormCafe'])->name('signup-form-cafe');
Route::get('/register-cafe-demo', [App\Http\Controllers\HomeController::class,'signupFormCafeDemo'])->name('signup-form-cafe'); 
 

Route::get('/cafe/dashboard-demo',
        [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
        ->name('cafe-dashboard');
Route::get('/cafe/event-details',
        [App\Http\Controllers\ResearchCafeController::class,'researchEventDetails'])
        ->name('cafe-event-details');

// Research Cafe
Route::group(['prefix'=>'cafe'], function(){
    Route::get('become-a-member', [App\Http\Controllers\HomeController::class,'becomeMemberSignup'] )->name('become-a-member');
    Route::get('sign-up', [App\Http\Controllers\HomeController::class,'sign_up'] )->name('sign-up');
    Route::get('welcome-portal', [App\Http\Controllers\HomeController::class,'welcomeResearchCafe'] )->name('welcome-portal');
    Route::get('/password/reset', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPwEmailRequestForm']);
    Route::post('/password/email',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'sendCafeResetLinkEmail'])->name('password.cafe_request');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'passwordResetForm']);
    Route::post('password/reset',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPassword']);
    Route::get('/login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'showCafeLoginForm'])->name('cafe-login');
    Route::post('/research-cafe-login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'cafeLogin'])->name('research-cafe-login');
});

Route::group(['middleware' => ['researchcafe'], 'prefix'=>'cafe'], function() {
    Route::get('/profile',
        [App\Http\Controllers\ResearchCafeController::class,'researchCafeProfile'])
        ->name('cafe-profile');
    Route::get('/dashboard',
        [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
        ->name('cafe-dashboard');
    Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeController::class,'cafeLogout'])->name('cafe-logout');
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





