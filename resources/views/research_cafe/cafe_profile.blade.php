<!DOCTYPE html>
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
         <link rel="stylesheet" href="{{ asset('css/pnotify/pnotify.min.css') }}">
         <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
         <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
         <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
         <link rel="preconnect" href="https://fonts.googleapis.com">
         <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
         <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
         <link href="{{ asset('css/pretty-checkbox/pretty-checkbox.min.css')}}"  rel="stylesheet" type="text/css">
         <link href="{{ asset('/css/select2/js/select2.full.min.css')}}"  rel="stylesheet" type="text/css">
         <link rel="stylesheet" href="{{asset('web/css/sweetalert/sweetalert.css')}}"> 
         <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />
         <script src="{{ asset('css/jquery.min.js') }}"></script> 
         <script src="{{ asset('css/jquery-ui.min.js') }}"></script>
      </head> 
      <body>
         <style>

            body {
               /* font-family: 'Quicksand', sans-serif; */
               /* font-family: "Libre Franklin", serif; */
               font-family: "Assistant", serif;
            }
            h1, h2, h3, h4, h5, h6 {
               font-family: "Assistant", serif;
            }
            .bg-half-170{
               padding: 170px 0 9px;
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
            .alert {
               width: 100%;
               font-weight: bold !important;
               color: black;
               border-radius: 6px;
               line-height: 1.2;
            }
            .top{
               margin-top: 5.6rem;
            }
            .navbar-nav{
               display: flex;
               flex-direction: inherit;
               padding-left: 0;
               margin-bottom: 0;
               list-style: none;
            }
            #topnav .navigation-menu{
               justify-content: normal;
            }
            #topnav .navigation-menu > li > a{
               padding-top: 16px;
               padding-bottom: 16px;
               min-height: 52px;
            }
            #topnav{
               background-color: white;
            }
            .list_counters {
               display: flex;
               width: fit-content;
               /* flex-flow: wrap; */
            }
            .list_counters .item {
               background: #fff;
               color: #585757;
               font-size: .8rem;
               border-radius: 0.25rem;
               padding: 0 .75rem;
               font-weight: 500;
               margin: 0 1rem 0 0;
               display: flex;
               align-items: center;
               width: max-content;
               padding-right: 0;
               border: 1px solid #8b83cf4d;
            }
            .list_counters .item .count{
               background: #e5e4f2;
               border-radius: 0.25rem;
               padding: 0.25rem 0.75rem;
               font-size: .75rem;
               font-weight: 600;
               line-height: 1.1rem;
               display: inline-block;
               margin-left: .5rem;
            }
            .list_counters .item .count.red{
               background: #fceaea;
               color: #ea5455;
            }
            .list_counters .item .count.blue {
               background: #def4ff;
               color: #39afff;
            }
            .list_counters .item .count.gray {
               background: #f5f4fd;
               color: #32125a;
            }
            .no_available{
               border: 1px dashed red;
               border-radius: 5px;
               font-size: 13px;
               text-align: center;
               color: red;
               font-weight: 400;
            }
            .gen_btn{
            background: #8b83cf;
            color: #fff;
            border: 1px solid #8b83cf;
            border-radius: 0.375rem;
            padding: .25rem .75rem;
            font-size: .8rem;
            text-align: center;
            }
            .gen_btn:hover{
                  background: #fff;
                  color: #8b83cf;
            }
            #topnav .navigation-menu > li > a{
               text-transform: none;
            }
            .icon-round{
               font-size: 13px !important;
               background-color: white;
               border-radius: 12px;
               padding: 3px 5px;
            }
            .map-round{
               font-size: 12px !important;
               background-color: white;
               border-radius: 14px;
               padding: 5px 7px;
               background-color: #ccc9e57a; 
            }
            .head_title{
               font-weight: 700;
               font-size: 17px;
            }
            .sub_title{
               font-weight: 200;
               font-size: 12px;
               color: #a7a7a7;
            }
            p{
               margin-bottom: 8px;
            }
            .img-round{
               border: 1px solid #d2d2d2;
               border-radius: 20px;
               padding: 7px;
            }
            /* .add_btn{
               padding: 0px;
               border-bottom: 1px dashed #ababab;
               border-radius: 0px;
               font-size: 12px;
            }
            .add_btn:hover{
               padding: 0px;
               border-bottom: 1px dashed #ff9452;
               border-radius: 0px;
               font-size: 12px;
               color: #ff9452;
            } */
            .info_icon{
               margin-top: 4px; 
               font-weight: 100; 
               font-size: 13px;
            }
            .box2_subline{
               font-size: 13px !important; 
               font-weight: 100;
            }
         </style>
      <body>
         <div class="container-fluid">
            <div id="topnav" class="p-2">
               <a class="logo ms-4" href="index.html">
                  <img src="{{ asset('/web/images/ra-logo.png') }}" height="55" class="logo-light-mode" alt="">
               </a>
               <div class="mt-3 pt-2" style="float: right; margin-right: 16px;">
                  <ul class="nav navbar-nav align-items-center ml-auto header_right ps-2">
                     <li class="nav-item dropdown dropdown-notification">
                        <a href="">
                           <i class="fa fa-cog change_pass_btn tooltips" title="Setting"></i>                                      
                        </a>                                   
                     </li>
                     <li class="nav-item dropdown dropdown-notification ms-2">
                        <a href="{{ url('cafe/cafe-logout') }}"
                           onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                              <i class="fa fa-sign-out change_pass_btn tooltips" title="Log Out"></i>
                        </a>
                        <form id="logout-form" action="{{ url('cafe/cafe-logout') }}" method="POST" class="d-none">
                           @csrf
                        </form>
                     </li>
                  </ul>
                </div>
            </div>
         </div>
           <!-- Navbar STart -->
        <header id="topnav" class="defaultscroll sticky top" style="background-color: #afaad6a3;">
            <div class="container-fluid">
                <!-- End Logo container-->
                <div class="menu-extras">
                    <div class="menu-item">
                        <!-- Mobile menu toggle-->
                        <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                        <!-- End mobile menu toggle-->
                    </div>
                </div>      
                <div id="navigation">
                    <!-- Navigation Menu-->   
                    <ul class="navigation-menu">
                        <li><a href="index.html" class="sub-menu-item">Home</a></li>
                        <li class="has-submenu parent-parent-menu-item">
                            <a href="">My Account</a>
                        </li>
        
                        <li class="has-submenu parent-parent-menu-item">
                            <a href="">Services</a>
                        </li>

                        <li class="has-submenu parent-parent-menu-item">
                            <a href="">Events</a>
                        </li>
                    </ul><!--end navigation menu-->                    
                </div><!--end navigation-->
            </div><!--end container-->
        </header><!--end header-->
        <!-- Navbar End -->

         <section class="bg-half-170 d-table w-100 it-home" style="background-color: #efefef;">
            <div class="container"> 
               <div class="col-md-12">
                  <div class="row">
                     <div class="col-md-8">
                        <div class="p-3" style="background-color: white; border-radius: 6px; height: 385px;">
                           <div class="p-3" style="background-color: #5556a040; border-radius: 6px;"> 
                              <div class="row">      
                                 <div class="col-md-12">
                                    <div id="hide_div1">
                                       <!-- <p style="color: #5556a0; font-size: 15px; font-weight: 700; margin-bottom: 0px;">Hello, {{$cafeUser->first_name}} {{$cafeUser->last_name}}!</p>                        -->
                                       <p style="color: #5556a0; font-size: 15px; font-weight: 700; margin-bottom: 0px;">Upcoming Service</p>                                                             
                                    </div> 
                                 </div>
                              </div>
                           </div>      
                           <div class="p-3 mt-3" style="background-color: #5556a040; border-radius: 6px;"> 
                              <div class="row">      
                                 <div class="col-md-12">
                                    <div id="hide_div1">
                                       <p style="color: #5556a0; font-size: 15px; font-weight: 700; margin-bottom: 0px;">Upcoming Event</p>                                      
                                    </div> 
                                 </div>
                              </div>
                           </div>   
                        </div>                             
                     </div> 
                     <div class="col-md-4">
                        <div class="p-3 mb-3" style="background-color: white; border-radius: 6px;">
                           <div class="list_counters">
                              <div class="item">
                                 Attendent 
                                 <span class="count red"> 0 </span>
                              </div>
                              <div class="item">
                                 Services
                                 <span class="count blue"> 0 </span>
                              </div>
                              <div class="item">
                                 Event
                                 <span class="count gray"> 0 </span>
                              </div>
                           </div>
                        </div>
                        <div class="p-3 mb-3" style="background-color: white; border-radius: 6px;">
                           <div style="background-color: #d4d5e7; border-radius: 5px; padding: 6px;">
                              <p class="ms-1" style="color: #5556a0; font-size: 14px; font-weight: 600; margin-bottom: 0px;">My Profile</p> 
                           </div>
                          <div class="mt-3 p-2" style="border: 1px solid #eee; border-radius: 5px;">
                              <strong class="head_title">Student Name</strong>
                              <div>
                                 <span class="sub_title">Nationality :</span>
                                 <span>
                                    <img src="" alt="" class="img-round">
                                 </span>
                              </div>
                              <div>
                                 <span class="sub_title">Gender :</span>
                                 <span class="sub_title">Male</span>
                              </div>
                              <div>
                                 <span class="sub_title">Present Location :</span>
                                 <span class="sub_title">N/A</span>
                              </div>
                              <div>
                                 <span class="sub_title">Institute Name :</span>
                                 <span class="sub_title">N/A</span>
                              </div>
                           </div>
                           <div class="mt-2 d-flex">
                              <i class="fi fi-rr-info me-1 info_icon"></i>                           
                              <h6 class="mb-0 box2_subline">I am an academic</h6>
                           </div>
                           <div class="d-flex">
                              <i class="fi fi-rr-info me-1 info_icon"></i>                           
                              <h6 class="mb-0 box2_subline">I am a research professional</h6>
                           </div>
                           <div class="col-md-12 mt-2"> 
                              <h6 class="mb-0" style="font-size: 14px !important; font-weight: 600;">Main Purpose for Joining the Cafe</h6>
                              <div style="display: flex;">  
                                 <i class="fi fi-rr-info me-1 info_icon"></i>   
                                 <h6 class="mb-0 box2_subline">To strengthen research skill for my dissertaion.</h6>  
                              </div> 
                              <div style="display: flex;">  
                                 <i class="fi fi-rr-info me-1 info_icon"></i>   
                                 <h6 class="mb-0 box2_subline">To prepare for a PhD with insights and guidance.</h6>
                              </div> 
                              <div style="display: flex;">  
                                 <i class="fi fi-rr-info me-1 info_icon"></i> 
                                 <h6 class="mb-0 box2_subline">To support my academic career as a teacher.</h6>
                              </div> 
                              <div style="display: flex;">  
                                 <i class="fi fi-rr-info me-1 info_icon"></i> 
                                 <h6 class="mb-0 box2_subline">To learn research skills for freelance work.</h6>
                              </div> 
                              <div style="display: flex;">  
                                 <i class="fi fi-rr-info me-1 info_icon"></i> 
                                 <h6 class="mb-0 box2_subline">To gain research skills for a non-academic career.</h6>
                              </div> 
                           </div>
                          
                           <!-- <div class="mt-2 p-2 no_available">
                              No Information Available
                           </div> -->
                        </div>
                        <div style="background-color: white; border-radius: 6px; height: 140px;">
                           <div style="border: 1px solid #eee; height: 32px;">
                              <p class="p-2" style="color: #5556a0; font-size: 14px; font-weight: 700; margin-bottom: 0px;">Applicant Portal</p> 
                           </div>
                           <div class="mt-4 p-2" style="text-align: center;">
                              <button type="submit" class="btn gen_btn">SignUp for PhD</button>
                           </div>  
                        </div>
                     </div>
                  </div>
               </div>  
            </div>
            <div class="sidebar-footer mt-5 mb-4" style="position: unset !important; display: block;bottom: 0px !important; margin-left: -17px; margin-right: -17px;">
               <div class="sidebar-menu" style="padding: 0 !important;">
                     <ul class="nav nav-pills nav-justified flex-column mb-0" id="" style="background: none;">
                        <li class="nav-item" style="margin-bottom: -16px;">
                           <div class="nav-link" style="border-radius: 0px !important;">
                           <div class="text-start py-1 px-2">
                                 <p class="mb-2" style="font-size: 14px;text-align: center;  color: #7b2ebe; margin-left: -45px; padding: 5px; font-weight: 400;">Copyright © <script>document.write(new Date().getFullYear())</script>
                                 Research Admission</p>
                           </div>
                           </div><!--end nav link-->
                        </li><!--end nav item-->
                     </ul><!--end nav pills-->
               </div>
            </div>   
         </section> 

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
         <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
         <script src="{{ asset('css/pnotify/pnotify.js') }}"></script>
         <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
         <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script> 
         <script src="{{ asset('css/jquery.validate.min.js')}}"></script>
         <script src="{{ asset('/css/select2/js/select2.full.min.js')}}"></script>
         <script src="{{asset('web/css/sweetalert/sweetalert.min.js')}}"></script>

         <script>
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
               ajax_form(this);
            }); 

            $(function(){
               $('.premium_supervisor_edit').on('click', function(event){  
                  event.preventDefault();
                  $("#hide_div1").hide();
                  $('#premium_supervisor_edit').show();   
                  $('#premium_supervisor_edit').html('');
                  // fetch_sub_content(
                  //    '#premium_supervisor_edit',
                  //    "{{ route('sub-content', ['name'=>'premium_supervisor_personal_info_edit']) }}"
                  // );
               });
   
            }); 
      
         </script>
      </body>
   </html>

     