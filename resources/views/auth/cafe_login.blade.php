{{-- <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8" />
            <div class="alert" style="margin-bottom: 0px; color: #3c3d5b; padding: 0px !important;">  
            <title>Research Admission</title>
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
            <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="{{ asset('css/pnotify/pnotify.min.css') }}">
            <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
            <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
            <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
            <link href="{{ asset('css/pretty-checkbox/pretty-checkbox.min.css')}}"  rel="stylesheet" type="text/css">
      </head>
<style>

body {
   font-family: "Inter", sans-serif;
}
h1, h2, h3, h4, h5, h6 {
   font-family: "Inter", sans-serif;
}
.bg-half-170 {
    padding:100px 0px;
}
.logo {
    font-weight: 700;
    font-size: 24px;
    margin-right: 0px;
    padding: 0 0 6px;
    letter-spacing: 1px;
    line-height: 68px;
}
a {
    text-decoration: none !important;
}
.change_pass_btn {
    margin-top: 0;
    color: #ffff;
    border: 1px solid #9f9fa169;
    border-radius: 50%;
    padding: 8px 8px;
    margin-right: 0;
    background: #191e38;
    font-size: 15px!important;
}
.change_pass_btn:hover {
    color: #ff7f00;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    border: 1px solid #ff7f00 !important;
}
.icon_btn {
    margin-top: 0;
    color: #5556a0;
    border-radius: 50%;
    padding: 8px 8px;
    margin-right: 0;
    background: #e2e2fb;
    font-size: 15px!important;
}
.icon_btn:hover {
    color: #ff7f00;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}
.icon_bar {
    width: fit-content;
    overflow: auto;
    border-radius: 0.25rem;
    padding: 2px 4px;
    margin: 0 auto;
    border: 0.5px solid #d8e2e7;
}

.site-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: auto;
    max-height: 80px;
    background: white;
    padding: 0px 15px 0 0;
    z-index: 80;
}
.i-clock{
   font-size: 20px;
   border: 1px solid black;
   padding: 8px;
   border-radius: 10px;
   background-color: black;
   color: white;
}
.i-ellipse{
   font-size: 19px;
   padding: 11px 10px;
   border-radius: 25px;
   background-color: #d9d9f4;
   color: #5556a0;
}
.i-user{
   font-size: 19px;
   padding: 11px 10px;
   border-radius: 25px;
   background-color: #797a8d5e;
   color: #191e38;
}
.btn2 {
   border-radius: 5px;
   padding: 7px 9px;
   background: #e5ebf7;
   font-size: 13px !important;
   color: #2466dc;
   font-weight: 800;
}
.btn3 {
    background-color: #191e38 !important;
    color: white !important;
    border-radius: 20px;
    box-shadow: none !important;
    padding: 3px 6px !important;
    font-size: 11px;
}
.btn3:hover {
    background: #fff !important;
    color: #191e38 !important;
    border-radius: 20px;
    border-color: #191e38 !important;
}
.btn4 {
   background-color: #191e38 !important;
   color: white !important;
   border-radius: 20px;
   box-shadow: none !important;
   padding: 9px 11px !important;
   font-size: 14px;
   font-weight: 900;
   width: 100%;
}
.btn4:hover {
    background: #fff !important;
    color: #191e38 !important;
    border-color: #191e38 !important;
}
.table {
      width: 100%;
      color: #6e6b7b;
}
.list_table thead tr th {
      font-size: 12px;
      font-weight: 700;
      background-color: #16183f69;
      text-transform: capitalize;
      color: #ffff;
}
.list_table thead tr th {
      padding: 11px 6px 10px!important;
}
.list_table .institute_info {
      display: flex !important;
}
.list_table .institute_info .left {
      width: 37px;
      align-self: center;
}
.list_table .institute_info .left .fa {
      background: #f1f0fb;
      padding: 10px;
      border-radius: 100%;
      font-size: 14px;
      color: #2e1153;
}
tbody, td, tfoot, th, thead, tr {
      border-color: inherit;
      /* border-style: dashed; */
      border-width: 0;
}
.alert {
    width: 100%;
    display: -webkit-inline-box;
    font-weight: bold !important;
    color: black;
    border-radius: 6px;
    line-height: 1.2;
}
.bg-primary, .btn-primary, .btn-soft-primary:hover, .btn-soft-primary:focus, .btn-soft-primary:active, .btn-soft-primary.active, .btn-soft-primary.focus, .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.focus, .btn-outline-primary:not(:disabled):not(.disabled):active, .pagination .page-item.active .page-link, .nav-pills .nav-link.active, #preloader #status .spinner .double-bounce1, #preloader #status .spinner .double-bounce2, .social-icon li a:hover, #topnav .navbar-toggle.open span:hover, .bg-animation-left.crypto-home:after, .bg-animation-left.task-management-home:after, .classic-app-image .bg-app-shape:after, .classic-saas-image .bg-saas-shape:after, .swiper-slider-hero .swiper-container .swiper-button-prev:hover, .features.fea-primary:hover, .tns-nav button.tns-nav-active, .ribbon.ribbon-primary span, .sidebar .widget .tagcloud > a:hover, .work-container.work-modern .icons .work-icon:hover, .timeline-page .timeline-item .date-label-left:after, .timeline-page .timeline-item .duration-right:after, #navmenu-nav li.account-menu.active .navbar-link, #navmenu-nav li.account-menu:hover .navbar-link, .form-check-input.form-check-input:checked, .qs-datepicker-container .qs-squares .qs-square:not(.qs-empty):not(.qs-disabled):not(.qs-day):not(.qs-active):hover, .qs-datepicker-container .qs-squares .qs-square.qs-current, .carousel-indicators [data-bs-target], .carousel-indicators .active, .tns-controls button[data-controls="prev"]:hover, .tns-controls button[data-controls="next"]:hover, .back-to-top{
   background-color: #2c2266 !important;
}
.nav-pills .nav-link.active{
   background: #2c2266;
   color: #ffffff !important;
}
.nav-pills .nav-link{
   padding: 13px;
}
 ul li:hover>a {
    background-color: #7962ff47 !important;
    border-radius: 6px !important;
}
.nav-pills {
    margin-bottom: 15px;
    background: #f2f4f5;
}
.box1{
   background-color: white;
   /* border: 2px solid #2c2266; */
   border-radius: 6px;
   color: black;
   box-shadow: 0 0 3px rgba(60, 72, 88, 0.15) !important; 
   padding: 11px;
}
.box1 .icon{
   border: 2px solid #eee; 
   padding: 11px; 
   border-radius: 6px;
}
.box1:hover{
   background-color: white;
   border: 2px solid #2c2266;
   border-radius: 6px;
   color: black;
   padding: 11px;
   transition: all 0.5s ease;
}
.box .icon:hover{
   border: 2px solid #2c2266; 
}
.btn1{
    background-color: #372580 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    font-size: 14px !important;
    padding: 2px 11px;
}
.btn1:hover{
    background: #aba3db !important;
    color: #fff !important;
    border-radius: 20px;
}
.logo {
    font-weight: 700;
    font-size: 24px;
    margin-right: 0px;
    padding: 0 0 6px;
    letter-spacing: 1px;
    line-height: 80px;
}
</style>
   <div class="container-fluid" style="background-image: linear-gradient(68.66deg, #e8e2ff 1.3%, #f7f5ff 50%); height: 97vh; padding: 0px;"> 
      <div class="col-md-12">
         <div style="background-color: white; text-align: center; box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;">
            <a class="logo" href="">
               <img src="{{ asset('/web/images/research_admission.png') }}" height="60" class="logo-light-mode" alt="">
            </a>
         </div> 
         <div class="row g-0 position-relative">
            <div class="col-md-4"></div>
            <div class="col-lg-4 cover-my-30" style="width: 30%;">
               <div class="cover-user-img align-items-center">
                  <div class="row">
                     <div class="col-12" style="padding: 25px 0px;">
                        <div class="login-page" style="background-color: white; border-radius: 6px;">                             
                           <div class="card-body p-5" style="height: 540px;">  
                              <h6 class="mt-5 pt-5 mb-4" style="text-align: center; font-weight: 800; font-size: 18px !important;">Login to PhD Applicant Account</h6>
                              <form method="POST" action="{{ route('cafe-signin') }}" id="cafe_login_form">
                                 @csrf
                                 <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
                                 @if ($message = Session::get('error') ?? request()->get('error'))
                                    <div class="row">
                                       <div class="col-md-12">
                                          <div class="alert alert-danger">
                                          {{@$message}}
                                          </div>
                                       </div>
                                    </div>
                                 @endif

                                 @if ($message = Session::get('success') ?? request()->get('success'))
                                    <div class="row mb-1">
                                       <div class="col-md-12">
                                             <div class="alert alert-success">
                                             {{@$message}}
                                             </div>
                                       </div>
                                    </div>
                                 @endif
                              <div>
                                 <div class="mb-4">
                                    <div class="form-icon position-relative">
                                       <label class="mb-1" for="" style="font-size: 13px;">Email</label>
                                       <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email Address"> 
                                       @error('email')
                                       <span class="invalid-feedback" role="alert">
                                           <strong>{{ $message }}</strong>
                                       </span>
                                       @enderror
                                    </div>
                                 </div>
                                 <div class="mb-4">
                                    <div class="form-icon position-relative">
                                       <label class="mb-1" for="" style="font-size: 13px;">Password</label>
                                       <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password"> 
                                       @error('password')
                                             <span class="invalid-feedback" role="alert">
                                                 <strong>{{ $message }}</strong>
                                             </span>
                                       @enderror
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12 mb-4">
                                 <div class="row">
                                    <div class="col-md-6">
                                       <a href="{{route('become-a-member')}}" class="ps-2" style="color: #463993;"><i class="fa-solid fa-arrow-left"></i> <span>Go Back </span></a>
                                    </div>
                                    <div class="col-md-6 text-end">
                                       <button type="submit" class="btn btn1" style="font-size: 18px;">
                                          {{ __('Login') }}
                                       </button>
                                    </div>
                                 </div>
                              </div>
                           </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-4 padding-less"> </div> 
         </div> 
      </div> 
   </div> 

        <!-- javascript -->
        <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>
        <!-- tobii js -->
        <script src="{{asset('web/js/tobii.min.js')}}"></script>
        <!-- SLIDER -->
        <script src="{{asset('web/js/tiny-slider.js')}}"></script>
        <!-- Icons -->
        <script src="{{asset('web/js/feather.min.js')}}"></script>
        <!-- Main Js -->
        <script src="{{asset('web/js/plugins.init.js')}}"></script>
        <script src="{{asset('web/js/app.js')}}"></script>
        <script src="{{ asset('css/jquery.min.js') }}"></script>
        <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
        <script src="{{ asset('css/pnotify/pnotify.js') }}"></script>
        <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
        <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script>
        <script src="{{ asset('css/moment/min/moment-with-locales.min.js') }}"></script>
        <script src="{{ asset('css/moment-timezone/builds/moment-timezone-with-data.min.js') }}"></script>
        <script>
            function pop_up_msg(msg='No message specified', type='success', callback=null){
               new Noty({
                  theme: 'sunset',
                  text: msg,
                  type: type,
                  timeout: 3500,
                  callbacks: {
                     afterClose: callback
                  }
               }).show();
            }

            function err_msg(err){
               var msg = "Request failed to process, try again later.";
               if (err.responseJSON && err.responseJSON.msg){
                  msg = err.responseJSON.msg;
               }
               return msg;
            }

            function wait_me(selector, config=null){
               if(config){
                  selector.waitMe(config);
               } else {
                  selector.waitMe({
                     effect: 'facebook',
                     text: 'Please! Wait ...'
                  });
               }
            }

            $(function(){
               $('#last_logged_timezone').val(moment.tz.guess());

               $('#cafe_login_form').on('submit', function(e){
                  e.preventDefault();
                  var form = $(this);
                  var submitBtn = form.find('button[type="submit"]');
                  submitBtn.prop('disabled', true);
                  wait_me(form);

                  form.ajaxSubmit({
                     headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                     },
                     success: function(res){
                        wait_me(form, 'hide');
                        if (res.msg) {
                           pop_up_msg(res.msg, 'success', function(){
                              if (res.redirect_url) {
                                 window.location.replace(res.redirect_url);
                              } else {
                                 window.location.replace("{{ route('cafe-dashboard') }}");
                              }
                           });
                        } else if (res.redirect_url) {
                           window.location.replace(res.redirect_url);
                        } else {
                           window.location.replace("{{ route('cafe-dashboard') }}");
                        }
                     },
                     error: function(err){
                        wait_me(form, 'hide');
                        submitBtn.prop('disabled', false);
                        pop_up_msg(err_msg(err), 'error');
                     }
                  });
               });
            });
         </script>
    
        </body>
  </html>

      --}}