<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Institution;
use App\Workexperience;
use App\Score;
use App\User;
use App\Proposal;
use App\StudentProposalUpload;
use App\StudentProposal;
use App\AcademicLevel;
use App\Models\Department;
use App\Models\Publication;
use App\Models\ReferUser;
use App\Models\MarketCountry;
use App\Models\FundingStatus;
use App\Models\MyProject;
use App\Models\ResearchProjectKeyword;
use App\Models\Supervisor;
use App\Models\SavedAdvert;
use App\Models\PaymentReference;
use Auth;
use DB;
use Carbon\Carbon;


class StudentHomeController extends Controller
{

   public function __construct()
   {
       $this->middleware('auth');
   }

   public function index(){
      $user = Auth::user();
      $student_proposal =StudentProposal::where(
         'student_id',$user->id
      )->where(
         'proposal_submit_status',1
      )->orderBy('id','DESC')->get();

      $applicant_essential_keywords = ResearchProjectKeyword::where('student_id', $user->id)
         ->pluck('keyword')
         ->toArray();

      $keywords = implode(',', $applicant_essential_keywords);

      // Check if proposal uploaded
      $hasProposal = Proposal::where('student_id', $user->id)->exists();
      $hasPublication = Publication::where('student_id', $user->id)->exists();
      $hasWorkexperience = Workexperience::where('student_id', $user->id)->exists();
      $hasScore = Score::where('student_id', $user->id)->exists();
      $hasEducation = Institution::where('student_id', $user->id)->exists();

      // Check if profile is complete
      $isProfileComplete = (
         $user->is_publication == 1 &&
         $user->is_work_experience == 1 &&
         $user->is_education == 1 &&
         $user->is_test_score == 1 &&
         in_array($user->is_attended_conference, [1, 2]) &&
         (!($user->is_publication == 1) || $hasPublication) &&
         (!($user->is_work_experience == 1) || $hasWorkexperience) &&
         (!($user->is_education == 1) || $hasEducation) &&
         (!($user->is_test_score == 1) || $hasScore)
      );


      return view('applicant.home',compact('student_proposal','keywords','hasProposal','isProfileComplete'));
   }

   public function myApplication(){

      $user = Auth::user();
      $proposal= Proposal::where('student_id',$user->id)->doesntExist();
      $publication =User::where('id',$user->id)->where('is_publication',0)->exists();
      $worK_exp =User::where('id',$user->id)->where('is_work_experience',0)->exists();
      $institution =User::where('id',$user->id)->where('is_education',0)->exists();
      $score =User::where('id',$user->id)->where('is_test_score',0)->exists();
      $proposals= Proposal::where('student_id',$user->id)->get();
      $student_proposal =StudentProposal::where('student_id',$user->id)
         ->where('draft_status',1);
         //->get();

      $studentProposalClone = clone $student_proposal;

      $statusCounts = [
         'Decision Waiting'=> 0,
         'On-Hold'         => 0,
         'Interested'      => 0,
         'Rejected'        => 0,
         'Terminate'       => 0,
         'Withdrawn'       => 0,
      ];

      $statusCountsRaw = $studentProposalClone
         ->selectRaw('proposal_status, proposal_submit_status, COUNT(*) as count')
         ->groupBy('proposal_status', 'proposal_submit_status')
         ->get();


      // Get status counts (numeric keys if stored as ID)
      foreach ($statusCountsRaw as $row) {
         $status = $row->proposal_status;
         $count = $row->count;
         $proposal_submit_status = $row->proposal_submit_status;
         // if (in_array($status, [1, 2, 3]))
         if ($status == 1 && $proposal_submit_status == 1) {
            $statusCounts['Decision Waiting'] += $count;
         } elseif ($status == 4) {
            $statusCounts['On-Hold'] += $count;
         } elseif ($status == 5) {
            $statusCounts['Interested'] += $count;
         } elseif ($status == 6) {
            $statusCounts['Rejected'] += $count;
         } elseif ($status == 7) {
            $statusCounts['Terminate'] += $count;
         } elseif ($status == 8) {
            $statusCounts['Withdrawn'] += $count;
         }
      }

      // Add Total
        $statusCounts['Total'] = array_sum($statusCounts);

        $desiredOrder = ['Total', 'Decision Waiting', 'On-Hold', 'Interested', 'Rejected', 'Terminate', 'Withdrawn'];

        $statusCounts = collect($statusCounts)->sortBy(function($value, $key) use ($desiredOrder) {
            return array_search($key, $desiredOrder);
        })->all();

        $statusColors = [
            'Total' => '',
            'Decision Waiting' => 'blue',
            'on-Hold' => 'gold',
            'Interested' => 'blue',
            'Rejected' => 'red',
            'Terminate' => 'red',
            'Withdrawn' => 'purple',
        ];


        $availabe_invitation = ReferUser::where('email',$user->email)
            ->where('invited_status',0 )// pending)
            ->whereNull('project_id')
            ->orderBy('created_at','DESC')
            ->get();

        $myProjectInvitation = ReferUser::where('email',$user->email)
            ->where('invited_status',0 )// pending)
            ->whereNotNull('project_id')
            ->orderBy('created_at','DESC')
            ->get();

        $derect_registration = ReferUser::where(
            'email',$user->email
        )->doesntExist();

        $total_apply = ReferUser::where(
            'student_id',$user->id
        )->count();

        $years=range((int)date('Y'), date('Y')+1);

        $lastPaymentRef = PaymentReference::where('user_id', $user->id)
                    ->latest()
                    ->first();

        if ($lastPaymentRef) {

            $expiryTime = $lastPaymentRef->created_at->addHours(48);
            $now = now();

            if ($now->lt($expiryTime)) {

                // Remaining hours only
                $remainingHours = $now->diffInHours($expiryTime);

                if ($remainingHours > 0) {
                    $remaining_hours = $remainingHours;
                } else {
                    // remaining = 0 → hide it
                    $remaining_hours = null;
                }

            } else {
                // expired after 48 hours
                $remaining_hours = null;
            }

        } else {
            $remaining_hours = null;
        }

      $data =[
         'proposal'=>$proposal,
         'publication'=>$publication,
         'worK_exp'=>$worK_exp,
         'institution'=>$institution,
         'score'=>$score,
         'student_proposal'   =>$student_proposal->orderBy('id','DESC')->get(),
         'availabe_invitation'=>$availabe_invitation,
         'myProjectInvitation'=>$myProjectInvitation,
         'derect_registration'=>$derect_registration,
         'user'=>$user,
         'total_apply'=>$total_apply,
         'statusCounts'=>$statusCounts,
         'statusColors'=>$statusColors,
         'years'=>$years,
         'proposals'=>$proposals,
         'remaining_hours'=>$remaining_hours,
      ];
      return view('applicant.application',$data);
   }

   public function application_super_invitation(){
      $user = Auth::user();

      $excludedReferUserIds = StudentProposal::where('proposal_submit_status', 1)
         ->pluck('invite_id')  // foreign key to refer_user.id
         ->unique()
         ->toArray();

      $mySupervisorInvitation = ReferUser::where('email',$user->email)
         ->whereIn('invited_status',[0,1])// 0 = pending ; 1 = accepted
         ->whereNull('project_id')
         //->whereNotIn('id', $excludedReferUserIds)
         ->orderBy('created_at','DESC')
         ->paginate(30);


      $total_invite_apply = StudentProposal::where('student_id',$user->id)->where('proposal_submit_status', 1)->count();

      $data =[
         'mySupervisorInvitation'=>$mySupervisorInvitation,
         'user'=>$user,
         'total_apply'=>$total_invite_apply,
      ];
      return view('applicant.application_super_invitation',$data);
   }


   public function myProjectInvitation(){
      $user = Auth::user();

      $myProjectInvitation = ReferUser::where('email',$user->email)
         ->whereIn('invited_status',[0,1] )
         ->whereNotNull('project_id')
         ->orderBy('created_at','DESC')
         ->paginate(30);

      $total_apply = ReferUser::where(
         'student_id',$user->id
      )->count();

      $data =[
         'myProjectInvitation'=>$myProjectInvitation,
         'user'=>$user,
         'total_apply'=>$total_apply,
      ];
      return view('applicant.application_project_invitation',$data);
   }

   public function myProfile()
    {
         $user = Auth::user();
         $publications= Publication::where('student_id',$user->id)->get();
         $institution= Institution::where('student_id',Auth::user()->id)->get();
         $work_experience= Workexperience::where('student_id',Auth::user()->id)->get();
         $score= Score::where('student_id',$user->id)->get();
         $proposal= Proposal::where('student_id',$user->id)->orderBy('id','DESC')->get();
         $user_info= User::find($user->id);
         $academic_level= AcademicLevel::all();
         $proposal_files= StudentProposalUpload::where('student_id',$user->id)->get();
         $departments = Department::where('status',1)->orderBy('name','ASC')->get();
         $fundingStatus = FundingStatus::where('status',1)->orderBy('f_name','ASC')->get();

         $is_freez_profile = User::where(
            'id',$user->id
         )->where(
            'freez_profile','!=',0
         )->exists();

         $proposalNotExist= Proposal::where('student_id',$user->id)->exists();

         $data =[
            'publications'=>$publications,
            'is_freez_profile'=>$is_freez_profile,
            'institution'=>$institution,
            'academic_level'=>$academic_level,
            'work_experience'=>$work_experience,
            'score'=>$score,
            'user_info'=>$user_info,
            'proposal'=>$proposal,
            'proposal_files'=>$proposal_files,
            'departments'=>$departments,
            'fundingStatus'=>$fundingStatus,
            'proposalNotExist'=>$proposalNotExist,
         ];

        return view('applicant.profile',$data);
    }

    public function myProposal()
    {
         $user = Auth::user();
         $user_info= User::find($user->id);
         $proposal= Proposal::where('student_id',$user->id)->orderBy('id','DESC')->get();
         $departments = Department::where('status',1)->orderBy('name','ASC')->get();

         $data =[
            'user_info'=>$user_info,
            'proposal'=>$proposal,
            'departments'=>$departments,
         ];

        return view('applicant.proposal',$data);
    }


    public function explore(){
      return view('applicant.explore');
    }




    public function institution_save(Request $request)
    {
        $student =Auth::user();
        $institution= New  Institution;
        $institution->student_id= Auth::user()->id;
        $institution->academic_level= $request->academiclevel;
        $institution->subject= $request->subject;
        $institution->institution= $request->institution;
        $institution->passing_year= $request->passingyear;
        //$institution->during= $request->during;
        $institution->result= $request->result;
        //$institution->start_date= date($request->startdate.'-'.$request->startmonth.'-01');
        //$institution->end_date= date($request->enddate.'-'.$request->endmonth.'-30');
        $institution->save();

        $data = User::find($student->id);
        $data->is_education =1;
        $data->update();

        return redirect()->back()->with('Added successfully.');
    }

    public function work_save(Request $request)
    {
        $work_experience= New  Workexperience;
        $work_experience->student_id= Auth::user()->id;
        $work_experience->company_name= $request->companyname;
        $work_experience->designation= $request->designation;
        $work_experience->currently_working= $request->currentlyworking ? 0 : 1;
        $work_experience->start_date= date($request->startdate.'-'.$request->startmonth.'-01');
        if($request->enddate && $request->endmonth){
          $work_experience->end_date= date($request->enddate.'-'.$request->endmonth.'-01');
        }
        $work_experience->save();
        return redirect()->back()->with('Added successfully.');
    }



     public function proposal_save(Request $request)
     {

         $student_id =Auth::user()->id;
         $proposal= new  Proposal;
         $proposal->student_id= $student_id;
         $proposal->proposal_ref= proposalRefNoGenerate($student_id);
         $proposal->title= $request->title;
         $proposal->methology= $request->methology;
         $proposal->department= $request->department;
         $proposal->status= $request->status;

         if($request->documentfile instanceof \Illuminate\Http\UploadedFile){

            $file=$request->documentfile;

            $ext=$file->getClientOriginalExtension();

            if($ext=='docx' || $ext=='doc'){

               $domPdfPath = base_path('vendor/dompdf/dompdf');
               \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);
               \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');
               $Content=\PhpOffice\PhpWord\IOFactory::load($file->getPathName());
               $PDFWriter=\PhpOffice\PhpWord\IOFactory::createWriter($Content,'PDF');

               $rand_file_name=uniqid().'.pdf';

               $PDFWriter->save(public_path("tmp_files/{$rand_file_name}"));
               //$PDFWriter->save(modified_public_path("tmp_files/{$rand_file_name}"));

               $file = new \Illuminate\Http\UploadedFile(public_path("tmp_files/{$rand_file_name}"), $rand_file_name);
               //$file = new \Illuminate\Http\UploadedFile(modified_public_path("tmp_files/{$rand_file_name}"), $rand_file_name);

               $media=upload_aws_media($file,[
                  'model' =>get_class($proposal),
                  'model_id'=>$proposal->id,
                  'document_type'=>'applicant_proposal_document'
               ]);

               $proposal->document_file=$media->id;

            }else{

               $media=upload_aws_media($request->documentfile,[
                  'model' =>get_class($proposal),
                  'model_id'=>$proposal->id,
                  'document_type'=>'applicant_proposal_document'
               ]);

               $proposal->document_file=$media->id;
            }
         }

         $proposal->save();

         return redirect()->back()->with('Added successfully.');
     }

     public function save_as_complete()
     {
         $user= User::find(Auth::user()->id);
         $user->save_as_complete= 1;
         $user->save();
        return redirect()->back()->with('Added successfully.');
     }

     public function education_remove($id)
     {
        $institution= Institution::find($id);
        $institution->delete();
     }

     public function work_remove($id)
     {
        $work_experience= Workexperience::find($id);
        $work_experience->delete();
     }

     public function score_remove($id)
     {
        $score=  Score::find($id);
        $score->delete();
     }

     public function proposal_remove($id)
     {
        $proposal=  Proposal::find($id);
        $proposal->delete();
     }

     public function institution_update($id,Request $request)
     {
      $institution= Institution::find($id);
      $institution->student_id= Auth::user()->id;
      $institution->academic_level= $request->academiclevel;
      $institution->subject= $request->subject;
      $institution->institution= $request->institution;
      $institution->passing_year= $request->passingyear;
      $institution->during= $request->during;
      $institution->result= $request->result;
      $institution->start_date= date($request->startdate.'-'.$request->startmonth.'-01');
      $institution->end_date= date($request->enddate.'-'.$request->endmonth.'-30');
      $institution->update();
      return redirect()->back()->with('Updated successfully.');
     }

     public function work_update($id,Request $request)
     {
      $work_experience= Workexperience::find($id);
      $work_experience->student_id= Auth::user()->id;
      $work_experience->company_name= $request->companyname;
      $work_experience->designation= $request->designation;
      $work_experience->currently_working= $request->checkbox;
      $work_experience->start_date= date($request->startdate.'-'.$request->startmonth.'-01');
      $work_experience->end_date= date($request->enddate.'-'.$request->endmonth.'-01');
      $work_experience->update();
      return redirect()->back()->with('Updated successfully.');
     }

     public function score_update($id,Request $request)
     {
        $score= Score::find($id);
        $score->student_id= Auth::user()->id;
        $score->test_date= Carbon::parse($request->testdate)->format('Y-m-d');
        $score->expiration_date= Carbon::parse($request->expirationdate)->format('Y-m-d');
        $score->test_name= $request->testname;
        $score->overall_score= $request->overallscore;
        $score->listening= $request->listening;
        $score->writing= $request->speaking;
        $score->reading= $request->writing;
        $score->speaking= $request->reading;
        $score->update();
        return redirect()->back()->with('Updated successfully.');
     }

     public function proposal_update($id,Request $request)
     {
        $proposal=Proposal::find($id);
        $proposal->student_id= Auth::user()->id;
        $proposal->title= $request->title;
        $proposal->methology= $request->methology;
        $proposal->department= $request->department;
        $proposal->status= $request->status;

        $proposal->update();
        return redirect()->back()->with('Added successfully.');
     }

   //   public function proposal_media_upload(Request $request)
   //   {
   //          $student_doc=new StudentProposalUpload;
   //          $student_doc->student_id=Auth::user()->id;
   //          $student_doc->created_by=Auth::user()->id;
   //      if($request->documentfile!=''){
   //          $destinationPath =   public_path('/uploads/proposal');
   //          $file = $request->documentfile;
   //          $ext = $file->getClientOriginalExtension();
   //          $fileName = time().'documentfile_'.'.'.$ext;
   //          if(file_exists($destinationPath.'/'.$fileName)){
   //              @unlink($destinationPath.'/'.$fileName);
   //          }
   //          $file->move($destinationPath, $fileName);

   //          $student_doc->document_file = $fileName;
   //          $student_doc->file_type = $ext;
   //          $student_doc->save();
   //          return redirect()->back()->with('Added successfully.');
   //      }
   //   }

     public function change_work_experience($status)
     {
        $change_work_experience= Auth::user();
        $change_work_experience->is_work_experience=$status;
        $change_work_experience->update();
     }
      public function change_test_score($status)
     {
        $change_test_score= Auth::user();
        $change_test_score->is_test_score=$status;
        $change_test_score->update();
     }


     public function ref_search(Request $req){
         $data['teacher'] ="";
         if($req->teacher_ref_no){
            $data['teacher'] =User::where(
                'ref_no',$req->teacher_ref_no
            )->where(
                'is_available',1
            )->first();
         }

        return view('ref_search_load',$data);
     }


     public function profile_setting(){
         $user = Auth::user();
         $applicant = User::find($user->id);
         $countries=DB::table('countries')->orderBy('name','ASC')->get();
         return view('applicant.setting',compact('applicant','countries'));
     }

     public function find_supervisor(){
         $user = Auth::user();
         $applicant = User::find($user->id);
      //    $countries = MarketCountry::where(
      //       'status', 1
      //   )->select(
      //       'market_countries.*', \DB::raw('(SELECT name FROM countries WHERE market_countries.country_id = countries.id ) as name')
      //   )->orderBy('name')->get();

         $countries = MarketCountry::query()
            ->select(
                'market_countries.country_id',
                DB::raw('(SELECT name FROM countries WHERE countries.id = market_countries.country_id) as name'),
            )
            ->addSelect([
                'supervisorsTagged' => Supervisor::query()
                    ->selectRaw('COUNT(DISTINCT supervisors.id)')
                    ->join('research_interest_details', 'supervisors.id', '=', 'research_interest_details.teacher_id')
                    ->join('universities', 'supervisors.university_id', '=', 'universities.id')
                    ->leftJoin('departments', 'supervisors.department_id', '=', 'departments.id')
                    ->leftJoin('categories', 'departments.category_id', '=', 'categories.id')
                    ->whereColumn('universities.country_id', 'market_countries.country_id')
                    ->where('supervisors.supervisor_type', '!=', 'co-supervisor')
                    ->where('supervisors.is_available', 1)
            ])
            ->where('market_countries.status', 1)
            ->having('supervisorsTagged', '>', 0)
            ->orderBy('name', 'ASC')
            ->get();

         return view('applicant.find_supervisor',compact('applicant','countries'));
     }

     public function find_a_project(){

         $user = Auth::user();
         $applicant = User::find($user->id);
         // $countries = MarketCountry::where(
         //       'status', 1
         // )->select(
         //       'market_countries.*', \DB::raw('(SELECT name FROM countries WHERE market_countries.country_id = countries.id ) as name')
         // )->orderBy('name')->get();

         $countries = MarketCountry::query()
            ->select(
                'market_countries.country_id',
                DB::raw('(SELECT name FROM countries WHERE countries.id = market_countries.country_id) as name'),
            )
            ->addSelect([
                'supervisorsTagged' => Supervisor::query()
                    ->selectRaw('COUNT(DISTINCT supervisors.id)')
                    ->join('research_interest_details', 'supervisors.id', '=', 'research_interest_details.teacher_id')
                    ->join('universities', 'supervisors.university_id', '=', 'universities.id')
                    ->leftJoin('departments', 'supervisors.department_id', '=', 'departments.id')
                    ->leftJoin('categories', 'departments.category_id', '=', 'categories.id')
                    ->whereColumn('universities.country_id', 'market_countries.country_id')
                    ->where('supervisors.supervisor_type', '!=', 'co-supervisor')
                    ->where('supervisors.is_available', 1)
            ])
            ->where('market_countries.status', 1)
            ->having('supervisorsTagged', '>', 0)
            ->orderBy('name', 'ASC')
            ->get();

         return view('applicant.find_a_project' ,compact('applicant','countries'));
     }


     public function saveAdvertsList(){

         $student = \Auth::user();

         $projectsQuery = MyProject::whereHas('savedAdvert', function ($query) use ($student) {
            $query->where('student_id', $student->id)
                  ->where([
                    ['saved_status', 1],
                    ['publish_status', 1],
                    ['active_status', 1],
                  ]);
         })->where(function ($query) {
               $query->where(function ($subQuery) {
                     $subQuery->where('deadline_type', 1)
                              ->whereNotNull('deadline_date');
               })
               ->orWhere(function ($subQuery) {
                     $subQuery->whereIn('deadline_type', [2, null])
                              ->whereNull('deadline_date');
               });
            })->paginate(50);


         $advertsProject = $projectsQuery->map(function($project) use($student){

            $supervisor = $project->teacher;
            //$project_student = $project->project_student;

            $currentDate = \Carbon\Carbon::now()->startOfDay();
				$deadlineDate = \Carbon\Carbon::parse($project->deadline_date)->startOfDay();
				$daysRemaining = $currentDate->diffInDays($deadlineDate, false);

				if(!empty($supervisor->department_id) && $supervisor->department_name){
					$departmentName = $supervisor->department_name->name ?? '';
				}elseif(!empty($supervisor->uni_admin_id) && $supervisor->uniDepartment){
					$departmentName = $supervisor->uniDepartment->name ?? '';
				}

            $get_invite_apply = ReferUser::query()
                ->where('project_id', $project->id)
                ->where('teacher_id', $supervisor->id)
                ->where('student_id', $student->id)
                ->where('email', $student->email)
                ->exists();

             $accept_invitation = ReferUser::query()
                ->where('project_id', $project->id)
                ->where('teacher_id', $supervisor->id)
                ->where('student_id', $student->id)
                ->where('email', $student->email)
                ->where('invited_status',1)
                ->exists();

            return[
               'supervisorId'     => $supervisor->id ?? '',
					'projectIds'       => $project->id ?? '',
					'created'          => $project->created_at ?? '',
					'supervisor_name'  => ($supervisor->first_name ?? '') . ' ' . ($supervisor->last_name ?? ''),
					'department'       => $departmentName ?? '',
					'designation'      => $supervisor->designation ?? '',
					'start_date'       => $project->start_date ? date('M Y', strtotime($project->start_date)) : 'Year round',
					'deadline_date'    => $project->deadline_date ? date('d M Y', strtotime($project->deadline_date)) : 'Year round',
					'funding_status'   => $project->funding_status,
					'title'    		    => $project->project_title,
					'study_type'       => $project->study_type,
					'open_to'    	    => $project->open_to == 1 ? 'International' : 'Domestic',
					'nationality_flag' => optional($supervisor->country_name)->iso_3166_2 ?? '',
					'nationality'      => optional($supervisor->country_name)->name ?? '',
					'uni_country_flag' => optional($supervisor->university->country)->iso_3166_2 ?? '',
					'uni_country_name' => optional($supervisor->university->country)->name ?? '',
					'uni_name' 		    => optional($supervisor->university)->name ?? '',
					'uni_logo' 		    => $project->teacher->university->uni_logo_id ? tmp_aws_media($project->teacher->university->uni_logo_id) : '',
					'deadline_type'    => $project->deadline_type,
					'daysRemaining'    => $daysRemaining,
					'saveAdvertStatus' => $project->savedAdvert->saved_status ?? 0,
               'get_invite_apply'  => $get_invite_apply,
               'accept_invitation'=> $accept_invitation,
            ];
         });

         $data['advertsProject'] = $advertsProject;
         $data['pagination'] = $projectsQuery;

        return view('applicant.save_adverts_list',$data);

     }

     public function payment_history(){
        return view('applicant.payment_history');
     }

     public function payment_details(){
        return view('applicant.payment_details');
     }

     public function logout(){
        \Auth::guard()->logout();
        request()->session()->invalidate();
        return redirect('/login');

    }


    public function applicationNew(){
      $user = Auth::user();
      $proposal= Proposal::where('student_id',$user->id)->doesntExist();
      $publication =User::where('id',$user->id)->where('is_publication',0)->exists();
      $worK_exp =User::where('id',$user->id)->where('is_work_experience',0)->exists();
      $institution =User::where('id',$user->id)->where('is_education',0)->exists();
      $score =User::where('id',$user->id)->where('is_test_score',0)->exists();
      $student_proposal =StudentProposal::where('student_id',$user->id)
         ->where('draft_status',1)
         ->orderBy('id','DESC')
         ->get();
      $availabe_invitation = ReferUser::where('email',$user->email)
         ->where('invited_status',0 )// pending)
         ->whereNull('project_id')
         ->orderBy('created_at','DESC')
         ->get();

      $myProjectInvitation = ReferUser::where('email',$user->email)
         ->where('invited_status',0 )// pending)
         ->whereNotNull('project_id')
         ->orderBy('created_at','DESC')
         ->get();

      $derect_registration = ReferUser::where(
         'email',$user->email
      )->doesntExist();

      $total_apply = ReferUser::where('student_id',$user->id)
                     ->whereNull('project_id')
                     ->count();

      $data =[
         'proposal'=>$proposal,
         'publication'=>$publication,
         'worK_exp'=>$worK_exp,
         'institution'=>$institution,
         'score'=>$score,
         'student_proposal'=>$student_proposal,
         'availabe_invitation'=>$availabe_invitation,
         'myProjectInvitation'=>$myProjectInvitation,
         'derect_registration'=>$derect_registration,
         'user'=>$user,
         'total_apply'=>$total_apply,
      ];
      return view('applicant.application_new',$data);
   }

}
