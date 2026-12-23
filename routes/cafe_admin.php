<?php


Route::get('/',
        [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLoginForm']
)->name('admin-login-form');

Route::post('/admin-signin',
        [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLogin']
)->name('cafe-admin-signin');

Route::middleware(['admin.auth'])->group(function () {
        Route::get('members/{memberId}/wallet', [App\Http\Controllers\Admin\CafeWalletController::class, 'show'])
                ->whereNumber('memberId')->name('admin.wallet.show');
        Route::post('members/{memberId}/wallet', [App\Http\Controllers\Admin\CafeWalletController::class, 'activate'])
                ->whereNumber('memberId')->name('admin.wallet.activate');
        Route::post('wallets/{walletId}/credit', [App\Http\Controllers\Admin\CafeWalletController::class, 'credit'])
                ->whereNumber('walletId')->name('admin.wallet.credit');
        Route::post('wallets/{walletId}/debit', [App\Http\Controllers\Admin\CafeWalletController::class, 'debit'])
                ->whereNumber('walletId')->name('admin.wallet.debit');
        Route::post('wallets/{walletId}/refund', [App\Http\Controllers\Admin\CafeWalletController::class, 'refund'])
                ->whereNumber('walletId')->name('admin.wallet.refund');
        Route::post('wallets/{walletId}/holds', [App\Http\Controllers\Admin\CafeWalletController::class, 'hold'])
                ->whereNumber('walletId')->name('admin.wallet.hold');
        Route::post('wallets/{walletId}/holds/{holdId}/settle', [App\Http\Controllers\Admin\CafeWalletController::class, 'settleHold'])
                ->whereNumber('walletId')->whereNumber('holdId')->name('admin.wallet.hold-settle');
        Route::patch('wallets/{walletId}/status', [App\Http\Controllers\Admin\CafeWalletController::class, 'status'])
                ->whereNumber('walletId')->name('admin.wallet.status');
        Route::patch('wallets/{walletId}/settings', [App\Http\Controllers\Admin\CafeWalletController::class, 'settings'])
                ->whereNumber('walletId')->name('admin.wallet.settings');

        // Both Ajax
        Route::get('ajax/{name}', [App\Http\Controllers\Admin\AjaxController::class,'ajax_get'])
        ->name('admin.ajax-get');

        Route::post('ajax/{name}', [App\Http\Controllers\Admin\AjaxController::class,'ajax_post'])
        ->name('admin.ajax-post');

        Route::post('cafe-logout',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'cafeAdminLogout'])
                ->name('admin.logout');

        Route::get('/dashboard',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCafeDashboardAdmin'])
                ->name('cafe-admin-dashboard');

        Route::get('/dashboard-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCafeDashboardAdminNew'])
                ->name('cafe-admin-dashboard-new');

        Route::get('event/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchEventDetailsNewAdmin'])
                ->name('admin.cafe-event-details-new');
        Route::get('all-event',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchAllEventAdmin'])
                ->name('admin-cafe-all-event');
        Route::get('all-course',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchAllCourseAdmin'])
                ->name('admin-cafe-all-course');
        Route::get('all-workshop',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchAllWorkshopAdmin'])
                ->name('admin-cafe-all-workshop');
        Route::get('question-category',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchQuestionCategoryAdmin'])
                ->name('admin-cafe-question-category');
        Route::get('question-list',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchQuestionListAdmin'])
                ->name('admin-cafe-question-list');
        Route::get('question-answer',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchQuestionAnswerAdmin'])
                ->name('admin-cafe-question-answer');
        Route::get('my-event',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyEventAdmin'])
                ->name('admin-cafe-my-event');
        Route::get('my-workshop',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyWorkshopAdmin'])
                ->name('admin-cafe-my-workshop');
        Route::get('my-course',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyCourseAdmin'])
                ->name('admin-cafe-my-course');
        Route::get('my-service',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyServiceAdmin'])
                ->name('admin-cafe-my-service');

        Route::get('manage-service',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageServiceAdmin'])
                ->name('admin-cafe-manage-service');

        Route::get('moderator',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'moderatorPlatform'])
                ->name('admin-cafe-moderator');
        Route::get('reserve-a-seat',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchReserveSeatAdmin'])
                ->name('admin-cafe-reserve-a-seat');
        Route::get('reserve-a-seat-new',
            [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchReserveSeatNew'])
            ->name('cafe-reserve-a-seat-new');
        Route::get('registered-member-list',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchRegisteredMemberListAdmin'])
                ->name('admin.cafe-registered-member-list');

        Route::delete('delete-reg-member',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'deleteRegMember'])
                ->name('admin.delete_reg_member');

        Route::get('member-profile/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMemberProfileAdmin'])
                ->name('admin.cafe-member-profile');


        //Event

        Route::get('event/create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'createEvent'])
                ->name('admin.create-event');

        Route::get('event/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editEvent'])
                ->name('admin.edit-event');

         Route::get('manage-event',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageEvent'])
                ->name('admin.manage-event');

        Route::get('manage-event/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageEventDetails'])
                ->name('admin-cafe-manage-event-details');

        Route::get('/search-member/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchMember']);

        Route::get('/search-company/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchCompany']);

        Route::get('/search-member-number/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchByMemberNo']);


        // Workshop
        Route::get('workshop/create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'createWorkshop'])
                ->name('admin.create-workshop');

        Route::get('workshop/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editWorkshop'])
                ->name('admin.edit-workshop');

        Route::get('manage-workshop',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageWorkshop'])
                ->name('admin.manage-workshop');

        Route::get('manage-workshop/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageWorkshopDetails'])
                ->name('admin-cafe-manage-workshop-details');


        //Course

        Route::get('manage-course',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageCourse'])
                ->name('admin.manage-course');

        Route::get('course/create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'createCourse'])
                ->name('admin.create-course');

        Route::get('course/create-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'createCourse'])
                ->name('admin.create-course-new');

        Route::get('course/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editCourse'])
                ->name('admin.edit-course');

        Route::get('manage-course/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'manageCourseDetails'])
                ->name('admin-cafe-manage-course-details');



        Route::get('my-community',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyCommunityAdmin'])
                ->name('admin-cafe-my-community');

        Route::get('my-community-details',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');

        Route::get('manage-community',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageCommunityAdmin'])
                ->name('admin-cafe-manage-community');

        Route::get('community-create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCommunityCreateAdmin'])
                ->name('admin-cafe-community-create');

        Route::get('community/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCommunityEditAdmin'])
                ->name('admin-cafe-community-edit');

        Route::get('community-group/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCommunityGroup'])
                ->name('admin-cafe-community-group');

        Route::get('event-registered-member/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchEventRegisteredMemberAdmin'])
                ->name('admin-cafe-event-registered-member');

        Route::get('host-verification',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchHostVerification'])
                ->name('admin-cafe-host-verification');

        Route::get('community-request',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCommunityRequest'])
                ->name('admin-cafe-community-request');

        Route::get('host-tracker',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchHostTracker'])
                ->name('admin-cafe-host-tracker');

        Route::get('manage-session-details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageSessionDetails'])
                ->name('admin-cafe-manage-session-details');

        Route::get('payouts',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchPayouts'])
                ->name('admin-cafe-payouts');

        Route::get('invoices/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchInvoices'])
                ->name('admin-cafe-invoices');

        Route::get('invoice-details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchInvoiceDetails'])
                ->whereNumber('id')
                ->name('admin-cafe-invoice-details');

        Route::get('sub-content/{name}', [
                App\Http\Controllers\Admin\SubContentController::class, 'get'
        ])->name('admin.sub-content');

        // Admin session member conversation (reply always allowed for admin)
        Route::get('consultant-conversation/{eventId}/{memberId}', [
                App\Http\Controllers\ConsultantConversationController::class, 'adminShow'
        ])->whereNumber('eventId')->whereNumber('memberId')
        ->name('admin.consultant-conversation.show');
        Route::post('consultant-conversation/{eventId}/{memberId}', [
                App\Http\Controllers\ConsultantConversationController::class, 'adminSend'
        ])->whereNumber('eventId')->whereNumber('memberId')
        ->name('admin.consultant-conversation.send');


        Route::get('modal/{name}',[
                App\Http\Controllers\Admin\ModalController::class,'get'
        ])->name('admin.modal-get');
        Route::post('modal/{name}',[
                App\Http\Controllers\Admin\ModalController::class,'post'
        ])->name('admin.modal-post');

});

?>
