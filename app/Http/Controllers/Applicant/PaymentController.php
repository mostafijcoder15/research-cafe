<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\StudentProposal;
use App\Models\ReferUser;
use App\Models\Supervisor;
use App\Models\SuitablePackage;
use App\Proposal;
use App\User;
use Auth;
use Mail;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaymentController extends Controller
{
    public function __construct()
   {
       $this->middleware('auth');
   }


    public function processTransaction(Request $req)
    {
        $user=Auth::user();

        $amount = $req->payment_amount;

        if(isset($amount)){

            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();

            $student_proposal =StudentProposal::find($req->id);
            $student_proposal->student_apply_ref =studentRefNoGenerate();

            if($amount ==100){
                $service_name ="Premium Apply - {$student_proposal->student_apply_ref} (10 Days)";
            }elseif($amount ==50){
                $service_name ="Premium Apply - {$student_proposal->student_apply_ref} (20 Days)";
            }elseif($amount ==30){
                $service_name ="Premium Apply - {$student_proposal->student_apply_ref} (30 Days)";
            }
            // else{
            //     $service_name ="Premium Apply - {$student_proposal->student_apply_ref} (10 Days)";
            // }

            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('successTransaction'),
                    "cancel_url" => route('cancelTransaction'),
                ],
                "purchase_units" => [

                    0 => [
                        "amount" => [
                            "currency_code" => "GBP",
                            "value" => "$amount",
                        ],

                        'description' =>$service_name,
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {

                $student_proposal->proposal_id =$req->proposal_id;
                $student_proposal->payment_id =$response['id']; 
                $student_proposal->start_year =$req->startdate;
                $student_proposal->start_month =$req->startmonth;
                $student_proposal->preferred_start_date =$req->startdate.'-'.$req->startmonth.'-'.'01'; 
                $student_proposal->created_by =$req->student_id; 
                $student_proposal->update();


                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        return redirect()->away($links['href']);
                    }
                }
                return redirect()
                    ->route('application')
                    ->with('error', 'Payment failed.');
            } else {
                return redirect()
                    ->route('application')
                    ->with('error', $response['message'] ?? 'Payment failed.');
            }

        }else{

            $student_proposal =StudentProposal::find($req->id);
            $student_proposal->proposal_id =$req->proposal_id;
            $student_proposal->payment_amount =NULL;
            $student_proposal->start_year =$req->startdate;
            $student_proposal->start_month =$req->startmonth;
            $student_proposal->preferred_start_date =$req->startdate.'-'.$req->startmonth.'-'.'01';
            $student_proposal->student_apply_ref =studentRefNoGenerate();
            $student_proposal->proposal_submit_status = 1;
            $student_proposal->submitted_date = now();
            $student_proposal->created_by =$req->student_id;
            $student_proposal->draft_status =1; // Q-Form
            $student_proposal->update();

            $exp_date_update = ReferUser::find($student_proposal->invite_id);
            if($exp_date_update){
                $exp_date_update->invitaion_exp_date = NULL;
                $exp_date_update->update();
            }

            $student_data =User::find($req->student_id);
            if($student_data){
                $student_data->freez_profile =1;
                $student_data->update();
            }

            $teacher =Supervisor::find($student_proposal->teacher_id);

            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }

            $premium = "";

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title =$proposal->title;

            if($student_data){
                $data['name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['receive_email']= $student_data->email;
                $data['premium']= $premium;
                $data['proposal_title']= $proposal_title;
                $data['proposal_type']= 'proposal';
                $data['proposalDetails'] = $proposal;
                $data['designation'] = $teacher->designation;
                $user_mail =$student_data->email;
                $from = 'notification@researchadmission.com';
                Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
                    $message->from($from);
                    $message->to($user_mail)->subject('Apply Ref:' .$student_proposal->student_apply_ref. '- Proposal has been submitted successfully ');
                });

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$user));
            }


            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $registered_supervisor = $teacher->sign_up;

            if($registered_supervisor == 1){
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['premium']=$premium;
                $data['proposal_title']=$proposal_title; 
                $data['receive_email']=$teacher->email;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                // Mail::send('email.teacher_proposal_email',$data, function ($message) use ($user_mail,$from) {
                Mail::send('email.basic_supervisor_proposal_submit_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('New Proposal Received - Action Required');
                });

                \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));

            }else{
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['university'] = $university;
                $data['apply_ref'] = $student_proposal->student_apply_ref;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                $data['application_id']=$student_proposal->id;
                $data['receive_email']=$teacher->email;
                $student_name = $student_data->first_name.' '.$student_data->last_name;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.direct_supervisor_email',$data, function ($message) use ($user_mail,$from,$student_name) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Action Required : Research Admission – New proposal received");
                });
            }

            return redirect()
                    ->route('my-application')
                    ->with('success','Application has been submitted.');
        }

    }


    public function successTransaction(Request $req){

        $user=Auth::user();
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($req['token']);

        if(isset($response['purchase_units'][0]['payments']['captures'][0]['id'])){
            $transactionID = $response['purchase_units'][0]['payments']['captures'][0]['id'];
        }

        if(isset($response['purchase_units'][0]['payments']['captures'][0]['amount']['value'])){
            $amount = $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
        }

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $student_proposal =StudentProposal::where('payment_id',$response['id'])->first();
            $student_proposal->payment_amount =$amount;
            $student_proposal->payment_status =1;
            $student_proposal->payment_date =now();
            $student_proposal->payment_id = $transactionID;
            $student_proposal->proposal_submit_status = 1;
            $student_proposal->submitted_date = now();
            $student_proposal->draft_status =1; // Q-Form
            $student_proposal->update();

            $exp_date_update = ReferUser::find($student_proposal->invite_id);
            if($exp_date_update){
                $exp_date_update->invitaion_exp_date = NULL;
                $exp_date_update->update();
            }

            $student_data =User::find($student_proposal->student_id);
            if($student_data){
                $student_data->freez_profile =1;
                $student_data->update();
            }

            $teacher =Supervisor::find($student_proposal->teacher_id);

            if($teacher->university_name){
                $university =$teacher->university_name;
            }else{
                $university = cn($teacher,'university.name','');
            }

            $proposal =Proposal::where(
                'student_id',$student_proposal->student_id
            )->where(
                'id',$student_proposal->proposal_id
            )->first();

            $proposal_title =$proposal->title;

            $premium = " ";

            if($student_proposal->payment_status ==1){
                $premium = 'Premium';

            }

            if($student_data){
                $data['name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['teacher'] = $teacher->first_name.' '.$teacher->last_name;
                $data['designation']= $teacher->designation;
                $data['university'] = $university;
                $data['submission_date'] = utc_to_ltz($student_proposal->submitted_date, 'd M Y', local_tz($user));
                $data['receive_email']=$student_data->email;
                $data['proposal_title']=$proposal_title;
                $data['proposal_type']= 'proposal';
                $data['student_proposal'] = $student_proposal;
                $data['premium']=$premium;
                $user_mail =$student_data->email;
                $from = 'notification@researchadmission.com';
                Mail::send('email.student_proposal_email',$data, function ($message) use ($user_mail,$from,$student_proposal) {
                    $message->from($from);
                    $message->to($user_mail)->subject('Apply Ref:' .$student_proposal->student_apply_ref. '- Proposal has been submitted successfully ');
                });

                \Notification::send($student_data, new \App\Notifications\ApplicationSentNotification($student_proposal,$teacher,$user));
            }


            $registered_supervisor = $teacher->sign_up;
            $supervisor_type = $teacher->premium_type;

            if($registered_supervisor == 1){
                // $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                // $data['university'] = $university;
                // $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                // $data['proposal_title'] =$proposal_title;
                // $data['premium'] =$premium;
                // $data['submission_date']=$student_proposal->submitted_date;
                // $data['receive_email']=$teacher->email;
                // $user_mail =$teacher->email;
                // $from = 'notification@researchadmission.com';

                // Mail::send('email.teacher_proposal_email',$data, function ($message) use ($user_mail,$from) {
                //     $message->from($from);
                //     $message->to($user_mail)->subject('New Proposal Received - Action Required');
                // });

                // \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));
                if($supervisor_type == 1){ // Basic Supervisor
                    $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                    $data['ref_no'] = $teacher->ref_no;
                    $data['university'] = $university;
                    $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                    $data['proposal_title'] = $proposal_title;
                    $data['premium'] =$premium;
                    $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['apply_ref'] = $student_proposal->student_apply_ref;
                    $data['receive_email']=$teacher->email;
                    $data['application_id']=$student_proposal->id;
                    
                    $user_mail =$teacher->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.basic_supervisor_proposal_submit_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('New Proposal Received – Awaiting Your Review');
                    });

                    \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));

                }else{
                    // Premium Supervisor
                    $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                    $data['ref_no'] = $teacher->ref_no;
                    $data['premium'] = $premium;
                    $data['university'] = $university;
                    $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                    $data['proposal_title'] = $proposal_title;
                    $data['submission_date']= utc_to_ltz($student_proposal->submitted_date, 'd M Y g:i A', local_tz($user));
                    $data['student_apply_ref']= $student_proposal->student_apply_ref;
                    $data['receive_email']=$teacher->email;
                    $user_mail =$teacher->email;
                    $from = 'notification@researchadmission.com';

                    Mail::send('email.premium_supervisor_proposal_submit_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('New Proposal Received – Awaiting Your Review');
                    });

                    \Notification::send($teacher, new \App\Notifications\NewProposalNotification($student_proposal,$proposal,$student_data));
                } 

            }else{
                $data['name'] = $teacher->first_name.' '.$teacher->last_name;
                $data['ref_no'] = $teacher->ref_no;
                $data['university'] = $university;
                $data['apply_ref'] = $student_proposal->student_apply_ref;
                $data['std_name'] = $student_data->first_name.' '.$student_data->last_name;
                $data['proposal_title'] =$proposal->title;
                $data['submission_date']=$student_proposal->submitted_date;
                $data['application_id']=$student_proposal->id;
                $data['receive_email']=$teacher->email;
                $student_name = $student_data->first_name.' '.$student_data->last_name;
                $user_mail =$teacher->email;
                $from = 'notification@researchadmission.com';

                Mail::send('email.direct_supervisor_email',$data, function ($message) use ($user_mail,$from,$student_name) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Self-Funded PhD Candidate – Request for Pre-assessment");
                });
            }

            return redirect()
                ->route('application')
                ->with('success', 'Payment successful and Application has been submitted.');
        
        }else {
            return redirect()
                ->route('application')
                ->with('error', $response['message'] ?? 'Payment failed.');
        }
    } 


    public function cancelTransaction(Request $req)
    {
         $student_proposal =StudentProposal::where('payment_id',$req['token'])->first();
         if(isset($student_proposal)){
            $student_proposal->proposal_id =NULL;
            $student_proposal->payment_id =NULL; 
            $student_proposal->start_year =NULL;
            $student_proposal->start_month =NULL;
            $student_proposal->preferred_start_date =NULL;
            $student_proposal->student_apply_ref =NULL; 
            $student_proposal->created_by =NULL;
            $student_proposal->update();
         }
        return redirect()
            ->route('application')
            ->with('error', $response['message'] ?? 'Payment canceled.');
    }



    public function packageTransaction(Request $req)
    {
        $user=Auth::user();

        $package_amount = $req->package_amount;

        if(isset($package_amount)){

            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken(); 

            if($package_amount ==50){
                //$package ="Pro Package";
                $package ="Premium Package";
            }
            // elseif($package_amount ==100){
            //     $package ="Premium Package";
            // }

            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('successPackageTransaction'),
                    "cancel_url" => route('cancelPackageTransaction'),
                ],
                "purchase_units" => [

                    0 => [
                        "amount" => [
                            "currency_code" => "GBP",
                            "value" => "$package_amount",
                        ],

                        'description' =>$package,
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {  
                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        return redirect()->away($links['href']);
                    }
                }
                return redirect()
                    ->route('application')
                    ->with('error', 'Payment failed.');
            } else {
                return redirect()
                    ->route('application')
                    ->with('error', $response['message'] ?? 'Payment failed.');
            }

        }
    }

    public function successPackageTransaction(Request $req){
        $user=Auth::user();
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($req['token']);

        
        if(isset($response['purchase_units'][0]['payments']['captures'][0]['id'])){
            $transactionID = $response['purchase_units'][0]['payments']['captures'][0]['id']; 
        }

        if(isset($response['purchase_units'][0]['payments']['captures'][0]['amount']['value'])){
            $package_amount = $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
        }
         

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {  

            if($package_amount =="50.00"){
                $package ='Premium';  //'Pro'
                $status =2; // 1
            }
            // elseif($package_amount =="100.00"){
            //     $package ='Premium';
            //     $status =2;
            // }

            $suitable_package = new SuitablePackage;
            $suitable_package->student_id = $user->id;
            $suitable_package->transaction_id = $transactionID;  
            $suitable_package->package = $package;  
            $suitable_package->amount = $package_amount;  
            $suitable_package->save();

             
           $user_update =User::find($user->id);
           $user_update->suitable_package_status =$status;
           $user_update->suitable_package_date = now();
           $user_update->update(); 
          
            return redirect()
                ->route('find-supervisor')
                ->with('success', 'Payment successfully paid and Your Package start.');
        
        }else {
            return redirect()
                ->route('find-supervisor')
                ->with('error', $response['message'] ?? 'Payment failed.');
        }
    }

    public function cancelPackageTransaction(Request $req)
    { 
        return redirect()
            ->route('find-supervisor')
            ->with('error', $response['message'] ?? 'Payment canceled.');
    }

}