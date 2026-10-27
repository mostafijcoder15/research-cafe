<!DOCTYPE html>
<html lang="en">
   <head>
        <meta charset="utf-8" />
        <title></title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Join a global research community to level up your research skills, together." />
        <meta name="keywords" content="" />
        <meta property="og:image" content="{{ asset('website/cafe_thumbnail.png') }}" />
        <!-- facebook tags -->
        <meta property="og:url" content="http://www.facebook.com/researchadmission" />
        <meta property="og:type" content="website" />
        <meta property="og:title" content="Research Café: Become a member" />
        <meta property="og:description" content="Join a global research community to level up your research skills, together." />
        <!-- Linkedin tags -->
        <meta property="og:url" content="https://www.linkedin.com/company/researchadmission" />
        <meta property="og:type" content="website" />
        <meta property="og:title" content="Research Café: Become a member" />
        <meta property="og:description" content="Join a global research community to level up your research skills, together." />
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
        <link rel="stylesheet" href="{{ asset('css/pnotify/pnotify.min.css') }}">
        <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />

        <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>
        <link href="{{ asset('css/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/pretty-checkbox/pretty-checkbox.min.css')}}"  rel="stylesheet" type="text/css">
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
            background-size: cover !important;
            background-position: bottom !important;
        }
        .full_body h5 {
            font-size: 1.25rem !important;
            font-weight: 500;
            position: relative;
            color: #372580;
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
            display: none;
        }
        .full_body .order_left .form_box.active {
            display: block;
        }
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
        .full_body .order_left .title_line{
            margin-bottom: 2rem;
        }
        .full_body .order_left .title_line .fi{
            position: relative;
            top: 2px;
            margin-right: .5rem;
        }
        .full_body .order_left .title_line.free-line{
            color: #d97706;
        }

        .full_body .order_left .portion_title{
            margin-bottom: .75rem;
        }
        .full_body .order_left .portion_title .main{
            font-size: 0.975rem;
            font-weight: 600;
            color: #585757;
        }
        .full_body .order_left .portion_title .sub{
            font-size: .85rem;
        }
        .full_body .order_left .login_option {
            display: flex;
            padding: .5rem 1rem;
            cursor: pointer;
            transition: 0.3s;
            /* border-bottom: 1px solid #afaad652;
            border-left: 1px solid #afaad652;
            border-right: 1px solid #afaad652; */
            border: 1px solid #afaad652;
            border-radius: 0.75rem;
        }
        .full_body .order_left .login_option:hover {
                color: #1e2125;
                background-color: #f3f2f9;
                transition: all 0.5s ease;
        }
        .full_body .order_left .login_option:last-child {
                margin-bottom: 0;
        }
        .full_body .order_left .login_option .fi {
                top: 0.1rem;
                position: relative;
                color: #50519e;
                font-size: 1rem;
                width: 1.75rem;
        }
        .full_body .order_left .login_option div{
                align-self: center;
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
        /* .full_body .order_left .login_option#student_login {
                border-top: 1px solid #c2bedf52;
                border-top-left-radius: 0.75rem;
                border-top-right-radius: 0.75rem;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
        }
        .full_body .order_left .login_option#professional_login {
                border-top: none;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
                border-bottom-left-radius: 0.75rem;
                border-bottom-right-radius: 0.75rem;
        }
        .full_body .order_left .login_option#consultant_login {
                border-top: 1px solid #c2bedf52;
                border-top-left-radius: 0.75rem;
                border-top-right-radius: 0.75rem;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
        }
        .full_body .order_left .login_option#institute_login {
                border-top: none;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
                border-bottom-left-radius: 0.75rem;
                border-bottom-right-radius: 0.75rem;
        } */
        .full_body .order_left .check_existing .radio-group {
            display: flex;
            flex-direction: column;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }
        .full_body .order_left .check_existing .radio-option {
            display: flex;
            /* align-items: center; */
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.3s ease;
            border-radius: .375rem;
            padding: .5rem;
        }
        .full_body .order_left .check_existing .radio-option:hover {
            border-color: #afaad62e;
        }
        .full_body .order_left .check_existing .radio-option input {
            display: none;
        }
        .full_body .order_left .check_existing .radio-option input:checked ~ label {
            background-color: #f3f2f9;
        }
        .full_body .order_left .check_existing .radio-circle {
            width: 16px;
            height: 16px;
            border-radius: .25rem;
            border: 1px solid #8b83cf4d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: .75rem;
            transition: all 0.3s ease;
            top: 6px;
            position: relative;
        }
        .full_body .order_left .check_existing .radio-option input:checked + .radio-circle {
            border-color: #afaad6;
            background-color: #afaad6;
        }
        .full_body .order_left .check_existing .radio-circle::after {
            content: "";
            width: 16px;
            height: 14px;
            background: #fff;
            border-radius: .25rem;
            opacity: 0;
            transition: opacity 0.3s ease;
            border: 2px solid #afaad6;
        }
        .full_body .order_left .check_existing .radio-option input:checked + .radio-circle::after {
            opacity: 1;
        }
        .full_body .order_left .check_existing .radio-content {
            display: flex;
            flex-direction: column;
        }
        .full_body .order_left .check_existing .radio-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #585757;
            margin-top: 2px;
        }
        .full_body .order_left .check_existing .radio-option:has(input:checked) {
            background-color: #f3f2f9;
        }
        .full_body .order_left .check_existing .radio-description.light_text {
            font-size: 0.8rem;
        }


        .full_body .order_left input[type=text], .full_body .order_left input[type=password], .full_body .order_left select {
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

            border: none;
            border-bottom: 1px solid #dee2e6;
            border-radius: 0;
            background: #fff;
        }
        .full_body .order_left input[type=text]:focus, .full_body .order_left input[type=password]:focus, .full_body .order_left select:focus {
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
        .full_body .order_left .user_info{
            margin-bottom: 2rem;
        }
        .full_body .order_left .user_info .item{
            border-bottom: 1px solid #c2bedf52;
            padding: .5rem 1rem;
            color: #372580;
            background: #afaad659;
        }
        .full_body .order_left .user_info .item .fi-rr-check-circle{
            color: #0fbf6d;
            float: right;
            margin-right: 0;
        }
        .full_body .order_left .user_info .item:first-child{
            border-top-left-radius: .375rem;
            border-top-right-radius: .375rem;
        }
        .full_body .order_left .user_info .item:last-child{
            border-bottom: none;
            border-bottom-left-radius: .375rem;
            border-bottom-right-radius: .375rem;
        }
        .full_body .order_left .user_info .item .fi{
            position: relative;
            top: 2px;
            margin-right: .5rem;
        }
        .full_body .order_left .user_info .item strong{
            font-weight: 400;
        }
        .full_body .order_left .otp_box {
            display: flex;
            gap: .5rem;
            align-items: center;
        }
        .full_body .order_left .otp_box .item input {
            width: 2.1rem;
            height: 2rem;
            text-align: center;
            font-size: .85rem;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
            margin: 0 0 1rem;
        }
        .full_body .order_left .otp_box .item input:focus {
            border-color: #afaad6;
        }
        .full_body .order_left .otp_box .item input::-webkit-outer-spin-button,
        .full_body .order_left .otp_box .item input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .full_body .order_left .otp_box .item input[type=number] {
            -moz-appearance: textfield; /* Firefox */
        }
        .full_body .order_left .form_box .email_line{
            padding: .5rem 1rem;
            border-radius: 0.375rem;
            background: #afaad659;
            color: #372580;
            margin: 0 0 1.5rem;
        }
        .full_body .order_left .form_box .try_other_email{
            margin-bottom: 1rem;
            margin-top: .5rem;
            text-align: right;
        }
        .full_body .order_left .flatpickr-months .flatpickr-month{
            overflow: visible;
        }
        .full_body .order_left .numInputWrapper {
            top: -1.5rem;
            margin-left: 3rem;
        }
        .full_body .order_left .gender_box{
            align-self: center;
            font-size: .8rem;
        }
        .full_body .order_left .gender_box .pretty .state label{
            background: #f6f5f7;
            border-radius: 0.375rem;
            padding: 0.35rem 0.5rem;
            font-size: .85rem;
            font-weight: 300;
            line-height: 1.1rem;
            border: 1px solid #dee2e6;

            border: none;
            border-bottom: 1px solid #dee2e6;
            background: #fff;
            border-radius: 0;
        }
        .full_body .order_left .gender_box .pretty .state label:after, .full_body .order_left .gender_box .pretty .state label:before {
            left: .5rem;
            top: calc((0% - (100% - 2.95em)) - 8%);
        }
        .full_body .order_left .gender_box .pretty input:checked~.state.p-primary label:after, .full_body .order_left .gender_box .pretty.p-toggle .state.p-primary label:after {
            border-color: #5e5ea6 !important;
            background-color: #50519e !important;
        }
        .full_body .order_left .gender_box .pretty input:checked~.state.p-primary label{
            background: #50519e;
            color: #fff;
        }
        .full_body .order_left .input-box {
            position: relative;
        }
        .full_body .order_left .input-box > .fi:not(.password-toggle) {
            position: absolute;
            top: .6rem;
            left: 0.75rem;
        }
        .full_body .order_left .input-box input[type=text], .full_body .order_left .input-box input[type=password], .full_body .order_left .input-box select, .full_body .order_left .input-box input[type=email] {
            padding-left: 2.25rem;
        }
        .full_body .order_left .input-box.has-password-toggle input[type=text],
        .full_body .order_left .input-box.has-password-toggle input[type=password] {
            padding-right: 2.5rem;
        }
        .full_body .order_left .input-box .password-toggle {
            position: absolute;
            top: 50%;
            right: 0.75rem;
            left: auto;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c6c8a;
            font-size: 1rem;
            line-height: 1;
            z-index: 2;
        }
        .full_body .order_left .input-box .password-toggle:hover {
            color: #50519e;
        }

        .full_body .order_right .logo_box {
            margin-bottom: 1.25rem;
            width: 15rem;
        }
        .full_body .order_right .logo_box img {
            width: 100%;
        }
        .full_body .order_right .grid {
            display: grid;
            grid-template-columns: repeat(4, 6.5rem);
            grid-template-rows: repeat(4, 6.5rem);
            gap: .5rem;
        }
        .full_body .order_right .box {
            border: 1px solid #afaad62e;
            border-radius: .375rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f5f5f9;
        }
        .full_body .order_right .box:hover{
            background: #afaad652;
            border-color: transparent;
        }
        .full_body .order_right .box.default{
            /* background: #afaad652;
            border-color: transparent; */
        }
        .full_body .order_right .box.default:hover{
            background: #fff;
            border-color: #afaad62e;
        }
        .full_body .order_right .box.default:hover i{
            margin-top: 1rem;
            transform: none;
            color: #737578a6;
        }
        .full_body .order_right .box.bg{
            background: #afaad652;
            border-color: transparent;
        }
        .full_body .order_right .box.bg:hover{
            background: #fff;
            border-color: #afaad62e;
        }
        .full_body .order_right .box i {
            font-size: 1.25rem;
            color: #737578a6;
            transition: color 0.3s, transform 0.3s;
            margin-top: 1rem;
        }
        .full_body .order_right .box.bg i {
            color: #c8cbcfb3;
        }
        .full_body .order_right .box span {
            font-size: .85rem;
            font-weight: 600;
            color: #50519e;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.3s, transform 0.3s;
        }
        .full_body .order_right .box:hover i {
            color: #fff;
            transform: scale(1.2);
            margin-top: 0rem;
        }
        .full_body .order_right .box:hover span {
            opacity: 1;
            transform: translateY(0);
            color: #fff;
        }
        .full_body .order_right .box.bg:hover i {
            color: #50519e;
        }
        .full_body .order_right .box.bg:hover span {
            color: #50519e;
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

        .full_body .order_left .form_box .link .fi {
            top: 0.2rem;
            position: relative;
            font-size: 1rem;
        }

        .full_body .order_left .form_box .select_dropdown {
            position: relative;
            display: inline-block;
            max-width: 100%;
            width: -webkit-fill-available;
        }
        .full_body .order_left .form_box .select_dropdown_toggle {
            width: 100%;
            padding: .5rem .75rem;
            margin: 1rem 0;
            display: block;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            box-sizing: border-box;
            background-color: #F6F5F7;
            font-size: 0.85rem;
            font-weight: 500;
            color: #585757;
            text-align: left;

            border: none;
            border-bottom: 1px solid #dee2e6;
            background: #fff;
            border-radius: 0;
        }
        .full_body .order_left .form_box .select_dropdown_toggle::focus {
            outline: none;
        }
        .full_body .order_left .form_box .select_dropdown_toggle .zmdi-chevron-down {
            position: absolute;
            right: 10px;
            top: 12px;
        }
        .full_body .order_left .form_box .select_dropdown_list {
            position: absolute;
            display: block;
            left: 0;
            right: 0;
            max-height: 200px;
            overflow: auto;
            margin: 0;
            padding: 0;
            list-style-type: none;
            opacity: 0;
            pointer-events: none;
            transform-origin: top left;
            transform: scale(1, 0);
            transition: all ease-in-out 0.3s;
            z-index: 2;
        }
        .full_body .order_left .form_box .select_dropdown_list{
            overflow-y: auto;
            overflow-x: hidden;
            /* padding-right: 10px; */
        }
        .full_body .order_left .form_box .select_dropdown_list::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.2);
            background-color: #fefeff;
            border-radius: 10px;
        }
        .full_body .order_left .form_box .select_dropdown_list::-webkit-scrollbar
        {
            width: 8px;
            background-color: #fefeff;
        }
        .full_body .order_left .form_box .select_dropdown_list::-webkit-scrollbar-thumb
        {
            background-color: #8b83cf6e;
            border-radius: 10px;
            background-image: -webkit-linear-gradient(0deg,
                            rgba(255, 255, 255, 0.5) 25%,
                            rgba(255, 255, 255, 0.5) 50%,
                            transparent)
        }
        .full_body .order_left .form_box .select_dropdown_list.active {
            opacity: 1;
            pointer-events: auto;
            transform: scale(1, 1);
            border: 1px solid #afaad62e;
            border-radius: .375rem;
            margin-top: -14px;
        }
        .full_body .order_left .form_box .select_dropdown_list_item {
            display: block;
            list-style-type: none;
            padding: 10px 15px;
            background: #fff;
            border-top: 1px solid #e6e6e6;
            font-size: 0.85rem;
            line-height: 1.4;
            cursor: pointer;
            color: #616161;
            transition: all ease-in-out 0.3s;
        }
        .full_body .order_left .form_box .select_dropdown_list_item:first-child {
            border-top-left-radius: .375rem;
            border-top-right-radius: .375rem;
        }
        .full_body .order_left .form_box .select_dropdown_list_item:last-child {
            border-bottom-left-radius: .375rem;
            border-bottom-right-radius: .375rem;
        }

        .full_body .order_left .form_box .select_dropdown .flex_item {
            display: flex;
            width: 100%;
            gap: .5rem;
        }
        .full_body .order_left .form_box .select_dropdown .flex_item .left {
            width: 2.05rem;
        }
        .full_body .order_left .form_box .select_dropdown .flex_item .right {
            width: calc(100% - 2.05rem);
            align-self: center;
            line-height: 1.25;
            font-weight: 500;
        }
        .full_body .order_left .form_box .select_dropdown .flex_item .left .fi {
            background: #ddd2db;
            width: 2.05rem;
            height: 2.05rem;
            justify-content: center;
            align-items: center;
            display: flex;
        }
        .full_body .order_left .form_box .select_dropdown .flex_item .right .sub_line {
            display: block;
            font-size: .825rem;
            font-weight: 300;
            color: #5e6266;
        }
        .full_body .order_left .form_box .select_dropdown .select_dropdown_list_item:hover{
            color: #f57629 !important;
            background: #ddd2db !important;
        }
        .full_body .order_left .form_box .select_dropdown .select_dropdown_list_item:hover .flex_item .left .fi {
            background: #f57629;
            color: #fff;
        }

        .step {
            display: none;
        }
        .step.active {
            display: block;
        }

        .verified-badge {
            background-color: #28a745;
            color: #fff;
            padding: 6px 12px;
            font-size: .75rem;
            border-radius: 20px;
            font-weight: 300;
            float: right;
        }

        .message_box {
            display: flex;
            width: 100%;
            border-radius: .375rem;
            padding: 0.75rem;
            font-size: .825rem;
            margin-top: 1.5rem;
            background: #f1effa;
        }
        .message_box .left {
            width: 1.5rem;
        }
        .message_box .right {
            width: calc(100% - 1.5rem);
            align-self: center;
            line-height: 1.25;
        }
        .message_box .right .top_line {
            font-size: 0.85rem;
            font-weight: 500;
            display: block;
            margin-bottom: .25rem;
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

            <!-- STEP 1 -->
            <div class="form_box step active" id="step1">

                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Become part of a global research community</span>
                    </div>
                </div>

                <p class="title_line mb-3 free-line"><i class="fi fi-rr-playing-cards"></i>Membership is always free.</p>
                <p class="title_line">Please choose the option that best describes your current academic or professional status. This helps us personalize your experience.</p>

                {{-- <form action="#" method="get"> --}}
                <div class="select_dropdown">
                    <button href="#" role="button" data-value="" class="select_dropdown_toggle mt-0">
                        <span>Select your current level</span>
                        <i class="zmdi zmdi-chevron-down"></i>
                    </button>
                    <ul class="select_dropdown_list">
                        <li data-value="1" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">Student (Undergraduate/Graduate)</span>
                                    <span class="sub_line">Below bachelor’s, bachelor’s, or master’s level</span>
                                </div>
                            </div>
                        </li>
                        <li data-value="2" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">PhD Applicant</span>
                                    <span class="sub_line">Preparing to apply for a PhD</span>
                                </div>
                            </div>
                        </li>
                        <li data-value="3" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">PhD Student</span>
                                    <span class="sub_line">Currently enrolled in a PhD program</span>
                                </div>
                            </div>
                        </li>
                        <li data-value="4" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">Postdoctoral Researcher</span>
                                    <span class="sub_line">Completed a PhD</span>
                                </div>
                            </div>
                        </li>
                        <li data-value="5" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">Academic Faculty</span>
                                    <span class="sub_line">Teaching or research staff</span>
                                </div>
                            </div>
                        </li>
                        <li data-value="6" class="select_dropdown_list_item">
                            <div class="flex_item">
                                <div class="left">
                                    <i class="fi fi-rr-user"></i>
                                </div>
                                <div class="right">
                                    <span class="main_line">Research Professional</span>
                                    <span class="sub_line">Working researcher (freelance or employed)</span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <form id="cafe_email_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'cafe_email_verification_code_sent'])}}">
                        {{ csrf_field() }}
                        <div class="input-box">
                            <input type="text" id="email" name="email" placeholder="Enter your Email address" autocomplete="off">
                            <i class="fi fi-rr-envelope"></i>
                        </div>
                    <input type="hidden" class="current_level_1" name="current_level" value="">
                    <button class="login_button my-3">Get Started</button>
                </form>

                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>

                <div class="message_box">
                    <div class="left">
                        <i class="fi fi-rr-info"></i>
                    </div>
                    <div class="right">
                        <span class="top_line">Interested in becoming a Consultant?</span> Start by creating your account as a member. Once you're signed in, you'll find the application form in your dashboard.
                    </div>
                </div>
            </div>

            <!-- STEP 2 OTP 1-->
            <div class="form_box step" id="step2">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                    <div class="item">
                        <i class="fi fi-rr-envelope" data-tooltip="Member Email"></i>
                        <span id="request_email_step_2"></span>
                         
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type_2"></span> </strong>
                    </div>
                </div> 
                 

                <p class="title_line">We’ve sent a 5-digit code to your above email. Please check your inbox or spam folder and enter it below.</p>
                <form id="email_verification_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'cafe_email_verification_code_verify'])}}">
                    {{ csrf_field() }}
                    <div class="otp_box">
                        <input type="hidden" id="current_level_2" name="current_level" value="">
                        <div class="item">
                            <input type="text" name="otp1" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                        </div>
                        <div class="item">
                            <input type="text" name="otp2" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                        </div>
                        <div class="item">
                            <input type="text" name="otp3" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                        </div>
                        <div class="item">
                            <input type="text" name="otp4" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                        </div>
                        <div class="item">
                            <input type="text" name="otp5" inputmode="numeric" pattern="[0-9]*" maxlength="1" required>
                        </div>
                    </div>

                    <button  class="login_button my-3">Verify</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

            <!-- STEP 3 Existing Email Check 2-->
            <div class="form_box step" id="step3">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                     
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type_3"></span> </strong>
                    </div>
                </div>
                <form id="existing_email_address_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'cafe_email_existing_account'])}}">
                    {{ csrf_field() }}
                    <div class="check_existing">
                        <p class="title_line">It looks like you already have an account with Research Admission. You can sign in using your existing account, or create a new account with a different email address.</p>
                        <input type="hidden" id="current_level_3" name="current_level" value="">
                        <input type="hidden" id="request_email_hidden_3" name="email" value="">
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="check_exists_email" value="1" checked="">
                                <div class="radio-circle"></div>
                                <div class="radio-content">
                                    <div class="radio-title">Use your existing email address</div>
                                    <div class="radio-description">
                                        <strong id="request_email_step_3"></strong>
                                    </div>
                                </div>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="check_exists_email" value="2">
                                <div class="radio-circle"></div>
                                <div class="radio-content">
                                    <div class="radio-title">Use a new email address</div>
                                </div>
                            </label>
                        </div>
                        <div id="new_email_wrap" class="d-none mt-3">
                            <input
                                type="text"
                                id="new_email"
                                name="new_email"
                                placeholder="Enter your new email address"
                                autocomplete="off"
                                disabled
                            >
                        </div>
                    </div>
                    <button class="login_button next_step_btn my-3">Continue</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

            <!-- STEP 4 Password Match 3 -->
            <div class="form_box step" id="step4">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                    <div class="item">
                        <i class="fi fi-rr-envelope" data-tooltip="Member Email"></i>
                        <span id="request_email_step"></span>
                         
                        <span class="badge verified-badge">Verified</span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type"></span> </strong>
                    </div>
                </div> 

                <p class="title_line">Enter your password to access your account</p>
                <form id="password_matching_check_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'verified_password_matching_form'])}}">
                    {{ csrf_field() }}
                    <input type="hidden" id="current_level" name="current_level" value="">
                    <input type="hidden" id="request_email_hidden" name="email">
                     
                    <input type="password" id="password_check" name="password" placeholder="Enter Password" autocomplete="off">
                    <button  class="login_button my-3">Continue</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

            <!-- STEP 5 Password 4-->
            <div class="form_box step" id="step5">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                    <div class="item">
                        <i class="fi fi-rr-envelope" data-tooltip="Member Email"></i>
                        <span id="request_email_step_4"></span>
                         
                        <span class="badge verified-badge">Verified</span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type_4"></span> </strong>
                    </div>
                </div>

                <p class="title_line">Set a password to finish your account setup. You will need it to access your account in the future.</p>
                <form id="password_set_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'cafe_password_set'])}}">
                    {{ csrf_field() }}
                    <input type="hidden" id="request_email_hidden_4" name="email" value="">
                    <input type="hidden" id="current_level_4" name="current_level" value="">
                    <div class="input-box has-password-toggle">
                        <input type="password" id="password" name="password" placeholder="Enter Password" autocomplete="off">
                        <i class="fi fi-rr-lock"></i>
                        <i class="fi fi-rr-eye password-toggle" data-target="password" role="button" tabindex="0" aria-label="Show password"></i>
                    </div>
                    <div class="input-box has-password-toggle">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" autocomplete="off">
                        <i class="fi fi-rr-padlock-check"></i>
                        <i class="fi fi-rr-eye password-toggle" data-target="password_confirmation" role="button" tabindex="0" aria-label="Show password"></i>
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
                            At least one lowercase letter (a-z)
                        </span><br>
                        <span>
                            <span class="text-success upper-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning upper-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            At least one uppercase letter (A-Z)
                        </span><br>
                        <span>
                            <span class="text-success number-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning number-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            At least one number (0-9)
                        </span><br>
                        <span>
                            <span class="text-success special-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning special-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            At least one special character (e.g. !, @, #, $ etc)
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

                    <button  class="login_button my-3">Continue</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

            <!-- STEP 6 Personal Information 5-->
            <div class="form_box step" id="step6">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                    <div class="item">
                        <i class="fi fi-rr-envelope" data-tooltip="Member Email"></i>
                        <span id="request_email_step_5"></span>
                         
                        <span class="badge verified-badge">Verified</span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type_5"></span> </strong>
                    </div>
                </div> 
              

                <p class="title_line">Provide below information to complete your account. Your email address wont be shared with any third-party. </p>
                <form id="cafe_information_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'cafe_personal_information'])}}">
                    {{ csrf_field() }}
                    <input type="hidden" id="request_email_hidden_5" name="email" value="">
                    <input type="hidden" id="request_pw_hidden_5" name="password" value="">
                    <input type="hidden" id="current_level_5" name="current_level" value="">
                    <input type="text" id="given_name" name="first_name" value="" placeholder="Given Name" autocomplete="off">
                    <input type="text" id="family_name" name="last_name" value="" placeholder="Family Name" autocomplete="off">
                    <div class="input-box">
                        <select name="nationality" id="nationality">
                            <option disabled="" selected="" value="">Nationality</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                        <i class="fi fi-rr-marker"></i>
                    </div>
                    <div class="input-box">
                        <input name="dob" value="" type="text" class="birth_date" id="birth_date" placeholder="Birth Date" autocomplete="off">
                        <i class="fi fi-rr-calendar"></i>
                    </div>
                    <div class="gender_box mt-1">
                        <div class="pretty p-default p-round">
                            <input type="radio" class="gender" name="gender" value="male">
                            <div class="state p-primary">
                                <label class="form-check-label">Male</label>
                            </div>
                        </div>
                        <div class="pretty p-default p-round">
                            <input type="radio" class="gender" name="gender" value="female">
                            <div class="state p-primary">
                                <label class="form-check-label">Female</label>
                            </div>
                        </div>
                        <div class="pretty p-default p-round">
                            <input type="radio" class="gender" name="gender" value="other">
                            <div class="state p-primary">
                                <label class="form-check-label">Other</label>
                            </div>
                        </div>
                    </div>
                    <select name="current_location" id="current_location">
                        <option disabled="" selected="" value="">Your present location</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                    <button class="login_button my-3">Next</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

             <!-- STEP 7 Onboard 6-->
            <div class="form_box step" id="step7">
                <div class="title-box">
                    <div class="left">
                        <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
                    </div>
                    <div class="right">
                        <span class="bold_text">Research Café</span>
                        <span class="light_text d-block">Creating New Account</span>
                    </div>
                </div>

                <div class="user_info">
                    <div class="item">
                        <i class="fi fi-rr-user" data-tooltip="Member Name"></i>
                        <span id="user_name_6_1"></span>
                        <span id="user_name_6_2"></span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-map-marker" data-tooltip="Present Location"></i>
                        <span id="present_location_6"></span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-envelope" data-tooltip="Member Email"></i>
                        <span id="request_email_step_6"></span>
                        
                        <span class="badge verified-badge">Verified</span>
                    </div>
                    <div class="item">
                        <i class="fi fi-rr-book-user" data-tooltip="Member Type"></i>
                        <strong>I'm a <span id="user_type_6"></span> </strong>
                    </div>
                </div> 
                 

                <p class="title_line">Provide below information to complete your account. Your email address wont be shared with any third-party. </p>
                <form id="onboard_cafe_form" method="POST" action="{{ route('basic.ajax-post',['name'=>'onboard_cafe_signup'])}}">
                    {{ csrf_field() }}
                    <input type="hidden" id="request_email_hidden_6" name="email" value="">
                    <input type="hidden" id="request_pw_hidden_6" name="password" value="">
                    <input type="hidden" id="current_level_6" name="current_level" value="">
                    <input type="hidden" id="first_name_6" name="first_name" value="">
                    <input type="hidden" id="last_name_6" name="last_name" value="">
                    <input type="hidden" id="nationality_6" name="nationality" value="">
                    <input type="hidden" id="current_location_6" name="current_location" value="">
                    <input type="hidden" id="dob_6" name="dob" value="">
                    <input type="hidden" id="gender_6" name="gender" value="">

                    <div class="input-box d-none" id="university">
                        <input type="text" class="form-control" name="university" placeholder="Write the name of your institute" autocomplete="off">
                        <i class="fi fi-rr-school"></i>
                    </div>
                    <input type="text" class="form-control d-none" name="designation" id="designation" placeholder="Your designation at the institute" autocomplete="off">
                    <div class="input-box d-none" id="institute_country">
                        <select class="" name="institute_country">
                            <option disabled="" selected="" value="">Country where your institute is located</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                        <i class="fi fi-rr-marker"></i>
                    </div>

                    <select class="height_academic_level d-none" name="height_academic_level" id="academic_level">
                        <option selected disabled>Select your highest academic level</option>
                        <option value="00" class="hide_for_post_doc">Below Undergraduate</option>
                        <option value="01" class="hide_for_post_doc">Undergraduate</option>
                        <option value="02" class="hide_for_post_doc">PostGraduate</option>
                        <option value="04" class="hide_for_post_doc">PhD Student</option>
                        <option value="03" class="hide_for_post_doc">PhD Candidate</option>
                        <option value="05">Post PhD or Higher</option>
                    </select>

                    <select class="height_academic_level d-none" name="height_academic_level" id="academic_level_2">
                        <option selected disabled>Select your highest academic level</option>
                        <option value="06" id="below_degree_hide_for_faculty">Below Degree</option>
                        <option value="07">Bachelor</option>
                        <option value="08">Masters</option>
                        <option value="09">MPhil</option>
                        {{-- <option value="10" class="show_only_faculty">Post Doctoral</option> --}}
                        <option value="10" class="show_only_faculty">PhD Candidate</option>
                        <option value="05" class="show_only_faculty">Post PhD or Higher</option>
                    </select>

                    <div class="col-md-12 mt-5 mb-3" id="joining_purpose_cafe">
                        <label class="form-label" style="font-weight: 500;color: #585757;margin-bottom: 1rem;">What is the main purpose for becoming a member of Research Café?</label>
                        <div class="d-none" style="display: flex; text-align:center; margin-top:5px; margin-bottom: .25rem;" id="advance_research_skill">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="1" style="width: 12px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To advance research skill for my dissertation</label>
                        </div>
                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="insights_and_guidance">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="2" style="width: 13px; opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To prepare for a PhD with insights and guidance</label>
                        </div>
                        <div style="display: flex; text-align:center; margin-bottom: .25rem;" id="freelancing_work">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="3" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To learn research skills for freelancing work</label>
                        </div>

                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="PhD_Journey">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="4" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To support my PhD Journey</label>
                        </div>
                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="academic_career">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="5" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To support my academic career as a teacher</label>
                        </div>
                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="non_academic_career">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="6" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To gain research skills for a non-academic career.</label>
                        </div>
                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="advance_freelancing_work">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="7" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To advance my research skills for freelancing work.</label>
                        </div>
                        <div class="d-none" style="display: flex; text-align:center; margin-bottom: .25rem;" id="career_growth">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox" class="joining_purpose_cafe" name="joining_purpose[]" value="8" style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">To gain research skills for my career growth.</label>
                        </div>
                        <div style="display: flex; text-align:center; margin-bottom: .25rem;" id="others">
                            <div class="pretty p-default p-curve p-thick">
                                <input type="checkbox"
                                    class="joining_purpose_cafe joining-purpose-others"
                                    name="joining_purpose[]"
                                    value="9"
                                    style="width: 13px;opacity:1;"/>
                                <div class="state p-danger-o"></div>
                            </div>
                            <label class="form-check-label ps-2" for="" style="font-weight: 300; margin-top: -1px;">Others - Pls write the reason</label>
                        </div>
                    </div>

                    <input type="text" class="form-control d-none mt-2" name="others_joining_purpose_reaseons" id="others_reaseons" placeholder="Write the reason" autocomplete="off" maxlength="30">

                    <button type="submit" class="login_button btn-submit my-3">Complete</button>
                </form>
                <p>Already have an account? <a href="https://researchadmission.com/login" class="link">Log In</a></p>
            </div>

        </div>


        <div class="order_right centered no_overflow" style="background: url('{{ asset('website/banner/ra-bg-banner.png') }}');">
            <div class="grid">
                <div class="box"><i class="fi fi-rr-calendar-day"></i><span>Event</span></div>
                <div class="box bg"><i class="fi fi-rr-calendar-image"></i><span>Workshop</span></div>
                <div class="box default"><i class="fi fi-rr-mug-hot-alt"></i><span>&nbsp;</span></div>
                <div class="box bg"><i class="fi fi-rr-question"></i><span>Question</span></div>
                <div class="box bg"><i class="fi fi-rr-leader-speech"></i><span>Conference</span></div>
                <div class="box"><i class="fi fi-rr-employee-man-alt"></i><span>Intern</span></div>
                <div class="box bg"><i class="fi fi-rr-responsability"></i><span>Skill</span></div>
                <div class="box default"><i class="fi fi-rr-mug-hot-alt"></i><span>&nbsp;</span></div>
                <div class="box"><i class="fi fi-rr-man-scientist"></i><span>Freelance</span></div>
                <div class="box bg"><i class="fi fi-rr-population-globe"></i><span>Community</span></div>
                <div class="box default"><i class="fi fi-rr-mug-hot-alt"></i><span>&nbsp;</span></div>
                <div class="box bg"><i class="fi fi-rr-resources"></i><span>Resource</span></div>
                <div class="box bg"><i class="fi fi-rr-time-twenty-four"></i><span>Service</span></div>
                <div class="box default"><i class="fi fi-rr-mug-hot-alt"></i><span>&nbsp;</span></div>
                <div class="box bg"><i class="fi fi-rr-castle"></i><span>Fair</span></div>
                <div class="box"><i class="fi fi-rr-house-user"></i><span>Mentor</span></div>
            </div>
        </div><!-- order__right centered no__overflow -->

      </div>

      <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>

      <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
      <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
      <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script>

      <script src="{{ asset('css/moment/min/moment-with-locales.min.js') }}"></script>
      <script src="{{ asset('css/moment-timezone/builds/moment-timezone-with-data.min.js') }}"></script>
      <script src="{{asset('web/js/feather.min.js')}}"></script>
      <script src="{{asset('web/js/app.js')}}"></script>

      <script src="{{asset('web/js/tiny-slider.js')}}"></script>
      <script src="{{ asset('css/flatpickr/dist/flatpickr.min.js') }}"></script>
      <script src="{{ asset('css/pnotify/pnotify.js') }}"></script>
       <script src="{{ asset('css/jquery.validate.min.js') }}"></script>

      <script>

        document.addEventListener('DOMContentLoaded', function () {
            document.title = 'Become a Member • Research Café';
        });



        document.addEventListener('DOMContentLoaded', function () {

            const dropdownToggle = document.querySelector('.select_dropdown_toggle span');
            const dropdownItems = document.querySelectorAll('.select_dropdown_list_item');
            const levelInput = document.querySelector('.current_level_1');

            // Default title
            document.title = 'Become a Member • Research Café';

            dropdownItems.forEach(item => {
                item.addEventListener('click', function () {

                    const value = this.getAttribute('data-value');
                    const text = this.querySelector('.main_line').innerText;

                    // Set button text
                    dropdownToggle.innerText = text;

                    // Set hidden/text input value
                    levelInput.value = value;

                    document.title = `Registering as ${text} • Research Café`;

                });
            });

        });


        // $('.select_dropdown_toggle').on('click', function(){
        //     $('.select_dropdown_list').toggleClass('active');
        // });
        // $('.select_dropdown_list_item').on('click', function(){
        //     var itemValue = $(this).data('value');
        //     console.log(itemValue);
        //     $('.select_dropdown_toggle .main_line').text($(this).text()).parent().attr('data-value', itemValue);
        //     $('.select_dropdown_list').toggleClass('active');
        // });

        $(document).ready(function(){
            // toggle dropdown
            $('.select_dropdown_toggle').on('click', function(e){
                e.stopPropagation();
                $('.select_dropdown_list').toggleClass('active');
            });

            // choose an item
            $('.select_dropdown_list_item').on('click', function(e){
                e.stopPropagation();
                var itemValue = $(this).data('value');
                var titleText = $(this).find('.main_line').text().trim();

                $('.select_dropdown_toggle span').text(titleText);
                $('.select_dropdown_toggle').attr('data-value', itemValue);
                $('.select_dropdown_list').removeClass('active');
            });

            // close when click outside
            $(document).on('click', function(){
                $('.select_dropdown_list').removeClass('active');
            });

            // close on escape
            $(document).on('keydown', function(e){
                if(e.key === "Escape"){
                $('.select_dropdown_list').removeClass('active');
                }
            });
        });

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
                    $(form).data('submitting', 0);

                    var msg="Request failed to process, try again later.";

                    if(res.responseJSON && res.responseJSON.msg){
                        msg=res.responseJSON.msg;
                    }

                    pop_up_msg(msg, 'error');
                    $('.btn-submit').prop('disabled', false);

                }

            });

        } //End of ajax form definition



        $(document).ready(function() {

            $('#cafe_email_form').on('submit', function(event){
                event.preventDefault();
                ajax_form(this, function(form, res){
                    if(res.data.already_exists == 'no'){
                        nextStep(1);
                        $("#request_email_step_2").html(res.data.req_email);

                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type_2').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );

                        $('#current_level_2').val(res.data.current_level);
                    }else{
                        $("#step1").addClass('d-none');
                        nextStep(2);
                        $('#request_email_step_3').html(res.data.req_email);
                        $("#request_email_hidden_3").val(res.data.req_email);
                        $('#current_level_3').val(res.data.current_level);

                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type_3').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );
                    }
                });
            });



            $('#email_verification_form').on('submit', function(event){
                event.preventDefault();
                ajax_form(this, function(form, res){
                    $("#step2").addClass('d-none');
                    nextStep(4);
                    $('#request_email_step_4').html(res.data.req_email);
                    $("#request_email_hidden_4").val(res.data.req_email);
                    $('#current_level_4').val(res.data.current_level);
                    var levelMap = {
                        1: 'Student',
                        2: 'PhD Applicant',
                        3: 'PhD Student',
                        4: 'Postdoctoral Researcher',
                        5: 'Academic Faculty',
                        6: 'Research Professional'
                    };

                    $('#user_type_4').html(
                        levelMap[res.data.current_level] ?? 'Unknown Member Type'
                    );

                });
            });


            $('#password_set_form').on('submit', function(event){
                event.preventDefault();
                ajax_form(this, function(form, res){
                    nextStep(5);
                    $('#request_email_step_5').html(res.data.req_email);
                    $('#request_email_hidden_5').val(res.data.req_email);
                    $("#request_pw_hidden_5").val(res.data.req_pw);
                    $('#current_level_5').val(res.data.current_level);
                    var levelMap = {
                        1: 'Student',
                        2: 'PhD Applicant',
                        3: 'PhD Student',
                        4: 'Postdoctoral Researcher',
                        5: 'Academic Faculty',
                        6: 'Research Professional'
                    };

                    $('#user_type_5').html(
                        levelMap[res.data.current_level] ?? 'Unknown Member Type'
                    );
                });
            });

            $('#existing_email_address_form').on('submit', function(event){
                event.preventDefault();

                var selectedOption = $('input[name="check_exists_email"]:checked').val();
                if (selectedOption == '2') {
                    var newEmail = $.trim($('#new_email').val() || '');
                    if (!newEmail) {
                        pop_up_msg('Please enter a new email address.', 'error');
                        $('#new_email').focus();
                        return;
                    }
                }

                ajax_form(this, function(form, res){
                    if(res.data.already_exists == 'yes'){
                        nextStep(3);
                        $('#request_email_step').html(res.data.req_email);
                        $('#request_email_hidden').val(res.data.req_email);
                        $('#request_email_step_v2').html(res.data.req_email);
                        $('#current_level').val(res.data.current_level);
                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );

                    }else if(res.data.already_exists == 'no'){
                        $("#step3").addClass('d-none');
                        nextStep(1);
                        $("#request_email_step_2").html(res.data.req_email);
                        $('#current_level_2').val(res.data.current_level);
                        $('#new_email').val('');
                        $('#new_email_wrap').addClass('d-none');
                        $('#new_email').prop('disabled', true);
                        $('input[name="check_exists_email"][value="1"]').prop('checked', true);
                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type_2').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );
                    }
                });
            });

            $(document).on('change', 'input[name="check_exists_email"]', function () {
                if ($(this).val() == '2') {
                    $('#new_email_wrap').removeClass('d-none');
                    $('#new_email').prop('disabled', false).focus();
                } else {
                    $('#new_email_wrap').addClass('d-none');
                    $('#new_email').prop('disabled', true).val('');
                }
            });

            $('#password_matching_check_form').on('submit', function(event){
                event.preventDefault();
                ajax_form(this, function(form, res){
                    if(res.data.already_exists == 'yes') {
                        $("#step4").addClass('d-none');
                        nextStep(5);
                        $('#request_email_step_5').html(res.data.req_email);
                        $('#request_email_hidden_5').val(res.data.req_email);
                        $("#request_pw_hidden_5").val(res.data.req_pw);
                        $('#current_level_5').val(res.data.current_level);
                        $('#given_name').val(res.data.first_name);
                        $('#family_name').val(res.data.last_name);
                        $('#birth_date').val(res.data.dob);
                        $('#nationality').val(res.data.nationality).trigger('change');
                        $('#current_location').val(res.data.current_location).trigger('change');
                        $('input[name="gender"][value="' + res.data.gender + '"]').prop('checked', true);
                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type_5').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );
                    }else if(res.data.already_exists == 'no'){
                        goToStep(3);
                        $('#request_email_step_3').html(res.data.req_email);
                        $("#request_email_hidden_3").val(res.data.req_email);
                        $('#current_level_3').val(res.data.current_level);
                        var levelMap = {
                            1: 'Student',
                            2: 'PhD Applicant',
                            3: 'PhD Student',
                            4: 'Postdoctoral Researcher',
                            5: 'Academic Faculty',
                            6: 'Research Professional'
                        };

                        $('#user_type_3').html(
                            levelMap[res.data.current_level] ?? 'Unknown Member Type'
                        );
                    }

                });
            });


            $('#cafe_information_form').on('submit', function(event){
                event.preventDefault();
                ajax_form(this, function(form, res){
                   //$("#step2").addClass('d-none');
                    nextStep(6);
                    $('#request_email_step_6').html(res.data.email);
                    $('#request_email_hidden_6').val(res.data.email);
                    $("#request_pw_hidden_6").val(res.data.password);
                    $('#current_level_6').val(res.data.current_level);
                    $('#first_name_6').val(res.data.first_name);
                    $('#user_name_6_1').html(res.data.first_name);
                    $('#last_name_6').val(res.data.last_name);
                    $('#user_name_6_2').html(res.data.last_name);
                    $('#nationality_6').val(res.data.nationality);
                    $('#current_location_6').val(res.data.current_location);
                    $('#present_location_6').html(res.data.pregent_location);
                    $('#dob_6').val(res.data.dob);
                    $('#gender_6').val(res.data.gender);

                    var levelMap = {
                        1: 'Student',
                        2: 'PhD Applicant',
                        3: 'PhD Student',
                        4: 'Postdoctoral Researcher',
                        5: 'Academic Faculty',
                        6: 'Research Professional'
                    };

                    $('#user_type_6').html(
                        levelMap[res.data.current_level] ?? 'Unknown Member Type'
                    );

                    if(res.data.current_level == 1){ // Student
                        $("#university").removeClass('d-none').attr('placeholder', 'Name of your institute');
                        $("#institute_country").removeClass('d-none');
                        //$("#joining_purpose_cafe").removeClass('d-none');
                        $("#advance_research_skill").removeClass('d-none');
                        $("#insights_and_guidance").removeClass('d-none');
                        $("#academic_level_2").removeClass('d-none');
                        $(".show_only_faculty").addClass('d-none');
                        var academicSelect = $('#academic_level_2');
                        var defaultOption = academicSelect.find('option:first');
                        defaultOption.text('Your current academic level');
                    }else if(res.data.current_level == 2){  // PhD Applicant
                        $("#PhD_Journey").removeClass('d-none');
                        $("#non_academic_career").removeClass('d-none');
                        $("#academic_level_2").removeClass('d-none');
                        $("#below_degree_hide_for_faculty").addClass('d-none');
                        $(".show_only_faculty").addClass('d-none');
                        var academicSelect = $('#academic_level_2');
                        var defaultOption = academicSelect.find('option:first');
                        defaultOption.text('Your highest academic level');
                    }else if(res.data.current_level == 3){ // PhD student)
                        $("#university").removeClass('d-none').attr('placeholder', 'Institute you are currently associated with');
                        $("#institute_country").removeClass('d-none');
                        $("#PhD_Journey").removeClass('d-none');
                        $("#academic_career").removeClass('d-none');
                        $("#non_academic_career").removeClass('d-none');
                        $("#academic_level_2").removeClass('d-none');
                        $("#below_degree_hide_for_faculty").addClass('d-none');
                        $(".show_only_faculty").addClass('d-none');
                        var academicSelect = $('#academic_level_2');
                        var defaultOption = academicSelect.find('option:first');
                        defaultOption.text('Your highest academic level');
                    }else if(res.data.current_level == 5){ // Academic Faculty
                        $("#university").removeClass('d-none').attr('placeholder', 'Institute you are currently associated with');
                        $("#institute_country").removeClass('d-none');
                        $("#insights_and_guidance").removeClass('d-none');
                        $("#academic_career").removeClass('d-none');
                        $("#non_academic_career").removeClass('d-none');
                        $("#academic_level_2").removeClass('d-none');
                        $("#below_degree_hide_for_faculty").addClass('d-none');
                        $("#designation").removeClass('d-none');
                    }else if(res.data.current_level == 4){ // Postdoctoral
                        $("#university").removeClass('d-none').attr('placeholder', 'Institute you are currently associated with');
                        $("#institute_country").removeClass('d-none');
                        $("#advance_freelancing_work").removeClass('d-none');
                        $("#freelancing_work").addClass('d-none');
                        $("#career_growth").removeClass('d-none');
                        $("#academic_level").removeClass('d-none');
                        $(".hide_for_post_doc").addClass('d-none');
                        $("#designation").removeClass('d-none');
                        var academicSelect = $('#academic_level');
                        var defaultOption = academicSelect.find('option:first');
                        defaultOption.text('Your highest academic level');
                    }else if(res.data.current_level == 6){ // professional
                        $("#university").removeClass('d-none').attr('placeholder', 'Institute you are currently associated with');
                        $("#institute_country").removeClass('d-none');
                        $("#insights_and_guidance").removeClass('d-none');
                        $("#advance_freelancing_work").removeClass('d-none');
                        $("#freelancing_work").addClass('d-none');
                        $("#career_growth").removeClass('d-none');
                        $("#academic_level").removeClass('d-none');
                        $("#designation").removeClass('d-none');
                        var academicSelect = $('#academic_level');
                        var defaultOption = academicSelect.find('option:first');
                        defaultOption.text('Your highest academic level');
                    }
                });
            });

            $(document).on('change', '.joining-purpose-others', function () {

                if ($(this).is(':checked') && $(this).val() == 9) {
                    $('#others_reaseons').removeClass('d-none').focus();
                } else {
                    $('#others_reaseons').addClass('d-none').val('');
                }

            });


            $('#onboard_cafe_form').on('submit', function(event){
                event.preventDefault();
                var $form = $(this);
                if ($form.data('submitting') === 1) {
                    return;
                }
                $form.data('submitting', 1);
                ajax_form(this, function(form, res){
                  window.location.href = "https://researchadmission.com/login";
                //   window.location.href = "http://research_applicant.test/login";
                }, {spinner: true});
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

            function togglePasswordVisibility(toggle) {
                var input = document.getElementById(toggle.getAttribute('data-target'));
                if (!input) return;

                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                toggle.classList.toggle('fi-rr-eye', !show);
                toggle.classList.toggle('fi-rr-eye-crossed', show);
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            }

            $(document).on('click', '.password-toggle', function() {
                togglePasswordVisibility(this);
            });

            $(document).on('keydown', '.password-toggle', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    togglePasswordVisibility(this);
                }
            });
        });

        $(".birth_date").flatpickr({
            dateFormat: 'd-m-Y',
            maxDate: "today"
        });


      </script>

      <script>
            const inputs = document.querySelectorAll('.otp_box input');

            inputs.forEach((input, index) => {
                input.addEventListener('input', () => {
                input.value = input.value.replace(/[^0-9]/g, ''); // Allow only digits
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                });

                input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
                });
            });
      </script>

      <script>

            function goToStep(stepNumber) {
                // Hide all steps
                const steps = document.querySelectorAll('.step');
                steps.forEach(step => {
                    step.classList.remove('active');
                });

                // Show the specific step
                const targetStep = document.getElementById('step' + stepNumber);
                if (targetStep) {
                    targetStep.classList.add('active');
                }
            }

            function nextStep(currentStep) {
                // Hide current step
                const current = document.getElementById('step' + currentStep);
                if (current) {
                    current.classList.remove('active');
                }

                // Show next step
                const next = document.getElementById('step' + (currentStep + 1));
                if (next) {
                    next.classList.add('active');
                }
            }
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
