<style>
    .border-custom {
    border-right: 2px solid #444; /* dark gray */
}


</style>
<div class="top mt-0">
    <div class="left">
        <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="logo-dark-mode" alt="Research Admission">
    </div>
    <div class="right">
        <span>You're Logged in as</span>
        <h5>{{ $student }}</h5>
        
    </div>
</div>

<div class="instruction_box p-3">
    <div class="row g-0 align-items-start">
        <!-- Left Side: Research Int&bull;erests --> 
        <div class="col-md-12">
            <b>{{ $name }}</b> &bull;
            <span class="text-muted">{{$designation}} </span> &bull;
            <span class="text-muted">{{$university}} </span>
        </div>
        <div class="col-md-5 pe-3 border-end border-dark">
            <h6 class="fw-bold text-primary mb-2">Research Interests</h6>
            <p class="mb-0">
                {{ implode(', ', $research_interests) }}
            </p>
        </div>

        <!-- Right Side: Application Instruction -->
        <div class="col-md-7 ps-3">
            <span class="bold_text mb-2 d-block text-info">
                <i class="fi fi-rr-square-info me-2"></i>
                Application Instruction
            </span>

            @if($inviteStatus == 'not_accepted')
                <p class="mb-2">
                    Invited Availabe But Not accepted msg here...
                </p>
            @elseif($inviteStatus == 'not_applied_yet')
                 <p class="mb-2">
                    Invited Availabe But Not applied/submit yet msg here...
                </p>
            @elseif($inviteStatus == 'applied')
                 <p class="mb-2">
                     Applied/submit msg here...
                </p>
            @elseif($inviteStatus == 'interested')
                 <p class="mb-2">
                    Interested msg here...
                </p>
            @else 
                <p class="mb-2">
                    Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation 
                    from this supervisor to submit your PhD application proposal for pre-screening. 
                    Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on 
                    <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, 
                    click on <span class="bold_text">"Accept Invite"</span> to initiate the application process.
                </p>
                <span class="text-warning d-block mb-3">The invitation will remain valid for 90 days.</span>
            @endif 
            
        </div>
        <div class="d-flex justify-content-end gap-2 mt-5">
            <button type="button" class="btn gen_btn_cl cancel_btn" @if($canGetInvite == false) style="right:0% !important;" @endif>
                <i class="fi fi-rr-cross"></i>
            </button>
            @if($canGetInvite) 
                <button class="btn gen_btn_sm btn-submit submit_invite_div_open">Get Invite</button> 
            @endif
        </div>
        <form action="{{ route('ajax-post',['name'=>'send_invite_v3','id'=>$supervisor->id]) }}" method="POST" class="send_invite_form">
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
</div>



{{-- <div class="instruction_box mb-2">
    {{ implode(', ', $research_interests) }}
</div>
<div class="instruction_box">
    <span class="bold_text mb-2 d-block text-info">
        <i class="fi fi-rr-square-info me-2"></i>
        Application Instruction
    </span>

    @if($activeInvited)
        <p class="mb-2">You have already an <span class="bold_text">active invite </span> that are currently awaiting decision</p>
    @else 
        <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
        <span class="text-warning">The invitation will remain valid for 90 days.</span>
    @endif
    <button type="button" class="btn gen_btn_cl cancel_btn">
        <i class="fi fi-rr-cross"></i>
    </button>
    @if(!$activeInvited) 
        <button class="btn gen_btn_sm btn-submit">Get Invite</button>
    @endif --}}
</div>
 
<script>

    // Close modal on cancel button click 

    $(document).on('click', '.startup_form_cl', function(){
        $(this).closest('.popup-overlay').removeClass('show');
    });
   

    $(document).on('click', '.submit_invite_div_open', function(){ 
        let box = $('.submit_invite_div');
        box.removeClass('d-none').hide().fadeIn(300);
    });

    // Hide on cancel
    $(document).on('click', '.cancel_invite', function(){ 
        $('.submit_invite_div').fadeOut(300);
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

    // $(document).on('click', '.send_invite_v3', function(e){
    //     e.preventDefault();
    //     //var id = $(this).data('id');
    //     let btn = $(this); 
    //     btn.prop("disabled", true);
    //     let supervisorId = btn.data('id'); 
    //     let box = btn.closest('.submit_invite_div');

    //     var form_data={
    //         _token :"{{csrf_token()}}",
    //         'id':supervisorId
    //     }

    //     $.post("{{ route('ajax-post', ['name'=>'send_invite_v3']) }}", form_data, function(res){
    //         pop_up_msg(res.msg); 
            
    //         fetch_sub_content(
    //             '.application_instraction',
    //             "{{ route('sub-content', ['name'=>'web_application_instraction_load_v3']) }}" 
    //             + "?supervisor_id=" + supervisorId  
    //         );
    //         // window.location.reload();
    //     }).fail(function(err){
    //         pop_up_msg(err_msg(err), 'error'); 
    //     }).always(function(){
    //         btn.prop("disabled", false);
    //     });
    // });

</script>