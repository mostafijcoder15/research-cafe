<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;
use App\Models\ReferUser;
use App\Models\MyProject;
use App\StudentProposal;

class CountViewComposer{
    public function compose(View $view){

		$user = Auth::user();

        $excludedReferUserIds = StudentProposal::where('proposal_submit_status', 1)
                ->pluck('invite_id')  // foreign key to refer_user.id
                ->unique()
                ->toArray();

        $supervisorInvites  = ReferUser::where('email',$user->email)
                ->whereNotIn('id', $excludedReferUserIds)
                ->where('invited_status', 0)// 0 = pending ; 1 = accepted
                ->whereNull('project_id')
                ->count();

        $projectInvites  = ReferUser::where('email',$user->email)
                ->whereNotIn('id', $excludedReferUserIds)
                ->where('invited_status', 0)// 0 = pending ; 1 = accepted
                ->whereNotNull('project_id')
                ->count();

        $savedAdverts  =  MyProject::whereHas('savedAdvert', function ($query) use ($user) {
            $query->where('student_id', $user->id)
                 ->where([
                    ['saved_status', 1],
                    ['publish_status', 1],
                    ['active_status', 1],
                  ]);
            })->where(function ($query) {
               $query->where(function ($subQuery) {
                //   $subQuery->where('deadline_type', 1)
                //         ->whereNotNull('deadline_date')
                //         ->where('deadline_date', '>=', \Carbon\Carbon::today());
                    $subQuery->where('deadline_type', 1)
                        ->whereNotNull('deadline_date');
               })
            ->orWhere(function ($subQuery) {
                  $subQuery->whereIn('deadline_type', [2, null])
                        ->whereNull('deadline_date');
               });
            })->count();

        $view->with('supervisorInvites',$supervisorInvites);
        $view->with('projectInvites',$projectInvites);
        $view->with('savedAdverts',$savedAdverts);
    }
}

?>
