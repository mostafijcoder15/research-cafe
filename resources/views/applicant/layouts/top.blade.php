<head>
        <meta charset="utf-8" />
        <title>@stack('title', '') &bull; Research Admission</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
        <meta name="keywords" content="" />

         <!-- facebook tags -->
         {{-- <meta property="og:url" content="http://www.facebook.com/researchadmission"/> --}}
         {{-- <meta property="og:url" content="https://www.linkedin.com/company/researchadmission"/> --}}
         <meta property="og:url" content="@yield('og_url', 'http://www.facebook.com/researchadmission')" />
         <meta property="og:url" content="https://www.linkedin.com/company/researchadmission"/>
         <meta property="og:type" content="@yield('og_type', 'website')" />
         <meta property="og:title" content="@yield('og_title', 'Research Admission')" />
         {{-- <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many"/> --}}
         <meta property="og:description" content="@yield('og_description', 'Information & Guidance on the PhD Process, Connect with Supervisor and Many')" />
          <!-- Linkedin tags -->
         {{-- <meta property="og:type" content="website"/> --}}
         {{-- <meta property="og:title" content="Research Admission"/> --}}
         {{-- <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many"/> --}}
        <meta property="og:image" content="@yield('og_image', asset('website/default-thumbnail.jpg'))" />
        <!-- Facebook & LinkedIn Page Links -->
        {{-- <meta property="article:publisher" content="https://www.facebook.com/researchadmission" /> --}}
        {{-- <meta property="article:author" content="https://www.linkedin.com/company/researchadmission" /> --}}
        <!-- favicon -->
        {{-- <link rel="shortcut icon" href="{{asset('web/images/logo.png') }}"> --}}
        <link rel="shortcut icon" href="{{asset('web/images/ra-square-logo.png') }}">
        <!-- Bootstrap -->
        <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- tobii css -->
        <link href="{{asset('web/css/tobii.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- Icons -->
        <link href="{{asset('web/css/materialdesignicons.min.css')}}" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ asset('web/stylesheets/font-awesome.min.css') }}" />
        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.css">
        <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />

        <!-- Slider -->
        <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>
        <!-- Main Css -->
        <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />
        <link href="{{asset('web/css/colors/default.css')}}" rel="stylesheet" id="color-opt">
        <link rel="stylesheet" href="{{asset('web/css/datepicker.min.css')}}">
        <link rel="stylesheet" href="{{asset('web/css/sweetalert/sweetalert.css')}}">
        <!-- fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
        {{-- Ajax Form Submit --}}
        <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/wait-me/waitMe.min.css')}}"  rel="stylesheet" type="text/css">
        <link href="{{ asset('css/pretty-checkbox/pretty-checkbox.min.css')}}"  rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-00ED5742H3"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-00ED5742H3');
        </script>
<style>
    body {
        font-family: "Assistant", serif;
        font-size: .85rem;
        font-weight: 300;
        background-color: #f4f3f8;
    }
    h1, h2, h3, h4, h5, h6 {
        font-family: "Assistant", serif;
    }
    .site-header{
        background-image: url("/supervisor/web/images/header_shade.png");
        background-color: rgba(255, 255, 255, 0.6);
        background-blend-mode: lighten;
        background-repeat: no-repeat;
        background-size: 100% 100%;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: auto;
        max-height: 80px;
        background: #fff;
        padding: 0px 15px 0 0;
        z-index: 9999;
    }
    .site-header .left_part {
        display: flex;
        align-items: center;
        gap: 20px;
        /* padding: 0 15px; */
    }
    .site-header .left_part .logo{
        width: 31%;
        margin-right: 0px;
        line-height: 63px;
    }
    .site-header .left_part .logo a {
        display: flex;
        align-items: center;
        min-width: 12rem;
        /* display: list-item; */
        display: block;
    }

    .site-header .left_part .logo img {
        width: 100%;
    }
    .site-header .show-hide-sidebar{
        display: inline-block;
        /* margin-left: 2.25rem; */
        font-size: 1.25rem;
        cursor: pointer;
        /* top: 0.2rem;
        position: relative; */
    }
    .site-header .hi_user {
        font-size: 1.25rem;
        font-weight: 300;
        background: linear-gradient(90deg, #453993, #50519e, #14163980);
        background-size: 200% auto;
        color: transparent;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 3s linear infinite;
        margin-top: -.5rem;
    }
    @keyframes shine {
        0% {
            background-position: 200% center;
        }
        100% {
            background-position: -200% center;
        }
    }
    .round_ibox_flex{
        width: fit-content;
        margin-left: auto;
        /* margin-top: .75rem; */
        margin-top: .85rem;
    }
    .round_ibox_flex .round_ibtn{
        width: 2.5rem;
        height: 2.5rem;
        background: #afaad652;
        color: #50519e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 50%;
        border: none;
        text-decoration: none;
        transition: background 0.2s;
        font-weight: 500;
        position: relative;
        line-height: 2.5rem;
    }
    .round_ibox_flex .round_ibtn.transparent_bg{
        background: transparent;
        border-radius: .375rem;
    }
    .round_ibox_flex .round_ibtn.user_info_drop{
        border-radius: .375rem;
    }
    .round_ibox_flex .round_ibtn:hover {
        background: #afaad626;
        color: #50519e;
    }
    .round_ibox_flex .round_ibtn .user_info img {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        transition: background 0.2s;
    }
    .round_ibox_flex .round_ibtn .counter{
        position: absolute;
        top: 0;
        right: 0rem;
        background: #372580;
        color: #fff;
        font-size: .75rem;
        border-radius: .15rem;
        min-width: 1rem;
        height: 1rem;
        line-height: 1rem;
        padding: 0 .15rem;
    }
    .round_ibox_flex .round_ibtn .user_info.dropdown{
        width: 2.5rem;
        height: 2.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .round_ibox_flex .round_ibtn .user_info.dropdown .text{
        width: 2.5rem;
        height: 2.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .round_ibox_flex .round_ibtn .user_info .dropdown-menu.show{
        border: none;
        box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
        border-radius: 0.375rem;
        padding: 1rem;
        width: 15rem;
        right: 100% !important;
        left: 7px !important;
        margin-top: 15px !important;
        background: #fff;
    }
    .round_ibox_flex .round_ibtn .user_info .dropdown-item:hover {
        color: #1e2125;
        background-color: #f3f2f9;
        border-radius: 0.375rem;
        transition: all 0.5s ease;
    }
    .round_ibox_flex .round_ibtn .user_info li {
        line-height: 1.5;
    }
    .round_ibox_flex .round_ibtn .user_info .dropdown-item {
        font-size: .85rem;
        padding: .5rem;
        color: #3c3d5b;
    }
    .round_ibox_flex .round_ibtn .user_info .fi {
        top: 0.15rem;
        position: relative;
        color: #50519e;
        font-size: .8rem;
    }
    .round_ibox_flex .round_ibtn .user_info .flex_item{
        display: flex;
        margin-bottom: .5rem;
        border-bottom: 1px solid #afaad62e;
        padding-bottom: .75rem;
    }
    .round_ibox_flex .round_ibtn .user_info .flex_item .left{
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background: #afaad652;
        color: #50519e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        font-weight: 500;
    }
    .round_ibox_flex .round_ibtn .user_info .flex_item .right{
        /* width: calc(100% - 2.5rem); */
        white-space: normal;
        padding-left: .75rem;
        width: 100%;
    }
    .round_ibox_flex .round_ibtn .user_info .flex_item .right .main_line{
        font-weight: 600;
        color: #3c3d5b;
        font-size: .95rem;
        margin-bottom: .15rem;
    }
    .round_ibox_flex .round_ibtn .user_info .flex_item .right .sub_line{
        color: #737578c9;
        font-size: .85rem;
        font-weight: 400;
    }
    .round_ibox_flex .expiry_box{
        width: fit-content;
        padding: .25rem .5rem;
        border-radius: 0.375rem;
        font-weight: 600;
        color: #585757;
        font-size: .785rem;
        margin-right: 1rem;
        /* border: 1px solid #cac7e38a; */
        display: inline-table;
        top: 0;
        position: relative;
        line-height: 1.175;
    }
    .round_ibox_flex .expiry_box .inner{
        display: flex;
        width: 100%;
        gap: 10px;
        cursor: pointer;
    }
    .round_ibox_flex .expiry_box .inner .left{
        width: 2rem;
    }
    .round_ibox_flex .expiry_box .inner .right{
        width: calc(100% - 2rem);
    }
    .round_ibox_flex .expiry_box .inner .left .fi{
        background: #e7f6f8;
        width: 2.05rem;
        height: 2.05rem;
        border-radius: .375rem;
        color: #50519e;
        border: 1px solid #afaad62e;
        justify-content: center;
        align-items: center;
        display: flex;
    }
    .round_ibox_flex .expiry_box .light_text{
        font-weight: 300;
    }
    .round_ibox_flex .expiry_box.days_left{
        color: #e43f52;
        top: 0;
    }
    .round_ibox_flex .expiry_box.days_left .fi{
        margin-right: .5rem;
        top: .1rem;
        position: relative;
    }
    .site-header .bottom_container{
        background: #afaad6;
        padding: .75rem 0;
    }
    .site-header .bottom_container .main_nav ul{
        list-style: none;
        justify-content: center;
        display: flex;
        margin-bottom: 0;
    }
    .site-header .bottom_container .main_nav ul li{
        margin: 0 1rem;
        font-size: .85rem;
        font-weight: 600;
        color: #495057;
    }
    .page_title h4 {
        font-size: 1.25rem !important;
        font-weight: 500;
        padding-bottom: .65rem;
        position: relative;
        color: #50519e;
        margin-bottom: 0;
    }
    .page_title h4:before {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 0.313rem;
        width: 4rem;
        background-color: #50519e;
    }
    .page_title h4:after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0.125rem;
        height: 0.063rem;
        width: 80%;
        max-width: 15rem;
        background-color: #50519e;
    }
    .gen_btn{
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.375rem;
        padding: .25rem .75rem;
        font-size: .8rem;
    }
    .gen_btn:hover{
        background: #fff;
        color: #372580;
    }
    .gen_btn_cl{
        background: #ffc107;
        color: #fff;
        border: 1px solid #ffc107;
        border-radius: 0.375rem;
        padding: .25rem .5rem;
        font-size: .8rem;
        margin-right: .5rem;
    }
    .gen_btn_cl:hover{
        background: #fff;
        color: #ffc107;
    }
    .gen_btn_cl .fi-rr-cross{
        top: .1rem;
        position: relative;
        font-size: .7rem;
    }
    .gen_btn_sm {
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.25rem;
        padding: .05rem .5rem;
        font-size: .7rem;
    }
    .gen_btn_sm:hover {
        background: #fff;
        color: #372580;
    }
    .btn.orange {
        background: #e67431 !important;
        border-color: #e67431 !important;
    }
    .btn.orange:hover {
        background: #fff !important;
        color: #e67431 !important;
    }
    .btn.orange:hover .fi {
        color: #e67431;
    }
    .btn.orange .fi {
        color: #fff;
        top: .15rem;
        position: relative;
        margin-right: .5rem;
    }
    .main-content {
        padding: 100px 15px 10px 18%;
        /* transition: all 0.5s ease; */
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .main-content .container-fluid {
        flex: 1;
    }
    .main-content.main_side_out {
        padding: 107px 15px 10px 75px;
    }
    .sidebar-wrapper.nav_side_out{
        display: block !important;
        width: auto !important;
    }
    .sidebar-wrapper.nav_side_out .sidebar-menu ul li h6{
        display: none;
    }
    .sidebar-wrapper.nav_side_out .sidebar-menu ul li a{
        padding-left: 0;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link {
        min-height: 2.65rem;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.active{
        background-color: #afaad6 !important;
        border-color: #afaad6 !important;
    }
    .sidebar-wrapper .sidebar-menu ul li:hover>a {
        background-color: #afaad6 !important;
        border-radius: 0px !important;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link h6{
        font-size: 0.78rem !important;
        margin-left: .5rem;
        font-weight: 500;
        letter-spacing: 0.015rem;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link .fi{
        font-size: 0.813rem;
        margin-top: .1rem;
    }
    .sidebar-menu .nav-pills .nav-link {
        color: white !important;
    }
    .sidebar-wrapper .sidebar-menu ul li a {
        display: inline-block;
        width: 100%;
        text-decoration: none;
        position: relative;
        padding: 7px 15px 7px 20px;
    }
    /* For custom nav */
    .sidebar-wrapper .sidebar-menu ul li a{
        padding: 3px 6px;
    }
    .sidebar-wrapper{
        background: #2c2266 !important;
        /* border-right: 1px solid #e5e4f2 !important;
        border-top: 1px solid #e5e4f2 !important; */
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link {
        /* color: inherit !important; */
        min-height: 1.65rem;
        border-radius: .3rem !important;
        color: #fff !important;
        /* transition: none; */
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.active {
        background: #ebba9d78 !important;
        color: #fff !important;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.active:hover {
        background: #ebba9d78 !important;
        color: #fff !important;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.active::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 45%; /* Adjust height to match icon/text area */
        width: 2px;
        background-color: #fff; /* Blue line */
        border-radius: 2px;
    }
    /* .sidebar-wrapper .sidebar-menu ul li:hover>a {
        background-color: #fff !important;
    } */
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link:hover {
        color: #50519e !important;
        background: #f3f2f9 !important;
    }
    .sidebar-wrapper .sidebar-menu .nav-justified .nav-item {
        text-align: left;
    }
    .sidebar-wrapper .sidebar-menu .nav-justified .nav-item .collapse{
        /* padding-left: 0.75rem; */
    }
    .sidebar-wrapper .sidebar-menu .nav-justified .nav-item .collapse .nav-link .fi{
        top: 0.07rem;
        position: relative;
        font-size: .75rem;
    }
    .sidebar-wrapper.nav_side_out .sidebar-menu ul li .nav_text{
        display: none;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link h6{
        margin-left: .25rem;
        font-size: 0.86rem !important;
        letter-spacing: normal;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.active h6{
        font-weight: bold;
    }
    .sidebar-wrapper .sidebar-menu .nav-justified {
        padding: 0 0.75rem;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link .text-start{
        align-items: center;
        padding: 0.25rem 0;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link .fi{
        margin-top: auto;
        top: 0.14rem;
        position: relative;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.expanded_head{
        background: #2c2266 !important;
        color: #fff !important;
        pointer-events: none;
    }
    .sidebar-wrapper .sidebar-menu .nav-justified .nav-item .collapse .nav-link {
        padding: 0.438rem 0.375rem;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.expanded_head h6{
        font-weight: bold;
    }
    .sidebar-wrapper .sidebar-menu .nav-pills .nav-link.expanded_head img{
        width: 1.3rem;
    }
    .sidebar-wrapper.nav_side_out .sidebar-menu .nav-justified .nav-item .collapse{
        padding-left: 0 !important;
    }
    .sidebar-wrapper.nav_side_out .sidebar-menu .nav-justified .nav-item .nav-link{
        padding-left: 0.25rem;
    }
    /* For custom nav */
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
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        transform: translateY(-8px);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .tooltip-popup.show {
        opacity: 1;
        transform: translateY(0);
    }
    /* .tooltip-popup::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        margin-left: -6px;
        width: 0;
        height: 0;
        border-top: 6px solid #333;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
    } */
    .tooltip-popup::after {
        content: '';
        position: absolute;
        left: 50%;
        margin-left: -6px;
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
    }
    .tooltip-popup:not(.bottom)::after {
        bottom: -6px;
        border-top: 6px solid #333;
    }
    .tooltip-popup.bottom::after {
        top: -6px;
        border-bottom: 6px solid #333;
    }
    .scroll_bar{
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
    }
    .scroll_bar::-webkit-scrollbar-track
    {
        -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.2);
        background-color: #fefeff;
        border-radius: 10px;
    }
    .scroll_bar::-webkit-scrollbar
    {
        width: 8px;
        background-color: #fefeff;
    }
    .scroll_bar::-webkit-scrollbar-thumb
    {
        background-color: #8b83cf6e;
        border-radius: 10px;
        background-image: -webkit-linear-gradient(0deg,
                        rgba(255, 255, 255, 0.5) 25%,
                        rgba(255, 255, 255, 0.5) 50%,
                        transparent)
    }
    .offcanvas-end {
        top: 68px;
        width: 450px !important;
    }
    .offcanvas_backdrop_extra_cls{
        opacity: .25 !important;
    }
    .modal {
        top: 78px;
    }
    .offcanvas-header{
        padding: .5rem 1rem;
    }
    .offcanvas-header h5{
        font-size: 1.25rem !important;
        font-weight: 500;
        position: relative;
        color: #50519e;
        margin-bottom: 0;
    }
    .offcanvas-header .sidebar-sub_title{
        font-size: .825rem;
    }
    .offcanvas-header .btn-close {
        margin-right: 0.5rem;
    }
    .offcanvas-body {
        font-size: .8rem;
    }
    .offcanvas-body p {
        margin-bottom: 0;
    }
    .offcanvas-body .part {
        border-top: 1px solid #8b83cf4d;
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .offcanvas-body h6 {
        font-size: .85rem !important;
        color: #50519e;
        line-height: 1.5;
        font-weight: 500 !important;
        margin-bottom: .85rem;
    }
    .offcanvas-body .part{
        border-top: 1px solid #8b83cf4d;
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .white_box{
        background: #fff;
        padding: 1.5rem;
        border-radius: 0.375rem;
    }
    .white_box h6.white_box_title{
        font-size: .9rem !important;
        color: #50519e;
        line-height: 1.5;
        font-weight: 600 !important;
        margin-bottom: .85rem;
    }
    .white_box h6.white_box_title .fi{
        font-size: .75rem;
        margin-right: 0.25rem;
        top: .075rem;
        position: relative;
    }
    .white_box h6.white_box_title.bg_head{
        padding: .25rem 1rem;
        border-radius: 0.375rem;
        background: #f3f2f9;
    }
    .white_box h6.white_box_title.bg_head .tbl_sub_title {
        display: block;
        color: #737578;
        font-size: .8rem;
        font-weight: 300;
        margin-left: 1.45rem;
    }
    .white_box h6.white_box_title.bg_head .col-md-2 {
        align-self: center;
    }
    .white_box h6.white_box_title.bg_head .fi {
        margin-right: 0.5rem;
    }
    .white_box h6.white_box_title .box_title_btn .fi{
        top: 0;
    }
    .bold_text{
        font-weight: 600;
        color: #585757;
        font-size: .785rem;
    }
    .light_text {
        color: #737578;
    }
    .spacing_dot {
        margin: 0 0.125rem;
    }
    .no_info_box{
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .8rem;
    }
    .simpl_bdg{
        background: #e5e4f2;
        border-radius: 0.25rem;
        padding: 0.1rem 0.5rem;
        font-size: .75rem;
        font-weight: 400;
        line-height: 1.1rem;
        display: inline-block;
    }
    .simpl_bdg.green_bdg{
        background: #d1f5da;
        color: #03a327;
    }
    .simpl_bdg.red_bdg{
        background-color: #fceaea;
        color: #ea5455;
    }
    .simpl_bdg.gold_bdg {
        background: #ffe03a4f;
        color: #b19501;
    }
    .simpl_bdg.blue_bdg {
        background: #def4ff;
        color: #39afff;
    }
    .simpl_bdg.gray_bdg {
        background: #f5f4fd;
        color: #32125a;
    }
    .simpl_bdg.purple_bdg {
        background: #9370db42;
        color: #7d5cc1;
    }
    .form-control {
        font-size: .8rem;
        line-height: 16px;
    }
    .form-control:focus {
        border-color: #afaad6 !important;
    }
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #dee2e6;
        font-size: .8rem;
        font-weight: 400;
        height: 29px;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        color: #888888;
    }
    .select2-results__option {
        padding: 2px 6px;
        font-size: 0.8rem;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background: #afaad626;
        color: inherit;
    }
    .sweet-alert{
        width: 350px !important;
        padding: 1.5rem !important;
        border-radius: .375rem !important;
        margin-left: -175px !important;
        margin-top: -150px !important;
    }
    .sweet-alert .sa-icon{
        border: 2px solid #8b83cf4d !important;
        border-radius: .375rem !important;
        width: 3rem !important;
        height: 3rem !important;
    }
    .sweet-alert .sa-icon.sa-warning .sa-body{
        background: #afaad6 !important;
        height: 1.5rem !important;
        top: 8px !important;
    }
    .sweet-alert .sa-icon.sa-warning .sa-dot{
        background: #afaad6 !important;
        bottom: 6px !important;
    }
    .sweet-alert h2{
        font-size: 1.25rem !important;
        color: #50519e;
        line-height: 1.5;
        font-weight: 500;
    }
    .sweet-alert .lead.text-muted{
        color: #737578 !important;
        font-size: 1rem;
    }
    .sweet-alert .sa-button-container .btn{
        border-radius: 0.375rem;
        padding: .25rem .75rem;
        font-size: .8rem;
        box-shadow: none;
        margin: 0 .15rem;
    }
    .sweet-alert .sa-button-container .btn.confirm{
        background: #372580 !important;
        color: #fff !important;
        border: 1px solid #372580 !important;
        border-radius: 0.375rem !important;
    }
    .sweet-alert .sa-button-container .btn.cancel{
        background: #ffc107 !important;
        color: #fff !important;
        border: 1px solid #ffc107 !important;
    }
    a {
        color: #10a3bb;
    }
    .hov_clr:hover, a:hover {
        color: #f57629;
    }
    .hand{
        cursor: pointer;
    }
    .form-label {
        font-size: .75rem;
        font-weight: 500;
        display: block;
    }
    .yes_no_box{
        align-self: center;
        font-size: .8rem;
    }
    .yes_no_box .pretty .state label{
        background: #17a2b81a;
        border-radius: 0.25rem;
        padding: 0.1rem 0.5rem;
        font-size: .75rem;
        font-weight: 600;
        line-height: 1.1rem;
    }
    .yes_no_box .pretty .state label:after, .yes_no_box .pretty .state label:before {
        left: .25rem;
        top: calc((0% - (100% - 2.15em)) - 8%);
    }
    .yes_no_box .pretty input:checked~.state.p-primary label:after, .yes_no_box .pretty.p-toggle .state.p-primary label:after {
        border-color: #2c2266 !important;
        background-color: #2c2266 !important;
    }
    .ui-autocomplete{
        width: fit-content;
        background: #fff;
        border-radius: .375rem;
        list-style-type: none;
        padding: .5rem .5rem;
        font-size: .8rem;
        box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;
    }
    .ui-autocomplete .ui-menu-item{
        padding: 0.25rem 0.5rem;
        cursor: pointer;
        border-radius: .25rem;
    }
    .ui-autocomplete .ui-menu-item:hover{
        background: #afaad626;
    }


    .back_tbl_box {
        background: #fff;
        padding: 16px;
        border-radius: .25rem;
    }
    .radius_tbl_box {
        padding: .5rem;
        border: 1px dotted #EDF0F4 !important;
        border-radius: 0.357rem;
    }
    .radius_tbl_box .line_tbl{
        font-size: .8rem;
        /* border-collapse: separate; */
        border-spacing: 0;
        border-radius: .45rem;
        margin-bottom: .5rem;
    }
    .radius_tbl_box .line_tbl thead tr th{
        font-weight: 700;
        background-color: #afaad626 !important;
        text-transform: capitalize;
        border-top-color: transparent;
        padding: 0.65rem 0.5rem !important;
        /* color: #585757;
        letter-spacing: .5px;
        font-size: 0.688rem; */
        font-size: 0.8rem;
        color: #50519e;
        font-weight: 600;
    }
    .radius_tbl_box .line_tbl thead tr th:first-child{
        border-top-left-radius: .45rem;
    }
    .radius_tbl_box .line_tbl tbody tr:last-child td:first-child{
        border-bottom-left-radius: .45rem;
    }
    .radius_tbl_box .line_tbl thead tr th:last-child{
        border-top-right-radius: .45rem;
    }
    .radius_tbl_box .line_tbl tbody tr:last-child td:last-child{
        border-bottom-right-radius: .45rem;
    }
    .radius_tbl_box .line_tbl tbody tr td{
        border-top-color: #e9ecef;
        padding: 0.85rem 0.5rem !important;
        border-style: solid;
        border-color: #afaad62e;
    }
    .radius_tbl_box .line_tbl tbody tr:last-child td{
        border-bottom: none;
        padding-bottom: 0 !important;
    }
    .radius_tbl_box .line_tbl tbody tr:first-child td{
        border-top: 4px solid #f2f3f5;
    }
    .radius_tbl_box .line_tbl tbody tr td .text_bold {
        color: rgb(57, 59, 62);
        font-weight: 600;
    }
    .radius_tbl_box .line_tbl tbody tr td a {
        border-bottom: none;
    }
    .radius_tbl_box .line_tbl.white_head thead tr th {
        background: #fff !important;
        padding-top: .35rem !important;
    }
    .radius_tbl_box .line_tbl tbody tr td .btn_group {
        display: flex;
        width: -moz-fit-content;
        width: fit-content;
        margin: 0 auto;
    }
    .action_btn {
        width: 1.75rem;
        height: 1.75rem;
        line-height: 1.75rem;
        cursor: pointer;
        text-align: center;
        border: none;
        border-radius: 50%;
        margin: 0 .15rem;
        background: #f3f2f9;
        font-size: .7rem;
        transition: background 0.2s;
        align-content: center;
    }
    .action_btn a {
        color: #50519e;
        display: block;
        border-bottom: none;
        margin: 0 auto;
        width: min-content;
    }
    .action_btn:hover {
        background: #afaad652;
    }
    .action_btn:hover a {
        color: #f57629;
    }
    .action_btn a .count {
        background: #dedbf1;
        color: #2e1153;
        padding: 1px 6px;
        border-radius: .25rem;
        font-size: 11px;
        top: -37px;
        position: relative;
        right: 0;
        font-weight: 600;
    }
    .action_btn.custom_drop .dropdown-menu.show{
        background: #fff;
        border: none;
        box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
        border-radius: 0.375rem;
        padding: 1rem;
    }
    .action_btn.custom_drop .dropdown-menu.show li a{
        width: 100%;
        font-size: .85rem;
        padding: .5rem;
        color: #3c3d5b;
        border-radius: 0.375rem;
        line-height: normal;
    }
    .action_btn.custom_drop .dropdown-menu.show li .dropdown-item:active {
        background-color: #e9ecef;
    }
    .radius_tbl_box .line_tbl tbody tr td .img_content{
        display: flex;
    }
    .radius_tbl_box .line_tbl tbody tr td .img_content .left{
        width: 25px;
    }
    .radius_tbl_box .line_tbl tbody tr td .img_content .right{
        width: calc(100% - 25px);
        padding-left: 4px;
        align-self: center;
    }
    .radius_tbl_box .line_tbl tbody tr td img{
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-top: 3px;
    }
    .radius_tbl_box .line_tbl .text_icon{
        font-size: .65rem;
        margin-right: .25rem;
    }
    .radius_tbl_box .line_tbl.thin_head thead tr th {
        padding: 0.5rem 0.5rem 0.25rem !important;
    }
    .pagination .page-item:first-child .page-link {
        border-top-left-radius: .375rem;
        border-bottom-left-radius: .375rem;
    }
    .pagination .page-item:last-child .page-link {
        border-top-right-radius: .375rem;
        border-bottom-right-radius: .375rem;
    }
    .pagination .page-item.active .page-link {
        color: #141639;
        background: #f3f2f9 !important;
        border-color: #dee2e6 !important;
    }
    .pagination .page-item .page-link:hover {
        color: #141639;
        background: #f3f2f9 !important;
        border-color: #dee2e6 !important;
    }
    .pagination .page-item .page-link {
        padding: .25rem .8rem;
        font-size: .85rem;
    }
    .pagination{
        margin-bottom: 0;
        margin-top: 1.5rem;
    }
    .form_box {
        background: #fff;
        border-radius: 0.375rem;
        display: flex;
        width: 100%;
        border: 1px solid #afaad62e;
    }
    .form_box .items {
        width: calc(100% - 9rem);
        background: #ddd2db;
        padding: 0.5rem 1rem .95rem;
        border-top-left-radius: 0.375rem;
        border-bottom-left-radius: 0.375rem;
    }
    .form_box .btns {
        width: 9rem;
        padding: 0.5rem 1rem;
        align-content: center;
    }
    .form_box .float_item {
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .form_box .float_item input {
        padding: 1rem 0.8rem 0.5rem 3.25rem;
        border: 1px solid #d0d7df;
        border-radius: 0.375rem;
        outline: none;
        color: rgb(57, 59, 62);
        font-weight: 600;
    }
    .form_box .float_item input:focus{
        border-color: #afaad6;
    }
    .form_box .float_item label {
        position: absolute;
        left: 3rem;
        top: .8rem;
        font-size: .85rem;
        font-weight: 400;
        color: #585757;
        pointer-events: none;
        transition: 0.2s ease all;
        background: white;
        padding: 0 4px;
    }
    .form_box .float_item input:focus + label,
    .form_box .float_item input:not(:placeholder-shown) + label {
        top: 0.15rem;
        left: 2.875rem;
        font-weight: 500;
        font-size: .8rem;
        color: #585757;
    }
    .form_box .float_item .logo{
        width: 2rem;
        height: 2.2rem;
        position: absolute;
        top: .525rem;
        left: .5rem;
    }
    .form_box .float_item.no_logo input {
        padding: 1rem 0.8rem 0.5rem 0.8rem;
    }
    .form_box .float_item.no_logo label{
        left: 0.55rem;
    }
    .form_box .float_item.no_logo input:focus + label, .form_box .float_item.no_logo input:not(:placeholder-shown) + label{
        left: 0.425rem;
    }
    .form_box .float_item select {
        padding: 1rem 0.8rem 0.5rem 0.8rem;
        border: 1px solid #d0d7df;
        border-radius: 0.375rem;
        outline: none;
        color: rgb(57, 59, 62);
        font-weight: 600;
        appearance: none;
        background: white;
    }
    .form_box .float_item select:focus {
        border-color: #afaad6;
    }
    .form_box .float_item select + label {
        position: absolute;
        left: 0.55rem;
        top: .8rem;
        font-size: .85rem;
        font-weight: 400;
        color: #585757;
        pointer-events: none;
        transition: 0.2s ease all;
        background: white;
        padding: 0 4px;
    }
    .form_box .float_item select:focus + label,
    .form_box .float_item select.has-value + label {
        top: 0.15rem;
        left: 0.425rem;
        font-weight: 500;
        font-size: .8rem;
        color: #585757;
    }




    .footer {
        background: #fff;
        color: #161c2d;
        margin: -3rem -1rem -0.5rem -1.7%;
    }
    .main-content.main_side_out > .footer {
        margin: -3rem -1rem -0.5rem -1.15rem;
    }
    .footer .container-fluid{
        padding: 0 2rem;
    }
    .main-content.main_side_out > .footer .container-fluid{
        padding: 0 2rem 0 1.25rem;
    }
    .footer .footer-py-30 {
        padding: 1rem 0;
    }
    .footer .logo-footer {
        font-size: 19px;
        margin-right: 2rem;
    }
    .footer .text-sm-start{
        display: flex;
    }
    .footer .social-icon li a{
        margin-right: .1rem;
    }
    .footer .social-icon li a:hover {
        background-color: #e5e4f2;
        border-color: #e5e4f2 !important;
        border-radius: 6px !important;
    }
    .footer .social-icon li a .fea-social {
        width: 14px;
        height: 14px;
    }
    .footer .social-icon li a:hover .fea-social {
        fill: #372580;
    }
    .footer .text-foot {
        font-size: .875rem;
        font-weight: 700;
        color: #372580;
    }
    .footer .footer-list li a:hover {
        color: #f57629;
    }
    .footer p{
        font-weight: 400;
        font-size: .85rem;
    }




.bg-half-170 {
    padding:73px 0px 5px;
}
#topnav {
    background-color: #ffff;
}
#topnav .navigation-menu > li > a {
    color:white !important;
    font-family: Poppins !important;
}
#topnav .navigation-menu {
    display: flex;
    justify-content: left;
    font-family:Poppins !important;
}
#topnav .sub-menu-item.active a, #topnav .navigation-menu > li.active > a, #topnav .navigation-menu > li:hover > a,  #topnav .navigation-menu > li > a:active  {
    background-color: #ffff !important;
    padding: 6.5px 11px;
    min-height: 25px;
    margin-top: -12px !important;
    border-radius: 8px;
    font-weight: bold;
    font-family: Poppins !important;
    color:#141639c4 !important;
    transition: all 0.3s;
}
/* .form-control:focus {
    box-shadow: 0 0 0 0.25rem #8492a61f !important;
    border-color: #8492a61f !important;
}
.form-control {
    border: 1px solid #dee2e6;
    font-size: 13px;
    line-height: 26px;
    background-color: #ffffff;
    border-radius: 6px;
} */
.horizontal-menu .header-navbar.navbar-fixed {
    position: fixed;
    width: 100%;
}
.btn1{
    background-color: #372580 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
}
.btn1:hover{
    background: #aba3db !important;
    color: #fff !important;
    border-radius: 20px;
}

.btn6{
    background-color: #463993 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
}
.btn6:hover{
    background: #ffff !important;
    color: #463993 !important;
    border-radius: 20px;
    border: 1px solid #463993;
}
.title{
    font-size:12px;
}
.badge-title{
    background: #dedbf1;
    font-weight: 600;
    color: #2e1153;
    padding: 2px 8px;
    border-radius: 4px;
    border: 1px solid #d8e2e7;
    font-size: 11px;
}
/* .label_badge_radius {
    color: #2e1153;
    border-radius: 20px;
    padding: 1px 10px;
    font-size: 11px;
    line-height: 1.3;
    letter-spacing: .2px;
    font-weight: 600;
    background: rgb(255, 255, 255);
} */
.body ul {
    list-style-type: none;
    padding-left: 0;
    margin-bottom: 0;
    font-size:12px;
}
.badge-lighter-green {
    background: #d8fdd8!important;
    color: green!important;
}
.badge-lighter-red {
    background: #f3dadc!important;
    color: #de1528!important;
}
.uil-map-marker {
    color: #2e1153;
    background: #f1f0fb;
    border-radius: 100%;
    font-size: 14px;
    padding: 4px 6px;
    border: 1px solid #ceccda;
}
.bg-primary, .btn-primary, .btn-soft-primary:hover, .btn-soft-primary:focus, .btn-soft-primary:active, .btn-soft-primary.active, .btn-soft-primary.focus, .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.focus, .btn-outline-primary:not(:disabled):not(.disabled):active, .nav-pills .nav-link.active, #preloader #status .spinner .double-bounce1, #preloader #status .spinner .double-bounce2, .social-icon li a:hover, #topnav .navbar-toggle.open span:hover, .bg-animation-left.crypto-home:after, .bg-animation-left.task-management-home:after, .classic-app-image .bg-app-shape:after, .classic-saas-image .bg-saas-shape:after, .swiper-slider-hero .swiper-container .swiper-button-prev:hover, .features.fea-primary:hover, .tns-nav button.tns-nav-active, .ribbon.ribbon-primary span, .sidebar .widget .tagcloud > a:hover, .work-container.work-modern .icons .work-icon:hover, .timeline-page .timeline-item .date-label-left:after, .timeline-page .timeline-item .duration-right:after, #navmenu-nav li.account-menu.active .navbar-link, #navmenu-nav li.account-menu:hover .navbar-link, .form-check-input.form-check-input:checked, .qs-datepicker-container .qs-squares .qs-square:not(.qs-empty):not(.qs-disabled):not(.qs-day):not(.qs-active):hover, .qs-datepicker-container .qs-squares .qs-square.qs-current, .carousel-indicators [data-bs-target], .carousel-indicators .active, .tns-controls button[data-controls="prev"]:hover, .tns-controls button[data-controls="next"]:hover, .back-to-top {
    background-color:  #2e1153  !important;
    color:  white!important;
    border-radius:0px !important;
}
.form-check-input.form-check-input:checked{
    background-color: #2f55d4 !important;
    border-radius: 7px !important;
}
.small, small {
    background-color: #dedbf1;
    border-radius: 20px;
    padding: 3px 22px;
    font-size: 11px;
    color: #2e1153 !important;
}
.small, small:hover, small:focus, small:active {
    background-color: #2e1153;
    border-radius: 20px;
    padding: 3px 22px;
    font-size: 11px;
    color: #fff !important;
}
.nav-pills {
    margin-bottom: 0px;
     background:none;
}
.content_header {
    /* display: flex; */
    width: 100%;
    line-height: 1.2;
}
.content_header .left {
    width: 40px;
    align-self: center;
    margin-top: -3px;
}
.content_header .right .main_title {
    font-size: 18px;
    font-weight: 600;
    display: block;
}
.content_header .left .fa {
    background: #f1f0fb;
    border-color: transparent;
    color: #2e1153;
    border-radius: 100%;
    font-size: 14px;
    border: 1px solid #ceccda;
}
.submit_button{
    background-color: #463993 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    padding:3px 13px !important;
    font-size:13px;
}
.submit_button:hover{
    background: #fff !important;
    color:  #463993  !important;
    border-radius: 20px;
    border-color: #463993 !important;
}
/* .submit_button {
    background-color: #2e1153!important;
    border-width: 1px!important;
    border-color: #2e1153!important;
    color: #fff!important;
    border-radius: 30px!important;
    padding: 0 11px!important;
    height: 28px!important;
    font-size: 14px!important;
    line-height: 1!important;
    font-weight: 600!important;
} */
.ad_pref_item_header {
    display: flex;
    background: #dedbf1;
    padding: 7px 16px;
    border-radius: 7px;
    position: relative;
    font-size: 12px;
    font-weight: 700;
    justify-content: space-between;
}
.ad_pref_item_header .destination {
    width: 295px;
    align-self: center;
}
.ad_pref_item_header .second {
    align-self: center;
    width: 300px;
}
.ad_pref_item_header .third {
    width: 200px;
    align-self: center;
    margin-right: 25px;
}
.ad_pref_item_header .fourth {
    width: 50px;
    align-self: center;
    text-align: center;
}
.ad_pref_item_header .last {
    width: 125px;
    align-self: center;
    text-align: -webkit-right;
}
.single_ad_pref_item {

    padding: 10px;
    margin-top: 10px;
    border-radius: 7px;
    position: relative;
    border: 1px solid #e9f0f3;
    background-color: white;
}
.single_ad_pref_item2 {
    display: flex;
    margin-top: 10px;
    position: relative;
    border-bottom: 2px solid #eee;
}
.single_ad_pref_item1 {
    display: flex;
    padding: 6px;
    border-radius: 4px;
    margin-top: 10px;
    position: relative;
    background-color: #46399347;
    color: #463993;
}

.single_ad_pref_item .destination {
    align-self: center;
    display: flex;
}
.single_ad_pref_item .destination_left {

    align-self: center;
}
.single_ad_pref_item .left {
    align-self: center;

}
/* .single_ad_pref_item .left .uni_details {
    display: flex;
    width: 100%;
}
.single_ad_pref_item .left .uni_details .inner_left {
    width: 33px;
    align-self: center;
}
.single_ad_pref_item .left .uni_details .inner_left .fa-university {
    color: #2e1153;
    background: #f1f0fb;
    border-radius: 100%;
    padding: 5px;
} */
.ad_pref_part .single_ad_pref_item .left strong {
    color: #393b3e;
    font-size: 12px;
}
.single_ad_pref_item .label_badge_radius {
    /* background-image: linear-gradient(90deg,rgba(46,17,83,.19),#f5f4fd); */
    color: #2e1153;
    border-radius: 20px;
    padding: 1px 10px;
    font-size: 11px;
    font-weight: 400;
    line-height: 1.3;
    letter-spacing: .2px;
}
.single_ad_pref_item .middle {
    align-self: center;
    margin-right: 25px;
}
.single_ad_pref_item .status_column {
    align-self: center;
    text-align: center;
}
.single_ad_pref_item .right {
    align-self: center;
    text-align: -webkit-right;
}
.table {
    width: 100%;
    color: black;
}
.list_table thead tr th {
    font-size: 12px;
    font-weight: 700;
    background-color: #46399347 !important;
    text-transform: capitalize;
    color: #463993;
}
.list_table thead tr th {
    padding: 11px 6px 10px!important;
}
.list_table .institute_info {
    display: flex !important;
}
.list_table .institute_info .left {
    width: 45px;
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
    border-style: dashed;
    border-width: 0;
}
.change_pass_btn {
    margin-top: 0;
    color: #463993;
    border: 1px solid #dedbf1;
    border-radius: 50%;
    padding: 5px 6px;
    margin-right: 0;
    background: #46399347;
    font-size: 15px!important;
}
.navbar {
    display: inline-block;
}
.change_pass_btn:hover {
    color: #ff7f00;
    transition: all 1s cubic-bezier(.19,1,.22,1) 0s;
    border: 1px solid #ff7f00!important;
    background: #46399347;
}
.card {
    background-color: inherit;
}
.education{
    padding:0px 16px;
    margin-left: -12px;
    margin-right: -12px;
    border-radius: 4px 4px 0px 0px;
    font-size: 13px;
    font-weight: bold;
    color: #141639c4;
    font-family:Poppins !important;
}
/* .form-label {
    font-weight: 700;
    font-size: 13px;
    color: white;
} */
/* .fa:hover, .fa:active{
    color: #463993 !important;
} */
/* .icncl{
    color: #ffffff !important;
    font-size: 13px !important;
} */
.btn2{
    background-color: #463993 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    padding:3px 13px !important;
    font-size:13px;
}
.btn2:hover{
    background: #fff !important;
    color:  #463993  !important;
    border-radius: 20px;
    border-color: #463993 !important;
}
.btncl{
    padding: 3px 6px;
    color: #ffffff !important;
    background-color: #ffc107 !important;
    border-radius: 30px;
}
.btncl:hover {
    background-color: #ffffff !important;
    border-color: #ffc107 !important;
    color: #ffc107 !important;
}
.btn3{
    background-color: #463993  !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    padding:3px 17px !important;
    font-size:13px;
}
.btn3:hover{
    background: #fff !important;
    color:  #463993  !important;
    border-radius: 20px;
    border:1px solid #463993 !important;
}
.quick-apply{
    background-color: #ffbd59 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    padding:3px 17px !important;
    font-size:13px;
}
.quick-apply:hover{
    background: #fff !important;
    color:  #ffbd59  !important;
    border-radius: 20px;
    border:1px solid #ffbd59 !important;
}
.features.fea-primary:hover {
     background-color:white !important;
    }
    .label_badge_radius {
    border-radius: 20px;
    padding: 1px 10px;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: .2px;
    display: inline-block;
}
.fea.icon-sm {
    height: 10px;
    width: 12px;
}
.key-feature:hover {
     transform: none;
     box-shadow: none !important;
}
/* .label_badge_radius {
    border-radius: 20px;
    padding: 1px 10px;
    font-size: 11px;
    font-weight: 400;
    line-height: 1.3;
    letter-spacing: .2px;
    display: inline-block;
} */
.test_list {
    display: flex;
    flex-direction: row;
    width: 100%;
    margin: 10px 0;
}
.test_list .test_open {
    background: #dfdcf2;
}
.test_list .btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 5px;
    border: 1px solid #d8e2e7;
    font-size: 13px;
    font-weight: 500;
}
.btn5{
    background-color:#dfdcf2 !important;
}
.btn6:hover{
    background-color:#dfdcf2 !important;
}
.btn7:hover{
    background-color:#dfdcf2 !important;
}
.list_table .label_badge_light {
    border-radius: 20px;
    padding: 1px 10px;
    font-size: 10px !important;
    font-weight: 400;
    line-height: 1.3;
    color: black;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    background-image: linear-gradient(to right, #dedbf1 , #f5f4fd);
}
.icon_bar {
    width: fit-content;
    overflow: auto;
    border-radius: 0.25rem;
    padding: 2px 4px;
    margin: 0 auto;
    border: 0.5px solid #d8e2e7;
}
.icon_bar a {
    text-align: center;
    padding: 0;
    color: #463993;
    font-size: 16px;
    margin: 0 3px;
    border-bottom: none;
    top: 0;
}
element.style {
    border-bottom: 0.5px dashed #e3e8ec;
    padding-bottom: 10px;
}
.info-palate {
    width: 100%;
    float: left;
    margin: 10px 0;
    position: relative;
    font-size: 12px !important;
}
.stage_form_header {
    display: flex;
    width: 100%;
    margin-bottom: 20px;
    line-height: 1.2;
    background-image: linear-gradient(to right, #dedbf1 , #f5f4fd);
    padding: 7px 10px;
    border-radius: 4px;
    border: none;
}
.stage_form_header .left {
    width: 40px;
    align-self: center;
}
.stage_form_header .right {
    width: 95%;
}
.stage_form_header .right .main_title {
    font-size: 13px;
    font-weight: 600;
    color: black;
    display: block;
}
.stage_form_header .right .sub_title {
    color: #343434;
    font-weight: 400;
}
.icn{
    background: #fff;
    border-radius: 100%;
    font-size: 14px;
    border: 1px solid #ceccda;
}
.tbl {
    color: #868e96;
    font-size: 10px;
    font-weight: 600 !important;
    margin:0px !important;
}
.tbl2 {
    font-weight: 600 !important;
    font-size: 11px !important;
}
.ed{
    border: 1px solid #d9d9d9;
    border-radius: 8px 0px 0px 8px !important;
    padding: 8px 18px;
}
.ed:active{
    background-color: #dedbf1;
}
.search-box{
    /* font-size: 14px !important;
    width: 100%;
    height: 45px;
    font-weight: 600; */
}
.search-btn{
    border: 2px solid #463993;
    width: 11%;
    border-radius: 18px 18px 18px 18px;
    background-color: #463993 !important;
    color: white;
    font-weight: 700;
    height: 34px;
    margin-top: 5.5px;
}
.search-btn:hover{
    border: 1px solid #463993;
    width: 11%;
    border-radius: 18px 18px 18px 18px;
    background-color: white !important;
    color: #463993;
    font-weight: 700;
    height: 34px;
    margin-top: 5.5px;
}
.clear-btn{
    border-radius: 18px 18px 18px 18px;
    color: white;
    font-weight: 700;
    height: 34px;
    margin-top: 5.5px;
    width: 5%;
    background-color: #ffbd59 !important;
    border: 1px solid #ffbd59;
}
.clear-btn:hover{
    border: 1px solid  #ffbd59;
    width: 5%;
    border-radius: 18px 18px 18px 18px;
    background-color: white !important;
    color: #ffbd59 !important;
    font-weight: 700;
    height: 34px;
    margin-top: 5.5px;
}
.alert{
    width: 100%;
    display: -webkit-inline-box;
    font-size: 12px !important;
    font-weight:bold !important;
    color: black;
    border-radius: 6px;
}
.apply-modal{
    z-index: 3;
    display: none;
    padding-top: 100px;
    position: fixed;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}
.apply-modal-content {
    margin: auto;
    background-color: #eee;
    padding: 0;
    outline: 0;
    width: 50%;
}
.apply-animate-top {
    position: relative;
    animation: animatetop 0.4s;
}
.apply-card-4, .apply-hover-shadow:hover {
    box-shadow: 0 4px 10px 0 rgba(0,0,0,0.2), 0 4px 20px 0 rgba(0,0,0,0.19);
}
.apply-teal, .apply-hover-teal:hover {
    color: #fff!important;
    background-color: #141639c4!important;
    height: 57px;
    padding:0px;
}
.propose{
    font-size: 12px !important;
    color: black;
    border-radius: 6px;
    padding: 8px 15px;
}
.sidebar-footer {
    position: sticky;
}

.wrapper .sidebar-menu ul li a {
    display: inline-block;
    width: 100%;
    text-decoration: none;
    position: relative;
    padding:7px 15px 7px 20px;
}
.wrapper .sidebar-menu ul li:hover>a{
    background-color: #141639c4 !important;
    color:white;
    border-radius: 0px !important
}
.method{
    background-color: #463993;
    margin-top: -11px;
    width: 25%;
    font-size: 14px !important;
    color: #fff;
    padding-left: 9px;
    border-radius: 5px;
    font-weight: bolder;
    margin-left: 10px;
}
.method-box{
    width: 31.5%;
    background-color: #eee;
    border-radius: 5px;
}
.dropdown-menu {
    display: none;
    float: left;
    min-width: 7rem;
    padding: 0.5rem 0;
    margin: 0.125rem 0 0;
    color: #212529;
    text-align: left;
    list-style: none;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0,0,0,.15);
    border-radius: 0.25rem;
    font-size: 11px;
    background-color: #dedbf1;
}
.dropdown-item {
    display: block;
    width: 100%;
    clear: both;
    font-weight: 400;
    text-align: inherit;
    white-space: nowrap;
    background: 0 0;
    border: 0;
    padding: 4px 12px;
}
.top_part_status_name {
    border-radius: 20px;
    padding: 1px 22px 1px 10px;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.3;
    letter-spacing: .2px;
    top: 0;
    position: relative;
    width: fit-content;
    display: flex;
}
.top_part_status .dropdown .dropdown-menu.show .dropdown-item:first-child {
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
}
.top_part_status .dropdown .dropdown-menu.show .dropdown-item:hover {
    background: #2e1153;
    color: #fff !important;
}
#topnav .navigation-menu > li .submenu.megamenu {
    width: 225px !important;
}
#topnav .navigation-menu > li .submenu.megamenu > li {
    overflow: hidden;
    vertical-align: top;
    width: 100%;
}
#topnav .navigation-menu > li .submenu li a:hover, #topnav.nav-sticky .navigation-menu.nav-light > li.active > a{
    color: #463993 !important;
    background-color: #cbc8e1;
    font-weight: 900 !important;
}
.btn_a{
    border: 1px solid #463993;
    border-radius: 20px;
    box-shadow:none !important;
    background: #ffff !important;
    color: #463993 !important;
}
.btn_a:hover{
    background-color: #463993 !important;
    color:white !important;
    border-radius: 20px;
}
/* .btn-primary{
    background-color: #463993 !important;
    color: white !important;
}
.btn-light{
    background-color: #ffbd59 !important;
    color: white !important;
} */

.info {
  padding: 0 18px;
  display: none;
  overflow: hidden;
}
.text-muted{
    color: #8492a6 !important;
}
    .navigation {
        position: absolute;
        top: 74px;
        left: 0;
        width: 100%;
        height: auto;
        padding-bottom: 0;
        overflow: auto;
        border-top: 1px solid #f1f3f9;
        border-bottom: 1px solid #f1f3f9;
        background-color: #ffffff;
    }
    .full_up{
        color: #463993;
    }

</style>

<script src="{{ asset('css/jquery.min.js') }}"></script>
<script src="{{ asset('css/jquery-ui.min.js') }}"></script>
<script src="https://www.paypal.com/sdk/js?client-id={{ config('paypal.sandbox.client_id') }}&currency=GBP"></script>
<script src="https://js.stripe.com/v3/"></script>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YT90DTR509"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YT90DTR509');
</script>

@stack('css')
</head>
