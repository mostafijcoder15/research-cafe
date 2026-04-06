<?php


Route::get('/',
        [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLoginForm']
)->name('admin-login-form');

Route::post('/admin-signin',
        [App\Http\Controllers\Auth\ResearchCafeAdminLoginController::class,'cafeAdminLogin']
)->name('cafe-admin-signin');

Route::middleware(['admin.auth'])->group(function () {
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

        Route::get('manage-event',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageEventAdmin'])
                ->name('admin.manage-event');
        Route::get('manage-event-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageEventAdminNew'])
                ->name('admin.manage-event-new');
        Route::get('manage-workshop',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageWorkshopAdmin'])
                ->name('admin.manage-workshop');
        Route::get('manage-workshop-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageWorkshopAdminNew'])
                ->name('admin.manage-workshop-new');
        Route::get('manage-course',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageCourseAdmin'])
                ->name('admin.manage-course');
        Route::get('manage-course-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageCourseAdminNew'])
                ->name('admin.manage-course-new');
        Route::get('manage-service',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageServiceAdmin'])
                ->name('admin-cafe-manage-service');
        Route::get('moderator',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchModeratorAdmin'])
                ->name('admin-cafe-moderator');
        Route::get('moderator-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchModeratorAdminNew'])
                ->name('admin-cafe-moderator-new');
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
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateEventAdmin'])
                ->name('admin.create-event');

        Route::get('event/create-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateEventAdminNew'])
                ->name('admin.create-event-new');

        Route::get('event/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editEventAdmin'])
                ->name('admin.edit-event');

        Route::get('event/edit-new/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editEventAdminNew'])
                ->name('admin.edit-event-new');

        Route::get('/search-member/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchMember']);

        Route::get('/search-company/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchCompany']);

        Route::get('/search-member-number/{search_terms}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'searchByMemberNo']);

        //Workshop
        Route::get('workshop/create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateWorkshopAdmin'])
                ->name('admin.create-workshop');

        Route::get('workshop/create-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateWorkshopAdminNew'])
                ->name('admin.create-workshop-new');

        Route::get('workshop/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editWorkshop'])
                ->name('admin.edit-workshop');
        //Course
        Route::get('course/create',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateCourseAdmin'])
                ->name('admin.create-course');

        Route::get('course/create-new',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchCreateCourseAdminNew'])
                ->name('admin.create-course-new');

        Route::get('course/edit/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'editCourse'])
                ->name('admin.edit-course');

        // Content Details
        Route::get('manage-event/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageEventDetailsAdmin'])
                ->name('admin-cafe-manage-event-details');

        Route::get('manage-event/details-new/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageEventDetailsAdminNew'])
                ->name('admin-cafe-manage-event-details-new');

        Route::get('manage-workshop/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageWorkshopDetails'])
                ->name('admin-cafe-manage-workshop-details');

        Route::get('manage-course/details/{id}',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchManageCourseDetails'])
                ->name('admin-cafe-manage-course-details');

        Route::get('my-community',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyCommunityAdmin'])
                ->name('admin-cafe-my-community');

        Route::get('my-community-details',
                [App\Http\Controllers\Admin\ResearchCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');

        Route::get('sub-content/{name}', [
                App\Http\Controllers\Admin\SubContentController::class, 'get'
        ])->name('admin.sub-content');

});

?>
