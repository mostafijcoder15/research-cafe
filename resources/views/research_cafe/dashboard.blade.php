@extends('research_cafe.layouts.master')
@push('title') Dashboard @endpush
@push('css')
<style>
    .tob_banner{
        display: flex;
        width: 100%;
        gap: 2rem;
        padding: 1.5rem;
        border-radius: .375rem;
        background: #413c6d;
        position: relative;
    }
    .tob_banner .left{
        width: calc(100% - 26rem);
    }
    .tob_banner .right{
        width: 26rem;
        align-self: end;
    }
    .tob_banner .left .title{
        font-size: 1.15rem;
        line-height: 1.5;
        font-weight: 600;
        margin-bottom: .75rem;
        color: #e3e0e0;
    }
    .tob_banner .left .title span{
        color: #e55d0d;
    }
    .tob_banner .left p{
        font-size: .85rem;
        color: #b1b1b1;
    }
    .tob_banner .right .counter{
        display: flex;
        gap: 1rem;
        width: fit-content;
        margin-left: auto;
    }
    .tob_banner .right .counter .item{
        background: #4f4a7ed9;
        border-radius: .375rem;
        padding: .75rem;
        color: #b1b1b1;
        text-transform: uppercase;
        font-size: .75rem;
        text-align: center;
        font-weight: 400;
        letter-spacing: .1px;
        border: 1px solid #635e8f;
        z-index: 2;
    }
    .tob_banner .right .counter .item .bold{
        font-weight: 600;
        font-size: 1rem;
        color: #f5f4f4;
    }
    .tob_banner .shade_round1 {
        position: absolute;
        width: 410px;
        height: 190px;
        top: -17%;
        right: -60px;
        transform: translateY(-50%);
        background: radial-gradient(
                                        circle,
                                        rgba(255, 255, 255, 0.95) 0%,
                                        rgba(255, 255, 255, 0.2) 0%,
                                        rgba(255, 255, 255, 0.05) 70%,
                                        transparent 100%
                                        );
        border-radius: 50%;
        z-index: 1;
    }
    .tob_banner .shade_round2 {
        position: absolute;
        width: 285px;
        height: 130px;
        top: 110%;
        right: -111px;
        transform: translateY(-50%);
        background: radial-gradient(circle, rgb(255 255 255 / 95%) 0%, rgb(255 255 255 / 0%) 0%, rgb(255 255 255 / 10%) 160%, transparent);
        border-radius: 50%;
        z-index: 1;
    }
    .tob_banner .left .title .fi-rr-hand-wave {
        display: inline-block;
        transform-origin: 70% 70%;
        animation: wave-hand 1.6s infinite;
        font-size: 1.5rem;
        color: #e79b65;
        top: .35rem;
        position: relative;
        margin-left: .5rem;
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

    .white_box.top_flex_menu_box{
        background: transparent;
        padding: 0;
    }
    .white_box.top_flex_menu_box .row {
        margin-right: -6px;
        margin-left: -6px;
    }

    .white_box.top_flex_menu_box .row > [class*="col-"] {
        padding-right: 6px;
        padding-left: 6px;
    }
    /* .white_box.top_flex_menu_box .col-md-3{
        padding: 0 0.15rem;
    } */
    .top_flex_menu {
        padding: .75rem;
        border: 1px solid #afaad66b;
        border-radius: .375rem;
        background: #fff;
        display: flex;
        gap: .75rem;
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
    }
    .top_flex_menu .left .fi {
        background: #ddd2db;
        width: 2.05rem;
        height: 2.05rem;
        justify-content: center;
        align-items: center;
        display: flex;
        color: #50519e;
        border-radius: .375rem;
    }
    .top_flex_menu.ask_question .left .fi {
        background: #afaad626;
    }
    .top_flex_menu.book_service .left .fi {
        background: #e6f7f5;
        color: #2d9da5;
    }
    .top_flex_menu.consult_mentor .left .fi {
        background: #afaad626;
        color: #7c6fcd;
    }
    .top_flex_menu.consult_peer .left .fi {
        background: #fef3c7;
        color: #db7d12;
    }
    .top_flex_menu.ask_question .right .title_line{
        color: #50519e;
    }
    .top_flex_menu.book_service .right .title_line{
        color: #2d9da5;
    }
    .top_flex_menu.consult_mentor .right .title_line{
        color: #7c6fcd;
    }
    .top_flex_menu.consult_peer .right .title_line{
        color: #db7d12;
    }
    .top_flex_menu.ask_question .right .simpl_bdg {
        background: #afaad626;
        color: #50519e;
    }
    .top_flex_menu.book_service .right .simpl_bdg {
        background: #e6f7f5;
        color: #2d9da5;
    }
    .top_flex_menu.consult_mentor .right .simpl_bdg {
        background: #afaad626;
        color: #7c6fcd;
    }
    .top_flex_menu.consult_peer .right .simpl_bdg {
        background: #fef3c7;
        color: #db7d12;
    }
    .top_flex_menu .right .simpl_bdg {
        margin-top: .25rem;
    }
    .top_flex_menu .right .sub_line {
        display: block;
        font-size: .825rem;
        font-weight: 300;
        color: #5e6266;
    }
    .top_flex_menu.ask_question:hover{
        border-color: #50519e;
        border-width: 1px;
        border-top-width: 4px;
    }
    .top_flex_menu.book_service:hover{
        border-color: #2d9da5;
        border-width: 1px;
        border-top-width: 4px;
    }
    .top_flex_menu.consult_mentor:hover{
        border-color: #7c6fcd;
        border-width: 1px;
        border-top-width: 4px;
    }
    .top_flex_menu.consult_peer:hover{
        border-color: #db7d12;
        border-width: 1px;
        border-top-width: 4px;
    }
    .top_flex_menu:hover .right{
        color: #f57629;
    }
    .top_flex_menu.ask_question:hover .left .fi {
        background: #50519e;
        color: #fff;
    }
    .top_flex_menu.book_service:hover .left .fi {
        background: #2d9da5;
        color: #fff;
    }
    .top_flex_menu.consult_mentor:hover .left .fi {
        background: #7c6fcd;
        color: #fff;
    }
    .top_flex_menu.consult_peer:hover .left .fi {
        background: #db7d12;
        color: #fff;
    }

    .featured_event .top_bar{
        padding: 1rem;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: .75rem;
        background-image: linear-gradient(to right, #413c6d 65%, #af61af);
    }
    .featured_event .top_bar .featured_bdg{
        font-weight: 600;
        background: transparent;
        border: 1px solid #aaadb1cf;
        padding: .25rem .75rem;
        text-transform: uppercase;
        color: #e3e0e0;
        border-radius: 1.25rem;
    }
    .featured_event .top_bar .featured_bdg .dot{
        background: #2eca8b;
        width: .5rem;
        height: .5rem;
        display: inline-flex;
        border-radius: 50%;
        top: 0.3rem;
        position: relative;
        margin-right: .25rem;
    }
    .featured_event .event_body{
        background: #fff;
    }
    .featured_event .event_body .box{
        padding: 1rem;
    }
    .featured_event .event_body .bor_right{
        border-right: 1px solid #afaad652;
    }
    .featured_event .event_body .box .title{
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        line-height: 1.25;
        color: #50519e;
        display: block;
    }
    .featured_event .event_body .box .flex_item{
        padding: 0;
        border: none;
    }
    .featured_event .event_body .box .flex_item:hover{
        background: none;
    }
    .featured_event .light_text.light_title{
        font-weight: 300;
        text-transform: uppercase;
        font-size: .8rem;
        color: #2f3132;
    }
    .featured_event .event_body .box .flex_item .right .bold_text{
        color: initial;
    }
    .featured_event .event_body .box .bottom{
        border-top: 1px solid #afaad652;
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .featured_event .event_body .box .bottom .icon_line .fi {
        top: .125rem;
        position: relative;
    }
    .featured_event .event_body .box .bottom .items .simpl_bdg {
        margin: 0 .5rem .5rem 0;
    }
    .featured_event .event_body .box .reg_close_line {
        color: brown;
        margin-left: 2.5rem;
    }
    .featured_event .event_body .box .reg_close_line .fi {
        top: .15rem;
        position: relative;
        margin-right: .25rem;
    }
    .featured_event .event_body .box .reg_close_line span {
        font-weight: 600;
    }
    .featured_event .event_body .box .tick_box {
        display: flex;
        width: 100%;
        gap: .25rem;
        margin-bottom: .75rem;
    }
    .featured_event .event_body .box .tick_box .left {
        width: 2rem;
    }
    .featured_event .event_body .box .tick_box .right {
        width: calc(100% - 2rem);
    }
    .featured_event .event_body .box .tick_box .left .fi {
        font-size: .75rem;
        width: 1.5rem;
        height: 1.5rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 26px;
        color: #585757;
        display: block;
        margin-top: 0.25rem;
        background: #f3f2f9;
    }
    .featured_event .event_body .box.speaker_box .flex_item .right .light_text {
        text-transform: none !important;
        font-size: .85rem;
        font-weight: 300 !important;
    }
    .featured_event .event_body .box.speaker_box .flex_item .right .uni_name {
        font-weight: 300;
        font-size: .85rem;
        color: #50519e;
    }
    .featured_event .event_body .box.speaker_box .flex_item .left {
        background: #ddd2db;
        width: 2rem;
        height: 2rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 2rem;
        font-size: .8rem;
        font-weight: 400;
    }
    .featured_event .event_body .box.speaker_box .flex_item {
        border-bottom: 1px solid #afaad652;
        padding: .75rem 0;
    }
    .featured_event .event_body .box.speaker_box .flex_item:nth-child(2) {
        padding-top: 0;
    }
    .featured_event .event_body .box.speaker_box .flex_item:last-child {
        border-bottom: none;
    }
    .featured_event .footer_bar {
        background: #fff;
        padding: 1rem;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: .75rem;
        border-top: 1px solid #afaad652;
    }
    .featured_event .footer_bar .col-md-8 {
        align-self: center;
    }
    .featured_event .footer_bar .flex_item .right .bold_text {
        color: initial;
    }
    .featured_event .footer_bar .flex_item {
        padding: 0;
        border: none;
    }
    .featured_event .footer_bar .flex_item:hover {
        background: none;
    }
    .featured_event .footer_bar .flex_item .left .host_logo {
        background: #afaad626;
        width: 2.05rem;
        height: 2.05rem;
        padding: .1rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
        margin-top: 0.25rem;
    }
    .featured_event .footer_bar .flex_item .left .host_logo img {
        border-radius: .375rem;
    }
    .featured_event .footer_bar .simpl_bdg .fi {
        top: .1rem;
        position: relative;
        margin-right: .25rem;
        font-size: .7rem;
    }
    .featured_event .footer_bar .simpl_bdg.seat_left {
        background: #f9dfc0c7;
        color: #6a5131;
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
        /* height: 12.75rem; */
        display: flex;
        flex-flow: nowrap;
        gap: 1.5rem;
    }
    /* .event_list .flex_item {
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
    } */
    .event_list .flex_item:hover {
        background: #afaad626;
    }
    .event_list .flex_item .light_text {
        font-size: .9rem;
        font-weight: 300;
        margin-bottom: .25rem;
        display: block;
    }
    .event_list .flex_item .light_text .fi {
        position: relative;
        top: .1rem;
    }
    .event_list .flex_item .light_text .bold {
        font-weight: 600;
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
    .event_list .flex_item .right .img_box img{
        border-radius: .375rem;
        width: 100%;
        aspect-ratio: 12 / 5;
        object-fit: cover;
        height: 7.5rem;
    }
    .event_list .flex_item .right .img_box{
        position: relative;
    }
    .event_list .flex_item .right .img_box .simpl_bdg{
        position: absolute;
        background: #372580;
        left: 1rem;
        top: 1rem;
        font-weight: 600;
        color: #fff;
    }
    .event_list .flex_item .right .img_box .simpl_bdg .fi{
        top: .15rem;
        position: relative;
        margin-right: .25rem;
    }
    .event_list .flex_item .right .img_box .fees_bdg {
        position: absolute;
        top: 1rem;
        right: 1rem;
        font-weight: 600;
        background: #ddd2db;
        color: initial;
        left: auto;
    }
    .event_list .flex_item .right .bold_text{
        font-size: 1rem;
        margin-bottom: 1rem !important;
        color: #50519e;
        min-height: 2.5rem;
    }
    .event_list .flex_item .right .speaker_item {
        display: flex;
        align-items: center;
    }
    .event_list .flex_item .right .speaker_item .item {
        width: 1.75rem;
        height: 1.75rem;
        border-radius: 50%;
        overflow: hidden;
        border: 1px solid #fff;
        margin-left: -10px;
    }
    .event_list .flex_item .right .speaker_item .item:first-child {
        margin-left: 0;
    }
    .event_list .flex_item .right .speaker_item .item img {
        width: 100%;
        height: 100%;
    }
    .event_list .flex_item .right .speaker_item .more-wrapper {
        display: flex;
        align-items: center;
        margin-left: -10px;
    }
    .event_list .flex_item .right .speaker_item .item.more {
        background: #ddd2db;
    }
    .event_list .flex_item .right .speaker_item .label {
        margin-left: -18px;
        font-weight: 600;
        font-size: .8rem;
    }
    .event_list .flex_item {
        background: #fff;
        min-height: 17.5rem;
        display: block;
    }
    .upcoming_event .white_box {
        background: transparent;
        padding: 0;
    }

    .research_course .white_box, .research_course.workshop .white_box{
        background: transparent;
        padding: 0;
    }
    .research_course .card_box{
        padding: .75rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        color: #3f4454;
        min-height: 17.5rem;
        background: #fff;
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
        padding: 1.5rem;
        border-radius: 0.375rem;
        min-height: 11.6rem;
        background: #413c6d;
        position: relative;
    }
    .cafe_premium .row .col-md-4:nth-child(2) .cafe_box {
        background: #213f60e3;
    }
    .cafe_premium .row .col-md-4 .cafe_box .round_shade {
        position: absolute;
        width: 95px;
        height: 95px;
        top: 85%;
        right: -20px;
        transform: translateY(-50%);
        background: radial-gradient(circle, rgb(255 255 255 / 95%) 0%, rgb(255 255 255 / 0%) 0%, rgb(255 255 255 / 10%) 160%, transparent);
        border-radius: 50%;
        z-index: 1;
    }
    /* .cafe_premium .row .col-md-4 .cafe_box img {
        width: 100%;
        aspect-ratio: 10 / 6;
        object-fit: cover;
        border-radius: 0.375rem
    } */
    .cafe_premium .cafe_box .title_img {
        width: 75%;
        margin-bottom: 1rem;
    }
    .cafe_premium .cafe_box .cafe_title {
        font-size: 1.15rem;
        line-height: 1.5;
        font-weight: 600;
        margin-bottom: .75rem;
        color: #e3e0e0;
    }
    .cafe_premium .row .col-md-4 .cafe_box .cafe_text {
        min-height: 4rem;
        margin-bottom: .5rem;
        font-size: .85rem;
        color: #b1b1b1;
    }
    .cafe_premium .cafe_box .gen_btn_sm {
        position: absolute;
        bottom: 1rem;
        background: #575187;
        padding: .25rem .75rem;
        text-transform: uppercase;
        color: #e3e0e0;
        border-color: #aaadb1cf;
        border-radius: 1.25rem;
    }
    .cafe_premium .row .col-md-4:nth-child(2) .cafe_box .gen_btn_sm {
        background: #476383;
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
    .my_question .white_box{
        padding: .75rem;
    }
    .my_question .white_box .white_box_title{
        border-bottom: 1px solid #afaad652;
        padding-bottom: .75rem;
    }
    .my_question .item{
        display: flex;
        width: 100%;
        gap: 1rem;
        border-bottom: 1px solid #afaad62e;
        padding: .75rem 0;
    }
    .my_question .item:last-child{
        border-bottom: none;
    }
    .my_question .item .left{
        background: #ddd2db;
        width: 2rem;
        height: 2rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 2rem;
        font-size: .8rem;
        font-weight: 400;
    }
    .my_question .item .right .time{
        color: #737578;
    }
    .my_question .item .right .time .fi{
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }
    .my_question .item .right p.question{
        font-weight: 600;
        color: #585757;
        margin-bottom: 0;
    }
    .my_question .item .right p.reply_line{
        font-size: .85rem;
    }
    .my_question .item .right p.reply_line .see_reply{
        text-decoration: underline;
        cursor: pointer;
    }
    .my_question .item .ans_indicator{
        font-size: .85rem;
        font-weight: 400;
        display: flex;
        width: fit-content;
        margin-left: auto;
    }
    .my_question .item .ans_indicator .dot{
        height: .5rem;
        width: .5rem;
        border-radius: 50%;
        margin-top: .4rem;
        margin-right: .5rem;
    }
    .my_question .item .ans_indicator .dot.green{
        background: #2eca8b;
    }
    .my_question .item .ans_indicator .dot.orange{
        background: #f17425;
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
    
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">

                <div class="tob_banner mb-4">
                    <div class="left">
                        <div class="title">Welcome Back, 
                            <span> 
                                {{ Auth::guard('researchcafe')->user()->first_name }} {{ Auth::guard('researchcafe')->user()->last_name }} 
                                !
                            </span>
                            <i class="fi fi-rr-hand-wave"></i>
                        </div>
                        <p class="mb-0 light_text">We’re on a mission to learn, practice, and share research skills together around the world. Thank you for being part of our community.</p>
                    </div>
                    <div class="right">
                        <div class="counter">
                            <div class="item">
                                <div class="bold">3</div>
                                Active Courses
                            </div>
                            <div class="item">
                                <div class="bold">12</div>
                                Community Posts
                            </div>
                            <div class="item">
                                <div class="bold">{{ $upcomingEvents->count() }}</div>
                                Upcoming Events
                            </div>
                        </div>
                    </div>
                    <div class="shade_round1"></div>
                    <div class="shade_round2"></div>
                </div> 
                <div class="white_box top_flex_menu_box mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="javacript:void()" class="ask_question">
                                <div class="top_flex_menu ask_question">
                                    <div class="left">
                                        <i class="fi fi-rr-message-question"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Got a Research Question?</span>
                                        <div class="title_line">Ask the Community</div>
                                        <div class="simpl_bdg">Coming Soon</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            {{-- <a href="javacript:void()" class="modal_view" data-link="{{ url('book-service-modal') }}"> --}}
                            <a href="javacript:void()">
                                <div class="top_flex_menu book_service">
                                    <div class="left">
                                        <i class="fi fi-rr-time-twenty-four"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Need professional support?</span>
                                        <div class="title_line">Book a Service</div>
                                        <div class="simpl_bdg">Coming Soon</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="top_flex_menu consult_mentor">
                                    <div class="left">
                                        <i class="fi fi-rr-people-network-partner"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Need guidance from faculty?</span>
                                        <div class="title_line">Consult a Mentor</div>
                                        <div class="simpl_bdg">Coming Soon</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="javacript:void()">
                                <div class="top_flex_menu consult_peer">
                                    <div class="left">
                                        <i class="fi fi-rr-meeting"></i>
                                    </div>
                                    <div class="right">
                                        <span class="sub_line">Get support from a PhD student</span>
                                        <div class="title_line">Consult a Peer</div>
                                        <div class="simpl_bdg">Coming Soon</div>
                                    </div>
                                </div>
                            </a>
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

                <div class="my_question mb-4">
                    <div class="white_box">
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="white_box_title mb-3">
                                    <i class="fi fi-rr-message-question"></i>
                                    My Questions
                                </h6>
                            </div>
                        </div>
                        <div class="item">
                            <div class="left">
                                CU
                            </div>
                            <div class="right">
                                <div class="time">
                                    <i class="fi fi-rr-clock"></i>
                                    You asked on 13 Dec 2025, 4:45 PM
                                </div>
                                <p class="question">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur, molestias?</p>
                                <p class="mb-0 light_text reply_line"><span class="bold_text">John Doe</span> from Aston University & 2 others replied. <span class="see_reply">See all replies</span></p>
                            </div>
                            <div class="ans_indicator text-success">
                                <div class="dot green">&nbsp;</div>
                                Answered
                            </div>
                        </div>
                        <div class="item">
                            <div class="left">
                                CU
                            </div>
                            <div class="right">
                                <div class="time">
                                    <i class="fi fi-rr-clock"></i>
                                    You asked on 13 Dec 2025, 4:45 PM
                                </div>
                                <p class="question">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nam minus dolorem enim ratione quo consequatur.</p>
                                <p class="mb-0 light_text reply_line text-warning">No replies yet.</p>
                            </div>
                            <div class="ans_indicator text-warning">
                                <div class="dot orange">&nbsp;</div>
                                Pending
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if($latestEvent && !empty($latestEvent))
                <div class="col-md-12">
                    <div class="featured_event">
                        <div class="top_bar">
                            <div class="row">
                                <div class="col-md-10">

                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="simpl_bdg featured_bdg">
                                        <span class="dot">&nbsp;</span>
                                        Featured Event
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="event_body">
                            <div class="row">
                                <div class="col-md-6 bor_right">
                                    <div class="box"> 
                                        <a href="{{ url('/event/details/'. $latestEvent->id) }}" class="title hov_clr">{{ $latestEvent->title }}</a>
                                        <p>{{ $latestEvent->summary }}</p>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="flex_item">
                                                    <div class="left">
                                                        <i class="fi fi-rr-calendar"></i>
                                                    </div>
                                                    <div class="right">
                                                        <div class="light_text light_title">Date</div>
                                                        <div class="bold_text">
                                                            {{ $latestEvent->start_date ?  date('d M Y', strtotime($latestEvent->start_date)) : ''}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="flex_item">
                                                    <div class="left">
                                                        <i class="fi fi-rr-clock"></i>
                                                    </div>
                                                    <div class="right">
                                                        <div class="light_text light_title">Time & Duration</div>
                                                        <div class="bold_text">
                                                            {{ utc_to_ltz($latestEvent->start_time, 'g:i A', local_tz($cafeUser)) }} - {{ utc_to_ltz($latestEvent->end_time, 'g:i A', local_tz($cafeUser)) }}
                                                            @php
                                                                $start = \Carbon\Carbon::parse($latestEvent->start_date.' '.$latestEvent->start_time);
                                                                $end = \Carbon\Carbon::parse($latestEvent->end_date.' '.$latestEvent->end_time);
                                                                $now = \Carbon\Carbon::now();

                                                                $isOnline = $latestEvent->session_format == 'online';
                                                                $isInPerson = $latestEvent->session_format == 'in_person';
                                                                $isEnded = $now->greaterThan($end);
                                                            @endphp 

                                                            @if($isEnded)
                                                                &bull;
                                                                Event ended
                                                            @else
                                                                @php
                                                                    $totalMinutes = $start->diffInMinutes($end);
                                                                    $hours = intdiv($totalMinutes, 60);
                                                                    $minutes = $totalMinutes % 60;
                                                                @endphp

                                                                @if($hours > 0 || $minutes > 0)
                                                                    &bull;
                                                                    {{ $hours }} Hours @if($minutes > 0) {{ $minutes }} mins @endif
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="flex_item">
                                                    <div class="left">
                                                        <i class="fi fi-rr-live-alt"></i>
                                                    </div>
                                                    @if($isOnline || $isInPerson)
                                                        <div class="right">
                                                            <div class="light_text light_title">Event Format</div>
                                                            <div class="bold_text"> 
                                                                {{ $isOnline ? 'Online' : 'In Person' }} 
                                                                &bull; 
                                                                Live via Zoom
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            @if(!empty($latestEvent->registration_deadline))
                                                @php  
                                                    $deadlineDate  = \Carbon\Carbon::parse($latestEvent->registration_deadline)->format('d M Y');

                                                    $deadlineTime =  utc_to_ltz($latestEvent->start_time, 'g:i A', local_tz($cafeUser));
                                                @endphp
                                                <div class="reg_close_line mt-3">
                                                    <i class="fi fi-rr-time-quarter-to"></i>
                                                    Registration closes <span>&nbsp;{{ $deadlineDate }}, {{ $deadlineTime }}&nbsp;</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="bottom">
                                            {{-- <div class="light_text mb-2">Eligibility & Credentials</div> --}}
                                            <div class="row">
                                                <div class="col-md-6"> 
                                                    @if($latestEvent->languages && $latestEvent->languages->isNotEmpty())
                                                        <span class="icon_line d-block mb-1">
                                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                                            <span>Language:</span> {{ $latestEvent->languages->pluck('language')->implode(', ') ?? ''}}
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
                                                    @php
                                                        $isCompletion = $latestEvent->certificate_completion == 1;
                                                        $isParticipation = $latestEvent->certificate_participation == 1;
                                                    @endphp
                                                     
                                                    @if($isCompletion || $isParticipation)
                                                        <span class="icon_line d-block mb-1">
                                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                                            @if($isCompletion)
                                                                {{ 'Certificate of Completion' }}
                                                            @elseif($isParticipation)
                                                                {{ 'Certificate of Participation' }}
                                                            @endif
                                                        </span>
                                                    @endif 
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
                                            {{-- <div class="items">
                                                <span class="simpl_bdg">PhD Applicants</span>
                                                <span class="simpl_bdg">Beginner Level</span>
                                                <span class="simpl_bdg">Certificate</span>
                                                <span class="simpl_bdg">English &bull; Bangla</span>
                                                <span class="simpl_bdg">Recording Provided</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $hasLearningContent = $latestEvent->learnings && $latestEvent->learnings->isNotEmpty();
                                @endphp
                                <div class="col-md-3 bor_right">
                                    <div class="box">
                                        <div class="light_text mb-3 light_title">What You'll Learn</div>
                                        @if($hasLearningContent)
                                            @foreach($latestEvent->learnings as $learn)
                                                <div class="tick_box">
                                                    <div class="left">
                                                        <i class="fi fi-rr-check"></i>
                                                    </div>
                                                    <div class="right">
                                                        <p class="mb-0">{{ $learn->learning }}</p>
                                                    </div>
                                                </div>
                                            @endforeach 
                                        @endif
                                        {{-- <div class="tick_box">
                                            <div class="left">
                                                <i class="fi fi-rr-check"></i>
                                            </div>
                                            <div class="right">
                                                <p class="mb-0">Lorem ipsum dolor sit amet consectetur.</p>
                                            </div>
                                        </div>
                                        <div class="tick_box">
                                            <div class="left">
                                                <i class="fi fi-rr-check"></i>
                                            </div>
                                            <div class="right">
                                                <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing.</p>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                                @php
                                    $hasSpeakersContent = $latestEvent->speakers && $latestEvent->speakers->isNotEmpty();
                                @endphp
                                <div class="col-md-3">
                                    <div class="box speaker_box">
                                        <div class="light_text mb-3 light_title">Speakers</div>
                                        @if($hasSpeakersContent)
                                            @foreach($latestEvent->speakers as $speaker)
                                                <div class="flex_item">
                                                    <div class="left">
                                                        @php
                                                            $words = explode(' ', $speaker->name);
                                                            $initials = '';

                                                            foreach ($words as $w) {
                                                                $initials .= strtoupper(substr($w, 0, 1));
                                                            }
                                                        @endphp

                                                        {{ $initials }}
                                                    </div>
                                                    <div class="right">
                                                        <div class="bold_text">{{ $speaker->name }}</div>
                                                        <div class="light_text">{{ $speaker->designation }}</div>
                                                        <div class="uni_name">{{ $speaker->university }}</div>
                                                    </div>
                                                </div>
                                            @endforeach 
                                        @endif
                                        {{-- <div class="flex_item">
                                            <div class="left">
                                                SP
                                            </div>
                                            <div class="right">
                                                <div class="bold_text">Sunita Patel</div>
                                                <div class="light_text">PhD Advisor & Career Coach</div>
                                                <div class="uni_name">ABC Consultation</div>
                                            </div>
                                        </div>
                                        <div class="flex_item">
                                            <div class="left">
                                                MK
                                            </div>
                                            <div class="right">
                                                <div class="bold_text">Mohammed Khan</div>
                                                <div class="light_text">Research Grants Specialist</div>
                                                <div class="uni_name">UK Research Council</div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer_bar">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            @if($latestEvent->host_member_id || $latestEvent->host_company_id)
                                                <div class="flex_item">
                                                    <div class="left"> 
                                                        @if(!empty($latestEvent->host_member_id))
                                                            <div class="host_logo">
                                                                <i class="fi fi-rr-user"></i>
                                                            </div>
                                                        @elseif(!empty($latestEvent->host_company_id))
                                                            <div class="host_logo">
                                                                <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="right">
                                                        <div class="light_text light_title">Hosted By</div>
                                                        <div class="bold_text">
                                                            @if($latestEvent->host_member_id)
                                                                {{ optional($latestEvent->hostMember)->first_name }}
                                                                {{ optional($latestEvent->hostMember)->last_name }}

                                                            @elseif($latestEvent->host_company_id)
                                                                {{ optional($latestEvent->hostCompany)->name }} 
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            @if($latestEvent->admission_currency && $latestEvent->admission_amount)
                                                <div class="flex_item">
                                                    <div class="left">
                                                        <i class="fi fi-rr-fee-receipt"></i>
                                                    </div>
                                                    <div class="right">
                                                        <div class="light_text light_title">Admission Fees</div>
                                                        <div class="bold_text">
                                                            {{ getCurrencyLabel($latestEvent->admission_currency ?? '') }} {{ number_format($latestEvent->admission_amount ?? 0) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <span class="simpl_bdg ms-2 seat_left">
                                        <i class="fi fi-rr-user"></i>
                                        Only 12 seats left
                                    </span>
                                    <span class="simpl_bdg ms-2">
                                        <i class="fi fi-rr-users"></i>
                                        Max 40 attendees
                                    </span>
                                    <span class="simpl_bdg ms-2">
                                        <i class="fi fi-rr-message-question"></i>
                                        Live Q&A
                                    </span>
                                    <a href="{{ url('reserve-a-seat-new') }}" type="button" class="btn gen_btn ms-2">Reserve a Seat</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="white_box event_box d-none">
                        <span class="simpl_bdg type_bdg">Event</span>
                        <div class="event_top">
                            <div class="title"><a href="{{ url('/event-details-new') }}">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius, amet.</a></div>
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
                                <div class="item">
                                    <div class="left">
                                        <div class="host_logo">
                                            <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                        </div>
                                    </div>
                                    <div class="right">
                                        <span class="light_text">Hosted By </span>
                                        <span class="bold_text d-block">ABC Consultation</span>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="left">
                                        <i class="fi fi-rr-calendar"></i>
                                    </div>
                                    <div class="right">
                                        <span class="light_text">Date </span>
                                        <span class="bold_text d-block">
                                            <span class="light_text">13 Dec 2025</span>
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
                                            <span class="light_text">4:45 PM</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="description">
                            <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic velit libero, eius veritatis quidem explicabo sunt harum incidunt aut eaque corrupti asperiores et voluptatum a!</span>
                            {{-- <div class="row my-2">
                                <div class="col-md-12">
                                    <span class="light_text">Seassion Speakers: </span>
                                    <span class="bold_text">John Doe, Mark Royel, Jemi Anderson</span>
                                </div>
                            </div> --}}
                            <div class="row my-3">
                                <div class="col-md-6">
                                    <span class="icon_line d-block mb-1">
                                        <i class="fi fi-rr-shield-trust me-1"></i>
                                        <span>Taught in:</span> English, Bangla
                                    </span>
                                    <span class="icon_line d-block">
                                        <i class="fi fi-rr-shield-trust me-1"></i>
                                        <span>Suitable for:</span> PhD Applicant
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <div class="col_right_div">
                                        <span class="icon_line d-block mb-1">
                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                            Certificate after completion
                                        </span>
                                        <span class="icon_line d-block">
                                            <i class="fi fi-rr-shield-trust me-1"></i>
                                            <span>Level:</span> Beginner
                                        </span>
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
                                                <i class="fi fi-rr-live-alt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Session Format </span>
                                                <span class="bold_text d-block">
                                                    <span class="light_text">Online</span>
                                                </span>
                                            </div>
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
                                        <div class="item ms-1">
                                            <div class="left">
                                                <i class="fi fi-rr-fee-receipt"></i>
                                            </div>
                                            <div class="right">
                                                <span class="light_text">Admission Fees </span>
                                                <span class="bold_text d-block">£50</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ url('reserve-a-seat') }}" type="button" class="btn gen_btn mt-3">Reserve a Seat</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($upcomingEvents->count() > 0)
                <div class="col-md-12 mt-4 upcoming_event">
                    <div class="white_box">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="white_box_title mb-0">
                                    <i class="fi fi-rr-calendar-image"></i>
                                    Upcoming Event
                                </h6>
                                <span class="light_text d-block mb-3 white_box_title_sub">Lorem, ipsum dolor sit amet consectetur adipisicing.</span>
                            </div>
                            <div class="col-md-4 text-end">
                                {{-- <a href="{{ url('/all-course') }}" type="button" class="btn gen_btn mb-3">View More</a> --}}
                                
                                @if($upcomingEvents->count() > 3)
                                    <a href="{{ url('/all-event') }}" type="button" class="text_btn mb-3">
                                        View More
                                        <i class="fi fi-rr-arrow-small-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="event_list">
                            <div class="row">
                                @forelse($upcomingEvents as $event)
                                    <div class="col-md-3">
                                        <div class="flex_item"> 
                                            <div class="right">
                                                <div class="img_box mb-3">
                                                    <span class="simpl_bdg">
                                                        <i class="fi fi-rr-calendar"></i>
                                                        {{ $event->start_date ?  date('d M Y', strtotime($event->start_date)) : ''}}
                                                    </span>
                                                    <img src="{{ asset('web/images/test.jpg') }}" class="img-fluid" alt="">
                                                    @if($event->admission_currency && $event->admission_amount)
                                                        <span class="simpl_bdg fees_bdg">
                                                            {{ getCurrencyLabel($event->admission_currency) }}
                                                            {{ number_format($event->admission_amount) }} 
                                                        </span> 
                                                    @else
                                                        <span class="simpl_bdg fees_bdg">Free</span> 
                                                    @endif 
                                                </div>
                                                <div class="bold_text mb-1"><a href="{{ url('/event/details/'. $event->id) }}">{{ $event->title }}</a></div>
                                                <span class="light_text">
                                                    <i class="fi fi-rr-clock"></i>
                                                    Time: 
                                                    <span class="bold">
                                                        {{ utc_to_ltz($event->start_time, 'g:i A', local_tz($cafeUser)) }}
                                                        -
                                                        {{ utc_to_ltz($event->end_time, 'g:i A', local_tz($cafeUser)) }}
                                                    </span>
                                                </span>
                                                @if($event->session_format)
                                                    @php 
                                                        $isOnline = $event->session_format == 'online';
                                                        $isInPerson = $event->session_format == 'in_person'; 
                                                    @endphp
                                                    @if($isOnline || $isInPerson)
                                                        <span class="light_text">
                                                            {{-- <i class="fi fi-rr-clock"></i> --}} 
                                                            @if($isOnline)
                                                                <i class="fi fi-rr-video-camera-alt online_icon"></i>
                                                            @else
                                                                <i class="fi fi-rr-marker online_icon"></i> 
                                                            @endif
                                                            Session Format:  
                                                            <span class="bold">{{ $isOnline ? 'Online' : 'In Person' }}</span> 
                                                        </span>
                                                    @endif
                                                @endif
                                                <div class="row mt-3">
                                                    {{-- <div class="col-md-4 pe-0">
                                                        <a href="{{ url('all-course')}}" type="button" class="text_btn mt-1">
                                                            Details
                                                            <i class="fi fi-rr-arrow-small-right ms-1"></i>
                                                        </a>
                                                    </div> --}}
                                                    <div class="col-md-12">
                                                        <div class="speaker_item">
                                                            <div class="item">
                                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Logo">
                                                            </div>
                                                            <div class="item">
                                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Logo">
                                                            </div>
                                                            <div class="item">
                                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="Logo">
                                                            </div>
                                                            <div class="more-wrapper">
                                                                <div class="item more"></div>
                                                                <span class="label">Speakers</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach 
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($courseContent->count() > 0)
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
                                @if($courseContent->count() > 4)
                                    <a href="{{ url('/all-course') }}" type="button" class="text_btn mb-3">
                                        View More
                                        <i class="fi fi-rr-arrow-small-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            @foreach($courseContent->take(4) as $course)
                                <div class="col-md-3">
                                    <a href="{{ url('/event/details/'. $course->id) }}">
                                        {{-- <div class="card_box">
                                            <div class="img_box">
                                                <img src="{{ asset('web/images/test.jpg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="university_box">
                                                <div class="left">
                                                    <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                </div>
                                                <div class="right light_text">
                                                    Boston University
                                                </div>
                                            </div>
                                            <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                            <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                            <div class="bottom">
                                                <div class="review_line">
                                                    <span class="star">
                                                        <i class="fi fi-rr-star me-1"></i>
                                                        4.8
                                                    </span>
                                                    <span class="light_text">
                                                        <span class="mx-1">&bull;</span>
                                                        2K reviews
                                                    </span>
                                                </div>
                                                <div class="light_text">
                                                    Lorem
                                                    <span class="mx-1">&bull;</span>
                                                    Ipsum
                                                    <span class="mx-1">&bull;</span>
                                                    3-6 Months
                                                </div>
                                            </div>
                                        </div> --}}
                                        <div class="card_box">
                                            <div class="img_box mb-3">
                                                <span class="simpl_bdg fees_bdg">
                                                    @if($course->admission_currency && $course->admission_amount)
                                                        {{ getCurrencyLabel($course->admission_currency) }} 
                                                        {{ number_format($course->admission_amount) }} 
                                                    @else
                                                        Free
                                                    @endif
                                                </span>
                                                <img src="{{ asset('web/images/ra-course.png') }}" class="img-fluid" alt="">
                                            </div>
                                            @if($course->host_member_id || $course->host_company_id)
                                                <div class="university_box">
                                                    <div class="left"> 
                                                        @if(!empty($course->host_member_id))
                                                            <div class="icon">
                                                                <i class="fi fi-rr-user"></i>
                                                            </div>
                                                        @elseif(!empty($course->host_company_id))
                                                            <img
                                                                src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}"
                                                                class="img-fluid"
                                                                alt="Company Logo"
                                                            >
                                                        @endif
                                                    </div>
                                                    <div class="right light_text">
                                                        <div class="light_text">Offered By</div>
                                                        @if(!empty($course->host_member_id))
                                                            {{ optional($course->hostMember)->first_name }}
                                                            {{ optional($course->hostMember)->last_name }}  
                                                        @elseif(!empty($course->host_company_id))
                                                            {{ optional($course->hostCompany)->name }}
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
                                                        {{ utc_to_ltz($course->start_time, 'g:i A', local_tz($cafeUser)) }}
                                                    </div>
                                                    @if($course->venue_city || $course->venue_country)
                                                        <div>
                                                            <i class="fi fi-rr-land-layer-location"></i>
                                                            {{ $course->venue_city }}, {{ $course->venue_country }}
                                                        </div>
                                                    @endif 
                                                </div>
                                                @php
                                                    $start = \Carbon\Carbon::parse($course->start_date.' '.$course->start_time);
                                                    $end = \Carbon\Carbon::parse($course->end_date.' '.$course->end_time);
                                                    $now = \Carbon\Carbon::now(); 
                                                    $isEnded = $now->greaterThan($end);
                                                    $isOnline = $course->session_format == 'online';
                                                    $isInPerson = $course->session_format == 'in_person';
                                                @endphp
                                                <div class="bold_text"> 
                                                    @if($isEnded) 
                                                        Event ended
                                                    @else
                                                        @php
                                                            $totalMinutes = $start->diffInMinutes($end);
                                                            $hours = intdiv($totalMinutes, 60);
                                                            $minutes = $totalMinutes % 60;
                                                        @endphp

                                                        @if($hours > 0 || $minutes > 0)
                                                            {{ $hours }} Hours @if($minutes > 0) {{ $minutes }} mins @endif
                                                        @endif
                                                    @endif 
                                                    @if($isOnline || $isInPerson)
                                                        <span class="mx-1">&bull;</span>
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-live-alt online_icon" data-tooltip="Online"></i>
                                                        @else
                                                            <i class="fi fi-rr-marker online_icon" data-tooltip="In Person"></i>
                                                        @endif
                                                    @endif

                                                    @php
                                                        $daysRemaining = null;
                                                    @endphp

                                                    @if(!empty($course->registration_deadline))
                                                        @php
                                                            $deadlineDateTime = $course->registration_deadline . ' ' . ($course->registration_deadline_time ?? '23:59:59');

                                                            $deadline  = \Carbon\Carbon::parse($deadlineDateTime);
                                                            $now = \Carbon\Carbon::now();

                                                            $daysRemaining = $now->copy()->startOfDay()->diffInDays($deadline->copy()->startOfDay(), false);
                                                        @endphp

                                                        @if($deadline->isPast())
                                                            <span class="mx-1">&bull;</span>
                                                            Registration closed
                                                        @elseif($daysRemaining == 0)
                                                            <span class="mx-1">&bull;</span>
                                                            Deadline is today
                                                        @else
                                                            <span class="mx-1">&bull;</span>
                                                            {{ $daysRemaining }} day{{ $daysRemaining > 1 ? 's' : '' }} remaining
                                                        @endif 
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach 
                        </div>
                    </div>
                </div>
            @endif
            @if($workshopContent->count() > 0)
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
                                @if($workshopContent->count() > 4)
                                    <a href="{{ url('/all-workshop') }}" type="button" class="text_btn mb-3">
                                        View More
                                        <i class="fi fi-rr-arrow-small-right ms-1"></i>
                                    </a>
                                @endif
                                {{-- <a href="{{ url('/all-workshop') }}" type="button" class="btn gen_btn mb-3">View More</a> --}}
                            </div>
                        </div>
                        <div class="row">
                            @foreach($workshopContent->take(4) as $workshop)
                                <div class="col-md-3">
                                    <a href="{{ url('/event/details/'. $workshop->id) }})">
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
                                                <span class="simpl_bdg fees_bdg">
                                                    @if($workshop->admission_currency && $workshop->admission_amount)
                                                        {{ getCurrencyLabel($workshop->admission_currency) }} 
                                                        {{ number_format($workshop->admission_amount) }}
                                                    @else
                                                        Free
                                                    @endif
                                                </span>
                                                <img src="{{ asset('web/images/workshop.png') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="title">{{ $workshop->title }}</div>
                                            <div class="mb-3 date_time">
                                                <div>
                                                    <i class="fi fi-rr-calendar-clock"></i>
                                                    {{ $workshop->start_date ?  date('d M Y', strtotime($workshop->start_date)) : ''}},
                                                    {{ utc_to_ltz($workshop->start_time, 'g:i A', local_tz($cafeUser)) }}
                                                </div>
                                                @if($workshop->venue_city || $workshop->venue_country)
                                                    <div>
                                                        <i class="fi fi-rr-land-layer-location"></i>
                                                        {{ $workshop->venue_city }}, {{ $workshop->venue_country }}
                                                    </div>
                                                @endif 
                                            </div> 
                                            @if($workshop->learnings && $workshop->learnings->isNotEmpty())
                                                <span class="bold_text learn_line">What you will learn: </span>
                                                <span>{{ $workshop->learnings->pluck('learning')->implode(', ') }}</span>
                                            @endif
                                            <div class="bottom mt-2">
                                                <div class="bold_text">
                                                    @if($workshop->level == 'beginner')
                                                        Beginner
                                                    @elseif($workshop->level == 'intermediate')
                                                        Intermediate
                                                    @elseif($workshop->level == 'advanced')
                                                        Advanced
                                                    @endif
                                                    @php
                                                        $start = \Carbon\Carbon::parse($workshop->start_date.' '.$workshop->start_time);
                                                        $end = \Carbon\Carbon::parse($workshop->end_date.' '.$workshop->end_time);
                                                        $now = \Carbon\Carbon::now();

                                                        $isOnline = $workshop->session_format == 'online';
                                                        $isInPerson = $workshop->session_format == 'in_person';
                                                        $isEnded = $now->greaterThan($end);
                                                    @endphp 
                                                    @if($isOnline || $isInPerson)
                                                        <span class="mx-1">&bull;</span> 
                                                        @if($isOnline)
                                                            <i class="fi fi-rr-live-alt online_icon" data-tooltip="Online"></i>
                                                        @elseif($isInPerson)
                                                            <i class="fi fi-rr-marker online_icon" data-tooltip="In Person"></i>
                                                        @endif
                                                    @endif 
                                                    @if($isEnded)
                                                        <span class="mx-1">&bull;</span>
                                                        Workshop ended
                                                    @else
                                                        @php
                                                            $totalMinutes = $start->diffInMinutes($end);
                                                            $hours = intdiv($totalMinutes, 60);
                                                            $minutes = $totalMinutes % 60;
                                                        @endphp

                                                        @if($hours > 0 || $minutes > 0)
                                                            <span class="mx-1">&bull;</span>
                                                            {{ $hours }} Hours @if($minutes > 0) {{ $minutes }} mins @endif
                                                        @endif
                                                    @endif
                                                </div>
                                                @if($workshop->host_member_id || $workshop->host_company_id)
                                                    <div class="workshop_by mt-3">
                                                        @if(!empty($workshop->host_company_id))
                                                            <div class="left">
                                                                <img src="{{ asset('web/images/ra-square-logo-blue.png') }}" class="img-fluid" alt="Logo">
                                                            </div>
                                                        @else
                                                            <div class="left icon">
                                                                <i class="fi fi-rr-user"></i>
                                                            </div>
                                                        @endif
                                                        <div class="right light_text">
                                                            <div class="light_text">Workshop by</div>
                                                            <div class="speaker"> 
                                                                @if(!empty($workshop->host_member_id))
                                                                    {{ optional($workshop->hostMember)->first_name }}
                                                                    {{ optional($workshop->hostMember)->last_name }} 
                                                                @elseif(!empty($workshop->host_company_id))
                                                                    {{ optional($workshop->hostCompany)->name }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                            {{-- <div class="col-md-3">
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
                                                <i class="fi fi-rr-live-alt online_icon" data-tooltip="Online"></i>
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
                            </div> --}}
                        </div>
                    </div>
                </div>
            @endif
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
            <div class="col-md-12 mt-4 cafe_premium">
                <div class="row">
                    <div class="col-md-4">
                        <div class="cafe_box">
                            {{-- <img src="{{ asset('web/images/cafe-supervisor-banner.png') }}" class="img-fluid" alt=""> --}}
                            <img src="{{ asset('web/images/ra-supervisor-logo-white.png') }}" class="img-fluid title_img" alt="">
                            {{-- <div class="cafe_title">R1. Research Supervisor</div> --}}
                            <div class="cafe_text">
                                If your funding is ready, explore our supervisor directory, connect with supervisors, share your research proposal & secure a supervisor.
                            </div>
                            <a href="javascript:void()" class="btn gen_btn_sm" target="__blank">Learn More</a>
                            <div class="round_shade"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="cafe_box">
                            {{-- <img src="{{ asset('web/images/cafe-intern-banner.png') }}" class="img-fluid" alt=""> --}}
                            <img src="{{ asset('web/images/ra_internship.png') }}" class="img-fluid title_img" alt="">
                            {{-- <div class="cafe_title">R1. Research Internship</div> --}}
                            <div class="cafe_text">
                                3-Month Internships with PhD Mentors — For Research Café Members Only.
                            </div>
                            <a href="javascript:void()" class="btn gen_btn_sm" target="__blank">Learn More</a>
                            <div class="round_shade"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="cafe_box">
                            {{-- <img src="{{ asset('web/images/cafe-freelance-banner.png') }}" class="img-fluid" alt=""> --}}
                            <img src="{{ asset('web/images/ra_freelance.png') }}" class="img-fluid title_img" alt="">
                            {{-- <div class="cafe_title">R1. Research Freelance</div> --}}
                            <div class="cafe_text">
                                Freelance work for qualified members seeking part-time or full-time research assignments.
                            </div>
                            <button class="btn gen_btn_sm" type="button">Coming soon</button>
                            <div class="round_shade"></div>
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
