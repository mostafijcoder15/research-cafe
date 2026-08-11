<!-- javascript -->
<script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script> 

<!-- SLIDER -->
<script src="{{asset('web/js/tiny-slider.js')}}"></script>
<!-- Parallax -->
<script src="{{asset('web/js/parallax.js')}}"></script>
<!-- Icons -->
<script src="{{asset('web/js/feather.min.js')}}"></script>
<!-- Main Js -->

 <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
<script src="{{ asset('css/noty/lib/noty.min.js') }}"></script> 
<script src="{{ asset('css/wait-me/waitMe.min.js')}}"></script> 
<script src="{{asset('web/js/plugins.init.js')}}"></script><!--Note: All init js like tiny slider, counter, countdown, maintenance, lightbox, gallery, swiper slider, aos animation etc.-->
<script src="{{ asset('css/flatpickr/dist/flatpickr.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.js"></script>
<script src="{{asset('web/css/sweetalert/sweetalert.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{asset('web/js/app.js')}}"></script><!--Note: All important javascript like page loader, menu, sticky menu, menu-toggler, one page menu etc. -->
 
<script>
    document.querySelectorAll('.tagline .dropdown-toggle').forEach(function(drop){
        drop.removeAttribute('data-bs-toggle');
    });

    function fetch_sub_content(selector, url, args=null){

        var config={
        spinner: true
        }

        if(typeof args=='object'){
        config=Object.assign(config, args);
        }

        if(config.spinner){

        $(selector).waitMe({
            effect: 'facebook',
            text: 'Please! Wait ...'
        }); 
    }

    $(selector).load(url, null, function(){
    $(selector).waitMe('hide');
    if(typeof args=='function') args();
    });

    }

    function wait_me(selector, config=null){

        if(config){

            selector.waitMe(config);

        }else{

            selector.waitMe({
                effect: 'facebook',
                //color: '#000',
                text: 'Please! Wait ...'
            });
        }
    }

    function pop_up_msg(msg='No message specified', type='success', callback=null){ 
        new Noty({
        theme:'sunset',
        text: msg,
        type: type,
        timeout:2000,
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

    function pop_up_error_msg(msg='No message specified', type='error', callback=null){ 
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

    function ajax_form(form, cllback=null, config={spinner: true}){

        $('.btn-submit').prop('disabled', true);
            var redirect=$(form).data('redirect');

            if(typeof config=='object'){

             if(config.spinner) wait_me($(form));

            }

        $(form).ajaxSubmit({
        success:function(res){

            wait_me($(form), 'hide');

            if(res.msg){

            pop_up_msg(res.msg, 'success', function(){

                $('.btn-submit').prop('disabled', false);

                if(redirect) window.location.replace(redirect);
                else if(typeof cllback=='function'){
                cllback(form, res);
                }

            });

            }

            //$.notify(res.msg, 'success');
        },
        error:function(res){

            wait_me($(form), 'hide');

            var msg="Request failed to process, try again later.";

            if(res.responseJSON && res.responseJSON.msg){
            msg=res.responseJSON.msg;
            }

            pop_up_msg(msg, 'error');
            $('.btn-submit').prop('disabled', false);

        }

        });

        } //End of ajax form definition
</script> 

<script>
    
    $(document).ready(function () { 

        $(".dob").flatpickr({
            dateFormat: 'd-m-Y',
            maxDate: "today",
            allowInput: false
        });



        $(".edit_email_box").hide();
        $(".edit_email").click(function () {
            $(".edit_email_box").slideToggle(300);
        });
        $(".edit_email_box_close").click(function () {
            $(".edit_email_box").slideUp(300);
        });

        $(".edit_institute_box").hide();
        $(".edit_institute").click(function () {
            $(".institute_box").slideToggle(300);
            $(".edit_institute_box").slideToggle(300);
        });
        $(".edit_institute_box_close").click(function () {
            $(".edit_institute_box").slideUp(300);
            $(".institute_box").slideToggle(300);
        });

        $(".edit_personal_box").hide();
        $(".edit_personal").click(function () {
            $(".personal_box").slideToggle(300);
            $(".edit_personal_box").slideToggle(300);
        });
        $(".edit_personal_box_close").click(function () {
            $(".edit_personal_box").slideUp(300);
            $(".personal_box").slideToggle(300);
        });

        $(".my_profile_toggle_part").hide();

        $(".my_profile_toggle").click(function () {
            const $panel = $(".my_profile_toggle_part");
            const $btn = $(this);

            $panel.slideToggle(300, function () {
                // after animation completes
                if ($panel.is(":visible")) {
                    $btn.addClass("current");
                    $(".blur_profile").addClass("blur_active");
                } else {
                    $btn.removeClass("current");
                    $(".blur_profile").removeClass("blur_active");
                }
            });
        });

        $(".my_profile_toggle_close").click(function () {
            $(".my_profile_toggle_part").slideUp(300);
            $(".my_profile_toggle").removeClass("current");
            $(".blur_profile").removeClass("blur_active");
        });
    });

    // $(document).ready(function () {
    //     $(".my_profile_toggle_part").hide();
    //     $(".my_profile_toggle").click(function () {
    //         $(".my_profile_toggle_part").slideToggle(300);
    //         // Toggle blur class on body
    //         $(".blur_profile").toggleClass("blur_active");
    //     });
    //     $(".my_profile_toggle_close").click(function () {
    //         $(".my_profile_toggle_part").slideUp(300);
    //         $(".blur_profile").removeClass("blur_active");
    //     });
    // });
    
 
    $(document).ready(function() {
        $('.personal_information_update_form').on('submit', function(event){
            event.preventDefault();
            ajax_form(this, function(form, res){
                window.location.reload();
                 
            });
        });

        $('.institut_currently_update_form').on('submit', function(event){
            event.preventDefault();
            ajax_form(this, function(form, res){
                window.location.reload(); 
            });
        });

        $('.new_email_update_form').on('submit', function(event){
            event.preventDefault();
            ajax_form(this, function(form, res){
                var emailValue = $('.new_email').val();
                $('.new_email').val(emailValue).prop('disabled', true);
                $('.update_btn_disabled').prop('disabled', true);
                $('#otp_verify').removeClass('d-none');
            });
        });

        $('.form_submit_conf').on('submit', function(event){ 
            event.preventDefault(); 
            var self = $(this); 
            ajax_form(self, function(self){ 
                window.location.reload();
            });
        }); 
    });

    document.addEventListener('DOMContentLoaded', function () {
        const othersCheckbox = document.getElementById('others');
        const othersReason = document.getElementById('others_reaseons');
        if (!othersCheckbox || !othersReason) return;

        function toggleOthersReason() {
            if (othersCheckbox.checked) {
                othersReason.classList.remove('d-none');
            } else {
                othersReason.classList.add('d-none');
                othersReason.value = '';
            }
        }

        // Initial load (edit mode)
        toggleOthersReason();

        // On click
        othersCheckbox.addEventListener('change', toggleOthersReason);
    });


 
    let tooltip;

    document.addEventListener('mouseover', function (e) {
        const target = e.target.closest('[data-tooltip]');
        if (!target || tooltip) return;

        const text = target.getAttribute('data-tooltip');
        if (!text) return;

        tooltip = document.createElement('div');
        tooltip.className = 'tooltip-popup';

        const position = target.getAttribute('data-tooltip-position');
        if (position === 'bottom') {
            tooltip.classList.add('bottom');
        }

        tooltip.textContent = text;
        document.body.appendChild(tooltip);

        // Wait for tooltip to be in DOM
        requestAnimationFrame(() => {
            const rect = target.getBoundingClientRect();

            if (position === 'bottom') {
                tooltip.style.top = `${rect.bottom + 8}px`;
            } else {
                tooltip.style.top = `${rect.top - tooltip.offsetHeight - 8}px`;
            }

            tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
            tooltip.classList.add('show');
        });
    });

    document.addEventListener('mouseout', function (e) {
        if (tooltip) {
            tooltip.remove();
            tooltip = null;
        }
    });

    document.querySelectorAll('.drop-pop').forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation();

            document.querySelectorAll('.drop-pop')
                .forEach(el => el.classList.remove('active'));

            this.classList.add('active');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.drop-pop')
            .forEach(el => el.classList.remove('active'));
    });
</script>

@stack('js')