<?php

        Route::post('cafe-logout', [App\Http\Controllers\ResearchCafeAdminController::class,'cafeAdminLogout'])->name('admin.logout');

        Route::get('/dashboard',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCafeDashboardAdmin'])
                ->name('cafe-admin-dashboard');
        // Route::get('event-details',
        //         [App\Http\Controllers\ResearchCafeAdminController::class,'researchEventDetailsAdmin'])
        //         ->name('admin-cafe-event-details');
        Route::get('event/details/{id}',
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
                ->name('admin.manage-workshop');
        Route::get('manage-course',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageCourseAdmin'])
                ->name('admin.manage-course');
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
        Route::get('event/create',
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

        //Workshop
        Route::get('workshop/create',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCreateWorkshopAdmin'])
                ->name('admin.create-workshop');

        Route::get('workshop/edit/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'editWorkshop'])
                ->name('admin.edit-workshop');
        //Course       
        Route::get('course/create',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchCreateCourseAdmin'])
                ->name('admin.create-course');  

        Route::get('course/edit/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'editCourse'])
                ->name('admin.edit-course');

        // Content Details     
        Route::get('manage-event/details/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageEventDetailsAdmin'])
                ->name('admin-cafe-manage-event-details');

        Route::get('manage-workshop/details/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageWorkshopDetails'])
                ->name('admin-cafe-manage-workshop-details');

        Route::get('manage-course/details/{id}',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchManageCourseDetails'])
                ->name('admin-cafe-manage-course-details'); 

        Route::get('my-community',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCommunityAdmin'])
                ->name('admin-cafe-my-community');
        Route::get('my-community-details',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');

        Route::get('my-community-details',
                [App\Http\Controllers\ResearchCafeAdminController::class,'researchMyCommunityDetailsAdmin'])
                ->name('admin-cafe-my-community-details');
        
        // Both Ajax
        Route::get('ajax-admin/{name}',[
                App\Http\Controllers\AjaxCafeAdminController::class,'get'
        ])->name('admin.ajax-get');

        Route::post('ajax-admin/{name}',[
                App\Http\Controllers\AjaxCafeAdminController::class,'post'
        ])->name('admin.ajax-post');

?>