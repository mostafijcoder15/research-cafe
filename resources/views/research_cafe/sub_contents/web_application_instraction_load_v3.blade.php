<style>
    .border-custom {
    border-right: 2px solid #444; /* dark gray */
}


</style>
<div class="top mt-0">
    <div class="left">
        <i class="fi fi-rr-user"></i>
    </div>
    <div class="right">
        <span>You're Logged in as</span>
        <h5 class="mb-0">{{ $student }}</h5>
    </div>
    <div class="lgo">
        <img src="{{ asset('web/images/ra-logo-white.png') }}" height="20" class="logo-dark-mode d-block" alt="Research Applicant">
    </div>
</div>

<div class="supervisor_box align-items-start">
    <div class="content">
        <div class="d-flex">
            <div class="flag me-3">
                <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($uni_country_flag).'.svg' }}" class="flag" alt="" data-bs-toggle="tooltip" title="Newzeland">
            </div>
            <div class="flex-1">
                <h6 class="mb-0">{{ $name }}</h6>
                <span class="text-muted thin">{{ $designation }}</span>
                @if($department)
                <span class="text-muted thin">, {{$department}}</span>
                @endif
                <span class="thin d-block">{{ $university }}</span>
            </div>
        </div>
        <div class="research_item mt-3"> 
            <h6 class="research_title text-info">Research Interests</h6>
            <ul class="scroll_bar">
                @foreach($research_interests as $row)
                <li>{{ $row }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<div class="instruction_box ps-3">
    <span class="bold_text mb-2 d-block text-info">
        <i class="fi fi-rr-square-info me-2"></i>
        Application Instruction
    </span>

    @if($inviteStatus == 'not_accepted')
        <p class="mb-2">
            You’ve already received an invitation. Please visit <span class="bold_text"><a href="https://researchadmission.com/applicant/supervisor-invitations">My Invitation </a></span> to accept and submit your proposal.
        </p>
    @elseif($inviteStatus == 'not_applied_yet')
        <p class="mb-2">
            You already have an invitation. Please go to <span class="bold_text"><a href="https://researchadmission.com/applicant/my-application">My Application </a></span> to submit your proposal. 
        </p>
    @elseif($inviteStatus == 'applied')
        <p class="mb-2">
            You’ve already applied to this supervisor. Please got to <span class="bold_text"><a href="https://researchadmission.com/applicant/my-application">My Application </a></span>to track the progress.
        </p>
    @elseif($inviteStatus == 'interested')
        <p class="mb-2">
           You’ve already applied to this supervisor. Please got to <span class="bold_text"><a href="https://researchadmission.com/applicant/my-application">My Application </a></span>to track the progress.
        </p>
    @else 
        <p class="mb-2">
            Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation 
            from this supervisor to submit your PhD application proposal for pre-screening. 
            Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on 
            <span class="bold_text"><a href="https://researchadmission.com/applicant/supervisor-invitations">"My Invitations"</a></span> to view your invitation. Once you have received the invitation, 
            click on <span class="bold_text">"Accept Invite"</span> to initiate the application process.
        </p>
        <span class="text-warning d-block">The invitation will remain valid for 90 days.</span>
    @endif 
    
    <div class="d-flex justify-content-end gap-2">
        @if($canGetInvite) 
            <button class="btn gen_btn_sm btn-submit submit_invite_div_open">Get Invite</button> 
        @endif
    </div>
    <form action="{{ route('ajax-post',['name'=>'send_invite_v3','id'=>$supervisor->id]) }}" method="POST" class="send_invite_form mt-1">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <div class="submit_invite_div p-4 border rounded-3 shadow-sm bg-white text-center d-none">
            <p class="mb-3 text-muted">
                Are you sure you want to receive this invite?
            </p>
            <div class="d-flex justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary btn-sm cancel_invite">
                    No
                </button>
                <button class="btn btn-danger btn-sm send_invite_v3" data-id={{ $supervisor->id}}>
                    Yes
                </button>
            </div>
        </div> 
    </form>
</div>

<button type="button" class="btn gen_btn_cl cancel_btn" @if($canGetInvite == false)  @endif>
    <i class="fi fi-rr-cross"></i>
</button> 

<script> 
    // Close modal on cancel button click  
    $(document).on('click', '.startup_form_cl', function(){
        $(this).closest('.popup-overlay').removeClass('show');
    });
   

    $(document).on('click', '.submit_invite_div_open', function(){ 
        let box = $('.submit_invite_div');
        box.removeClass('d-none').hide().fadeIn(300);
        $(".submit_invite_div_open").fadeOut(300);
    });

    // Hide on cancel
    $(document).on('click', '.cancel_invite', function(){ 
        $('.submit_invite_div').fadeOut(300);
        $(".submit_invite_div_open").fadeIn(300);
    });


    $(".send_invite_form").on('submit', function(e){
        e.preventDefault();
        var self = $(this); 
        var supervisorId = $('.send_invite_v3').data('id');
        ajax_form(self, function(form){
            $('.send_invite_form').hide();
            fetch_sub_content(
                '.application_instraction',
                "{{ route('sub-content', ['name'=>'web_application_instraction_load_v3']) }}" 
                + "?supervisor_id=" + supervisorId  
            ); 
        });
    }); 
</script>