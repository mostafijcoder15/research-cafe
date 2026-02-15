<style>
    .popup-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.9); /* Full-screen dark background */
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        display: none;
    }

    .popup-overlay.show {
        display: flex;
    }
    .proposal-popup {
        width: 100%;
        max-width: 550px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        padding: 2rem;
        animation: fadeIn 0.3s ease;
        background: #fff;
        overflow: visible !important;
    }
    .proposal-popup .popup-logo{
        border-bottom: 1px solid #afaad62e;
        margin-bottom: 1rem;
    }
    .proposal-popup .popup-logo img{
        width: 22%;
        margin: 0 auto 1rem;
        display: block;
    }
    .popup-header h3 {
        text-align: center;
        margin-bottom: 1.5rem;
        font-size: 1.25rem !important;
        font-weight: 500;
        color: #50519e;
    }
    .popup-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .popup-form input {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        font-size: .85rem;
        line-height: 26px;
    }
    .popup-form input:focus {
        border-color: #2f55d4;
        box-shadow: none;
    }
    .popup-form button{
        width: fit-content;
        margin: .5rem auto 0;
    }
    .no_scroll_body {
        overflow: hidden;
        position: fixed;
        width: 100%;
    }

    .login_info{
        font-size: .85rem;
    }
    .application_instraction{
        position: relative;
    }
    .application_instraction .cancel_btn{
        position: absolute;
        right: -3.5rem;
        top: -3rem;
        border-radius: 50%;
        padding: 0;
        font-size: .7rem;
        background: #372580;
        color: #fff;
        border-color: transparent;
        width: 1.75rem;
        height: 1.75rem;
        padding: 0;
        line-height: 1.75rem;
    }
    .application_instraction .cancel_btn:hover{
        border-color: #372580;
        color: #372580;
        background: #fff;
    }
    .login_info .top{
        display: flex;
        margin-bottom: 1.25rem;
        background: url('{{ asset('website/banner/ra-bg-banner.png') }}');
        background-size: cover;
        background-position: bottom;
        padding: .75rem 1rem;
        border-radius: .375rem;
    }
    .login_info .top .left{
        width: 4rem;
    }
    .login_info .top .right{
        width: calc(100% - 4rem);
        padding: 0 .75rem;
        align-self: center;
    }
    .login_info .top .left img{
        width: 3rem;
        height: 3rem;
        border-radius: .375rem;
    }
    .login_info .top .left i{
        background: #564e88;
        border-radius: .375rem;
        color: #fff;
        height: 45px;
        width: 45px;
        line-height: 45px;
        display: block;
        text-align: center;
    }
    .login_info .top .right span{
        color: #ffffff78;
    }
    .login_info .top .right h5{
        margin-top: 0;
        margin-bottom: 1.5rem;
        color: #fff;
        line-height: 1;
        font-size: 1rem !important;
    }
    .login_info .top .lgo{
        align-content: center;
    }
    .login_info .supervisor_box .flag img{
        width: 45px;
        height: 45px;
        border-radius: .375rem;
        margin-top: .3rem;
    }
    .login_info .supervisor_box h6{
        color: #50519e;
        font-weight: 600;
        line-height: 1;
    }
    .login_info .supervisor_box .thin{
        font-size: .85rem;
    }
    .login_info .supervisor_box .research_item h6.research_title {
        font-weight: 600 !important;
        font-size: .785rem !important;
        line-height: 1.5;
        margin-bottom: .85rem;
    }
    .login_info .supervisor_box .research_item ul {
        padding-left: 1.25rem;
        max-height: 8rem;
    }
    .login_info .supervisor_box .research_item ul li::marker {
        color: #737578a6;
    }
    .login_info .instruction_box {
        position: relative;
        padding: .5rem 1rem;
        border-radius: .375rem;
        background: #afaad659;
        border-top: none !important;
    }
    .login_info .instruction_box .bold_text {
        font-weight: 600;
        color: #585757;
        font-size: .785rem;
    }
    .login_info .instruction_box .bold_text .fi {
        top: .125rem;
        position: relative;
        margin-right: .5rem;
        font-size: .75rem;
    }
    .login_info .instruction_box .gen_btn_sm {
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.25rem;
        padding: .05rem .5rem;
        font-size: .7rem;
        position: absolute;
        bottom: .65rem;
        right: 1rem;
    }
    .login_info .instruction_box .gen_btn_cl {
        position: absolute;
        bottom: .65rem;
        right: 5.5rem;
        padding: 0 .25rem;
    }
    .login_info .instruction_box .gen_btn_cl .fi-rr-cross {
        top: .1rem;
        position: relative;
        font-size: .7rem;
    }
    .counter_line{
        font-size: .95rem;
    }
    .counter_line strong{
        font-weight: 600;
    }

    .fomodal-result-body{
        position: relative;
    }
    .cancel_btn {
        position: absolute;
        right: -3.5rem;
        top: -3rem;
        border-radius: 50%;
        padding: 0;
        font-size: .7rem;
        background: #372580;
        color: #fff;
        border-color: transparent;
        width: 1.75rem;
        height: 1.75rem;
        padding: 0;
        line-height: 1.75rem;
    }

</style>

{{-- <div class="popup-overlay startup_popup modal_open_body">
    <div class="proposal-popup startup_popup_box modal-result-body"> 
        <div class="login_info modal-result">
             <div class="top mt-0">
                <div class="left">
                    <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="logo-dark-mode" alt="Research Admission">
                </div>
                <div class="right">
                    <span>You're Logged in as</span>
                    <h5>Hadiur Rahman</h5>
                </div>
            </div>
            <div class="instruction_box">
                <span class="bold_text mb-2 d-block text-info">
                    <i class="fi fi-rr-square-info me-2"></i>
                    Application Instruction
                </span>
                <p class="mb-2">Upon clicking the <span class="bold_text">"Get Invite"</span> button, you will be sent an invitation from this supervisor to submit your PhD application proposal for pre-screening. Please go to the <span class="bold_text">"Research Supervisor"</span> section in the menu and click on <span class="bold_text">"My Invitations"</span> to view your invitation. Once you have received the invitation, click on  <span class="bold_text">"Accept Invite"</span> to initiate the application process.</p>
                <span class="text-warning">The invitation will remain valid for 90 days.</span>
                <button type="button" class="btn gen_btn_cl cancel_btn">
                    <i class="fi fi-rr-cross"></i>
                </button>
                <button class="btn gen_btn_sm btn-submit">Get Invite</button>
            </div>
        </div>
    </div>
</div> --}}

<div class="popup-overlay startup_popup" id="darkModal">
    <div class="proposal-popup startup_popup_box">
        <div class="login_info fomodal-result-body">
            <button type="button" class="btn gen_btn_cl cancel_btn">
                <i class="fi fi-rr-cross"></i>
            </button> 
            <div class="modal-result">
                <!-- AJAX content will be loaded here -->

            </div>
        </div>
    </div>
</div>

<script type="text/javascript"> 

    $(document).ready(function(){

        // Open modal and load AJAX content
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');

            // Load AJAX content into modal-result
            $('.modal-result').load(link, function(){
                $('#darkModal').addClass('show');
            });
        });

        // Close modal on cancel button click
        $(document).on('click', '.cancel_btn', function(){
            $(this).closest('.popup-overlay').removeClass('show');
        });

        // Optional: Close modal on overlay click
        $('#darkModal').on('click', function(e){
            if(e.target === this){
                $(this).removeClass('show');
            }
        });

        function pop_up_msg(msg='No message specified', type='success', callback=null){ 
            new Noty({
                theme:'sunset',
                text: msg,
                type: type,
                timeout:1500,
                callbacks:{
                    afterClose: callback
                }
            }).show(); 
        }

        function err_msg(err){

            var msg="Request failed to process, try again later.";

            if(err.responseJSON && err.responseJSON.msg){
                msg=err.responseJSON.msg;
            }

            return msg; 
        }

    });

</script>