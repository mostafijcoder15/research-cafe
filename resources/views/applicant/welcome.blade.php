<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8" />
            <title>Welcome - Research Admission Platform For Applicant</title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="description" content="" />
            <meta name="keywords" content="" />

            <!-- facebook tags -->
            <meta property="og:url" content="http://www.facebook.com/researchadmission"/>
            <meta property="og:type" content="website"/>
            <meta property="og:title" content="Research Admission"/>
            <meta property="og:description" content=""/>
            <!-- Linkedin tags -->
            <meta property="og:url" content="https://www.linkedin.com/company/researchadmission"/>
            <meta property="og:type" content="website"/>
            <meta property="og:title" content="Research Admission"/>
            <meta property="og:description" content=""/>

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
            <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200&display=swap" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates&display=swap" rel="stylesheet">


            {{-- Ajax Form Submit --}}
            <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
            <link rel="stylesheet" href="{{ asset('css/pnotify/pnotify.min.css') }}">
            <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
            <link href="{{ asset('css/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
            <link href="{{ asset('css/wait-me/waitMe.min.css')}}"  rel="stylesheet" type="text/css">
            <link rel="stylesheet" href="{{ asset('/css/pretty-checkbox/pretty-checkbox.min.css')  }}">

            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-YT90DTR509"></script>
            <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-YT90DTR509');
            </script>
       </head>
<style>
    .master-link.secondary {
        padding: 15px 20px;
        color: #fff;
        background-color: rgba(235,232,227,.1);
        clip-path: polygon(0 0, 100% 0, 100% calc(100% - 1.1em), calc(100% - 1.1em) 100%, 0 100%);
    }
    .master-link.secondary:hover {
        color: #191e38 !important;
        background-color: #ffffff;
        clip-path: polygon(0 0, 100% 0, 100% calc(100% - 1.1em), calc(100% - 1.1em) 100%, 0 100%);
    }
    .logo{
        margin-top: -11px;
        padding: 0px;
    }
    .btns{
        display: flex;
        justify-content: end;
        margin-right: 13px!important;
    }
    .mrg{
        margin-top: 9rem;
    }
    .dot{
        display: contents !important;
    }
    .new-line{
        margin: 0px; 
        text-align: center; 
        color: #ffffff; 
        font-size: 46px !important; 
        font-weight: bolder !important; 
        font-family: 'League Spartan', sans-serif !important; 
        line-height:1.1;
    }
    @media (max-width: 600px) {
        .btns{
            display: inline-flex !important;
        }
        .dot{
            display: none !important;
        }
        .center-btn{
            margin-left: 3.8rem !important;
        }
         }
    @media (max-width: 768px) {
        .btns{
            display: inline-flex !important;
        }
        .dot{
            display: none !important;
        }
        .new-line{
            font-size: 45px !important;
            word-spacing: 12rem; 
        }
        }
      * @media (max-width: 992px) {
        .btns{
            display: flow-root !important;
        }
        .dot{
            display: contents !important;
        }
        .new-line{
            font-size: 39px !important; 
        }
      }
</style>
<body>
    <header class="nav" id="topnav">
        <div class="container-fluid" style="background-color: #2c2266">
            <div class="col-md-12">
                <div class="row">
                    <div>
                        <a class="logo" href="">
                            <img src="{{ asset('/web/images/research_admission.png') }}" height="75" class="logo-light-mode mt-5 ms-3" alt="">
                        </a>

                        <div class="btns center-btn">
                            <p class="mt-4 pt-4 mb-4 ms"><span class="open_modal_page hand"><a href="{{ url('applicant/register') }}" class="master-link secondary"><strong style="font-weight: bolder !important; font-size: 17px;">Register <i class="fa fa-arrow-right fea icon-sm"></i> </strong> </span></a></p>
                            <p class="mt-4 pt-4 ms-3"><a href="{{ url('applicant/login') }}" class="master-link secondary"><strong style="font-weight: bolder !important; font-size: 17px;">Log In <i class="fa fa-arrow-right fea icon-sm"></i> </strong> </a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

        <section class="bg-half-170 d-table w-100" style="background-color: #2c2266; height: 100vh; background-size: cover; padding:50px 0px 5px;">
            <div class="container mb-2">
                <div class="align-items-center p-3">
                    <div class="col-md-12 p-3">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 mt-5 pt-5">
                                <div class="cover-user-img align-items-center high">
                                    <div class="section-title mb-4 pb-2">
                                        <p class="mt-5 pt-5" style="font-family: 'Quicksand', sans-serif !important; text-align: center; color: #cfb290; font-weight: 600; font-size: 20px; margin-bottom: 0px;">Embark on your academic journey toward a PhD</p>
                                        <h1 class="mt-3 new-line">PLAN <span class="dot">•</span> PREPARE <span class="dot">•</span> APPLY </h1>
                                        <p style="font-family: 'Quicksand', sans-serif !important; text-align: center; color:white; font-size: 20px; font-weight: 600; margin-bottom: 0px;">Everything in One Place</p>
                                        <!-- <div style="border-bottom: 2px solid #ffad00; width: 12%; margin-left: 26rem;"></div> -->
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                        <div class="row align-items-center">
                            <div class="col-sm-12">
                                <ul class="list-unstyled social-icon social mb-0 mt-5 pt-5" style="text-align: center;">
                                    <li class="list-inline-item"><a href="https://www.facebook.com/researchadmission" class="rounded"><i data-feather="facebook" class="fea icon-sm fea-social"></i></a></li>
                                    <!-- <li class="list-inline-item"><a href="javascript:void(0)" class="rounded"><i data-feather="instagram" class="fea icon-sm fea-social"></i></a></li> -->
                                    <li class="list-inline-item"><a href="https://twitter.com/phdadmission" class="rounded"><i data-feather="twitter" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item"><a href="https://www.linkedin.com/company/researchadmission" class="rounded"><i data-feather="linkedin" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item"><a href="https://www.youtube.com/@researchadmission2886" class="rounded"><i data-feather="youtube" class="fea icon-sm fea-social"></i></a></li>
                                </ul><!--end icon-->
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-sm-12">
                                <div class="text-sm-center">
                                    <p style="color:white;">Copyright © <script>document.write(new Date().getFullYear())</script>
                                        Research Admission</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!--end container-->
        </section>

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
        <script src="{{ asset('css/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('css/wait-me/waitMe.min.js')}}"></script>
        </body>
  </html>
