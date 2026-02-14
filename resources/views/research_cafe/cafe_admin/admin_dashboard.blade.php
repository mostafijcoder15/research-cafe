@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Dashboard @endpush
@push('css')
<style>
    .white_box.top_flex_menu_box{
        padding: .95rem 1.15rem;
    }
    /* .white_box.top_flex_menu_box .col-md-3{
        padding: 0 0.15rem;
    } */
    .top_flex_menu {
        display: flex;
        width: 100%;
        gap: .35rem;
        padding: .5rem;
        border: 1px solid #afaad62e;
    }
    .top_flex_menu .left {
        width: 2.05rem;
    }
    .top_flex_menu .right {
        width: calc(100% - 2.05rem);
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #50519e;
    }
    .top_flex_menu .left .fi {
        background: #ddd2db;
        width: 2.05rem;
        height: 2.05rem;
        justify-content: center;
        align-items: center;
        display: flex;
        color: #50519e;
    }
    .top_flex_menu .right .sub_line {
        display: block;
        font-size: .825rem;
        font-weight: 300;
        color: #5e6266;
    }
    .top_flex_menu:hover{
        background: #ddd2db;
    }
    .top_flex_menu:hover .right{
        color: #f57629;
    }
    .top_flex_menu:hover .left .fi {
        background: #f57629;
        color: #fff;
    }
    .event_box .event_top .title{
        font-size: .95rem;
        font-weight: 600;
        color: #50519e;
        margin-bottom: .5rem;
        line-height: 1.25;
    }
    .event_box .event_top .title a{
        color: #50519e;
    }
    .event_box .event_top .title:hover a{
        color: #f57629;
    }
    .event_box .description, .event_box .bottom{
        border-top: 1px solid #d5cece82;
        padding-top: .5rem;
        margin-top: .75rem;
    }
    .event_box .bottom{
        border-top: 1px solid #c1b8b882;
    }
    .event_box .description .col_right_div{
        float: right;
        margin-right: 1rem;
    }
    .event_box .description .icon_line span {
        font-weight: 400;
    }
    .event_box .description .icon_line .fi{
        top: .125rem;
        position: relative;
    }
    .event_box .bottom .bottom_items, .event_box .event_top .top_items{
        display: flex;
    }
    .event_box .item{
        display: flex;
        width: 100%;
        gap: .5rem;
    }
    .event_box .item .left{
        width: 2rem;
    }
    .event_box .item .right{
        width: calc(100% - 2rem);
    }
    .event_box .item .left .fi{
        background: #e7e0e7;
        font-size: .85rem;
        width: 1.75rem;
        height: 1.75rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 30px;
        color: #50519e;
        display: block;
        margin-top: 0.25rem;
    }
    .event_box .bold_text{
        font-size: .825rem;
    }
    .event_box .event_top .left .host_logo{
        width: 1.75rem;
        height: 1.75rem;
        background: #fff;
        padding: .1rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
        margin-top: 0.25rem;
    }
    .event_box .event_top .left .host_logo img{
        border-radius: .375rem;
    }
    .event_box .event_top .left .fi{
        background: #fff;
        border: 1px solid #afaad62e;
    }
    .event_box .bottom .join_link{
        top: .1rem;
        position: relative;
        margin-left: .25rem;
        font-size: .75rem;
    }
    .event_box .bottom .col-md-4{
        text-align: right;
    }
    .event_box{
        position: relative;
        background: linear-gradient(180deg, #fafafe 30%, #ddd2db 70%);
    }
    .event_box .type_bdg{
        position: absolute;
        top: 1.25rem;
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
        right: 1.5rem;
    }
    .event_list{
        height: 12.75rem;
    }
    .event_list .flex_item {
        border: none;
        border-bottom: 1px solid #afaad62e;
        padding: .75rem 0;
    }
    .event_list .flex_item:first-child{
        padding-top: 0;
    }
    .event_list .flex_item:last-child{
        padding-bottom: 0;
        border-bottom: none;
    }
    .event_list .flex_item:hover {
        background: none;
    }
    .event_list .flex_item .light_text {
        font-size: .9rem;
        font-weight: 300;
    }
    .event_list .flex_item .online_icon, .event_list .flex_item .in_person_icon{
        position: relative;
        top: .1rem;
        font-size: .85rem;
        margin-right: .25rem;
    }
    .event_list .flex_item .right{
        width: 100%;
    }
    .event_list .flex_item .right .fi-rr-calendar-clock{
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }
    .research_course .card_box{
        padding: .75rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        color: #161c2d;
        min-height: 17.5rem;
    }
    .research_course.workshop .card_box{
        min-height: 17rem;
    }
    .research_course .card_box:hover{
        background: #afaad626;
    }
    .research_course .card_box .img_box img{
        border-radius: .375rem;
        width: 100%;
        aspect-ratio: 12/5;
        object-fit: cover;
    }
    .research_course .card_box .img_box .fees_bdg{
        position: absolute;
        top: 1.5rem;
        right: 2.25rem;
        font-weight: 600;
        background: #ddd2db85;
        color: #fff;
    }
    .research_course .card_box .university_box{
        display: flex;
        width: 100%;
        gap: .5rem;
        margin-bottom: .75rem;
    }
    .research_course .card_box .university_box .left {
        width: 2rem;
        height: 2rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad65e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
        line-height: 1rem;
    }
    .research_course .card_box .university_box .left img {
        border-radius: .375rem;
    }
    .research_course .card_box .university_box .right{
        width: calc(100% - 2rem);
        align-self: center;
        font-weight: 500;
        line-height: 1.2;
    }
    .research_course .card_box .university_box .right .light_text{
        font-weight: 300;
    }
    .research_course .card_box .title{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .research_course .card_box .learn_line{
        font-size: .85rem;
    }
    .research_course .card_box .bottom{
        line-height: 1.25;
    }
    .research_course .card_box .bottom .online_icon, .research_course .card_box .bottom .in_person_icon{
        position: relative;
        top: .2rem;
        font-size: .85rem;
    }
    .research_course .card_box .date_time .fi{
        color: #737578;
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }
    .research_course .card_box .bottom .review_line .star{
        font-weight: 400;
    }
    .research_course .card_box .bottom .review_line .star .fi{
        top: .1rem;
        position: relative;
    }
    .research_course .card_box .bottom .workshop_by {
        display: flex;
        width: 100%;
        gap: .5rem;
    }
    .research_course .card_box .bottom .workshop_by .left {
        width: 2rem;
        height: 2rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad65e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
        line-height: 1rem;
        margin-top: .15rem;
    }
    .research_course .card_box .bottom .workshop_by .left.icon {
        text-align: center;
        line-height: 1.65;
    }
    .research_course .card_box .bottom .workshop_by .left img {
        border-radius: .375rem;
    }
    .research_course .card_box .bottom .workshop_by .right{
        width: calc(100% - 2rem);
        align-self: center;
        font-weight: 500;
        line-height: 1.2;
    }
    .research_course .card_box .bottom .workshop_by .right .light_text {
        font-weight: 300;
    }
    .flex_item {
        display: flex;
        width: 100%;
        gap: .5rem;
        padding: .75rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
    }
    .flex_item .left {
        width: 2.05rem;
    }
    .flex_item .right {
        width: calc(100% - 2.05rem);
        align-self: center;
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .flex_item .left .fi {
        background: #afaad626;
        width: 2.05rem;
        height: 2.05rem;
        justify-content: center;
        align-items: center;
        display: flex;
        color: #585757;
        border-radius: .375rem;
    }
    .flex_item:hover{
        background: #afaad626;
    }
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
    }
    .white_box_title_sub{
        margin-left: 1.175rem;
    }

    /* .split_part .white_box {
        background: #17a2b81a;
    } */
    .split_part .part_inner {
        height: 17rem;
        margin-top: 1.5rem;
    }
    .split_part .part_inner .flex_item {
        background: #fff;
        margin-bottom: .5rem;
    }
    .split_part .part_inner .flex_item .light_text {
        font-size: .9rem;
        font-weight: 300;
    }
    .split_part .part_inner .flex_item .light_text .fi {
        color: #737578;
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }
    .split_part .part_inner .flex_item .left img {
        width: 2rem;
        border-radius: .375rem;
        margin-top: .15rem;
    }
    .split_part .last_coll .part_inner{
        height: 5.075rem;
    }
    .split_part .admission_fair .part_inner .flex_item{
        border: none;
        border-bottom: 1px solid #afaad62e;
        border-radius: 0;
        padding: .75rem 0;
    }
    .split_part .admission_fair .part_inner .flex_item:first-child{
        padding-top: 0;
    }
    .split_part .admission_fair .part_inner .flex_item:last-child{
        padding-bottom: 0;
        border-bottom: none;
    }
    .cafe_premium .row .col-md-4 .cafe_box {
        /* padding: 1rem;
        border-radius: 0.375rem;
        min-height: 11.6rem;
        border: 1px solid #afaad62e; */
    }
    .cafe_premium .row .col-md-4 .cafe_box img {
        width: 100%;
        aspect-ratio: 10 / 6;
        object-fit: cover;
        border-radius: 0.375rem
    }
    .cafe_premium .cafe_box .cafe_title {
        display: flex;
        width: 100%;
        gap: 10px;
        align-items: center;
    }
    .cafe_premium .cafe_box .cafe_title .left {
        width: 2.05rem;
    }
    .cafe_premium .cafe_box .cafe_title .left .fi {
        background: #afaad626;
        width: 2.05rem;
        height: 2.05rem;
        border-radius: .375rem;
        color: #585757;
        border: 1px solid #afaad62e;
        justify-content: center;
        align-items: center;
        display: flex;
        margin-top: -.9rem;
    }
    .cafe_premium .cafe_box .cafe_title .right {
        width: calc(100% - 2.05rem);
        align-self: center;
    }
    .cafe_premium .cafe_box .cafe_title .right .main_line {
        font-size: 0.875rem;
        font-weight: 600;
        color: #585757;
        margin-bottom: -.3rem;
    }
    .cafe_premium .cafe_box .cafe_title .right .light_text {
        font-size: .8rem;
    }
    .cafe_premium .row .col-md-4 .cafe_box .cafe_text {
        min-height: 4rem;
        margin-bottom: .5rem;
    }
    .cafe_premium .cafe_box .gen_btn_sm {
        position: absolute;
        bottom: 1rem;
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
    .ask_question_answer_box .box_inner {
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .8rem;
        background: #afaad659;
        display: flex;
        margin-top: 1rem;
    }
    .ask_question_answer_box .box_inner .left {
        width: 1.5rem;
        padding-top: .175rem;
    }
    .ask_question_answer_box .box_inner .right {
        width: calc(100% - 1.5rem);
        align-self: center;
        line-height: 1.3;
        font-weight: 400;
    }
    .ask_question_answer_box .box_inner .right .bold_text.text-info {
        margin-top: .15rem;
    }
    .ask_question_answer_box .box_inner .right .bold_text{
        font-weight: 700;
        color: #737578;
    }
    .ask_question_answer_box .box_inner .right .see_reply{
        text-decoration: underline;
        cursor: pointer;
    }
    .ask_question_answer_box .box_inner .right .bold_text.text-info .light_text {
        font-weight: 300;
    }
    .ask_question_form .inner{
        display: flex;
        width: 100%;
        margin-top: 1rem;
        background: #f3f2f9;
        padding: 1rem;
        border-radius: .375rem;
    }
    .ask_question_form .inner .left{
        width: calc(100% - 9rem);
        padding-right: 1.5rem;
    }
    .ask_question_form .inner .right{
        width: 9rem;
        align-self: center;
    }
    .ask_question_form .icon_line .fi{
        top: .125rem;
        position: relative;
        color: #737578ab;
    }
    .text_btn{
        font-weight: 600;
        color: #50519e;
    }
    .text_btn:hover{
        color: #f57629;
    }
    .text_btn .fi{
        position: relative;
        top: .2rem;
    }

    .custom_popup {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.9); /* Full-screen dark background */
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        display: none;
    }
    .custom_popup.show {
        display: flex;
    }
    .custom_popup .inner {
        width: 100%;
        max-width: 750px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        animation: fadeIn 0.3s ease;
        background: #fff;
        overflow: visible !important;
    }
    .custom_popup .inner{
        position: relative;
        min-height: 31rem;
    }
    .custom_popup .inner .cancel_btn{
        position: absolute;
        right: 0.25rem;
        top: .75rem;
        border-radius: 50%;
        padding: 0;
        font-size: .7rem;
        background: #372580;
        color: #fff;
        border-color: transparent;
        width: 1.75rem;
        height: 1.75rem;
        padding: 0;
        line-height: 1.75rem;
    }
    .custom_popup .inner .cancel_btn:hover{
        border-color: #372580;
        color: #372580;
        background: #fff;
    }
    .msg_box{
        background: #afaad659;
        border-radius: .375rem;
        padding: .75rem 1rem;
        display: flex;
        width: 100%;
        margin-bottom: 1.5rem;
        gap: 0.85rem;
        margin-top: -1.5rem;
    }
    .msg_box .left .fi-rr-hand-wave {
        display: inline-block;
        transform-origin: 70% 70%;
        animation: wave-hand 1.6s infinite;
        font-size: 1.5rem;
        color: #50519e;
        top: .35rem;
        position: relative;
    }
    @keyframes wave-hand {
        0% { transform: rotate(0deg); }
        10% { transform: rotate(14deg); }
        20% { transform: rotate(-8deg); }
        30% { transform: rotate(14deg); }
        40% { transform: rotate(-4deg); }
        50% { transform: rotate(10deg); }
        60% { transform: rotate(0deg); }
        100% { transform: rotate(0deg); }
    }
    .msg_box .right .main_line {
        font-weight: 500;
        color: #50519e;
    }
    .ask_question_answer .inner{
        margin-top: 1rem;
        background: #f3f2f9;
        padding: 1rem;
        border-radius: .375rem;
    }
    .ask_question_answer .inner .item{
        display: flex;
        width: 100%;
        gap: .75rem;
    }
    .ask_question_answer .inner .item .left{
        width: 2rem;
        height: 2rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad65e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
        margin-top: .15rem;
        text-align: center;
        line-height: 1.8;
    }
    .ask_question_answer .inner .item .right{
        width: calc(100% - 2rem);
        align-self: center;
    }
    .ask_question_answer .inner .item.question .right .question_line{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .ask_question_answer .inner .item.answer .left{
        visibility: hidden;
    }
    .ask_question_answer .inner .item.answer .right{
        border-top: 1px solid #dbdbdb;
        padding-top: .25rem;
    }
    .ask_question_answer .inner .item .right .light_text .fi{
        position: relative;
        top: .125rem;
        margin-right: .25rem;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="msg_box">
                    <div class="left">
                        <i class="fi fi-rr-hand-wave"></i>
                    </div>
                    <div class="right">
                        <span class="main_line">Welcome to your Research Café community,
                            @if(Auth::guard('researchcafe')->check())
                                {{ Auth::guard('researchcafe')->user()->first_name }} {{ Auth::guard('researchcafe')->user()->last_name }}
                            @endif
                            @if(Auth::guard('admin')->check())
                                {{ Auth::guard('admin')->user()->name }}
                            @endif
                            !
                        </span>
                        <span class="d-block">We’re on a mission to learn, practice, and share research skills together around the world. Thank you for being part of our community.</span>
                    </div>
                </div>
                <div class="white_box top_flex_menu_box">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="javacript:void()" class="ask_question">
                                <div class="top_flex_menu">
                                    <div class="left">
                                        <i class="fi fi-rr-message-question"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Have a query on Research?</span>
                                        Ask a Question
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="top_flex_menu">
                                    <div class="left">
                                        <i class="fi fi-rr-time-twenty-four"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Need professional support?</span>
                                        Book a Service
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="top_flex_menu">
                                    <div class="left">
                                        <i class="fi fi-rr-people-network-partner"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Need guidance from faculty?</span>
                                        Consult a Mentor
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="top_flex_menu">
                                    <div class="left">
                                        <i class="fi fi-rr-meeting"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Get support from a PhD student</span>
                                        Consult a Peer
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-12 ask_question_answer_box">
                            <div class="box_inner">
                                <div class="left">
                                    <i class="fi fi-rr-message-question"></i>
                                </div>
                                <div class="right">
                                    <span class="bold_text mb-2 d-block text-info">You asked the following question <span class="light_text">on 13 Dec 2025, 4:45 PM</span></span>
                                    <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur earum sequi quam tempore explicabo harum?</p>
                                    {{-- <p class="mb-0 light_text">Your question is awaiting an answer</p>
                                    <p class="mb-0 light_text"><span class="bold_text">John Doe</span> from <span class="bold_text">Aston University</span> has answered your question. <span class="see_reply">See the reply.</span></p> --}}
                                    <p class="mb-0 light_text"><span class="bold_text">John Doe</span> from <span class="bold_text">Aston University</span> and 2 others have answered your question. <span class="see_reply">See all replies.</span></p>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-md-12 ask_question_answer">
                            <div class="inner">
                                <div class="item question mb-2">
                                    <div class="left">
                                        <i class="fi fi-rr-message-question"></i>
                                    </div>
                                    <div class="right">
                                        <div class="question_line mb-1">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur earum sequi quam tempore explicabo harum?
                                        </div>
                                        <span class="light_text">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Dec 2025, 4:45 PM
                                        </span>
                                    </div>
                                </div>
                                <div class="item answer">
                                    <div class="left">
                                        <i class="fi fi-rr-answer-alt"></i>
                                    </div>
                                    <div class="right">
                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Voluptates asperiores beatae repellat hic minima, vero illum aliquam nihil. Laboriosam quas in maiores repellendus quia ex?
                                        <span class="light_text d-block mt-1">
                                            <span data-tooltip="Comments by">
                                                <i class="fi fi-rr-user"></i>
                                                John Doe, Aston University, United Kingdom
                                            </span>
                                            <span class="ms-3">
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-md-12 ask_question_form">
                            <div class="inner">
                                <div class="left">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" placeholder="If you have any research related questions, please submit them. An expert will review and responed">
                                        </div>
                                        <div class="col-md-3">
                                            <select name="" class="form-control" id="">
                                                <option value="" selected disabled>Select one</option>
                                                <option value="">Opt one</option>
                                                <option value="">Opt two</option>
                                                <option value="">Opt three</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="right">
                                    <button type="button" class="btn gen_btn_cl ask_question_form_close">Cancel</button>
                                    <button type="button" class="btn gen_btn">Submit</button>
                                </div>
                            </div>
                            <span class="icon_line d-block mt-2 light_text">
                                <i class="fi fi-rr-square-info me-1"></i>
                                Limit 1 Question's monthly
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @if($latestEvent && !empty($latestEvent))
                <div class="col-md-8">
                    <div class="white_box event_box">
                        <span class="simpl_bdg type_bdg">Event</span>
                        <div class="event_top">
                            <div class="title"><a href="{{ url('/admin/event-details-new/'. $latestEvent->id) }}">{{ $latestEvent->title }}</a></div>
                            {{-- <div class="left">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="bold_text me-1">
                                            <i class="fi fi-rr-clock me-1"></i>
                                            13 Dec 2025, 4:45 PM
                                        </span>
                                        <span class="text-warning">(14 days left)</span>
                                        <br>
                                        <span>Format: Online / Face-to-Face</span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <i>Registration Deadline: 10 Dec 2025</i>
                                    </div>
                                </div>
                            </div>
                            <div class="right">
                                <div class="host_logo">
                                    <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                </div>
                            </div> --}}
                            <div class="top_items">
                                @if($latestEvent->host_member_id || $latestEvent->host_company_id)
                                    <div class="item">
                                        <div class="left">
                                            <div class="host_logo">
                                                <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                            </div>
                                        </div>

                                        <div class="right">
                                            <span class="light_text">Hosted By </span>
                                            <span class="bold_text d-block">
                                                @if($latestEvent->host_member_id)
                                                    {{ optional($latestEvent->hostMember)->first_name }}
                                                    {{ optional($latestEvent->hostMember)->last_name }}

                                                @elseif($latestEvent->host_company_id)
                                                    {{ optional($latestEvent->hostMember)->first_name }}
                                                    {{ optional($latestEvent->hostMember)->last_name }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endif
                                <div class="item">
                                    <div class="left">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div class="right">
                                        <span class="light_text">Date </span>
                                        <span class="bold_text d-block">
                                            <span class="light_text">
                                                {{ $latestEvent->start_date ?  date('d M Y', strtotime($latestEvent->start_date)) : ''}}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="left">
                                        <i class="fi fi-rr-clock"></i>
                                    </div>
                                    <div class="right">
                                        <span class="light_text">Time </span>
                                        <span class="bold_text d-block">
                                            <span class="light_text">
                                                {{ utc_to_ltz($latestEvent->start_time, 'g:i A', local_tz($adminUser)) }} - {{ utc_to_ltz($latestEvent->end_time, 'g:i A', local_tz($adminUser)) }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="description">
                            <span>{{ $latestEvent->summary }}</span>
                            {{-- <div class="row my-2">
                                <div class="col-md-12">
                                    <span class="light_text">Seassion Speakers: </span>
                                    <span class="bold_text">John Doe, Mark Royel, Jemi Anderson</span>
                                </div>
                            </div> --}}
                            <div class="row my-3">
                                <div class="col-md-6">
                                    @if($latestEvent->languages && $latestEvent->languages->isNotEmpty())
                                        <span class="icon_line d-block mb-1">
                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                            <span>Taught in:</span> {{ $latestEvent->languages->pluck('language')->implode(', ') ?? ''}}
                                        </span>
                                    @endif
                                    @if($latestEvent->audiences && $latestEvent->audiences->isNotEmpty())
                                        <span class="icon_line d-block">
                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                            <span>Suitable for:</span>
                                            @php
                                            $audienceList = [
                                                1 => 'Student',
                                                2 => 'PhD Applicant',
                                                3 => 'PhD Candidate',
                                                4 => 'Post Doctoral Researcher',
                                                5 => 'Academic Faculty',
                                                6 => 'Research Professional',
                                            ];
                                        @endphp

                                        {{
                                            $latestEvent->audiences
                                                ->pluck('audience')
                                                ->map(fn ($id) => $audienceList[$id] ?? '')
                                                ->implode(', ')
                                        }}
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="col_right_div">
                                        <span class="icon_line d-block mb-1">
                                            @if($latestEvent->certificate_completion == 1)
                                                <i class="fi fi-rr-shield-trust me-1"></i>
                                                {{ 'Certificate of Completion' }}
                                            @endif
                                            @if($latestEvent->certificate_participation == 1)
                                                <i class="fi fi-rr-shield-trust me-1"></i>
                                                {{ 'Certificate of Participation' }}
                                            @endif
                                        </span>
                                        @if($latestEvent->level)
                                            <span class="icon_line d-block">
                                                <i class="fi fi-rr-shield-trust me-1"></i>
                                                <span>Level:</span>
                                                @if($latestEvent->level == 'beginner')
                                                    Beginner
                                                @elseif($latestEvent->level == 'intermediate')
                                                    Intermediate
                                                @elseif($latestEvent->level == 'advanced')
                                                    Advanced
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="row my-2">
                                <div class="col-md-9">
                                    <span class="icon_line d-block mb-1">
                                        <i class="fi fi-rr-square-info me-1"></i>
                                        Available for Bangladeshi members only
                                    </span>
                                    <span class="icon_line d-block">
                                        <i class="fi fi-rr-calendar me-1"></i>
                                        <i>Registration Deadline: 10 Dec 2025</i>
                                    </span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <span class="light_text">Taught in: </span>
                                    Bangla
                                </div>
                            </div> --}}
                        </div>
                        <div class="bottom">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="bottom_items">
                                        <div class="item">
                                            <div class="left">
                                                @if($latestEvent->session_format == 'online')
                                                    <i class="fi fi-rr-video-camera-alt"></i>
                                                @endif
                                                @if($latestEvent->session_format == 'in_person')
                                                    <i class="fi fi-rr-marker in_person_icon"></i>
                                                @endif
                                            </div>

                                            @if($latestEvent->session_format)
                                                <div class="right">
                                                    <span class="light_text">Session Format </span>
                                                    <span class="bold_text d-block">
                                                        @if($latestEvent->session_format == 'online')
                                                            <span class="light_text">Online</span>
                                                        @endif
                                                        @if($latestEvent->session_format == 'in_person')
                                                            <span class="light_text">In Person</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        {{-- <div class="item">
                                            <div class="left">
                                                <i class="fi fi-rr-video-camera-alt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Online </span>
                                                <span class="bold_text d-block">
                                                    Join Now
                                                    <a href="javascript:void()" class="join_link" target="__blank">
                                                        <i class="fi fi-rr-link-alt"></i>
                                                    </a>
                                                </span>
                                            </div>
                                        </div> --}}
                                        {{-- <div class="item">
                                            <div class="left">
                                                <i class="fi fi-rr-street-view"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Face-to-Face </span>
                                                <span class="bold_text d-block">Aston University</span>
                                            </div>
                                        </div> --}}
                                        @if($latestEvent->admission_currency && $latestEvent->admission_amount)
                                            <div class="item ms-1">
                                                <div class="left">
                                                    <i class="fi fi-rr-fee-receipt"></i>
                                                </div>
                                                <div class="right">
                                                    <span class="light_text">Admission Fees </span>
                                                    <span class="bold_text d-block">
                                                        {{ $latestEvent->admission_currency ?? ''}} {{ number_format($latestEvent->admission_amount ?? 0) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ url('admin/reserve-a-seat') }}" type="button" class="btn gen_btn mt-3">Reserve a Seat</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($upcomingEvents->count() > 0)
                <div class="col-md-4">
                    <div class="white_box">
                        <h6 class="white_box_title">
                            <i class="fi fi-rr-calendar-image"></i>
                            Upcoming Event
                        </h6>
                        <div class="event_list scroll_bar">
                            @forelse($upcomingEvents as $event)
                                <div class="flex_item">
                                    {{-- <div class="left">
                                        <i class="fi fi-rr-calendar-image"></i>
                                    </div> --}}
                                    <div class="right">
                                        <div class="bold_text mb-1">{{ $event->title }}</div>
                                        <span class="light_text">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            {{ $event->start_date ?  date('d M Y', strtotime($event->start_date)) : ''}}
                                        </span> <br>
                                        <span class="light_text">
                                           @if($event->session_format == 'online')
                                                <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                                Online
                                            @endif
                                            @if($event->session_format == 'in_person')
                                                <i class="fi fi-rr-marker in_person_icon"></i>
                                                In Person
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-end mt-1">
                            <a href="{{ url('admin/all-event') }}" type="button" class="text_btn">
                                View More
                                <i class="fi fi-rr-arrow-small-right ms-1"></i>
                            </a>
                            {{-- <a href="{{ url('/all-event') }}" type="button" class="btn gen_btn">View More</a> --}}
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-12 mt-4 research_course">
                <div class="white_box">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-department"></i>
                                Research Skill Development Courses
                            </h6>
                            <span class="light_text d-block mb-3 white_box_title_sub">Offered by academics and expert</span>
                        </div>
                        <div class="col-md-4 text-end">
                            {{-- <a href="{{ url('/all-course') }}" type="button" class="btn gen_btn mb-3">View More</a> --}}
                            <a href="{{ url('admin/all-course') }}" type="button" class="text_btn mb-3">
                                View More
                                <i class="fi fi-rr-arrow-small-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        @if($eventCourses->count() > 0)
                            @foreach($eventCourses as $course)
                                <div class="col-md-3">
                                    <a href="javacript:void()">
                                        <div class="card_box">
                                            <div class="img_box mb-3">
                                                <span class="simpl_bdg fees_bdg">
                                                    @if($course->admission_currency && $course->admission_amount)
                                                        {{ $course->admission_currency }} {{ $course->admission_amount }}
                                                    @else
                                                        Free
                                                    @endif
                                                </span>
                                                <img src="{{ asset('web/images/ra-course.png') }}" class="img-fluid" alt="">
                                            </div>
                                            @if($course->host_member_id || $course->host_company_id)
                                                <div class="university_box">
                                                    <div class="left">
                                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                    </div>
                                                    <div class="right light_text">
                                                        <div class="light_text">Offered By</div>
                                                        @if(!empty($course->host_member_id))
                                                            {{ $course->hostMember->first_name ?? '' }} {{ $course->hostMember->last_name ?? '' }}
                                                        @elseif(!empty($course->host_company_id))
                                                            {{ $course->hostCompany->first_name ?? '' }} {{ $course->hostCompany->last_name ?? '' }}
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="title mb-3 mt-3">{{ $course->title }}</div>
                                            @if($course->learnings && $course->learnings->isNotEmpty())
                                                <span class="bold_text learn_line">What you will learn: </span>
                                                <span>{{ $course->learnings->pluck('learning')->implode(', ') }}</span>
                                            @endif
                                            <div class="bottom mt-2">
                                                <div class="my-3 date_time">
                                                    <div>
                                                        <i class="fi fi-rr-calendar-clock"></i>
                                                        {{ $course->start_date ?  date('d M Y', strtotime($course->start_date)) : ''}},
                                                        {{ utc_to_ltz($course->start_time, 'g:i A', local_tz($adminUser)) }}
                                                    </div>
                                                    @if($course->venue_city || $course->venue_country)
                                                    <div>
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $course->venue_city }}, {{ $course->venue_country }}
                                                    </div>
                                                    @endif
                                                </div>


                                                <div class="bold_text">
                                                    @php
                                                        $start = \Carbon\Carbon::parse($course->start_date.' '.$course->start_time);
                                                        $end = \Carbon\Carbon::parse($course->end_date.' '.$course->end_time);
                                                        $now = \Carbon\Carbon::now();
                                                    @endphp

                                                    @if($now->greaterThan($end))
                                                        Event ended
                                                    @else
                                                        @php
                                                            $totalMinutes = $start->diffInMinutes($end);
                                                            $hours = intdiv($totalMinutes, 60);
                                                            $minutes = $totalMinutes % 60;
                                                        @endphp
                                                        {{ $hours }} Hours @if($minutes > 0) {{ $minutes }} mins @endif
                                                    @endif

                                                    @if($course->session_format == 'online')
                                                        <span class="mx-1">&bull;</span>
                                                        <i class="fi fi-rr-video-camera-alt online_icon" data-tooltip="Online"></i>
                                                    @endif
                                                    @if($course->session_format == 'in_person')
                                                        <span class="mx-1">&bull;</span>
                                                        <i class="fi fi-rr-video-camera-alt online_icon" data-tooltip="In Person"></i>
                                                    @endif

                                                    @if($course->registration_deadline)
                                                        @php
                                                            $deadlineDateTime = $course->registration_deadline . ' ' . $course->registration_deadline_time;

                                                            $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                            $now = \Carbon\Carbon::now();

                                                            $daysRemaining  = $now->diffInDays($deadline, false);
                                                        @endphp
                                                        <span class="mx-1">&bull;</span>
                                                        @if($deadline->isFuture())
                                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                        @elseif($deadline->isToday())
                                                            Deadline is today
                                                        @else
                                                            Registration closed
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @endif
                        {{-- <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">Free</span>
                                        <img src="{{ asset('web/images/ra-course.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="university_box">
                                        <div class="left">
                                            <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                        <div class="right light_text">
                                            <div class="light_text">Offered By</div>
                                            Boston University
                                        </div>
                                    </div>
                                    <div class="title mb-3 mt-3">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="my-3 date_time">
                                            <div>
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </div>
                                            <div>
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Massachusetts, United States
                                            </div>
                                        </div>
                                        <div class="bold_text">
                                            2 Hours
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-marker in_person_icon" data-tooltip="In Person"></i>
                                            <span class="mx-1">&bull;</span>
                                            12 days left
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">£50</span>
                                        <img src="{{ asset('web/images/ra-course.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="university_box">
                                        <div class="left">
                                            <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                        <div class="right light_text">
                                            <div class="light_text">Offered By</div>
                                            Boston University
                                        </div>
                                    </div>
                                    <div class="title mb-3 mt-3">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="my-3 date_time">
                                            <div>
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </div>
                                            <div>
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Massachusetts, United States
                                            </div>
                                        </div>
                                        <div class="bold_text">
                                            2 Hours
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-video-camera-alt online_icon" data-tooltip="Online"></i>
                                            <span class="mx-1">&bull;</span>
                                            12 days left
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">£50</span>
                                        <img src="{{ asset('web/images/ra-course.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="university_box">
                                        <div class="left">
                                            <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                        <div class="right light_text">
                                            <div class="light_text">Offered By</div>
                                            Boston University
                                        </div>
                                    </div>
                                    <div class="title mb-3 mt-3">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="my-3 date_time">
                                            <div>
                                                <i class="fi fi-rr-calendar-clock"></i>
                                                13 Dec 2025, 4:45 PM
                                            </div>
                                            <div>
                                                <i class="fi fi-rr-land-layer-location"></i>
                                                Massachusetts, United States
                                            </div>
                                        </div>
                                        <div class="bold_text">
                                            2 Hours
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-marker in_person_icon" data-tooltip="In Person"></i>
                                            <span class="mx-1">&bull;</span>
                                            12 days left
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-4 research_course workshop">
                <div class="white_box">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-calendar-image"></i>
                                Workshop
                            </h6>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ url('/all-workshop') }}" type="button" class="text_btn mb-3">
                                View More
                                <i class="fi fi-rr-arrow-small-right ms-1"></i>
                            </a>
                            {{-- <a href="{{ url('/all-workshop') }}" type="button" class="btn gen_btn mb-3">View More</a> --}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                {{-- <div class="card_box">
                                    <div class="university_box mt-0">
                                        <div class="left">
                                            <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                        <div class="right light_text">
                                            <span class="bold_text d-block">Host</span>
                                            Boston University
                                        </div>
                                    </div>
                                    <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                    <div class="bottom">
                                        <div class="bold_text">
                                            Beginner
                                            <span class="mx-1">&bull;</span>
                                            <span class="simpl_bdg">Online</span>
                                            <span class="mx-1">&bull;</span>
                                            2 Hours
                                        </div>
                                        <div class="light_text mt-3">Session Speaker</div>
                                        <div class="speaker">John Doe</div>
                                        <div>Consultant</div>
                                        <div>Nutinghum University</div>
                                    </div>
                                </div> --}}
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">£50</span>
                                        <img src="{{ asset('web/images/workshop.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <div class="mb-3 date_time">
                                        <div>
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Dec 2025, 4:45 PM
                                        </div>
                                        <div>
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="bold_text">
                                            Beginner
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-video-camera-alt online_icon" data-tooltip="Online"></i>
                                            <span class="mx-1">&bull;</span>
                                            2 Hours
                                        </div>
                                        <div class="workshop_by mt-3">
                                            <div class="left">
                                                <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="Logo">
                                            </div>
                                            {{-- <div class="left icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div> --}}
                                            <div class="right light_text">
                                                <div class="light_text">Workshop by</div>
                                                <div class="speaker">Research Admission</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">£50</span>
                                        <img src="{{ asset('web/images/workshop.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <div class="mb-3 date_time">
                                        <div>
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Dec 2025, 4:45 PM
                                        </div>
                                        <div>
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="bold_text">
                                            Beginner
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-marker in_person_icon" data-tooltip="In Person"></i>
                                            <span class="mx-1">&bull;</span>
                                            2 Hours
                                        </div>
                                        <div class="workshop_by mt-3">
                                            <div class="left icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <div class="right light_text">
                                                <div class="light_text">Workshop by</div>
                                                <div class="speaker">Research Admission</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">Free</span>
                                        <img src="{{ asset('web/images/workshop.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <div class="mb-3 date_time">
                                        <div>
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Dec 2025, 4:45 PM
                                        </div>
                                        <div>
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="bold_text">
                                            Beginner
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-video-camera-alt online_icon" data-tooltip="Online"></i>
                                            <span class="mx-1">&bull;</span>
                                            2 Hours
                                        </div>
                                        <div class="workshop_by mt-3">
                                            <div class="left">
                                                <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="Logo">
                                            </div>
                                            <div class="right light_text">
                                                <div class="light_text">Workshop by</div>
                                                <div class="speaker">Research Admission</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="card_box">
                                    <div class="img_box mb-3">
                                        <span class="simpl_bdg fees_bdg">£50</span>
                                        <img src="{{ asset('web/images/workshop.png') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                    <div class="mb-3 date_time">
                                        <div>
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Dec 2025, 4:45 PM
                                        </div>
                                        <div>
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Massachusetts, United States
                                        </div>
                                    </div>
                                    <span class="bold_text learn_line">What you will learn: </span>
                                    <span>Lorem Ipsum, variations of passages, looked up one, Various versions</span>
                                    <div class="bottom mt-2">
                                        <div class="bold_text">
                                            Beginner
                                            <span class="mx-1">&bull;</span>
                                            <i class="fi fi-rr-marker in_person_icon" data-tooltip="In Person"></i>
                                            <span class="mx-1">&bull;</span>
                                            2 Hours
                                        </div>
                                        <div class="workshop_by mt-3">
                                            <div class="left icon">
                                                <i class="fi fi-rr-user"></i>
                                            </div>
                                            <div class="right light_text">
                                                <div class="light_text">Workshop by</div>
                                                <div class="speaker">Research Admission</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-4 split_part">
                <div class="row">
                    <div class="col-md-4 admission_fair">
                        <div class="white_box">
                            <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-calendar-image"></i>
                                Admission Fair
                            </h6>
                            <div class="part_inner scroll_bar">
                                <div class="flex_item">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="bold_text">Admission Fair 2025</div>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Feb 2025 - 10.00am to 5.00pm
                                        </span>
                                    </div>
                                </div>
                                <div class="flex_item">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="bold_text">Admission Fair 2025</div>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Feb 2025 - 10.00am to 5.00pm
                                        </span>
                                    </div>
                                </div>
                                <div class="flex_item">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="bold_text">Admission Fair 2025</div>
                                        <span class="light_text">
                                            <i class="fi fi-rr-land-layer-location"></i>
                                            Dhaka, Bangladesh
                                        </span> <br>
                                        <span class="light_text">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Feb 2025 - 10.00am to 5.00pm
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="white_box">
                            <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-calendar-image"></i>
                                ResearchCon Student
                            </h6>
                            <div class="part_inner scroll_bar">
                                <div class="no_info_box">
                                    No Event available
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 last_coll">
                        <div class="white_box">
                            <h6 class="white_box_title mb-0">
                                <i class="fi fi-rr-population-globe"></i>
                                Join our Community in your country
                            </h6>
                            <div class="part_inner scroll_bar">
                                <div class="flex_item">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="bold_text">United Kingdom</div>
                                        <span class="light_text">150 Members</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="white_box mt-3">
                            <h6 class="white_box_title">
                                <i class="fi fi-rr-users-medical"></i>
                                We're already on your campus - Join us!
                            </h6>
                            <div class="part_inner scroll_bar">
                                <div class="flex_item">
                                    <div class="left">
                                        <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="right">
                                        <div class="bold_text">Dhaka University</div>
                                        <span class="light_text">10 Members</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-4">
                <div class="white_box cafe_premium">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="cafe_box">
                                <img src="{{ asset('web/images/cafe-supervisor-banner.png') }}" class="img-fluid" alt="">
                                {{-- <div class="cafe_title">
                                    <div class="left">
                                        <i class="fi fi-rr-mug-hot-alt"></i>
                                    </div>
                                    <div class="right">
                                        <span class="main_line">Channel</span>
                                        <span class="light_text d-block mb-3">Lorem ipsum dolor sit amet.</span>
                                    </div>
                                </div>
                                <div class="cafe_text">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe voluptate reprehenderit placeat, tempora cum hic.
                                </div>
                                <a href="javascript:void()" class="btn gen_btn_sm" target="__blank">Learn More</a> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="cafe_box">
                                <img src="{{ asset('web/images/cafe-intern-banner.png') }}" class="img-fluid" alt="">
                                {{-- <div class="cafe_title">
                                    <div class="left">
                                        <i class="fi fi-rr-user"></i>
                                    </div>
                                    <div class="right">
                                        <span class="main_line">Internship</span>
                                        <span class="light_text d-block mb-3">Lorem ipsum dolor sit amet.</span>
                                    </div>
                                </div>
                                <div class="cafe_text">
                                    3-Month Internships with PhD Mentors — For Research Café Members Only.
                                </div>
                                <a href="javascript:void()" class="btn gen_btn_sm" target="__blank">Learn More</a> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="cafe_box">
                                <img src="{{ asset('web/images/cafe-freelance-banner.png') }}" class="img-fluid" alt="">
                                {{-- <div class="cafe_title">
                                    <div class="left">
                                        <i class="fi fi-rr-calendar-day"></i>
                                    </div>
                                    <div class="right">
                                        <span class="main_line">Freelancing</span>
                                        <span class="light_text d-block mb-3">Lorem ipsum dolor sit amet.</span>
                                    </div>
                                </div>
                                <div class="cafe_text">
                                    We are launching freelance opportunities for qualified professionals seeking part-time or full-time research assignments, available exclusively to Research Café Members.
                                </div>
                                <button class="btn gen_btn_sm" type="button">Coming soon</button> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="custom_popup" id="reserveSeat">
    <div class="inner">
        <div class="row">
            <div class="col-md-12">
                <h5>Popup here</h5>
            </div>
        </div>
        <button type="button" class="btn gen_btn_cl cancel_btn">
            <i class="fi fi-rr-cross"></i>
        </button>
    </div>
</div>

@endsection

@push('js')
<script>

    $(document).ready(function(){

        $('.call_custom_pop').on('click', function(){
            $('.custom_popup').addClass('show');
        });

        // Close modal on cancel button click
        $(document).on('click', '.cancel_btn', function(){
            $(this).closest('.custom_popup').removeClass('show');
        });

        // Optional: Close modal on overlay click
        $('.custom_popup').on('click', function(e){
            if(e.target === this){
                $(this).removeClass('show');
            }
        });

    });

    $(document).ready(function () {
        $(".ask_question_form").hide();
        $(".ask_question").click(function () {
            $(".ask_question_form").slideToggle(300);
        });
        $(".ask_question_form_close").click(function () {
            $(".ask_question_form").slideUp(300);
        });
    });
</script>
@endpush
