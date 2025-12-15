<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\MyProject;
use Carbon\Carbon;


class WebsiteViewComposer{
    public function compose(View $view){

		$user = Auth::user();

        $projectsQuery = MyProject::where('publish_status', 1)
			->where('active_status', 1)
            ->where(function ($query) {
               $query->where(function ($subQuery) {
                    $subQuery->where('deadline_type', 1)
                        ->whereNotNull('deadline_date')
                        ->where('deadline_date', '>=',Carbon::today());
               })
            ->orWhere(function ($subQuery) {
                    $subQuery->where('deadline_type', 2)
                        ->whereNull('deadline_date');
               });
            })->count();

        $view->with('projectsQuery',$projectsQuery);
    }
}

?>
