@extends('applicant.sub_contents.base')
@section('main') 
    <input type="text" id="supervisor_id" value="{{$supervisor->id }}" hidden> 
    <div class="application_instraction">   

    <div id="login_account_hide">
        <div class="popup-logo">
            <img src="{{ asset('/web/images/ra-short-logo.png') }}" alt="Research Supervisor Logo" />
        </div>
        <div class="popup-header">
            <h3>Please Login to your account</h3>
        </div>
        <form id="login_form" action="{{route('ajax-post',['name'=>'login_to_apply'])}}" method="POST">
            {{ csrf_field() }}  
            <div class="popup-form">
                <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="off" placeholder="Email Address">
                <input id="password" type="password" class="form-control" name="password" required autocomplete="off" placeholder="Password">
                <div class="d-flex mx-auto">
                    <button type="button" class="btn gen_btn_cl startup_form_cl" id="startup_form_cl">{{ __('Close') }}</button>
                    <button class="btn gen_btn ms-3" data-id="" id="startup_form">{{ __('Login') }}</button>
                </div>
            </div>
        </form> 
    </div> 
@endsection

<script>
    $(document).on('click', '.startup_form_cl', function(){
        $(this).closest('.popup-overlay').removeClass('show');
    }); 

    $(document).ready(function(){
         
        var supervisor_id = $('#supervisor_id').val(); 
        
        $('#login_form').on('submit', function (e) {
            e.preventDefault();
            var self = $(this); 
            ajax_form(self, function (res) {  
                $("#login_account_hide").html('');  
                fetch_sub_content(
                    '.application_instraction',
                    "{{ route('sub-content', ['name'=>'web_application_instraction_load_v3']) }}" 
                    + "?supervisor_id=" + supervisor_id  
                );
            });
        });
    }); 

</script>
 