<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\University;
use App\Models\MarketCountry;
use App\Models\Department;
use App\Models\ResearchInterest;
use App\Models\ResearchInterestDetail;
use App\Models\Requirement;
use App\Models\RequirementComment;
use App\Models\Publication;
use App\Models\Supervisor;
use App\Models\ReferUser;
use App\StudentProposal;
use App\AcademicLevel;
use App\Institution;
use App\Models\MyProject;
use App\Models\MyProjectDocumentRequirement;
use App\Models\FundingStatus;
use App\Models\ResearchProjectKeyword;
use App\Models\MyProjectKeyword;
use App\Models\UniversityDepartment;
use App\Models\Category;
use App\Models\PaymentReference;
use App\Proposal;
use App\Score;
use App\Workexperience;
use App\User;
use Carbon\Carbon;
use Auth;
use DB;

class SubContentController extends Controller
{
    public function get(Request $req, $name){


		$carbon=new \Carbon\Carbon;

		$data=[
			'carbon'=>$carbon,
			'name'=>$name
		];

		if($name=="load_ref_no_available_info"){

            if($req->teacher_ref_no){
                $data['teacher'] =Supervisor::where('ref_no',$req->teacher_ref_no)
					->where('is_available',1)
					->first();
				$data['active_invite'] = ReferUser::where('student_id', Auth::user()->id)
					->where('invited_status',0)
					->exists();
            }

        }elseif($name=="edit_proposal"){
			$data['proposal'] =Proposal::find($req->p_id);
			$data['departments'] =Department::where('status',1)->orderBy('name','ASC')->get();
			$data['fundingStatus'] = FundingStatus::where('status',1)->orderBy('f_name','ASC')->get();


		}elseif($name=="publication_list_load"){
			$student=Auth::user();
            $data['publications'] = Publication::where(
				'student_id',$student->id
			)->orderBy(
				'id','DESC'
			)->get();

			$data['is_freez_profile'] = User::where(
				'id',Auth::user()->id
			 )->where(
				'freez_profile','!=',0
			 )->exists();

		}elseif($name=="edit_publication_load"){

			$data['edit_data']=Publication::find($req->edit_id);

		}elseif($name=="education_history_load"){

			$data['institution']= Institution::where(
				'student_id',Auth::user()->id
			)->orderBy(
				'passing_year','DESC'
			)->get();

			$data['is_freez_profile'] = User::where(
				'id',Auth::user()->id
			 )->where(
				'freez_profile','!=',0
			 )->exists();

		}elseif($name=="edit_education_load"){

			$data['edit_data']=Institution::find($req->edit_id);
			$data['academic_level']= AcademicLevel::orderBy('name','ASC')->get();
			$data['passingyear']= range((int)date('Y')-20,(int)date('Y'));

		}elseif($name=="english_languge_proficiency_load"){
			$student=Auth::user();
			$data['score']= Score::where(
				'student_id',$student->id
			)->orderBy(
				'id','ASC'
			)->get();
			$data['is_freez_profile'] = User::where(
				'id',Auth::user()->id
			 )->where(
				'freez_profile','!=',0
			 )->exists();

		}elseif($name=="edit_english_languge_proficiency_form"){
			$student=Auth::user();
			$data['edit_data']= Score::find($req->edit_id);

		}elseif($name=="work_experience_load"){
			$data['work_experience']= Workexperience::where(
				'student_id',Auth::user()->id
				)->orderBy('id','DESC')->get();
			$data['is_freez_profile'] = User::where(
				'id',Auth::user()->id
				)->where(
				'freez_profile','!=',0
				)->exists();
		}elseif($name=="edit_work_experience_form"){
			$student=Auth::user();
			$data['edit_data']= Workexperience::find($req->edit_id);
			$data['years']= range((int)date('Y')-20,(int)date('Y'));
			$edit_data =$data['edit_data'];
			$start_date_month = $edit_data->start_date;
			$end_date_month = $edit_data->end_date;
			$data['start_month']  = date('m',strtotime($start_date_month));
			$data['selectedYear']  = Carbon::parse($start_date_month)->format('Y');
			if(!empty($end_date_month)){
				$data['end_month']  = date('m',strtotime($end_date_month));
				$data['selectedEndYear']  = Carbon::parse($end_date_month)->format('Y');
			}else{
				$data['end_month'] ="";
				$data['selectedEndYear'] = "";
			}


		}elseif($name=="edit_feedback_msg_form"){
			$data['edit'] =StudentProposal::find($req->std_propsal_id);

		}elseif($name=="upload_requirement_document_form"){
			$data['requirements'] =Requirement::find($req->req_id);
		}elseif($name=="add_requirement_info_comment_form"){
			$data['requirements'] =Requirement::find($req->req_id);
		}elseif($name=="edit_requirement_info_comment_form"){
			$data['requirements'] =Requirement::find($req->req_id);
		}elseif($name=="view_requirement_info_comment_form"){
            $data['user'] =Auth::user();
            $data['requirement'] =Requirement::find($req->req_id);

        }elseif($name=="load_find_supervisor"){

			$search_text =$req->search_text;

            $result_teacher_list= Supervisor::where('block_user_status',0)
				->where('is_available',1)
				->orderBy('sign_up','DESC')
				->orderBy('first_name','ASC');

            $search_text_id = ResearchInterest::where(
				'research','like','%'.$search_text.'%'
			)->pluck('id')->toArray();

			$search_destination = $req->destination;


			if($search_destination =='any'){
				$uni_ids = University::where('status',0)->pluck('id')->toArray();
			}else{
				$uni_ids = University::where('country_id',$search_destination)->pluck('id')->toArray();
			}

			if(isset($search_text_id)){
				$temp_all_teachers = ResearchInterestDetail::whereIn(
                    'research_int_id',$search_text_id
                )->pluck('teacher_id')->toArray();

			}

			$user = User::find(Auth::user()->id);
			$user_pkg_check = $user->suitable_package_status;

			$total_apply = ReferUser::where(
				'student_id',$user->id
			)->count();


            $applied_teacher_ids = ReferUser::where(
				'student_id',$user->id
			)->pluck('teacher_id')->toArray();



			// $total = $result_teacher_list->whereIn(
			// 	'university_id', $uni_ids
			// )->whereIn(
			// 	'id', $temp_all_teachers
			// )->get()->count();

            $total = $result_teacher_list->whereIn(
				'university_id', $uni_ids
			)->where(function($q) use($temp_all_teachers,$applied_teacher_ids){
                $q->whereIn('id',$temp_all_teachers);
                $q->whereNotIn('id',$applied_teacher_ids);
            })->get()->count();

			$result = $result_teacher_list->whereIn(
				'university_id', $uni_ids
			)->whereIn(
				'id', $temp_all_teachers
			)->whereNotIn('id',$applied_teacher_ids);

			$package_limits = [
				0 => 3, // Free package
				2 => null, // Premium package (Unlimited)
			];

			$package_limit = $package_limits[$user_pkg_check] ?? null;

			if($package_limit !== null){
				$remaining_limit = $package_limit - $total_apply;
				$take_ids = [];

				if ($remaining_limit > 0) {
					$take_ids = $result->take($remaining_limit)->pluck('id');
				}

				$result_teacher_list = $result_teacher_list
					->whereIn('id', $take_ids)
					->paginate(10);
			}else{
				$result_teacher_list =$result->paginate(10);
			}



			// if($user_pkg_check ==0){ // Free = 3
            //    	$package  =3; // previous free package was = 3 now free 1
            //     $take=0;
            //     $take = ($package - $total_apply);
            //     $take_ids =[];
			// 	if($take > 0){
			// 		$take_ids = $result->take($take)->pluck('id');
			// 	}

			// 	$result_teacher_list =$result_teacher_list->whereIn('id',$take_ids)->paginate(10);

			// }

			// if($user_pkg_check ==1){ // Pro = 10

			// 	$package  =10;
            //     $take=0;
            //     $take = ($package - $total_apply);

            //     $take_ids =[];
			// 	if($take > 0){
			// 		$take_ids = $result->take($take)->pluck('id');
			// 	}

			// 	$result_teacher_list =$result_teacher_list->whereIn('id',$take_ids)->paginate(10);


			// }

			// if($user_pkg_check ==2){ // Premium = Unlimited

			// 	$result_teacher_list =$result->paginate(10);
			// }

			//$total =$result_teacher_list->count();

			$data['find_supervisor'] =$result_teacher_list;
			$data['total'] =$total;
			$data['total_supervisor_found'] =$result->get()->count();
			$data['total_apply'] =$total_apply;
			$data['search_text']=$search_text;
			$data['user']=$user;


        }elseif($name=="load_find_project"){
            $searchText = trim($req->search_text);
            $searchDestination = $req->destination;

            // ---- University IDs ----
            if ($searchDestination != 'any') {
                $universityIds = University::where('country_id', $searchDestination)
                    ->pluck('id')
                    ->toArray();
            } else {
                $universityIds = University::where('status', 0)
                    ->pluck('id')
                    ->toArray();
            }

            // ---- Supervisor IDs ----
            $supervisorIds = Supervisor::where('block_user_status', 0)
                ->whereIn('university_id', $universityIds)
                ->pluck('id')
                ->toArray();

            //info($supervisorIds);

            // ---- Projects Query ----
            $projectsQuery = MyProject::query()
                ->when($searchText, function ($q) use ($searchText) {
                    info($searchText);
                    $q->where(function ($q) use ($searchText) {
                        $q->where('project_title', 'like', "%$searchText%")
                        ->orWhereHas('keywords', function ($q) use ($searchText) {
                            $q->where('keywords', 'like', "%$searchText%");
                        });
                    });
                })
                ->whereIn('teacher_id', $supervisorIds)
                ->where(function ($q) {
                    $q->where(function ($sq) {
                        $sq->where('deadline_type', 1)
                        ->whereNotNull('deadline_date')
                        ->where('deadline_date', '>=', \Carbon\Carbon::today());
                    })
                    ->orWhere(function ($sq) {
                        $sq->whereIn('deadline_type', [2, null])
                        ->whereNull('deadline_date');
                    });
                })
                ->where([
                    ['active_status', 1],
                    ['publish_status', 1],
                ])
                ->paginate(15);




			// $search_text = $req->search_text;
			// $search_destination = $req->destination;

			// $supervisorQuery = Supervisor::with(['university','department_name'])->where('block_user_status', 0)
			// 	->orderBy('sign_up', 'DESC')
			// 	->orderBy('first_name', 'ASC');


			// if ($search_destination != 'any') {
			// 	$uni_ids = University::where('country_id', $search_destination)->pluck('id')->toArray();
			// } else {
			// 	$uni_ids = University::where('status', 0)->pluck('id')->toArray();
			// }

			// $supervisorIds = $supervisorQuery->whereIn('university_id', $uni_ids)->pluck('id')->toArray();

			// $projectsQuery = MyProject::when($search_text, function ($query) use ($search_text) {
			// 	$query->where(function ($query) use ($search_text) {
			// 		$query->where('project_title', 'like', '%' . $search_text . '%')
			// 			  ->orWhereHas('keywords', function ($query) use ($search_text) {
			// 				$query->where('keywords', 'like', '%' . $search_text . '%');
			// 			});
			// 	});
			// })
			// ->whereIn('teacher_id', $supervisorIds)
			// ->where(function ($query) {
			// 	$query->where(function ($subQuery) {
			// 		$subQuery->where('deadline_type', 1)
			// 				->whereNotNull('deadline_date')
			// 				->where('deadline_date', '>=', \Carbon\Carbon::today());
			// 	})
			// 	->orWhere(function ($subQuery) {
			// 		$subQuery->whereIn('deadline_type', [2, null])
			// 				->whereNull('deadline_date');
			// 	});
			// })->where('active_status',1)
			// ->where('publish_status',1)
			// ->paginate(15);

			$findProjects = $projectsQuery->map(function ($project) {

				$supervisor = $project->teacher;
				//$project_student = $project->project_student;
				// $projectTitles = $project->batch_email_sections->pluck('title')->map(function ($title) {
				// 	return \Str::limit($title, 15, '...');
				// })->implode(', ');

				$currentDate = \Carbon\Carbon::now()->startOfDay();
				$deadlineDate = \Carbon\Carbon::parse($project->deadline_date)->startOfDay();
				$daysRemaining = $currentDate->diffInDays($deadlineDate, false);

				if(!empty($supervisor->department_id) && $supervisor->department_name){
					$departmentName = $supervisor->department_name->name ?? '';
				}elseif(!empty($supervisor->uni_admin_id) && $supervisor->uniDepartment){
					$departmentName = $supervisor->uniDepartment->name ?? '';
				}

				// $project_get_invite_applied = ReferUser::where('project_id', $project->id)
				// 	->where('teacher_id', $supervisor->id)
				// 	->where('student_id', Auth::user()->id)
				// 	->where('email', Auth::user()->email)
				// 	->exists();

				$inviteStatus = 'no_invite';
				$carbonNow = now();
				$canGetInvite = false;

				$inviteConditions = [
					'teacher_id' => $supervisor->id,
					'student_id' => Auth::user()->id,
					'project_id' => $project->id,
				];

				$proposalConditions = [
					'teacher_id' => $supervisor->id,
					'student_id' => Auth::user()->id,
					'project_id' => $project->id,
				];

				$invites = ReferUser::where($inviteConditions)->get();

				// Fetch latest proposal (if any)
				$proposal = StudentProposal::where($proposalConditions)
					->latest('id')
					->first();

				$invite = $invites->last();

				if ($invites->isEmpty() && !$proposal) {
					$inviteStatus = 'no_invite';
					$canGetInvite = true;
				} else{
					// Case 1: Invite available not accepted
					if ($invite && $invite->invited_status == 0 && $invite->invitaion_exp_date > $carbonNow) {
						$inviteStatus = 'not_accepted';

					// Case 2: Invite accepted but not applied
					} elseif (
						$invite && $invite->invited_status == 1 &&
						$invite->invitaion_exp_date &&
						$invite->invitaion_exp_date > $carbonNow &&
						$proposal && $proposal->proposal_submit_status == 0 &&
						$proposal->proposal_status == 1
					) {
						$inviteStatus = 'not_applied_yet';

					// Case 3: Invite accepted & applied
					} elseif (
						$invite && $invite->invited_status == 1 &&
						!$invite->invitaion_exp_date &&
						$proposal && $proposal->proposal_submit_status == 1 &&
						in_array($proposal->proposal_status, [1,2,3,4])
					) {
						$inviteStatus = 'applied';

					// Case 4: Interested
					}elseif ($proposal && $proposal->proposal_submit_status == 1 && $proposal->proposal_status == 5) {
						$inviteStatus = 'interested';
					}
				}

				return [
					'supervisorId'     => $supervisor->id ?? '',
					'projectIds'       => $project->id ?? '',
					'created'          => $project->created_at ?? '',
					'supervisor_name'  => ($supervisor->first_name ?? '') . ' ' . ($supervisor->last_name ?? ''),
					'department'       => $departmentName ?? '',
					'designation'      => $supervisor->designation ?? '',
					'start_date'       => $project->start_date ? date('M Y', strtotime($project->start_date)) : 'Year round',
					'deadline_date'    => $project->deadline_date ? date('d M Y', strtotime($project->deadline_date)) : 'Year round',
					'funding_status'   => $project->funding_status,
					'title'    		   => $project->project_title,
					'study_type'       => $project->study_type,
					'open_to'    	   => $project->open_to == 1 ? 'International' : 'Domestic',
					'nationality_flag' => optional($supervisor->country_name)->iso_3166_2 ?? '',
					'nationality'      => optional($supervisor->country_name)->name ?? '',
					'uni_country_flag' => optional($supervisor->university->country)->iso_3166_2 ?? '',
					'uni_country_name' => optional($supervisor->university->country)->name ?? '',
					'uni_name' 		   => optional($supervisor->university)->name ?? '',
					'uni_logo' 		   => $project->teacher->university->uni_logo_id ? tmp_aws_media($project->teacher->university->uni_logo_id) : '',
					'deadline_type'    => $project->deadline_type,
					'daysRemaining'    => $daysRemaining,
					'saveAdvertStatus' => $project->savedAdvert->saved_status ?? 0,
					//'project_get_invite_applied'=>$project_get_invite_applied,
					'smart_app_status' => $project->smart_app_status,
					'inviteStatus'     => $inviteStatus,
					'canGetInvite'     => $canGetInvite,
				];
			});

			$data['findProjects'] = $findProjects;
			$data['pagination'] = $projectsQuery;

        }elseif($name=="upload_my_project_requirement_document_form"){
			$data['myRequirements'] = MyProjectDocumentRequirement::find($req->req_id);
		}elseif($name=="add_my_project_requirement_info_comment_form"){
			$data['myRequirementsInfo'] = MyProjectDocumentRequirement::find($req->req_id);
		}elseif($name=="view_my_project_requirement_info_comment_form"){
			$data['user'] =Auth::user();
			$data['myProjectRequirement'] = MyProjectDocumentRequirement::find($req->req_id);

		}elseif($name=="applicant_login_form"){

		}elseif($name=="supervisor_login_form"){
			//$data['device'] = new Jenssegers\Agent\Agent;
			// $premiumSupervisor = Supervisor::where('email', $req->email)
            //     ->where('premium_type', 1) // 1 = premium supervisor
            //     ->first();

		}elseif($name=="cafe_login_form"){

		}elseif($name=="department_login_form"){

		}elseif($name=="q_apply_project_wise_application_v1"){
			$data['project'] = model('MyProject')::find($req->project_id);
		}elseif ($name == "research_project_interest_keywords_list") {
			$user = Auth::user();

			// Step 1: Get the student's interest keywords
			$keywords = ResearchProjectKeyword::where('student_id', $user->id)
				->pluck('keyword')
				->toArray();

			$researchProjects = collect(); // Default empty collection

			if (!empty($keywords)) {
				// Step 2: Get department names that match any keyword
				$matchedDepartmentNames = UniversityDepartment::where(function ($query) use ($keywords) {
					foreach ($keywords as $keyword) {
						//$query->orWhere('name', 'LIKE', "%{$keyword}%");
						$keyword = strtolower(trim($keyword)); // trim + lowercase
        				$query->orWhereRaw('LOWER(name) LIKE ?', ['%' . $keyword . '%']);
					}
				})->pluck('name')->toArray();

				if (!empty($matchedDepartmentNames)) {
					$projectIds = MyProjectKeyword::where(function ($query) use ($matchedDepartmentNames) {
						foreach ($matchedDepartmentNames as $departmentName) {
							$departmentName = strtolower(trim($departmentName));

							// 1. Full department name  LIKE
							$query->orWhereRaw('LOWER(keywords) LIKE ?', ['%' . $departmentName . '%']);

							// 2. Split  word  LIKE
							$words = explode(' ', $departmentName);
							foreach ($words as $word) {
								if (!empty($word)) {
									$query->orWhereRaw('LOWER(keywords) LIKE ?', ['%' . $word . '%']);
								}
							}
						}
					})->pluck('my_project_id')->unique()->toArray();

				} else{
					// Step 4: Get project IDs that match research project in keyword field

					$projectIds = MyProjectKeyword::where(function ($query) use ($keywords) {
						foreach ($keywords as $rspkeyword) {
							//$query->orWhere('keywords', 'LIKE', "%{$rspkeyword}%");
							$rspkeyword = strtolower(trim($rspkeyword)); // trim + lowercase
        					$query->orWhereRaw('LOWER(keywords) LIKE ?', ['%' . $rspkeyword . '%']);

							// 2. Split word LIKE
							$words = explode(' ', $rspkeyword);
							foreach ($words as $word) {
								if (!empty($word)) {
									$query->orWhereRaw('LOWER(keywords) LIKE ?', ['%' . $word . '%']);
								}
							}
						}
					})->pluck('my_project_id')->unique()->toArray();
				}


				if (!empty($projectIds)) {
					// Step 4: Get valid projects based on deadline and status
					$research_projects = MyProject::whereIn('id', $projectIds)
						->where('active_status', 1)
						->where('publish_status', 1)
						->where(function ($query) {
							$query->where(function ($subQuery) {
								$subQuery->where('deadline_type', 1)
									->whereNotNull('deadline_date')
									->whereDate('deadline_date', '>=', Carbon::today());
							})
							->orWhere(function ($subQuery) {
								$subQuery->whereIn('deadline_type', [2, null])
									->whereNull('deadline_date');
							});
						})
						->paginate(5);

					// Step 5: Format project data
					$researchProjects = $research_projects->map(function ($project) {
						$currentDate = Carbon::now()->startOfDay();
						// $deadlineDate = Carbon::parse($project->deadline_date)->startOfDay();
						$deadlineDate = $project->deadline_date ? Carbon::parse($project->deadline_date)->startOfDay() : null;
						// $daysRemaining = $currentDate->diffInDays($deadlineDate, false);
						$daysRemaining = $deadlineDate ? $currentDate->diffInDays($deadlineDate, false) : null;

						return [
							'projectIds'       => $project->id ?? '',
							'title'            => $project->project_title,
							'start_date'       => $project->start_date ? date('M Y', strtotime($project->start_date)) : '',
							'deadline_date'    => $project->deadline_date ? date('d M Y', strtotime($project->deadline_date)) : '',
							'deadline_type'    => $project->deadline_type,
							'start_date_type'  => $project->start_date_type,
							'daysRemaining'    => $daysRemaining,
							'created'          => $project->created_at ?? '',
						];
					});
				}

			}

			$data['research_projects'] = $researchProjects;
			$data['keywords'] = implode(', ', $keywords);
		}elseif($name=="upload_proposal_application_form"){
			$data['proposal'] = Proposal::find($req->proposal_id);

		}elseif($name=="category_wise_supervisor_list_v1"){

			$categoryId = $req->category_id;
			$destination = $req->destination;

			$perPage = 21;

			$supervisorsQuery = DB::table('departments')
				->leftJoin('categories', 'departments.category_id', '=', 'categories.id')
				->leftJoin('supervisors', 'departments.id', '=', 'supervisors.department_id')
				->leftJoin('universities', 'supervisors.university_id', '=', 'universities.id')
				->leftJoin('countries', 'universities.country_id', '=', 'countries.id')
				//->join('market_countries', 'countries.id', '=', 'market_countries.country_id')
				->join('research_interest_details', 'supervisors.id', '=', 'research_interest_details.teacher_id')
				->leftJoin('research_interests', 'research_interest_details.research_int_id', '=', 'research_interests.id')
				->leftJoin('my_projects', 'supervisors.id', '=', 'my_projects.teacher_id')
				->where('supervisors.supervisor_type', '!=', 'co-supervisor')
				->where('supervisors.block_user_status', 0)
				->select(
					'supervisors.id as supervisor_id',
					'supervisors.first_name',
					'supervisors.last_name',
					'supervisors.designation',
					'supervisors.register_type',
        			'supervisors.sign_up',
					'departments.name as department_name',
					'universities.name as university_name',
					'countries.iso_3166_2 as uni_country_flag',
					'countries.name as uni_country_name',
					DB::raw('GROUP_CONCAT(DISTINCT research_interests.research SEPARATOR ", ") as research_names'),
					DB::raw('COUNT(DISTINCT my_projects.id) as project_count')
				)
				->groupBy(
					'supervisors.id',
					'supervisors.first_name',
					'supervisors.last_name',
					'supervisors.designation',
					'departments.name',
					'universities.name',
					'countries.iso_3166_2',
					'countries.name'
				);


			if (is_null($categoryId) || $categoryId === 0 || $categoryId === '0' || $categoryId === '') {
				$supervisorsQuery->whereNull('departments.category_id');
			} else {
				$supervisorsQuery->where('categories.id', $categoryId);
			}

			if (!empty($destination) && $destination !== 'any') {
				 $destinationId = (int)$destination;
					if ($destinationId > 0) {
						$supervisorsQuery->where('countries.id', $destinationId);
					}
			}

			$totalSupervisorsCount = $supervisorsQuery->count();

			if(Auth::check()){
				$supervisors = $supervisorsQuery->orderBy('supervisors.first_name', 'ASC')->paginate($perPage);
			}else{

				$supervisors = $supervisorsQuery->orderBy('supervisors.first_name', 'ASC')->paginate(3);
			}

			//Transform the paginated results
			$supervisors->getCollection()->transform(function($item) {

				return [
					'id'          => $item->supervisor_id,
					'name'        => $item->first_name . ' ' . $item->last_name,
					'designation' => $item->designation,
					'universitie_name' => $item->university_name,
					'uni_country_flag' => $item->uni_country_flag,
					'uni_country_name' => $item->uni_country_name,
					'research_names'   => $item->research_names
						? explode(', ', $item->research_names)
						: [],
					'project_count' => $item->project_count,
					'department_name' => $item->department_name,
					'is_verified'=> ($item->register_type == 1 && $item->sign_up == 0),

				];
			});

			$data = [
				'supervisors'=> $supervisors,
				'total_supervisors_count' => $totalSupervisorsCount,
			];

		}elseif($name=="category_wise_supervisor_list"){

			$categoryId  = $req->category_id;
			$destination = $req->destination;
			$perPage     = 21;

			$supervisorsQuery = Supervisor::with([
					'department.category',
					'university.country',
					'researchInterests.researchInterest',
					'myProjects'
				])
				->where('supervisor_type', '!=', 'co-supervisor')
				->where('is_available', 1)
				->where('block_user_status', 0)
				->whereHas('researchInterests.researchInterest');


			//  Category filter
			if (is_null($categoryId) || $categoryId === 0 || $categoryId === '0' || $categoryId === '') {
				$supervisorsQuery->whereHas('department', function ($q) {
					$q->whereNull('category_id');

				});
			} else {
				$supervisorsQuery->whereHas('department.category', function ($q) use ($categoryId) {
					$q->where('id', $categoryId);
				});
			}

			//  Destination filter
			if (!empty($destination) && $destination !== 'any') {
				$destinationId = (int) $destination;
				if ($destinationId > 0) {
					$supervisorsQuery->whereHas('university.country', function ($q) use ($destinationId) {
						$q->where('id', $destinationId);
					});
				}
			}

			$totalSupervisorsCount = $supervisorsQuery->count();

			//  Paginate with Auth condition
			if (Auth::check()) {

				$user = User::find(Auth::user()->id);

				$user_pkg_check = $user->suitable_package_status;

				$total_apply = ReferUser::where('student_id', $user->id)->count();

				$package_limits = [
					0 => 3, // Free package
					2 => null, // Premium package (Unlimited)
				];

				$package_limit = $package_limits[$user_pkg_check] ?? null;

				if($package_limit !== null){

					$supervisors = $supervisorsQuery
						->orderBy('first_name', 'ASC')
						->paginate(3);
				}else{
					 $supervisors = $supervisorsQuery
						->orderBy('first_name', 'ASC')
						->paginate($perPage);
				}

			} else {
				$supervisors = $supervisorsQuery->orderBy('first_name', 'ASC')->paginate(3);
			}

			//  Transform results
			$supervisors->getCollection()->transform(function ($item) {

				$categoryName = optional($item->department->category)->name;

				$researchNames = $item->researchInterests
					->pluck('researchInterest.research')
					->filter(function($research) use ($categoryName) {
						return $categoryName && stripos($research, $categoryName) !== false;
					})
					->unique()
					->values()
					->toArray();

				return [
					'id'              => $item->id,
					'name'            => $item->first_name . ' ' . $item->last_name,
					'designation'     => $item->designation,
					'universitie_name'=> optional($item->university)->name,
					'uni_country_flag'=> optional($item->university->country)->iso_3166_2,
					'uni_country_name'=> optional($item->university->country)->name,
					'research_names'  => $item->researchInterests
											->pluck('researchInterest.research')
											->filter()
											->unique()
											->values()
											->toArray(),
					'project_count'   => $item->myProjects()->where(function ($q) {
                                                    $q->where(function ($subQuery) {
                                                        $subQuery->where('deadline_type', 1)
                                                                ->whereNotNull('deadline_date')
                                                                ->whereDate('deadline_date', '>=', \Carbon\Carbon::today());
                                                    })
                                                    ->orWhere(function ($subQuery) {
                                                        $subQuery->whereIn('deadline_type', [2, null])
                                                                ->whereNull('deadline_date');
                                                    });
                                                })
                                                ->count(),

					'department_name' => optional($item->department)->name,
					'is_verified'     => ($item->register_type == 1 && $item->sign_up == 0),
				];
			});

			$data = [
				'supervisors'             => $supervisors,
				'total_supervisors_count' => $totalSupervisorsCount,
			];


		}elseif($name=="destination_country_wise_supervisor_list_old"){

			$destinationId = $req->destination_id;
			$searchText    = strtolower(trim($req->search_text));

			$supervisorsQuery = Supervisor::with(['university.country', 'researchInterests.researchInterest', 'myProjects'])
				->where('supervisor_type', '!=', 'co-supervisor')
				->where('is_available', 1)
				->where('block_user_status', 0)
				->whereHas('university', function($q) use ($destinationId) {
					if($destinationId != 'any'){
						$q->where('country_id', $destinationId);
					}else{
						$uni_ids = University::where('status', 0)->pluck('id')->toArray();
        					$q->whereIn('university_id', $uni_ids);
					}
				})
				->whereHas('researchInterests.researchInterest', function($query) use ($searchText) {
					if (!empty($searchText)) {
						$words = explode(' ', $searchText);

						$query->where(function($q) use ($searchText, $words) {
							// Full phrase match
							$q->whereRaw('LOWER(research) LIKE ?', ['%' . $searchText . '%']);

							// Each word match
							foreach ($words as $keyword) {
								$q->orWhereRaw('LOWER(research) LIKE ?', ['%' . trim($keyword) . '%']);
							}
						});
					}
				});

			$totalSupervisorsCount = $supervisorsQuery->count();

			if(Auth::check()){

				$user = User::find(Auth::user()->id);

				$user_pkg_check = $user->suitable_package_status;

				//$total_apply = ReferUser::where('student_id', $user->id)->count();

				$package_limits = [
					0 => 3, // Free package
					2 => null, // Premium package (Unlimited)
				];

				$package_limit = $package_limits[$user_pkg_check] ?? null;

				if($package_limit !== null){
					$supervisorsQuery = $supervisorsQuery
						->orderBy('first_name', 'ASC')
						->paginate(3);
				}else{
					 $supervisorsQuery = $supervisorsQuery
						->orderBy('first_name', 'ASC')
						->paginate(21);
				}

				//$supervisorsQuery = $supervisorsQuery->orderBy('first_name', 'ASC')->paginate(21);
			}else{
				$supervisorsQuery = $supervisorsQuery->orderBy('first_name', 'ASC')->paginate(3);
			}

			$supervisors = $supervisorsQuery->map(function($item) use ($searchText) {
				if (!empty($item->department_id) && $item->department_name) {
					$departmentName = $item->department_name->name ?? '';
				} elseif (!empty($item->uni_admin_id) && $item->uniDepartment) {
					$departmentName = $item->uniDepartment->name ?? '';
				} else {
					$departmentName = '';
				}

				$researchNames = $item->researchInterests
					->pluck('researchInterest.research')
					->when(!empty($searchText), function($collection) use ($searchText) {
						return $collection->filter(function($research) use ($searchText) {
							return stripos($research, $searchText) !== false;
						});
					})
					->unique()
					->values()
					->toArray();

				// If searching but no match found, fallback to ALL
				if (empty($researchNames)) {
					$researchNames = $item->researchInterests
						->pluck('researchInterest.research')
						->unique()
						->values()
						->toArray();
				}

				return [
					'id'               => $item->id,
					'name'             => $item->first_name . ' ' . $item->last_name,
					'designation'      => $item->designation,
					'department_name'  => $departmentName,
					'universitie_name' => optional($item->university)->name ?? '',
					'uni_country_flag' => optional($item->university->country)->iso_3166_2 ?? '',
					'uni_country_name' => optional($item->university->country)->name ?? '',
					'research_names'   => $researchNames,
					'total_project'    => $item->myProjects->count(),
					'is_verified'=> ($item->register_type == 1 && $item->sign_up == 0), // Direct Supervisor
				];
			});

			$data = [
				'supervisors'      => $supervisors,
				'supervisorsQuery' => $supervisorsQuery,
				'total_supervisors_count' => $totalSupervisorsCount,
			];
        }elseif($name=="destination_country_wise_supervisor_list"){

			$destinationId = $req->destination_id;
            $searchText    = strtolower(trim($req->search_text));

            $supervisorsQuery = Supervisor::with([
                    'university.country',
                    'researchInterests.researchInterest',
                    'myProjects'
                ])
                ->where('supervisor_type', '!=', 'co-supervisor')
                ->where('is_available', 1)
                ->where('block_user_status', 0)
                ->whereHas('university', function($q) use ($destinationId) {
                    if ($destinationId != 'any') {
                        $q->where('country_id', $destinationId);
                    } else {
                        $uni_ids = University::where('status', 0)->pluck('id')->toArray();
                        $q->whereIn('university_id', $uni_ids);
                    }
                })
                ->whereHas('researchInterests.researchInterest', function($query) use ($searchText) {
                    if (!empty($searchText)) {
                        $words = explode(' ', $searchText);

                        $query->where(function($q) use ($searchText, $words) {
                            $q->whereRaw('LOWER(research) LIKE ?', ['%' . $searchText . '%']);
                            foreach ($words as $keyword) {
                                $q->orWhereRaw('LOWER(research) LIKE ?', ['%' . trim($keyword) . '%']);
                            }
                        });
                    }
                });

            $totalSupervisorsCount = $supervisorsQuery->count();

            /* ===== PAGINATION BLOCK (UNCHANGED) ===== */
            if (Auth::check()) {
                $user = User::find(Auth::user()->id);

                $user_pkg_check = $user->suitable_package_status;

                $package_limits = [
                    0 => 3,  // Free
                    2 => null, // Premium unlimited
                ];

                $package_limit = $package_limits[$user_pkg_check] ?? null;

                if ($package_limit !== null) {
                    $supervisorsQuery = $supervisorsQuery
                        ->orderBy('first_name', 'ASC')
                        ->paginate(3);
                } else {
                    $supervisorsQuery = $supervisorsQuery
                        ->orderBy('first_name', 'ASC')
                        ->paginate(21);
                }
            } else {
                $supervisorsQuery = $supervisorsQuery
                    ->orderBy('first_name', 'ASC')
                    ->paginate(3);
            }

            /* ======================================================
             MATCHED RESEARCH INTEREST FILTERING (ADDED HERE)
            ====================================================== */

            $supervisors = $supervisorsQuery->map(function($item) use ($searchText) {

                // Department name logic (unchanged)
                if (!empty($item->department_id) && $item->department_name) {
                    $departmentName = $item->department_name->name ?? '';
                } elseif (!empty($item->uni_admin_id) && $item->uniDepartment) {
                    $departmentName = $item->uniDepartment->name ?? '';
                } else {
                    $departmentName = '';
                }

                //  Filter only matched research interests
                $matchedResearch = $item->researchInterests->filter(function ($ri) use ($searchText) {
                    $r = strtolower($ri->researchInterest->research);

                    if (empty($searchText)) return true;

                    if (str_contains($r, $searchText)) return true;

                    foreach (explode(' ', $searchText) as $w) {
                        if (str_contains($r, trim($w))) {
                            return true;
                        }
                    }
                    return false;
                });

                // Convert matched results into list
                $researchNames = $matchedResearch
                    ->pluck('researchInterest.research')
                    ->unique()
                    ->values()
                    ->toArray();

                // If searching but no matched research found, fallback to ALL
                if (!empty($searchText) && empty($researchNames)) {
                    $researchNames = $item->researchInterests
                        ->pluck('researchInterest.research')
                        ->unique()
                        ->values()
                        ->toArray();
                }

                return [
                    'id'               => $item->id,
                    'name'             => $item->first_name . ' ' . $item->last_name,
                    'designation'      => $item->designation,
                    'department_name'  => $departmentName,
                    'universitie_name' => optional($item->university)->name ?? '',
                    'uni_country_flag' => optional($item->university->country)->iso_3166_2 ?? '',
                    'uni_country_name' => optional($item->university->country)->name ?? '',
                    'research_names'   => $researchNames,   // ONLY MATCHED RESEARCH RETURNED
                    'total_project'    => $item->myProjects->count(),
                    'is_verified'      => ($item->register_type == 1 && $item->sign_up == 0),
                ];
            });

            /* FINAL OUTPUT */
            $data = [
                'supervisors'               => $supervisors,
                'supervisorsQuery'          => $supervisorsQuery,
                'total_supervisors_count'   => $totalSupervisorsCount,
            ];

        }elseif($name=="web_login_form_v3"){
			$data['supervisor'] = Supervisor::find($req->supervisor_id);
		}elseif($name=="web_application_instraction_load_v3"){
			$student = Auth::user();

			$supervisor = Supervisor::find($req->supervisor_id);

			$carbonNow = now();

			$inviteStatus = 'no_invite';
			$canGetInvite = false;


			$inviteConditions = [
				'teacher_id' => $supervisor->id,
				'student_id' => $student->id,
			];

			$proposalConditions = [
				'teacher_id' => $supervisor->id,
				'student_id' => $student->id,
			];

			// Fetch all invites for this student/teacher

			$invites = ReferUser::where($inviteConditions)->get();

			// Fetch latest proposal (if any)
			$proposal = StudentProposal::where($proposalConditions)
				->latest('id')
				->first();

			$totalInvites = $invites->count();

			// ---- Logic starts ----

			// Case 1: No invite, no proposal
			if ($invites->isEmpty() && !$proposal) {
				$inviteStatus = 'no_invite';
				$canGetInvite = true;

			} else {
				// Pick the most recent invite
				$invite = $invites->last();

				// Case 2: Invite available not accepted
				if ($invite && $invite->invited_status == 0 && $invite->invitaion_exp_date > $carbonNow) {
					$inviteStatus = 'not_accepted';

				// Case 3: Invite accepted but not applied
				} elseif (
					$invite && $invite->invited_status == 1 &&
					$invite->invitaion_exp_date &&
					$invite->invitaion_exp_date > $carbonNow &&
					$proposal && $proposal->proposal_submit_status == 0 &&
					$proposal->proposal_status == 1
				) {
					$inviteStatus = 'not_applied_yet';

				// Case 4: Invite accepted & applied
				} elseif (
					$invite && $invite->invited_status == 1 &&
					!$invite->invitaion_exp_date &&
					$proposal && $proposal->proposal_submit_status == 1 &&
					in_array($proposal->proposal_status, [1,2,3,4])
				) {
					$inviteStatus = 'applied';

				// Case 5: Interested
				} elseif ($proposal && $proposal->proposal_submit_status == 1 && $proposal->proposal_status == 5) {
					$inviteStatus = 'interested';

				// Case 6: Rejected
				} elseif ($proposal && $proposal->proposal_submit_status == 1 && $proposal->proposal_status == 6) {
					$inviteStatus = 'rejected';
					$canGetInvite = true;

				// Case 7: Withdrawn after 90 days
				} elseif (
					$proposal && $proposal->proposal_submit_status == 1 &&
					$proposal->proposal_status == 7 &&
					$proposal->submitted_date <= $carbonNow->copy()->subDays(90)
				) {
					$inviteStatus = 'withdrawn';
					$canGetInvite = true;
				}
			}

			// Limit: max 3 invites
			if ($canGetInvite && $totalInvites >= 3) {
				$canGetInvite = false;
			}


			$data =[
				'supervisor' => $supervisor,
				'student'    => $student->first_name.' '.$student->last_name,
				'name'       => $supervisor->name_title.' '. $supervisor->first_name.' '.$supervisor->last_name,
				'designation'=> $supervisor->designation ?? '',
				'university' => $supervisor->university->name ?? '',
				'research_interests'=> $supervisor->researchInterests->pluck('researchInterest.research')->toArray(),
				'canGetInvite'=>$canGetInvite,
				'inviteStatus'=>$inviteStatus,
				'department'  => $supervisor->department->name ?? '',
				'uni_country_flag' => optional($supervisor->university->country)->iso_3166_2 ?? '',
			];

		}elseif($name=="web_research_interest_by_project_list_v3"){

			$projectsQuery = MyProject::with(['teacher'])
			->where(function ($query) {
				$query->where(function ($subQuery) {
					$subQuery->where('deadline_type', 1)
							->whereNotNull('deadline_date')
							->where('deadline_date', '>=', \Carbon\Carbon::today());
				})
				->orWhere(function ($subQuery) {
                    $subQuery->whereIn('deadline_type', [2, null])
							->whereNull('deadline_date');
				});
			})->where('active_status',1)
			->where('publish_status',1)
			->paginate(15);

			$findProjects = $projectsQuery->map(function ($project) {

				$supervisor = $project->teacher;
				$currentDate = \Carbon\Carbon::now()->startOfDay();
				$deadlineDate = \Carbon\Carbon::parse($project->deadline_date)->startOfDay();
				$daysRemaining = $currentDate->diffInDays($deadlineDate, false);

				if(!empty($supervisor->department_id) && $supervisor->department_name){
					$departmentName = $supervisor->department_name->name ?? '';
				}elseif(!empty($supervisor->uni_admin_id) && $supervisor->uniDepartment){
					$departmentName = $supervisor->uniDepartment->name ?? '';
				}

				return [
					'supervisorId'     => $supervisor->id ?? '',
					'projectIds'       => $project->id ?? '',
					'created'          => $project->created_at ?? '',
					'supervisor_name'  => ($supervisor->first_name ?? '') . ' ' . ($supervisor->last_name ?? ''),
					'department'       => $departmentName ?? '',
					'designation'      => $supervisor->designation ?? '',
					'start_date'       => $project->start_date ? date('M Y', strtotime($project->start_date)) : 'Year round',
					'deadline_date'    => $project->deadline_date ? date('d M Y', strtotime($project->deadline_date)) : 'Year round',
					'funding_status'   => $project->funding_status,
					'title'    		   => $project->project_title,
					'study_type'       => $project->study_type,
					'open_to'    	   => $project->open_to == 1 ? 'International' : 'Domestic',
					'nationality_flag' => optional($supervisor->country_name)->iso_3166_2 ?? '',
					'nationality'      => optional($supervisor->country_name)->name ?? '',
					'uni_country_flag' => optional($supervisor->university->country)->iso_3166_2 ?? '',
					'uni_country_name' => optional($supervisor->university->country)->name ?? '',
					'uni_name' 		   => optional($supervisor->university)->name ?? '',
					'uni_logo' 		   => $project->teacher->university->uni_logo_id ? tmp_aws_media($project->teacher->university->uni_logo_id) : '',
					'deadline_type'    => $project->deadline_type,
					'daysRemaining'    => $daysRemaining,
				];
			});

			$data['findProjects'] = $findProjects;
			$data['pagination'] = $projectsQuery;

		}elseif($name=="load_payment_reference"){
            $user = Auth::user();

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
                        // show reference
                        $data['payment_reference'] = $lastPaymentRef->payment_ref_no;
                        $data['remaining_hours'] = $remainingHours;
                    } else {
                        // remaining = 0 → hide it
                        $data['payment_reference'] = null;
                        $data['remaining_hours'] = null;
                    }

                } else {
                    // expired after 48 hours
                    $data['payment_reference'] = null;
                    $data['remaining_hours'] = null;
                }

            } else {

                $data['payment_reference'] = null;
                $data['remaining_hours'] = null;
            }


        }

		else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("applicant.sub_contents.{$name}", $data);

	}
}
