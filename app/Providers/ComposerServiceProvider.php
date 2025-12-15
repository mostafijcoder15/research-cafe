<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('applicant.layouts.header','App\Http\ViewComposers\ApplicationNotificationComposer');
        View::composer('applicant.layouts.left_menu','App\Http\ViewComposers\CountViewComposer');
        View::composer('website.layouts.header','App\Http\ViewComposers\WebsiteViewComposer');
       // View::composer('supervisor.layout.header','App\Http\ViewComposers\SupervisorNotificationComposer');
       // View::composer('admin.layouts.header','App\Http\ViewComposers\AdminNotificationComposer');

    }
}
