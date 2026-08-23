<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

// Route::get('/', function () {
//     return redirect('https://researchadmission.com/login');
//     // return redirect('http://research_applicant.test/login');
// });

Route::get('/register-cafe-demo',
        [App\Http\Controllers\HomeController::class,'signupFormCafeDemo']
)->name('register-cafe-demo');

// rs-applicant posts to {RESEARCH_CAFE_URL}/cafe/cafe-signin (prod path).
// Local Herd (cafe/ as public) also needs /cafe-signin.
Route::post('/cafe-signin',
        [App\Http\Controllers\Auth\ResearchCafLoginController::class, 'cafeLogin']
)->name('cafe-signin');
Route::post('/cafe/cafe-signin',
        [App\Http\Controllers\Auth\ResearchCafLoginController::class, 'cafeLogin']
)->name('research-cafe-login');


// Research Cafe
// Route::group(['prefix'=>'cafe'], function(){
    Route::get('become-a-member', [App\Http\Controllers\HomeController::class,'becomeMemberSignup'] )->name('become-a-member');
    Route::get('sign-up', [App\Http\Controllers\HomeController::class,'sign_up'] )->name('sign-up');
    Route::get('welcome-portal', [App\Http\Controllers\HomeController::class,'welcomeResearchCafe'] )->name('welcome-portal');
    Route::get('/password/reset', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPwEmailRequestForm']);
    Route::post('/password/email',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'sendCafeResetLinkEmail'])->name('password.cafe_request');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'passwordResetForm']);
    Route::post('password/reset',[App\Http\Controllers\Auth\ResearchCafePasswordResetController::class,'resetPassword']);
    Route::get('/login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'showCafeLoginForm'])->name('login');
    Route::get('/cafe/login', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'showCafeLoginForm'])->name('cafe-login');
// });

// Route::post('/cafe-signin', [App\Http\Controllers\Auth\ResearchCafLoginController::class,'cafeLogin'])->name('cafe-signin');
// Route::post('/cafe/admin-signin', [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLogin'])->name('cafe-admin-signin');
// Route::get('/admin', [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLoginForm'])->name('admin-login-form');




// Route::get('sub-content/{name}', [
//         App\Http\Controllers\Applicant\SubContentController::class, 'get'
// ])->name('sub-content');




// Cron Jobs
// Route::group([
// 	'middleware'=>['check.cron-job-token'],
// 	'namespace'=>'Applicant',
// 	'prefix'=>'cron-job',
// 	'as'=>'cron-job.'
// ], function(){

// 	Route::get(
//         'admission-proposal-reminder',
//         [App\Http\Controllers\Applicant\CronJobController::class, 'admission_proposal_reminder']
//     );

// });


// Route::group([
// 	'middleware'=>['subscription.cron-job-token'],
// 	'namespace'=>'Applicant',
// 	'prefix'=>'cron-job',
// 	'as'=>'cron-job.'
// ], function(){

// 	Route::get(
//         'yearly-subscription-payment',
//         [App\Http\Controllers\Applicant\CronJobController::class, 'yearly_subscription_payment']
//     );

// });





