<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Set Password &bull; Research Admission</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
      <meta name="keywords" content="" />
      <!-- facebook tags -->
      <meta property="og:url" content="http://www.facebook.com/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
      <!-- Linkedin tags -->
      <meta property="og:url" content="https://www.linkedin.com/company/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
      <link rel="shortcut icon" href="{{asset('web/images/ra-square-logo.png') }}">
      <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
      <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />

      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

      <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
      <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />

      <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>
      
      <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
      }
      html, body {
            height: 100%;
            margin: 0;
      }
      body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: #afaad659;
            font-size: .9rem;
            color: #585757;
            font-weight: 300;
            letter-spacing: .2px;
            font-family: "Inter", sans-serif;
      }
      h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6{
            font-family: "Host Grotesk", sans-serif;
            letter-spacing: .35px;
      }
      button, input, optgroup, select, textarea {
            letter-spacing: .2px;
            font-family: "Inter", sans-serif;
      }
      *, *:after, *:before {
            box-sizing: border-box;
            padding: 0;
            margin: 0;
      }
      .full_body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
      }
      .full_body .order_left {
            order: 1;
            padding:  40px;
            background: #fff;
      }
      .full_body .order_right {
            order: 2;
      }
      .full_body .menu_btn{
            position: absolute;
            right: 2rem;
            top: 2rem;
            display: flex;
      }
      .full_body .btn_item a{
            background: #fff;
            height: 2.05rem;
            border-radius: .375rem;
            color: #50519e;
            border: 1px solid #afaad62e;
            justify-content: center;
            display: flex;
            font-size: .75rem;
            line-height: 2rem;
            padding: 0 .75rem;
            font-weight: 400;
      }
      .full_body .btn_item a .fi{
            margin-top: .1rem;
      }
      .full_body .btn_item a:hover {
            color: #1e2125;
            background-color: #ddd2db;
            transition: all 0.5s ease;
            border: 1px solid #cdccd1d4;
      }
      .full_body .centered {
            display: flex;
            align-items: center;
            justify-content: center;
      }
      .full_body .no_overflow {
            display: flex;
            align-items: center;
            overflow: hidden;
      }
      .full_body h5 {
            font-size: 1.15rem !important;
            font-weight: 400;
            position: relative;
            color: #372580;
      }
      .full_body p {
            color: #867992;
      }
      .full_body .img {
            height: 100%;
            object-fit: cover;
            max-width: auto;
      }
      .full_body .login_button {
            outline-color: #734E96;
            width: 100%;
            border: none;
            background-color: #372580;
            padding: 13px 17px;
            color: #fff;
            border-radius: 0.375rem;
            font-size: .95rem;
            cursor: pointer;
            transition: box-shadow 0.25s ease-in-out, background-color 0.3s;
      }
      .full_body .login_button:hover {
            box-shadow: 0 0 0 0.1rem #37258069;
      }
      .full_body .login_button:active {
            background-color: #372580ad;
            box-shadow: 0 0 0 0.1rem #37258069;
      }

      .full_body .order_left .form_box {
            width: 25rem;
            /* display: none; */
      }
      /* .full_body .order_left .form_box.active {
            display: block;
      } */
       .full_body .order_left .title-box {
            display: flex;
            width: 100%;
            padding-bottom: 2rem;
      }
      .full_body .order_left .title-box .left {
            width: 3.5rem;
      }
      .full_body .order_left .title-box .right {
            width: calc(100% - 3.5rem);
            align-self: center;
            line-height: 1.25;
      }
      .full_body .order_left .title-box .left img {
            width: 2.75rem;
            height: 2.75rem;
            border: 1px solid #afaad62e;
            margin-top: 0.05rem;
      }
      .full_body .order_left .title-box .right .bold_text{
            color: #585757;
            font-weight: 500;
      }
      .full_body .order_left .title-box .right .light_text{
            font-weight: 300;
      }
      .full_body .order_left .title_box {
            display: flex;
            width: 100%;
            padding-bottom: 2rem;
      }
      .full_body .order_left .title_box .left {
            width: 3.5rem;
      }
      .full_body .order_left .title_box .right {
            width: calc(100% - 3.5rem);
            align-self: center;
            line-height: 1.25;
      }
      .full_body .order_left .title_box .left img {
            width: 2.75rem;
            height: 2.75rem;
            border: 1px solid #afaad62e;
            margin-top: 0.05rem;
            border-radius: 0.375rem;
      }
      .full_body .order_left .title_box .right .light_text{
            font-weight: 400;
      }
      .full_body .order_left .title_line{
            margin-bottom: 2rem;
      }
      .full_body .order_left input[type=text], .full_body .order_left input[type=password], .full_body .order_left select, .full_body .order_left input[type=email] {
            width: 100%;
            padding: .5rem .75rem;
            margin: 1rem 0;
            display: block;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            box-sizing: border-box;
            background-color: #F6F5F7;
            font-size: .85rem;
            color: #4F4659;
            outline: none;
            transition: box-shadow 0.25s ease-in-out,  background-image 0.25s;
      }
      .full_body .order_left input[type=text]:focus, .full_body .order_left input[type=password]:focus, .full_body .order_left select:focus, .full_body .order_left input[type=email]:focus {
            border-color: #afaad6;
            background: #FAF8FD;
            background: #FDFCFE;
      }
      ::-webkit-input-placeholder {
            color: #A29CA8;
      }
      :-ms-input-placeholder {
            color: #A29CA8;
      } ::placeholder {
            color: #A29CA8;
      }
      .full_body .order_left a {
            color: #50519e;
      }
      .full_body .order_left a {
            color: #50519e;
      }
      .full_body .order_left a:hover{
            color: #f57629;
            transition: all 0.5s ease;
      }
      .full_body .order_left .password_instruction ul{
            list-style-type: none;
            padding-left: 0;
      }
    .full_body .order_left .password_instruction ul li .fi{
            top: .1rem;
            position: relative;
            margin-right: 0.5rem;
            font-size: .8rem;
     }

      .full_body .order_right .logo_box {
            margin-bottom: 1.25rem;
            width: 15rem;
      }
      .full_body .order_right .logo_box img {
            width: 100%;
      }
      .full_body .order_right .slide_part{
            border-radius: .375rem;
            background: #e3e1f1;
            width: 25rem;
      }
      .full_body .order_right .slide_part .logo_box {
            margin: 0 auto 2rem;
            width: 15rem;
      }
      .full_body .order_right .slider_container {
            position: relative;
            /* overflow: hidden; */
      }
      .full_body .order_right .slide_item {
            display: none;
            flex-direction: column;
      }
      .full_body .order_right .slide_item.active {
            display: flex;
      }
      .full_body .order_right .slide_text {
            margin-bottom: .5rem;
            background: #e3e1f1;
            padding: 1rem 0;
            border-radius: 0.375rem;
            line-height: 1.75;
            text-align: center;
      }
      .full_body .order_right .dots {
            display: flex;
            width: fit-content;
            margin: 1rem auto 0;
      }
      .full_body .order_right .dot {
            width: 0.75rem;
            height: 0.75rem;
            margin: 0.313rem;
            background: #afaad6;
            border-radius: .25rem;
            cursor: pointer;
            transition: background 0.3s;
      }
      .full_body .order_right .dot.active {
            background: #50519e !important;
            transform: rotate(45deg);
      }
      .full_body .order_right .banner{
            position: relative;
            margin-bottom: .5rem;
            background: #372580;
            padding: 1.5rem;
            border-radius: 0.375rem;
      }
      .full_body .order_right .shade_round1 {
            position: absolute;
            width: 230px;
            height: 185px;
            top: 50%;
            right: -126px;
            transform: translateY(-50%);
            background: radial-gradient(
                                       circle,
                                       rgba(255, 255, 255, 0.95) 0%,
                                       rgba(255, 255, 255, 0.2) 0%,
                                       rgba(255, 255, 255, 0.1) 70%,
                                       transparent 100%
                                    );
            border-radius: 50%;
            z-index: 1;
      }
      .full_body .order_right .shade_round2 {
            position: absolute;
            width: 260px;
            height: 130px;
            top: 80%;
            right: -111px;
            transform: translateY(-50%);
            background: radial-gradient(circle, rgb(255 255 255 / 95%) 0%, rgb(255 255 255 / 0%) 0%, rgb(255 255 255 / 20%) 160%, transparent);
            border-radius: 50%;
            z-index: 1;
      }
      .full_body .order_right .banner h5{
            color: #fff;
            margin-bottom: 0;
      }
      .full_body .order_right .banner p{
            color: #ffffffa6;
            font-size: .8rem;
            margin-right: 5rem;
      }
      .full_body .order_right .banner .login_button {
            width: fit-content;
            background: #fff;
            color: #372580;
            padding: .25rem .75rem;
            font-size: .8rem;
            font-weight: 400;
            cursor: default;
      }
      .full_body .order_right .banner .login_button:hover {
            box-shadow: none;
      }
      .full_body .order_right .banner .login_button:active {
            background-color: #fff;
            box-shadow: none;
      }
      .full_body .order_right .banner .logo{
            width: 5rem;
            position: absolute;
            bottom: -1.5rem;
            right: -2rem;
            z-index: 1;
      }
      .full_body .order_right .banner .logo img{
            border-radius: .375rem;
            background: #fff;
            padding: 1rem;
      }        

      @media only screen and (max-width:  800px) {
            .full_body {
               grid-template-columns: auto;
            }
            .full_body .order_left {
               order: 2;
               padding: 20px;
            }
            .full_body .order_right {
               order: 1;
            }
            .full_body .centered {
               align-items: flex-start;
            }      
            .full_body .no_overflow {
               align-items: flex-start;
            }
            .full_body .img {
               width: 100vw;
            }
      }
      @media only screen and (max-height:  600px) {
            .full_body .img {
               width: 120%;
            }
      }

      /* Custom Tooltip */
      .tooltip-popup {
            position: fixed;
            background: #333;
            color: #fff;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            z-index: 9999;
            white-space: nowrap;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
      }
      .tooltip-popup.show {
            opacity: 1;
            transform: translateY(0);
      }
      .tooltip-popup::after {
            content: '';
            position: absolute;
            width: 0;
            height: 0;
      }
      .tooltip-popup::after {
            bottom: -6px;
            left: 50%;
            margin-left: -6px;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid #333;
      }
      .tooltip-popup.left::after {
            top: 50%;
            left: auto;
            right: -6px;
            margin-left: 0;
            margin-top: -6px;
            border: none;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
            border-left: 6px solid #333;
      }
      </style>
   </head>
   
   <body>
      <div class="full_body">
         <div class="menu_btn">
            <div class="btn_item">
                  <a href="{{ url('https://www.researchadmission.com/') }}">
                        <i class="fi fi-rr-house-chimney me-2"></i>
                        Home
                  </a>
            </div>
            <div class="btn_item ms-2">
                  <a href="{{ url('https://researchadmission.com/all-research-interest') }}">
                        <i class="fi fi-rr-member-search me-2"></i>
                        Find a Supervisor
                  </a>
            </div>
            {{-- <div class="btn_item ms-2">
                  <a href="{{ url('https://www.researchadmission.com/') }}">
                        <i class="fi fi-rr-master-plan me-2"></i>
                        Find a Project
                  </a>
            </div> --}}
         </div>
         <div class="order_left centered">

            <div class="form_box">
                  <div class="title-box main_parent_title">
                        <div class="left">
                              <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                        </div>
                        <div class="right">
                              <span class="bold_text">You requested a password change</span> <br>
                              <span class="light_text">Enter a New Password Below</span>
                        </div>
                  </div>
               {{-- <div class="title_box mt-0">
                  <div class="left">
                     <img class="img-responsive" src="{{ asset('web/images/ra-square-logo-blue.png') }}" alt="Logo">
                  </div>
                  <div class="right">
                     <span class="light_text">You requested a password change</span>
                     <h5 class="mb-0">Enter a New Password Below</h5>
                  </div>
               </div> --}}
               <p class="title_line">Don’t forget to note down your new password before clicking 'Update Password'.</p>
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        {{@$message}}
                    </div>
                @endif

                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        {{@$message}}
                    </div>
                @endif

               <form method="POST" action="{{ url('/password/reset') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                  <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email"value="{{ $email }}" required autocomplete="email" autofocus placeholder="Email Address" readonly>
                  @error('email')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                  @enderror
                  <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter Password">
                  @error('password')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                  @enderror
                  <input id="password_confirmation" type="password" class="@error('password_confirmation') is-invalid @enderror" name="password_confirmation" required autocomplete="off" placeholder="Confirm Password">
                    @error('password_confirmation')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                    @enderror 
                    
                    <div class="password_instruction" id="reset_div" style="display: none;">
                        <ul>
                            <li class="text-success character-success"><i class="fi fi-rr-octagon-check"></i>Minimum 8 characters</li>
                            <li class="text-danger character-warning"><i class="fi fi-rr-octagon-exclamation"></i>Minimum 8 characters</li>
                            <li class="text-success special-success"><i class="fi fi-rr-octagon-check"></i>At least one special character (e.g. !, @, #, $ etc)</li>
                            <li class="text-danger special-warning"><i class="fi fi-rr-octagon-exclamation"></i>At least one special character (e.g. !, @, #, $ etc)</li>
                            <li class="text-success upper-success"><i class="fi fi-rr-octagon-check"></i>At least one uppercase letter (A-Z)</li>
                            <li class="text-danger upper-warning"><i class="fi fi-rr-octagon-exclamation"></i>At least one uppercase letter (A-Z)</li>
                            <li class="text-success lower-success"><i class="fi fi-rr-octagon-check"></i>At least one lowercase letter (a-z)</li>
                            <li class="text-danger lower-warning"><i class="fi fi-rr-octagon-exclamation"></i>At least one lowercase letter (a-z)</li>
                            <li class="text-success number-success"><i class="fi fi-rr-octagon-check"></i>At least one number (0-9)</li>
                            <li class="text-danger number-warning"><i class="fi fi-rr-octagon-exclamation"></i>At least one number (0-9)</li>
                            <li class="text-success confirm-success"><i class="fi fi-rr-octagon-check"></i>Confirm Password not match</li>
                            <li class="text-danger confirm-warning"><i class="fi fi-rr-octagon-exclamation"></i>Confirm Password not match</li>
                        </ul>
                    </div>

                  <button type="submit" class="login_button my-3">{{ __('Update Password') }}</button>
               </form>

               <p><a href="https://researchadmission.com/login">Back to Main Login</a></p>
            </div>

         </div>

         
         <div class="order_right centered no_overflow">
            <div class="slide_part">
                  <div class="logo_box">
                     <img src="{{ asset('/web/images/ra-logo-new.png') }}" class="logo-light-mode" alt="">
                  </div>
                  <div class="slider_container">
                     <div class="slide_item active">
                        <div class="banner">
                              <div class="shade_round1"></div>
                              <div class="shade_round2"></div>
                              <h5>Simplifying the Supervisor Search</h5>
                              <p>Easily connect with your supervisor and speed up your PhD journey.</p>
                              <button type="submit" class="login_button mt-2">Fast<span class="mx-1">&bull;</span>Simple</button>
                              {{-- <div class="logo">
                                 <img src="{{ asset('web/images/ra-square-logo.png') }}" class="img-fluid" alt="Image">
                              </div> --}}
                        </div>
                        <div class="slide_text">
                              <h5>Share your proposal with supervisors in min</h5>
                              Easily upload and share your PhD proposal to multiple supervisors quickly.
                        </div>
                     </div>

                     <div class="slide_item">
                        <div class="banner">
                              <div class="shade_round1"></div>
                              <div class="shade_round2"></div>
                              <h5>Stay Informed, Instantly</h5>
                              <p>Get notified immediately when your supervisor reviews, approves, or rejects your proposal.</p>
                              <button type="submit" class="login_button mt-2">Real-time alerts<span class="mx-1">&bull;</span>Fast Feedback</button>
                        </div>
                        <div class="slide_text">
                              <h5>Quick & Easy Document Upload</h5>
                              Easily submit any requested documents or info right inside the platform — less hassle, less delay.
                        </div>
                     </div>

                     <div class="dots">
                        <div class="dot active" onclick="showSlide(0)"></div>
                        <div class="dot" onclick="showSlide(1)"></div>
                        {{-- <div class="dot" onclick="showSlide(2)"></div> --}}
                     </div>
                  </div>
            </div>
         </div><!-- order__right centered no__overflow -->

      </div>

      <script src="{{ asset('css/jquery.min.js') }}"></script> 
      <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>
      
      <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
      <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
      <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script>

      <script src="{{ asset('css/moment/min/moment-with-locales.min.js') }}"></script>
      <script src="{{ asset('css/moment-timezone/builds/moment-timezone-with-data.min.js') }}"></script>
      <script src="{{asset('web/js/feather.min.js')}}"></script>
      <script src="{{asset('web/js/app.js')}}"></script> 

      <script src="{{asset('web/js/tiny-slider.js')}}"></script>


      <script>
        $(function(){

            // $("#reset_div").hide();

            $('.character-success').hide();
            $('.lower-success').hide();
            $('.upper-success').hide();
            $('.number-success').hide();
            $('.special-success').hide();
            $('.confirm-success').hide();
            $("#password_confirmation").attr("disabled", true);

            $("#password").on("input", function() {
                $("#reset_div").css("display","block");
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

      <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll(".slide_item");
        const dots = document.querySelectorAll(".dot");

        function showSlide(index) {
                slides[currentSlide].classList.remove("active");
                dots[currentSlide].classList.remove("active");

                currentSlide = index;
                slides[currentSlide].classList.add("active");
                dots[currentSlide].classList.add("active");
        }

        function nextSlide() {
                let nextIndex = (currentSlide + 1) % slides.length;
                showSlide(nextIndex);
        }

        let slideInterval = setInterval(nextSlide, 4000); // Auto-slide every 4 seconds

        // Manual control resets auto-slide timer
        dots.forEach((dot, index) => {
                dot.addEventListener("click", () => {
                    clearInterval(slideInterval);
                    showSlide(index);
                    slideInterval = setInterval(nextSlide, 4000);
                });
        });
        </script>

        {{-- For Custom Tooltip --}}
         <script>
            let tooltip;

            document.addEventListener('mouseover', function (e) {
                  const target = e.target.closest('[data-tooltip]');
                  if (!target || tooltip) return;

                  const text = target.getAttribute('data-tooltip');
                  if (!text) return;

                  tooltip = document.createElement('div');
                  tooltip.className = 'tooltip-popup';

                  const position = target.getAttribute('data-tooltip-position');
                  if (position === 'left') {
                     tooltip.classList.add('left');
                  }

                  tooltip.textContent = text;
                  document.body.appendChild(tooltip);

                  requestAnimationFrame(() => {
                     const rect = target.getBoundingClientRect();

                     if (position === 'left') {
                        tooltip.style.top = `${rect.top + rect.height / 2 - tooltip.offsetHeight / 2}px`;
                        tooltip.style.left = `${rect.left - tooltip.offsetWidth - 8}px`;
                     } else {
                        // default is top
                        tooltip.style.top = `${rect.top - tooltip.offsetHeight - 8}px`;
                        tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
                     }

                     tooltip.classList.add('show');
                  });
            });

            document.addEventListener('mouseout', function () {
                  if (tooltip) {
                     tooltip.remove();
                     tooltip = null;
                  }
            });
         </script>

   </body>
</html>