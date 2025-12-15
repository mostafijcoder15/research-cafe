<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supervisor;
use App\StudentProposal;
use App\User;
use Mail;

class CronJobController extends Controller
{
    public function admission_proposal_reminder(){

    	//$send_email_days=TRUE;

        $carbon =new \Carbon\Carbon;
        $now= $carbon->now();


        $supervisor_ids = Supervisor::where(
            'sign_up',0
        )->pluck('id')->toArray();

        $student_proposal = StudentProposal::whereIn(
            'teacher_id',$supervisor_ids
        )->where(
            'proposal_status',1
        )->where('accepted_status',0)->get();


        if($student_proposal){
            foreach($student_proposal as $proposal){
                $submitted_date  = $carbon->parse($proposal->submitted_date);
                $send_email_days = $now->diffInDays($submitted_date);

                //return $send_email_days;

                $teacher =Supervisor::find($proposal->teacher_id);
                $student =User::find($proposal->student_id);

                if($teacher->university_name){
                    $university =$teacher->university_name;
                }else{
                    $university = cn($teacher,'university.name','');
                }

                if($send_email_days ==7 ||  $send_email_days ==15 ||  $send_email_days ==30){

                    try{
                        $data['teacher_name'] = $teacher->first_name.' '.$teacher->last_name;
                        $data['student_name'] = $student->first_name.' '.$student->last_name;
                        $data['apply_ref'] = $proposal->student_apply_ref;
                        $data['university'] = $university;
                        $data['proposal_id'] = $proposal->id;
                        $data['receive_email']=$teacher->email;
                        $user_mail =$teacher->email;
                        $from = 'notification@researchadmission.com';

                        Mail::send('email.friendly_reminder_email',$data, function ($message) use ($user_mail,$from) {
                            $message->from($from);
                            $message->to($user_mail)->subject("Action Required : Research Admission - Proposal awaiting for review");
                        });

                        model('CronjobLog')::create([
                            'name'=>"Friendly Reminder",
                            'proposal_id'=>$proposal->id,
                            'days'=>$send_email_days,
                            'time'=>date('Y-m-d H:i:s'),
                            'created_at'=>date('Y-m-d H:i:s')
                        ]);

                    }catch(\Exception $ex){
                       info($ex->getMessage());
                    }
                }elseif($send_email_days == 60){
                    try{
                        $data['teacher_name'] = $teacher->first_name.' '.$teacher->last_name;
                        $data['student_name'] = $student->first_name.' '.$student->last_name;
                        $data['apply_ref'] = $proposal->student_apply_ref;
                        $data['university'] = $university;
                        $data['receive_email']=$teacher->email;
                        $user_mail =$teacher->email;
                        $from = 'notification@researchadmission.com';

                        Mail::send('email.final_reminder_email',$data, function ($message) use ($user_mail,$from) {
                            $message->from($from);
                            $message->to($user_mail)->subject("Final Reminder: Review of Doctoral Admission Proposal");
                        });

                        model('CronjobLog')::create([
                            'name'=>"Final Reminder",
                            'proposal_id'=>$proposal->id,
                            'days'=>$send_email_days,
                            'time'=>date('Y-m-d H:i:s'),
                            'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }catch(\Exception $ex){
                       info($ex->getMessage());
                    }
                }elseif($send_email_days == 71){

                    try{

                        $change_status = StudentProposal::find($proposal->id);
                        $change_status->feedback_msg ="No response from supervisor";
                        $change_status->proposal_status =8;
                        $change_status->update();

                        model('CronjobLog')::create([
                            'name'=>"Withdrawn",
                            'proposal_id'=>$proposal->id,
                            'days'=>$send_email_days,
                            'time'=>date('Y-m-d H:i:s'),
                            'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }catch(\Exception $ex){
                        info($ex->getMessage());
                    }
                }
            }

        }

        return res_msg('Admission proposal reminder eamil send successfully.');
        //return 'Admission proposal reminder eamil send successfully.';

    }


    public function yearly_subscription_payment(){
        $today = \Carbon\Carbon::today();

        $users = User::where('subscription_payment_status', 1)
            ->whereNotNull('last_subscription_date')
            ->get();

        foreach ($users as $user) {

            // Next year's exact payment date
            $nextPaymentDate = \Carbon\Carbon::parse($user->last_subscription_date)->addYear();

            // Check only exact match (==)
            if ($today->isSameDay($nextPaymentDate)) {
                $user->subscription_payment_status = 0;
                $user->save();
            }
        }

        return 'Yearly subscription payment updated.';
    }


}
