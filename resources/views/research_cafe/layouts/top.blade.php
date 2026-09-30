<head>
    <meta charset="utf-8" />
    <title>@stack('title', '') &bull; Research Café</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium Bootstrap 5 Landing Page Template" />
    <meta name="keywords" content="Saas, Software, multi-uses, HTML, Clean, Modern" />
    <meta name="author" content="Shreethemes" />
    <meta name="email" content="support@shreethemes.in" />
    <meta name="website" content="https://shreethemes.in" />
    <meta name="Version" content="v3.5.0" />
    <!-- favicon -->
    <link rel="shortcut icon" href="{{asset('web/images/ra-square-logo.png') }}">
    <!-- Bootstrap -->
    <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons -->
    <link href="{{ asset('web/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
    <!-- Slider -->               
    <link rel="stylesheet" href="{{ asset('web/css/tiny-slider.css') }}"/> 
    <!-- Main Css -->
    <link href="{{ asset('web/css/style.css') }}" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="{{ asset('web/css/colors/default.css') }}" rel="stylesheet" id="color-opt">

    <link href="{{ asset('css/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css"> 
    <link href="{{ asset('css/wait-me/waitMe.min.css')}}"  rel="stylesheet" type="text/css">
    <link href="{{ asset('css/pretty-checkbox/pretty-checkbox.min.css')}}"  rel="stylesheet" type="text/css">
    <!--Select 2 add-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.css">
    <link rel="stylesheet" href="{{asset('web/css/sweetalert/sweetalert.css')}}">

    <!-- Cai Css -->
    <link href="{{ asset('web/css/cai.css') }}" rel="stylesheet" type="text/css" id="theme-opt" />

    <script src="{{ asset('css/jquery.min.js') }}"></script>
    <script src="{{ asset('css/jquery-ui.min.js') }}"></script>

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
            font-family: "Inter", sans-serif;
            font-size: .85rem;
            letter-spacing: .2px;
            font-weight: 300;
            background-color: #f4f3f8;
            color: #585757;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: "Host Grotesk", sans-serif;
            letter-spacing: .35px;
        }
        .tagline {
            background: #ddd2db;
            position: initial;
            padding: 6px 0;
            font-size: 0.8rem;
        }
        .tagline .hi_user {
            background: linear-gradient(90deg, #110d26, #0507b7, #14163980);
            background-size: 200% auto;
            color: transparent;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
            margin-top: -.5rem;
            font-weight: 500;
        }
        .tagline .list-inline-item a{
            color: #50519e;
            font-weight: 400;
            padding: 8px 12px;
        }
        .tagline .list-inline-item a .fi{
            font-size: .7rem;
            margin-right: .35rem;
        }
        .tagline .list-inline-item a:hover{
            color: #f57629;
            background: #433e6b;
        }
        .tagline .list-inline-item a.current{
            color: #f57629;
            background: #433e6b;
        }
        .tagline .list-inline-item:not(:last-child) a{
            border-right: 1px solid #bab9bd;
            margin-right: -4px;
        }
        .tagline .dropdown .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            padding: 15px 0;
            min-width: 180px;
            transition: all .2s ease;
            border-radius: 6px;
            background-color: #ffffff;
            box-shadow: 0 0 3px rgba(60, 72, 88, 0.15);
        }
        .tagline .dropdown .dropdown-menu .dropdown-item {
            text-transform: none;
            font-weight: 600;
            color: #50519e !important;
            transition: all 0.3s;
            padding: 0.75rem;
            border: none;
            font-size: .9rem;
            letter-spacing: .25px;
        }
        .tagline .dropdown .dropdown-menu .dropdown-item:hover {
            color: #f57629 !important;
            background: #ddd2db;
        }
        .tagline .dropdown .dropdown-menu a.dropdown-item:first-child {
            border-top: none;
        }
        .tagline .dropdown .dropdown-menu a.dropdown-item:last-child {
            border-bottom: none;
            border-bottom-left-radius: .375rem;
            border-bottom-right-radius: .375rem;
        }
        .tagline .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            display: block;
        }
        .tagline .dropdown .dropdown-menu {
            padding: 0;
            box-shadow: none;
            border: none;
            min-width: 12rem;
        }
        .tagline .dropdown .dropdown-menu .dropdown-item:hover .fi {
            background: #f57629 !important;
            color: #fff;
        }
        #topnav .menu_item{
            display: flex;
            width: 100%;
            gap: .5rem;
        }
        #topnav .menu_item .left{
            width: 2.05rem;
        }
        #topnav .menu_item .right{
            width: calc(100% - 2.05rem);
            align-self: center;
            line-height: 1.25;
            /* white-space: normal; */
        }
        #topnav .menu_item .left .fi{
            background: #ddd2db;
            width: 2.05rem;
            height: 2.05rem;
            /* border-radius: .375rem;
            border: 1px solid #afaad62e; */
            justify-content: center;
            align-items: center;
            display: flex;
        }
        #topnav .menu_item .right .sub_line {
            display: block;
            font-size: .8rem;
            font-weight: 300;
            color: #5e6266;
        }
        #topnav .navigation-menu .submenu {
            padding: 0 !important;
            box-shadow: none !important;
            border: none;
            min-width: 12rem !important;
        }
        #topnav .navigation-menu .submenu .sub-menu-item {
            padding: 0.75rem;
            border: none;
            font-size: .9rem;
            letter-spacing: .25px;
        }
        #topnav .navigation-menu .submenu .sub-menu-item:hover {
            color: #f57629 !important;
            background: #ddd2db;
        }
        #topnav .navigation-menu .submenu li:first-child .sub-menu-item {
            border-top: none;
        }
        #topnav .navigation-menu .submenu li:last-child .sub-menu-item {
            border-bottom: none;
            border-bottom-left-radius: .375rem;
            border-bottom-right-radius: .375rem;
        }
        #topnav .navigation-menu .submenu .sub-menu-item:hover .fi {
            background: #f57629;
            color: #fff;
        }
        @keyframes  shine {
            0% {
                background-position: 200% center;
            }
            100% {
                background-position: -200% center;
            }
        }
        #topnav .head {
            background: #ddd2db;
            background-size: cover !important;
            background-position: bottom !important;
            /* top: 33px !important; */
            top: 0 !important;
            background-attachment: fixed !important;
            background-position: center 157px !important;
        }
        .tagline-height {
            top: 0 !important;
        }
        #topnav.nav-sticky {
            background: #ddd2db;
        }
        #topnav .logo {
            float: none;
            margin-top: 1rem;
            display: inline-block;
        }
        #topnav .membership_no {
            color: #fff;
            float: right;
            margin-top: 2.5rem;
            margin-right: .25rem;
            font-size: 1rem;
        }
        #topnav .membership_no strong {
            font-weight: 800;
        }
        #topnav .mod_dash {
            color: #fff;
            float: right;
            margin-top: 2.5rem;
            margin-right: .25rem;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: .25px;
        }
        #topnav .navigation-menu.nav-light > li > a{
            color: inherit;
            font-weight: 400;
            font-size: .825rem;
            padding-top: 10px;
            padding-bottom: 10px;
            min-height: auto;
            background: #433e6b !important;
            color: #fff;
            border: 1px solid #afaad62e;
            text-transform: none;
            padding: 4px 12px;
            font-family: "Inter", sans-serif;
            letter-spacing: .2px;
            min-width: 9rem;
            text-align: center;
        }
        #topnav .navigation-menu.nav-light > li:hover > a{
            color: #f57629 !important;
        }
        #topnav .navigation-menu.nav-light > li.active > a{
            color: #f57629 !important;
        }
        #topnav .navigation-menu.nav-light .has-submenu .menu-arrow{
            border-color: #fff;
        }
        #topnav .navigation-menu.nav-light > li:hover > .menu-arrow{
            border-color: #f57629 !important;
        }
        #topnav .navigation-menu .has-submenu .menu-arrow{
            top: 11px !important;
            right: 14px;
            border-width: 0 1px 1px 0;
        }
        #topnav .navigation-menu.nav-light > li.parent-menu-item > a{
            padding-right: 30px;
        }
        #topnav .navigation-menu .has-submenu:hover .menu-arrow{
            top: 15px !important;
        }
        #topnav .navigation-menu {
            justify-content: right;
        }
        #topnav .navigation-menu > li:first-child{
            margin-left: 0;
        }
        #topnav .navigation-menu > li:first-child a{
            /* padding-left: 0; */
            border-top-left-radius: .375rem;
        }
        #topnav .navigation-menu > li:last-child a{
            border-top-right-radius: .375rem;
        }
        #topnav .navigation-menu > li{
            margin: 0;
        }
        #topnav .navigation-menu > li .submenu li a {
            padding: 6px 20px;
            font-size: 13px;
            text-transform: none;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #50519e !important;
        }
        #topnav .navigation-menu > li .submenu li a:hover {
            color: #f57629 !important;
        }

        #topnav.nav-sticky .navigation-menu.nav-light > li > a{
            color: #fff;
            min-width: 9rem;
            text-align: center;
        }
        #topnav.nav-sticky .navigation-menu.nav-light > li > a:hover{
            color: #f57629 !important;
        }
        #topnav.nav-sticky .navigation-menu.nav-light > li.active > a{
            color: #f57629 !important;
        }
        #topnav.nav-sticky .navigation-menu.nav-light > li:hover > a{
            color: #f57629 !important;
        }
        #topnav.nav-sticky .navigation-menu.nav-light > li:hover > .menu-arrow{
            border-color: #f57629 !important;
        }
        .section {
            padding: 150px 0 15px;
        }
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .section {
            flex: 1;
        }
        .white_box {
            background: #fff;
            padding: 1.5rem;
            border-radius: 0.375rem;
        }
        .white_box h6.white_box_title {
            font-size: .9rem !important;
            color: #50519e;
            line-height: 1.5;
            font-weight: 600 !important;
            margin-bottom: .85rem;
        }
        .white_box h6.white_box_title .fi {
            font-size: .75rem;
            margin-right: 0.25rem;
            top: .075rem;
            position: relative;
        }
        .bold_text {
            font-weight: 600;
            color: #585757;
            font-size: .785rem;
        }
        .light_text {
            color: #737578;
        }
        .hov_clr:hover{
            color: #f57629 !important;
        }
        .gen_btn {
            background: #372580;
            color: #fff;
            border: 1px solid #372580;
            border-radius: 0.375rem;
            padding: .25rem .75rem;
            font-size: .825rem;
            font-family: "Inter", sans-serif;
            letter-spacing: .2px;
            font-weight: 400;
        }
        .gen_btn:hover {
            background: #fff;
            color: #372580;
        }
        .gen_btn_cl {
            background: #ffc107;
            color: #fff;
            border: 1px solid #ffc107;
            border-radius: 0.375rem;
            padding: .25rem .5rem;
            font-size: .8rem;
            margin-right: .5rem;
        }
        .gen_btn_cl:hover {
            background: #fff;
            color: #ffc107;
        }
        .gen_btn_cl .fi {
            font-size: 0.6rem;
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
        .simpl_bdg {
            background: #e5e4f2;
            border-radius: 0.25rem;
            padding: 0.1rem 0.5rem;
            font-size: .75rem;
            font-weight: 400;
            line-height: 1.1rem;
            display: inline-block;
        }
        .simpl_bdg.green_bdg {
            background: #d1f5da;
            color: #03a327;
        }
        .simpl_bdg.red_bdg {
            background-color: #fceaea;
            color: #ea5455;
        }
        .simpl_bdg.gold_bdg {
            background: #ffe03a4f;
            color: #b19501;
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
        .custom_drop {
            position: relative;
        }
        .custom_drop .dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            right: 0 !important;
            left: auto !important;
            transform: none !important;
            margin-top: 8px;
            z-index: 1;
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
        .breadcrumb .breadcrumb-item {
            font-size: .825rem;
            font-weight: 300;
            margin-bottom: 0 !important;
        }
        .breadcrumb .breadcrumb-item a {
            color: #372580;
        }
        .breadcrumb .breadcrumb-item a:hover {
            color: #f57629 !important;
        }
        .breadcrumb .breadcrumb-item.active {
            color: #737578 !important;
        }
        .page_title {
            font-size: 1.15rem !important;
            line-height: 1.5;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .page_title .fi {
            font-size: .9rem;
            margin-right: 0.5rem;
            top: .075rem;
            position: relative;
        }
        .form-control{
            font-size: .8rem;
            line-height: 16px;
        }
        .form-control:focus{
            border-color: #afaad6 !important;
        }
        .form-control:disabled {
            background-color: #f3f2f9;
        }
        .form-label {
            font-size: .75rem;
            font-weight: 500;
            display: block;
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
        }
        .sweet-alert .sa-button-container .btn.cancel{
            background: #ffc107 !important;
            color: #fff !important;
            border: 1px solid #ffc107 !important;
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

        .radius_tbl_box {
            padding: .5rem;
            border: 1px dotted #d9dbdd !important;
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
            background-color: #ddd2dbb8 !important;
            text-transform: uppercase;
            border-top-color: transparent;
            padding: 0.65rem 0.5rem !important;
            color: #585757;
            letter-spacing: .5px;
            font-size: 0.7rem;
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
        .radius_tbl_box .line_tbl tbody tr td .btn_group {
            display: flex;
            width: -moz-fit-content;
            width: fit-content;
            margin: 0 auto;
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
            border-radius: .25rem;
            margin-top: 3px;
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
        .footer {
            background: #fff;
            color: #161c2d;
            margin-top: 0;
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
            background-color: #e5e4f2 !important;
            border-color: #e5e4f2 !important;
        }
        .footer .social-icon li a:hover .fea-social {
            fill: #372580;
        }
        .footer .text-foot {
            font-size: .8rem;
            font-weight: 400;
            color: #372580;
        }
        .footer .footer-list li a:hover {
            color: #f57629;
        }
        .footer p{
            font-weight: 200;
            font-size: .825rem;
        }
        .footer .text-foot:hover::after{
            display: none;
        }
    </style>

    @stack('css')
</head>
