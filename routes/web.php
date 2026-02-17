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

 

 
Route::get('sub-content/{name}', [
        App\Http\Controllers\Applicant\SubContentController::class, 'get'
])->name('sub-content');


 Route::get('basic-ajax/{name}', [App\Http\Controllers\BasicController::class,'ajax_get'])
        ->name('basic.ajax-get');

Route::post('basic-ajax/{name}', [App\Http\Controllers\BasicController::class,'ajax_post'])
->name('basic.ajax-post');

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


Route::post('delete_reg_member_open', function(Request $req){

        die('Here...');

        $membership = \App\Models\ResearchCafe::find($req->delete_id);

        info($membership);

        if (!$membership) {
                return response()->json(['msg' => 'Data not found'], 404);
        } 
        
        if ($membership->last_session_id) {
        \DB::table('sessions')
                ->where('id', $membership->last_session_id)
                ->delete();
        }

        $membership->delete();
        return response(
        ['msg'=>'Deleted successfully.']
        );

}); 


