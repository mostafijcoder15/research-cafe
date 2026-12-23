<?php

// Route::get('/register-cafe',
//         [App\Http\Controllers\HomeController::class,'signupFormCafe']
// )->name('signup-form-cafe');



Route::get('basic-ajax/{name}', [App\Http\Controllers\BasicController::class,'ajax_get'])
        ->name('basic.ajax-get');

Route::post('basic-ajax/{name}', [App\Http\Controllers\BasicController::class,'ajax_post'])
->name('basic.ajax-post');

Route::middleware(['cafe.auth'])->group(function () {
        Route::get('/my-wallet', [App\Http\Controllers\ResearchCafeController::class, 'cafeWallet'])
                ->name('cafe.wallet');
        Route::post('/my-wallet/pay', [App\Http\Controllers\StripePaymentController::class, 'walletPost'])
                ->name('cafe.wallet.pay');
        Route::post('/my-wallet/topup', [App\Http\Controllers\StripePaymentController::class, 'walletTopupPost'])
                ->name('cafe.wallet.topup');

        Route::get('/',
                [App\Http\Controllers\ResearchCafeController::class,'cafeHome'])
                ->name('cafe-home');

        Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeController::class,'cafeLogout'])->name('cafe.logout');

        Route::get('/profile',
                [App\Http\Controllers\ResearchCafeController::class,'researchCafeProfile'])
                ->name('cafe-profile');

        // Route::get('/dashboard',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchDashboard'])
        //         ->name('cafe-dashboard');

        Route::get('/dashboard',
                [App\Http\Controllers\ResearchCafeController::class,'researchDashboardNew'])
                ->name('cafe-dashboard');

        // Route::get('event-details',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchEventDetails'])
        //         ->name('cafe-event-details');
        Route::get('event/details/{id}',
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
        Route::get('all-workshop-by-session-type',
                [App\Http\Controllers\ResearchCafeController::class,'researchAllWorkshopSessionType'])
                ->name('cafe-all-workshop-by-session-type');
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

        Route::get('by-all-event',
                [App\Http\Controllers\ResearchCafeController::class,'researchByAllEvent'])
                ->name('cafe-by-all-event');

        Route::get('by-all-workshop',
                [App\Http\Controllers\ResearchCafeController::class,'researchByAllWorkshop'])
                ->name('cafe-by-all-workshop');

        Route::get('by-all-course',
                [App\Http\Controllers\ResearchCafeController::class,'researchByAllCourse'])
                ->name('cafe-by-all-course');

        // Route::get('manage-event',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchManageEvent'])
        //         ->name('cafe-manage-event');
        // Route::get('manage-workshop',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchManageWorkshop'])
        //         ->name('cafe-manage-workshop');
        // Route::get('manage-course',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchManageCourse'])
        //         ->name('cafe-manage-course');
        Route::get('manage-service',
                [App\Http\Controllers\ResearchCafeController::class,'researchManageService'])
                ->name('cafe-manage-service');

        Route::get('reserve-a-seat',
                [App\Http\Controllers\ResearchCafeController::class,'researchReserveSeat'])
                ->name('cafe-reserve-a-seat');
        Route::get('reserve-a-seat-new/{id}',
            [App\Http\Controllers\ResearchCafeController::class,'researchReserveSeatNew'])
            ->name('cafe-reserve-a-seat-new');
        // Route::get('create-workshop',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchCreateWorkshop'])
        //         ->name('cafe-create-workshop');
        // Route::get('create-course',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchCreateCourse'])
        //         ->name('cafe-create-course');
        // Route::get('manage-event-details',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchManageEventDetails'])
        //         ->name('cafe-manage-event-details');
        Route::get('my-community',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCommunity'])
                ->name('cafe-my-community');

        Route::get('my-community-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCommunityDetails'])
                ->name('cafe-my-community-details');

        Route::get('my-community-new',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyCommunityNew'])
                ->name('cafe-my-community-new');

        Route::get('community-group/{id}',
                [App\Http\Controllers\ResearchCafeController::class,'researchCommunityGroup'])
                ->name('cafe-community-group');

        Route::get('community-event-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchCommunityEventDetails'])
                ->name('cafe-community-event-details');

        Route::get('consultant-dashboard',
                [App\Http\Controllers\ResearchCafeController::class,'researchHostDashboard'])
                ->name('cafe-consultant-dashboard');

        Route::redirect('host-dashboard', 'consultant-dashboard', 301);

        // Route::get('consultant-dashboard-v2',
        //         [App\Http\Controllers\ResearchCafeController::class,'researchHostDashboardV2'])
        // ->name('cafe-consultant-dashboard-v2');

        Route::get('manage-session-details/{id}',
                [App\Http\Controllers\ResearchCafeController::class,'manageSessionDetails'])
        ->name('cafe-manage-session-details');

        Route::get('consultant/course/create',
                [App\Http\Controllers\ResearchCafeController::class,'hostCourseCreate'])
        ->name('cafe-consultant-course-create');

        Route::get('consultant/course/edit/{id}',
                [App\Http\Controllers\ResearchCafeController::class,'hostCourseEdit'])
        ->name('cafe-consultant-course-edit');

        Route::get('consultant/workshop/create',
                [App\Http\Controllers\ResearchCafeController::class,'hostWorkshopCreate'])
        ->name('cafe-consultant-workshop-create');

        Route::get('consultant/workshop/edit/{id}',
                [App\Http\Controllers\ResearchCafeController::class,'hostWorkshopEdit'])
        ->name('cafe-consultant-workshop-edit');

        Route::redirect('host/course/create', 'consultant/course/create', 301);
        Route::redirect('host/course/edit/{id}', 'consultant/course/edit/{id}', 301);
        Route::redirect('host/workshop/create', 'consultant/workshop/create', 301);
        Route::redirect('host/workshop/edit/{id}', 'consultant/workshop/edit/{id}', 301);

        Route::get('host-earnings',
                [App\Http\Controllers\ResearchCafeController::class,'researchHostEarnings'])
                ->name('cafe-host-earnings');

        Route::get('host-invoice-details',
                [App\Http\Controllers\ResearchCafeController::class,'researchHostInvoiceDetails'])
                ->name('cafe-host-invoice-details');

        Route::get('consultant-agreement',
                [App\Http\Controllers\ResearchCafeController::class,'researchConsultantAgreement'])
                ->name('cafe-consultant-agreement');

        Route::get('create-workshop-guide',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateWorkshopGuide'])
                ->name('cafe-create-workshop-guide');

        Route::get('create-course-guide',
                [App\Http\Controllers\ResearchCafeController::class,'researchCreateCourseGuide'])
                ->name('cafe-create-course-guide');

        Route::get('host-registration',
                [App\Http\Controllers\ResearchCafeController::class,'researchHostRegistration'])
                ->name('cafe-host-registration');

        Route::get('community-guideline',
                [App\Http\Controllers\ResearchCafeController::class,'researchCommunityGuideline'])
                ->name('cafe-community-guideline');

        Route::get('my-booking',
                [App\Http\Controllers\ResearchCafeController::class,'researchMyBooking'])
                ->name('cafe-my-booking');

        // Booking list — "Contact your Consultant" conversation (member side)
        Route::get('consultant-conversation/{eventId}',
                [App\Http\Controllers\ConsultantConversationController::class,'show'])
                ->whereNumber('eventId')
                ->name('cafe.consultant-conversation.show');

        Route::post('consultant-conversation/{eventId}',
                [App\Http\Controllers\ConsultantConversationController::class,'send'])
                ->whereNumber('eventId')
                ->name('cafe.consultant-conversation.send');

        // Host/consultant side — session member list "Messages" modal
        Route::get('consultant-conversation/{eventId}/{memberId}',
                [App\Http\Controllers\ConsultantConversationController::class,'hostShow'])
                ->whereNumber('eventId')
                ->whereNumber('memberId')
                ->name('cafe.consultant-conversation.host-show');

        Route::post('consultant-conversation/{eventId}/{memberId}',
                [App\Http\Controllers\ConsultantConversationController::class,'hostSend'])
                ->whereNumber('eventId')
                ->whereNumber('memberId')
                ->name('cafe.consultant-conversation.host-send');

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

        Route::get('become-a-peer',
                [App\Http\Controllers\ResearchCafeController::class,'become_a_peer'])
                ->name('become-a-peer');

        // Cafe Ajax
        Route::get('ajax/{name}',[
                App\Http\Controllers\AjaxController::class,'get'
        ])->name('ajax-get');

        Route::post('ajax/{name}',[
                App\Http\Controllers\AjaxController::class,'post'
        ])->name('ajax-post');

        Route::get('modal/{name}',[
                App\Http\Controllers\ModalController::class,'get'
        ])->name('modal-get');
        Route::post('modal/{name}',[
                App\Http\Controllers\ModalController::class,'post'
        ])->name('modal-post');

        Route::get('sub-content/{name}', [
                App\Http\Controllers\SubContentController::class, 'get'
        ])->name('cafe.sub-content');


        Route::post('stripe', [
                App\Http\Controllers\StripePaymentController::class, 'stripePost'
        ])->name('stripe.post');
});


?>
