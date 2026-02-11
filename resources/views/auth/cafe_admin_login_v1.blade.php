<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Login &bull; Research Admission</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      {{-- <meta name="description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" /> --}}
      <meta name="description" content="Simplify your PhD Supervisor Search — Connect, Collaborate, and Begin your doctoral journey with ease." />
      <meta name="keywords" content="" />
      <!-- facebook tags -->
      <meta property="og:type" content="website" />
      <meta property="og:url" content="{{ url()->current() }}" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Simplify your PhD Supervisor Search — Connect, Collaborate, and Begin your doctoral journey with ease." />
      <meta property="og:image" content="{{ asset('website/thumbnail.jpg') }}" />
      <meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" />

      <!-- Social profile links -->
      <meta property="article:publisher" content="https://www.facebook.com/researchadmission" />
      <meta property="article:author" content="https://www.linkedin.com/company/researchadmission" />

      {{-- <meta property="og:url" content="http://www.facebook.com/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
      <!-- Linkedin tags -->
      <meta property="og:url" content="https://www.linkedin.com/company/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />  --}}

      <link rel="shortcut icon" href="{{asset('web/images/ra-square-logo.png') }}">
      <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
      <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />
      <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
      <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />

      <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>

      <!-- Google tag (gtag.js) -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-00ED5742H3"></script>
      <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-00ED5742H3');
      </script>



      <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Assistant", serif;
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
            font-size: .95rem;
            color: #716979d9;
            font-weight: 300;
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
            font-weight: 500;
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
            font-size: 1.25rem !important;
            font-weight: 500;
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
      }
      .full_body .order_left .title_box .right .light_text{
            font-weight: 400;
      }
      .full_body .order_left .title_line{
            margin-bottom: 2rem;
            color: #372580;
      }
      .full_body .order_left .login_option {
            display: flex;
            padding: .75rem 1rem;
            border-radius: 0.75rem;
            /* margin-bottom: .95rem; */
            cursor: pointer;
            transition: 0.3s;
            border: 1px solid #afaad652;
      }
      .full_body .order_left .login_option:hover {
            color: #1e2125;
            background-color: #f3f2f9;
            border-radius: 0.375rem;
            transition: all 0.5s ease;
      }
      .full_body .order_left .login_option:last-child {
            margin-bottom: 0;
      }
      .full_body .order_left .login_option .fi {
            top: 0.25rem;
            position: relative;
            color: #50519e;
            font-size: 1rem;
            width: 1.75rem;
      }
      .full_body .order_left .login_option h3 {
            font-weight: 500;
            color: #372580;
            font-size: .85rem !important;
            margin-bottom: 0;
      }
      .full_body .order_left .login_option p {
            color: #716979d9;
            margin-bottom: 0;
            font-size: .85rem;
      }
      .full_body .order_left .login_option#applicant_login {
            border-bottom: 1px solid #c2bedf52;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
      }
      .full_body .order_left .login_option#cafe_login {
            border-top: none;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
      }
      .full_body .order_left .login_option#supervisor_login {
            border-bottom: 1px solid #c2bedf52;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
            margin-top: 1.5rem;
      }
      .full_body .order_left .login_option#department_login {
            border-top: none;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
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
      .full_body .order_left a:hover{
            color: #f57629;
            transition: all 0.5s ease;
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
            color: #e3e2e2;
            font-size: .8rem;
            margin-right: 5rem;
      }
      .full_body .order_right .banner .login_button {
            width: fit-content;
            background: #fff;
            color: #372580;
            /* border: 1px solid #e67431; */
            padding: 0.1rem .5rem 0.2rem;
            font-size: .8rem;
            font-weight: 600;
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
      .unable_msg{
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            padding: .5rem .75rem;
            color: #585757;
            font-size: .9rem;
            margin-top: 1.5rem;
      }
      .unable_msg .top_line{
            font-size: 0.875rem;
            font-weight: 600;
            color: #585757;
            display: block;
            margin-bottom: .25rem;
      }
      .unable_msg .bold_text {
            font-weight: 600;
            color: #585757;
            font-size: .785rem;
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
               <div class="form_box">
                    <form id="cafe_signin" method="POST" action="{{ route('cafe-admin-signin') }}"  class="wait">
                        @csrf
                        <input type="hidden" name="validation" value="invalid"/>
                        <input type="hidden" id="cafe_last_logged_timezone" name="last_logged_timezone"/>
                        <div class="title_box mt-0">
                            <div class="left">
                                <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                            </div>
                            <div class="right">
                                <span class="light_text">If you're a Research Café member</span>
                                <h5 class="mb-0">Login to your Account</h5>
                            </div>
                        </div>
                        <input type="email" id="email" placeholder="Email Address" name="email" value="{{ old('email') }}"  autocomplete="off">
                        <input type="password" id="password" placeholder="Password" name="password" value=""  autocomplete="off">
                        <button type="submit" class="login_button my-3">{{ __('Login') }}</button>
                    </form>

                    <p><a href="{{ url('/login') }}">Back to Main Login</a></p>
                    <p class="mb-0"><a href="http://research-cafe.test/cafe/password/reset" class="link">Forgot your password?</a></p>
                    <p>New to our platform? <a href="http://research-cafe.test/cafe/register-cafe-demo" class="link">Become a Member</a></p>
                    {{-- <p>Don't have an account? <a href="{{ url('cafe/become-a-member') }}" class="link">Create New Account</a></p> --}}

                    <div class="unable_msg">
                        <span class="top_line">Unable to log in?</span> Already registered but can’t sign in? Contact our support team at <span class="bold_text">support@researchadmission.com</span>
                    </div>
                    </div>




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
                  xhrFields: {
                     withCredentials: true
                  },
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
                $('#cafe_last_logged_timezone').val(moment.tz.guess());

                $('#cafe_signin').on('submit', function(event){
                    $('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
                    var v=$("input[name='validation']").val();
                    var self =$(this);
                    if(v=='invalid'){
                    event.preventDefault();
                    var email =$("#email").val();
                    var password =$("#password").val();

                    var form_data ={
                        'email':email,
                        'password':password,
                    }
                    $.post("{{route('post-ajax',['name'=>'cafe_sigin_form_validation'])}}", form_data, function(res){
                        $("input[name='validation']").val('valid');
                        $('.wait').waitMe("hide");
                        self.submit();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                            $('.wait').waitMe("hide");
                    });
                    }
                });

               $('.bg-img').css({
                  'background': "url('web/images/bg.png') center center",
                  'background-repeat': 'no-repeat',
                  'background-size': 'cover',
                     'height': '99.7vh'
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
