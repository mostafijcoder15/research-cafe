@extends('applicant.sub_contents.base')  
@section('main')  
 
@if(Auth::check())
    <div class="block_container app_start">
        <div class="app_start_form">
            <div class="row">
                <div class="col-md-9">
                    <div class="flex_box get_invite_flex mt-0">
                        <div class="left">
                            <img class="img-responsive" src="{{ asset('/web/images/ra-square-logo-blue.png') }}" alt="Logo">
                        </div>
                        <div class="right">
                            <h5 class="form-title mb-0 w_400">Application Instruction</h5>
                        </div> 
                    </div>
                    </div>
                    <div class="col-md-3 text-end">
                        <span class="simpl_bdg availability"><i class="fi fi-rr-user"></i><span class="text_unline">
                            I am accepting PhD students
                        </span></span>
                    </div>
                </div>
            <div class="form_block get_invite">
                <div class="left">
                    <div class="instruction_box">
                        <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
                        <span class="text-warning">The invitation will remain valid for 90 days.</span>
                    </div>
                </div>
                <div class="right text-end">
                    <button class="button qbtn q_form_get_ivite_project_btn" data-id="{{$project->id}}" data-teacher="{{$project->teacher_id}}">{{ __('Get Invite') }}</button>
                </div>
            </div>
            <p class="mb-0 mt-3"><span class="bold_text">Please note:</span> This process serves solely as a pre-screening of your profile and research proposal. It does not confirm an offer of admission to the PhD program. Should I express interest in your application, you will still be required to submit a formal application through the university's application system.</p>
        </div>
    </div>
@else
    <div class="block_container app_start">
        <div class="app_start_form">
            <div class="row">
                <div class="col-md-9">
                    <div class="flex_box mt-0">
                        <div class="left">
                            <img class="img-responsive" src="{{ asset('/web/images/ra-square-logo-blue.png') }}" alt="Logo">
                        </div>
                        <div class="right">
                            <h5 class="form-title mb-0 w_400">Enter your name and e-mail to start your application</h5>
                            <span class="light_text d-block mb-3">We will send you a link to this email address, so you can complete your registration and submit your proposal.</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn gen_btn_sm gray close_btn" type="button">
                        <i class="fi fi-rr-cross"></i>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{route('ajax-post', ['name'=>'project_wise_application'])}}" class="apply_form">
                <div class="form_block"> 
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <input type="hidden" name="project_id" value="{{$project->id}}">
                    <input type="hidden" name="teacher_id" value="{{$project->teacher_id}}">
                    <div class="left">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="float_item">
                                    <input type="text" id="name" placeholder="" name="name" autocomplete="off">
                                    <label for="name">Your Full Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="float_item">
                                    <input type="email" id="email" placeholder="" name="email" autocomplete="off">
                                    <label for="email">Your Email Address</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="right text-end">
                        <button class="button qbtn">{{ __('Start Application') }}</button>
                    </div>
                </div>
            </form>
            <p class="mb-0 mt-3"><span class="bold_text">Please note:</span> This process serves solely as a pre-screening of your profile and research proposal. It does not confirm an offer of admission to the PhD program. Should I express interest in your application, you will still be required to submit a formal application through the university's application system.</p>
            
        </div>
    </div>
@endif

@endsection
<script>
    $(function(){
        $('[data-toggle="tooltip"]').tooltip();
        $('.close_btn').on('click', function(){
            $('.open_req_info_edit_div_inner').addClass('d-none')
        });

        $('.apply_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
                
            });
        });

        $(".q_form_get_ivite_project_btn").on('click', function(){
            var self =$(this);
            var project_id= self.data('id');
            var teacher_id= self.data('teacher');

            var form_data={
                _token :"{{csrf_token()}}",
                'project_id':project_id,
                'teacher_id':teacher_id
            }

            swal({
                title: "Are you sure?",
                text: "You want to apply for this project under this supervisor.",
                type: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonClass: 'btn btn-primary',
                cancelButtonClass: 'btn btn-light',
                confirmButtonText: "Apply!",
                cancelButtonText: "Cancel!"
            },
            function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('ajax-post', ['name'=>'apply_project_supervisor_invite_v1']) }}", form_data, function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');

                    });
                }
            });
        });

    });
    
</script>