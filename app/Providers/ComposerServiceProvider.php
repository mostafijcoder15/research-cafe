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
        View::composer('research_cafe.layouts.header','App\Http\ViewComposers\HeaderInformationComposer');
        View::composer('research_cafe.cafe_admin.layouts.header','App\Http\ViewComposers\AdminCafeHeaderInformationComposer');
        

    }
}
