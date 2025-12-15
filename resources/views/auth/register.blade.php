<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8" />
        <title>Doctoral Applicant Register - Research Admission</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
        <meta name="keywords" content="" />

         <!-- facebook tags -->
         <meta property="og:url" content="http://www.facebook.com/researchadmission"/>
         <meta property="og:type" content="website"/>
         <meta property="og:title" content="Research Admission"/>
         <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many"/>
          <!-- Linkedin tags -->
         <meta property="og:url" content="https://www.linkedin.com/company/researchadmission"/>
         <meta property="og:type" content="website"/>
         <meta property="og:title" content="Research Admission"/>
         <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many"/>

        <!-- favicon -->
        <link rel="shortcut icon" href="{{asset('web/images/facicon_img.png') }}">
        <!-- Bootstrap -->
        <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- tobii css -->
        <link href="{{asset('web/css/tobii.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- Icons -->
        <link href="{{asset('web/css/materialdesignicons.min.css')}}" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ asset('web/stylesheets/font-awesome.min.css') }}" />
        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

        <!-- Slider -->
        <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>
        <!-- Main Css -->
        <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />
        <link href="{{asset('web/css/colors/default.css')}}" rel="stylesheet" id="color-opt">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;900&display=swap" rel="stylesheet">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="{{asset('web/css/datepicker.min.css')}}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
        <link href="{{ asset('css/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">

        <link rel="stylesheet" href="{{ asset('css/pnotify/pnotify.min.css') }}">
        <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
        <!-- Google tag (gtag.js) -->
         <!-- Main Js -->
        <script src="{{ asset('css/jquery.min.js') }}"></script>
        <script src="{{ asset('css/jquery-ui.min.js') }}"></script> 
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-YT90DTR509"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-YT90DTR509');
        </script>
   
    </head>
    <style>
    body {
        font-family: 'Oswald', sans-serif;
        font-family: 'Quicksand', sans-serif;
    }
    h1, h2, h3, h4, h6 {
        font-family:Ubuntu !important;
    }
    h5{
        font-family: 'Montserrat Alternates', sans-serif !important;
    }
    .bg-half-170 {
        padding:0px;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgb(13 110 253 / 25%) !important;
    }
    .btn1{
        background-color: #2c2266 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn1:hover{
        background: #fff !important;
        color: #2c2266 !important;
        border-radius: 20px;
        border: 1px solid #2c2266;
    }
    .tns-nav button {
        background: #141639c4 !important;
    }
    .tns-nav button.tns-nav-active{
        background-color: #ffff !important;
    }
    .bg-left{
        background-color: #2c2266;
        border:none;
    }
    .head-line{
        font-size: 39px !important;
        font-weight: bold;
        line-height: 1.2;
        color:#ffff;
    }
    .sub-line1{
        font-size: 18px !important;
        font-weight: 400;
        color:#ffff !important;
        font-family: poppins !important;
    }
    .sub-line2{
        font-size: 17px !important;
        font-weight: bold;
        font-family: poppins !important;
        color:#ffff !important;
    }
    .bg-white{
        background-color: #72809f33 !important;
        height: 160px;
        border: 1px solid #ffff;
    }
    .box-head{
        font-size:15px !important;
        color:#ffff;
    }
    .box-sub{
        font-size:14px;
        color:#ffff;
    }
    .d-flex{
        display: grid !important;
    }
    .marg{
        padding:8rem 4.5rem 13.7rem;
    }
    @media (max-width: 768px) {
            .bg-left{
                display: none;
            }
            .mt{
                margin-top: 23px;
            }
    }
    @media (max-width: 992px) {
        .marg{
            padding:10px 4.5rem 10px;
        }
    }
    @media (max-width: 1000px) {
        .marg{
            padding:10px 4.5rem 10px;
        }
        .bg-white{
            height: 200px;
        }
    }
    @media (max-width: 1200px) {
        .marg{
            padding:10px 4.5rem 10px;
        }
        .bg-white{
            height: 200px;
        }
    }

    @media (max-width: 1400px) {
        .marg{
            padding:6rem 4.5rem 16.5rem;
        }
    }
        @media (max-width: 1500px) {
        .marg{
            padding:8rem 4.5rem 17.5rem;
        }
    }
    </style>
    <body>
        @php
           $countries=DB::table('countries')->get();
        @endphp
        <section class="cover-user">
            <div class="container-fluid px-0">
                <div class="row g-0 position-relative">
                    <div class="col-lg-8 padding-less bg-left">
                        <a class="logo" href="">
                            <img src="{{ asset('/web/images/research_admission.png') }}" height="80" class="logo-light-mode mt-5 pt-3 ms-5 ps-5" alt="">
                        </a>
                        <div class="marg">
                            <h3 class="ps-4 mt-5 pt-4 head-line">Simplify your doctoral proposal submission,<br>Track progress in real-time</h3>
                            <h2 class="mt-4 ps-4 sub-line1">Submitting your doctoral application proposals to potential supervisors is now just a matter of few clicks with our platform. It eliminates the need to spend countless hours searching and contacting supervisors individually.</h2>
                            <h2 class="mt-4 ps-4 sub-line1">Our platform is designed with a user-friendly interface that enables anyone, regardless of their technical skills, to easily navigate and use it. Additionally, you can track the progress of your application in real-time, eliminating the need to continuously follow up with supervisors.</h2>
                        </div>
                    </div>
                    <div class="col-lg-4 cover-my-30 ">
                        <div class="cover-user-img d-flex align-items-center p-5">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card login-page border-0" style="z-index: 1">
                                        <div class="card border-0">
                                            <div class="card-body" style="padding: 0px;">
                                                <div>
                                                    @if(Session::has('success'))
                                                        <div class="alert alert-success">
                                                            {{Session::get('success')}}
                                                        </div>
                                                    @endif
                                                </div>
                                                    <h1 class="mb-4 pb-1 mt-2" style="color: #2c2266; font-size:48px !important;">Register, To Start</h1>
                                                    {{-- <form method="POST" action="{{ route('student-register') }}" id="register_form"> --}}
                                                    <form class="inline-ajax-form" method="POST" action="{{ route('ajax-post',['name'=>'student_register_signup']) }}"  data-redirect="{{route('login')}}">
                                                        {{ csrf_field() }} 
                                                    <input type="hidden" value="1" name="user_type">
                                                    <div class="row mb-4">
                                                        <div class="col-md-6">
                                                            <input type="text" class="form-control @error('givenname') is-invalid @enderror" name="givenname" value="{{ old('givenname') }}"  placeholder="Given Name">

                                                            @error('name')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6 mt">
                                                            <input type="text" class="form-control @error('familyname') is-invalid @enderror" name="familyname" value="{{ old('familyname') }}" placeholder="Family Name">

                                                            @error('familyname')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="row mb-4">
                                                        <div class="col-md-12">
                                                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}"  placeholder="Write Your Email Address">

                                                            @error('email')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="row mb-4">
                                                        <div class="col-md-12">
                                                            <select class="form-control" name="nationality" required>
                                                                <option selected disabled>Select Nationality</option>
                                                                @foreach($countries as $item)
                                                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12 back">
                                                            <div>
                                                                <input name="dob" type="text" class="form-control start" id="dob" placeholder="Select Your Date of Birth" autocomplete="off">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Select Your Gender</label>
                                                        <div class="form-check-inline ps-3">
                                                                <label class="form-check-label" for="radio1">
                                                                    <input type="radio" class="form-check-input" name="optradio" value="male"> Male
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label" for="radio2">
                                                                    <input type="radio" class="form-check-input" name="optradio" value="female"> Female
                                                                </label>
                                                            </div>
                                                            <div class="form-check-inline">
                                                                <label class="form-check-label" for="radio3">
                                                                    <input type="radio" class="form-check-input" name="optradio" value="other"> Other
                                                                </label>
                                                            </div>
                                                        </div>


                                                    <div class="row mb-4">
                                                        <div class="col-md-12">
                                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="password" placeholder="Set a Password">

                                                            @error('password')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="row mb-4">
                                                        <div class="col-md-12">
                                                            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" autocomplete="new-password" placeholder="Confirm Password">
                                                        </div>
                                                    </div>

                                                    <div class="row mb-4 d-none" id="sugg_div">
                                                        <span>
                                                            <span class="text-success character-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning character-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            At least 8 character long.
                                                        </span><br>
                                                        <span>
                                                            <span class="text-success lower-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning lower-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            One lowercase character
                                                        </span><br>
                                                        <span>
                                                            <span class="text-success upper-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning upper-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            One uppercase character
                                                        </span><br>
                                                        <span>
                                                            <span class="text-success number-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning number-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            One Number
                                                        </span><br>
                                                        <span>
                                                            <span class="text-success special-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning special-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            One special character
                                                        </span><br>
                                                        <span>
                                                            <span class="text-success confirm-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                            </span>
                                                            <span class="text-warning confirm-warning">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                            </span>
                                                            Confirm password not match.
                                                        </span>
                                                    </div>

                                                    <div class="row mb-0">
                                                        <div class="col-md-12">
                                                            <button class="btn btn1 pull-right">
                                                                {{ __('Submit') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <p class="text-center mt-2 pb-4" style="font-weight: 600;"><span> Already registered ?</span><a href="{{ url('/applicant/login') }}" class="ps-2"><span>Login Here</span></a></p>
                                                </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>
      <!-- tobii js -->
      <script src="{{asset('web/js/tobii.min.js')}}"></script>
      <!-- SLIDER -->
      <script src="{{asset('web/js/tiny-slider.js')}}"></script>
      <!-- Icons -->
      <script src="{{asset('web/js/feather.min.js')}}"></script>
     
      {{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script> --}}
      <script src="{{asset('web/js/plugins.init.js')}}"></script>
      <script src="{{asset('web/js/app.js')}}"></script>
      <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{asset('web/js/plugins.init.js')}}"></script>
      <script src="{{asset('web/js/app.js')}}"></script>
      script src="{{ asset('css/flatpickr/dist/flatpickr.min.js') }}"></script>
      <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
      <script src="{{ asset('css/pnotify/pnotify.js') }}"></script>
      <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
      <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script>
      <script src="{{ asset('css/jquery.validate.min.js') }}"></script> < 
      
    <script>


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

        $('.inline-ajax-form').on('submit', function(event){ 
            event.preventDefault();
            ajax_form(this, function(){
            window.location.replace(res.data.redirect_url);
            });
        }); 

        $(function(){
            $("#dob").flatpickr({
                dateFormat: "d M Y",
            }); 

            $('.character-success').hide();
            $('.lower-success').hide();
            $('.upper-success').hide();
            $('.number-success').hide();
            $('.special-success').hide();
            $('.confirm-success').hide();
            $("#password_confirmation").attr("disabled", true);

            $("#password").on("input", function() {
                $("#sugg_div").removeClass('d-none');
                var pass_val = $('#password').val();
                var pass_confirm_val = $('#password_confirmation').val();

                if(pass_val.length >= 8 ){
                    $('.character-success').show();
                    $('.character-warning').hide();
                }else{
                    $('.character-warning').show();
                    $('.character-success').hide();
                }

                var i=0;
                var character='';
                var upper_chk = 0;
                while (i <= pass_val.length){
                    character = pass_val.charAt(i);
                    if (/^[a-zA-Z0-9- ]*$/.test(character) == false || !isNaN(character * 1)){
                        // alert('character is numeric');
                    }else{
                        if (character == character.toUpperCase() && pass_val.length >= 1) {
                            upper_chk = 1;
                        }
                    }
                    i++;
                }

                if(upper_chk == 1){
                    $('.upper-success').show();
                    $('.upper-warning').hide();
                }else{
                    $('.upper-success').hide();
                    $('.upper-warning').show();
                }

                var k=0;
                var lower_val='';
                var lower_chk = 0;
                while (k <= pass_val.length){
                    lower_val = pass_val.charAt(k);
                    // if (!isNaN(lower_val * 1)){
                    if (/^[a-zA-Z0-9- ]*$/.test(lower_val) == false || !isNaN(lower_val * 1)){
                        // alert('character is numeric');

                    }else{
                        if (lower_val == lower_val.toLowerCase() && pass_val.length >= 1){
                            lower_chk = 1;
                        }
                    }

                    k++;
                }

                if(lower_chk == 1){
                    $('.lower-success').show();
                    $('.lower-warning').hide();
                }else{
                    $('.lower-success').hide();
                    $('.lower-warning').show();
                }

                var j=0;
                var number_val='';
                var number_chk = 0;
                while (j <= pass_val.length){
                    number_val = pass_val.charAt(j);
                    // if (!isNaN(number_val * 1)){
                    //     number_chk = 1;
                    // }

                    if (number_val.match(/^\d+$/)){
                        number_chk = 1;
                    }

                    j++;
                }

                var m=0;
                var special_val='';
                var special_chk = 0;
                while (m <= pass_val.length){
                    special_val = pass_val.charAt(m);

                    if(/^[a-zA-Z0-9- ]*$/.test(special_val) == false) {
                        // alert("Nickname can have only alphabets and numbers.");
                        special_chk = 1;
                    }

                    m++;
                }

                if(number_chk == 1){
                    $('.number-success').show();
                    $('.number-warning').hide();
                }else{
                    $('.number-success').hide();
                    $('.number-warning').show();
                }

                if(special_chk == 1){
                    $('.special-success').show();
                    $('.special-warning').hide();
                }else{
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length == 0){
                    $('.number-success').hide();
                    $('.number-warning').show();
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length >= 1 && upper_chk == 1 && lower_chk == 1 && number_chk == 1 && special_chk == 1){
                    $("#password_confirmation").attr("disabled", false);
                    // $(".btn-submit").attr("disabled", false);
                }else{
                    // $(".btn-submit").attr("disabled", true);
                }

            });

            $("#password_confirmation").on("input", function() {
                $('.confirm-success').hide();

                var pass_val = $('#password').val();
                var pass_confirm_val = $('#password_confirmation').val();

                if(pass_val.length >= 1 && (pass_val == pass_confirm_val)){
                    $('.confirm-success').show();
                    $('.confirm-warning').hide();
                    // $(".btn-submit").attr("disabled", false);
                }else{
                    $('.confirm-success').hide();
                    $('.confirm-warning').show();
                    // $(".btn-submit").attr("disabled", true);
                }
            });
        });

    </script>
</body>
</html>
