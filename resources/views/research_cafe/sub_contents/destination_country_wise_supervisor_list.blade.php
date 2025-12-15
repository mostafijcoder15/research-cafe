@extends('applicant.sub_contents.base')

@section('main')
    <div class="row px-2">
        <div class="col-lg-12 col-md-12 mb-2 px-1">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <span class="counter_line"><strong>{{ $total_supervisors_count }}</strong> Supervisors found.</span>
                </div>
                <div class="col-lg-6 col-md-6 text-end">
                    <i class="fi fi-rr-badge-check verified me-1"></i>
                    marked has been verified by Research Admission
                </div>
            </div>
        </div>
        @if(Auth::check())
            @php
                $user = Auth::user();

                // Get supervisors the student has already applied to
                $appliedSupervisors = \DB::table('refer_users')
                    ->where('student_id', $user->id)
                    ->pluck('teacher_id')
                    ->toArray();

                // Get all available supervisors from $supervisors collection
                $supervisorLimit = $supervisors->pluck('id')->toArray();

                // Total number of applications
                $totalApply = \DB::table('refer_users')
                    ->where('student_id', $user->id)
                    ->count();

                $commonSupervisors = array_intersect($supervisorLimit, $appliedSupervisors);

                $match_ary = [];

                if (!empty($commonSupervisors)) {
                    // Keep the common supervisors first
                    $commonValues = array_values($commonSupervisors);
                    $match_ary = $commonValues;

                    // Fill the remaining needed supervisors randomly
                    $needed = $totalApply - count($commonValues);

                    $remaining = array_diff($supervisorLimit, $commonValues);
                    $remainingValues = array_values($remaining);

                    if ($needed > 0 && !empty($remainingValues)) {
                        $randKeys = array_rand($remainingValues, min($needed, count($remainingValues)));
                        if(!is_array($randKeys)) $randKeys = [$randKeys];

                        foreach($randKeys as $k) {
                            $match_ary[] = $remainingValues[$k];
                        }
                    }
                } else {
                    // No common supervisors, pick randomly from all available
                    if ($totalApply > 0 && !empty($supervisorLimit)) {
                        $randKeys = array_rand($supervisorLimit, min($totalApply, count($supervisorLimit)));
                        if(!is_array($randKeys)) $randKeys = [$randKeys];

                        $arr2Values = array_values($supervisorLimit);
                        foreach($randKeys as $k) {
                            $match_ary[] = $arr2Values[$k];
                        }
                    }
                }

                // $match_ary now contains the selected supervisor IDs safely 

            @endphp
        @endif
        @if($supervisors->count() > 0)
            @foreach($supervisors as $key=>$supervisor) 

                @if(Auth::check())
                    
                    @php
                        if($user->suitable_package_status == 0){
                            $upgrade = false;
                            $conected = false;
                            if(in_array($supervisor['id'], $match_ary)) {
                                $upgrade = true;
                            }else{
                                $conected = true;
                            }
                        } 
                    @endphp
                @endif
                <div class="col-lg-4 col-md-6 mt-4 pt-2"> 
                    <div class="item p-3 rounded  @if(Auth::check() && $user->suitable_package_status == 0){{ $upgrade ? 'auto_blur' : '' }} @endif">
                        <div class="content">
                            <div class="d-flex align-items-center">
                                <div class="text-center me-3">
                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($supervisor['uni_country_flag']).'.svg' }}" class="flag" alt="" data-bs-toggle="tooltip" title="Newzeland">
                                </div>
                                <div class="flex-1">
                                    <h6 class="mb-0">{{$supervisor['name']}} 
                                        @unless($supervisor['is_verified'])
                                            <i class="fi fi-rr-badge-check verified" data-bs-toggle="tooltip" title="Verified"></i>
                                        @endunless
                                    </h6>
                                    <span class="text-muted thin">{{$supervisor['designation']}}</span>
                                    <span class="text-muted thin d-block mt-1">{{$supervisor['department_name']}}</span>
                                    <span class="thin d-block mt-1">{{$supervisor['universitie_name']}}</span>
                                </div>
                            </div>
                            <div class="research_item"> 
                                <ul>
                                    @php
                                        $researches = $supervisor['research_names'];
                                        $firstThree = array_slice($researches, 0, 3);
                                        $remaining = array_slice($researches, 5);
                                    @endphp

                                    @foreach($firstThree as $research) 
                                        <li>{{ \Illuminate\Support\Str::limit($research, 40, ' ...') }}</li>
                                    @endforeach

                                </ul>
                                @if(count($remaining) > 0) 
                                    <span class="text-info thin more_text">+ {{ count($remaining) }} more interests.</span> 
                                @endif
                            
                            </div>
                            @if($supervisor['total_project'] > 0)
                                <div class="bottom">
                                    {{$supervisor['total_project']}} PhD Projects available.
                                </div>
                            @endif
                        
                        </div>
                        <div class="btns"> 
                            @if(Auth::check())
                                @if($user->suitable_package_status == 0)  
                                    @if($upgrade) 
                                        <button class="btn gen_btn">Upgrade</button> 
                                    @else 
                                        <button class="btn gen_btn login_to_apply modal_view" 
                                            data-link="{{ url('destination-area/apply/destination-area-connect-modal') }}/{{ $supervisor['id'] }}">
                                            Connect
                                        </button>
                                    @endif 
                                @else
                                     
                                    <button class="btn gen_btn login_to_apply modal_view" 
                                        data-link="{{ url('destination-area/apply/destination-area-connect-modal') }}/{{ $supervisor['id'] }}">
                                        Connect
                                    </button>
                                @endif
                            @else 
                                <button class="btn gen_btn login_to_apply modal_view" 
                                    data-link="{{ url('destination-area/apply/destination-area-connect-modal') }}/{{ $supervisor['id'] }}">
                                    Connect
                                </button> 
                            @endif 
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="row">
                <div class="col-lg-12 col-md-12 text-center">
                    <div class="no_info_box text-danger">
                        No supervisor found
                    </div>
                </div>
            </div>
        @endif 
    </div>
    @if(Auth::check())
        @if((Auth::user()->suitable_package_status == 1)) 
            <div class="col-12 mt-4 pt-2 text-end">
                {{$supervisorsQuery->appends(request()->query())->links()}}
            </div>  
        @endif

        @if((Auth::user()->suitable_package_status == 0)) 
            <div class="bg_box white mb-0">
                <div class="row mt-4">
                    <div class="col-md-12"> 
                        <div class="row">
                            <div class="col-md-9">
                                <h6 class="white_box_title mb-0 mt-1">
                                    <i class="fi fi-rr-lock-open-alt me-2"></i>
                                    Unlock the full list of {{ $total_supervisors_count }} Supervisors by upgrading your package.
                                </h6>
                            </div>
                            <div class="col-md-3 text-end">
                                <button type="button" class="btn gen_btn orange" data-url="" data-title="Upgrade your subscription">
                                   <a href="https://researchadmission.com/applicant/my-application" style="color:#ffffff;"> {{ __('Upgrade Subscription') }} </a>
                                </button>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        @endif
    @else
        @if($total_supervisors_count > 3)
            <div class="bg_box white mb-0">
                <div class="row">
                    <div class="col-lg-9 col-md-6">
                        <p><i class="fi fi-rr-unlock me-2"></i>Please login to access to the full list of {{ $total_supervisors_count }} supervisors.
                        </p>
                    </div>
                    <div class="col-lg-3 col-md-6 text-end">
                        <button data-link="{{ route('student-login-modal-form-v3')}}" class="btn gen_btn modal_view"><i class="fi fi-rr-arrow-right-to-bracket"></i>{{ __('Login') }}</button>
                    </div>
                </div>
            </div>
        @endif
    @endif

@endsection
 
<script type="text/javascript">   
    $(document).ready(function(){
    
        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#destination_country_wise_supervisor_list').load($(this).attr('href'));
        });
    });
</script>

@include('website.layouts.input_modal')  
 