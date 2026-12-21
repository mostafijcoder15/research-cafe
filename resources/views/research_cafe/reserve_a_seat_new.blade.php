@extends('research_cafe.layouts.master')
@push('title') Reserve Your Seat @endpush
@push('css')
<style>
    .free-session-notice {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 1rem;
    }
    .free-session-notice.info {
        background: #eef0fb;
        color: #5c5a82;
    }
    .free-session-notice.warn {
        background: #fdf6ee;
        color: #8a5a32;
    }
    .free-session-notice.blocked {
        background: #fdeeee;
        color: #9b3a3a;
    }
    .free-session-notice .notice-main {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .free-session-notice .notice-icon {
        flex-shrink: 0;
        font-size: 16px;
        top: 1px;
        position: relative;
    }
    .free-session-notice.info .notice-icon {
        color: #5b5bd6;
    }
    .free-session-notice.warn .notice-icon {
        color: #c97a10;
    }
    .free-session-notice.blocked .notice-icon {
        color: #c23b3b;
    }
    .free-session-notice .notice-pill {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: #fff;
        white-space: nowrap;
    }
    .free-session-notice.info .notice-pill {
        background: #5b5bd6;
    }
    .free-session-notice.warn .notice-pill {
        background: #c97a10;
    }
    .free-session-notice.blocked .notice-pill {
        background: #c23b3b;
    }
    .free-session-notice .notice-copy {
        font-size: 13px;
        line-height: 1.45;
        font-weight: 500;
    }
    @media (max-width: 767px) {
        .free-session-notice {
            flex-wrap: wrap;
        }
        .free-session-notice .notice-main {
            flex-wrap: wrap;
        }
    }

    .hero .hero-content h1{
        font-size: 1.25rem !important;
        font-weight: 700;
        color: #161c2d;
        line-height: 1.5;
    }
    .hero .hero-sub .fi{
        font-size: .75rem;
        margin-right: 4px;
        top: 1px;
        position: relative;
    }
    .hero .hero-sub img{
        width: 1.25rem;
        border-radius: .25rem;
        margin-left: .25rem;
    }
    .hero .hero-sub .bold{
        font-weight: 500;
    }
    .event-page .hero .gen-badge{
        background: var(--primary-soft);
        color: var(--primary);
    }
    .workshop-page .hero .gen-badge{
        background: var(--success-soft);
        color: var(--success);
    }
    .course-page .hero .gen-badge{
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    /* .event-page .hero .hero-content .sec-eyebrow {
        color: var(--primary);
    }
    .event-page .hero .hero-content .sec-eyebrow::before {
        background: var(--primary);
    }
    .workshop-page .hero .hero-content .sec-eyebrow {
        color: var(--success);
    }
    .workshop-page .hero .hero-content .sec-eyebrow::before {
        background: var(--success);
    } */

    .page_title .sub_line{
        color: #737578;
        font-weight: 300;
        font-size: .9rem;
        display: block;
        margin-top: -.15rem;
    }
    .main_title{
        color: #50519e;
        font-weight: 700;
        font-size: 1.15rem;
        margin-bottom: 1rem;
    }

    .reserve_a_seat .form-steps {
        display: flex;
        align-items: center;
        width: 100%;
    }
    .reserve_a_seat .form-steps .step {
        display: flex;
        align-items: center;
        gap: .5rem;
        position: relative;
        font-weight: 500;
        color: #737578;
    }
    .reserve_a_seat .form-steps .step:not(:last-child) {
        flex: 1;
    }
    .reserve_a_seat .form-steps .circle {
        width: 1.5rem;
        height: 1.5rem;
        border-radius: 50%;
        background: #fff;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border: 1px solid #afaad652;
    }
    .reserve_a_seat .form-steps .step.active {
        color: #50519e;
        font-weight: 500;
    }
    .reserve_a_seat .form-steps .step.active .circle {
        background: #50519e;
        color: #fff;
    }
    .reserve_a_seat .form-steps .step:not(:last-child)::after {
        content: "";
        flex: 1;
        height: 2px;
        background: #e2e4e7;
        margin-left: .75rem;
        margin-right: .75rem;
    }

    .reserve_a_seat .box{
        background: #fff;
        border-radius: 0.375rem;
    }
    .reserve_a_seat .box_head{
        padding: 1rem;
        display: flex;
        width: 100%;
        gap: .75rem;
        border-bottom: 1px solid #afaad652;
    }
    .reserve_a_seat .box_head .left{
        width: 2.05rem;
    }
    .reserve_a_seat .box_head .right {
        width: calc(100% - 2.05rem);
    }
    .reserve_a_seat .box_head .right .main_line {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
    }
    .reserve_a_seat .box_head .left .fi {
        background: #afaad626;
        width: 2.05rem;
        height: 2.05rem;
        justify-content: center;
        align-items: center;
        display: flex;
        color: #50519e;
        border-radius: .375rem;
        position: relative;
        top: .15rem;
    }
    .reserve_a_seat .box_body{
        padding: 1rem;
    }
    .reserve_a_seat .box_body .email_line{
        font-size: .825rem;
    }
    .reserve_a_seat .box_body .form-control {
        font-size: .825rem;
        line-height: 22px;
    }
    .reserve_a_seat .box_body .form-control[readonly] {
        background: #afaad626;
    }

    .reserve_a_seat .box_body .qty_wrapper {
        display: flex;
        width: fit-content;
        border: 1px solid #e5e4f2;
        border-radius: .25rem;
    }
    .reserve_a_seat .box_body .qty_btn {
        width: 1.75rem;
        border: none;
        border-radius: .25rem;
        background: #e9e9e9;
        font-size: 1.25rem;
        cursor: pointer;
        line-height: 1.25rem;
        color: #585757;
    }
    .reserve_a_seat .box_body .qty_btn:hover {
        background: #dcdcdc;
    }
    .reserve_a_seat .box_body #qty {
        width: 40px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 16px;
        font-weight: 600;
    }
    .reserve_a_seat .box_body .per_seat {
        font-weight: 700;
        font-size: 1.25rem;
    }
    .reserve_a_seat .box_body .seat-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: .5rem;
    }
    .reserve_a_seat .box_body .filled-text {
        color: #737578;
    }
    .reserve_a_seat .box_body .left-text {
        color: #995151;
        font-weight: 500;
    }
    .reserve_a_seat .box_body .progress-bar {
        width: 100%;
        height: .5rem;
        background: #e5e7eb;
        border-radius: 50px;
        overflow: hidden;
    }
    .reserve_a_seat .box_body .progress {
        height: 100%;
        background: orange;
        border-radius: 50px;
        transition: width 0.4s ease;
    }

    .reserve_a_seat .box_body .payment_select_box{
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .reserve_a_seat .box_body .payment_select_box .pay_option{
        padding: 1rem;
        border: 1px solid #e5e4f2;
        border-radius: .375rem;
        /* width: stretch; */
        width: 13rem;
        font-weight: 600;
        cursor: pointer;
    }
    .reserve_a_seat .box_body .payment_select_box .pay_option.active {
        background: #e5e4f2;
        border-color: #50519e;
        color: #50519e;
    }
    .reserve_a_seat .box_body .payment_select_box .pay_option .fi {
        color: #cccbdd;
        font-size: 1rem;
        float: right;
    }
    .reserve_a_seat .box_body .payment_select_box .pay_option.active .fi {
        color: #50519e;
    }

    .reserve_a_seat .box_body .agree-check {
        display: flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
    }
    .reserve_a_seat .box_body .agree-check input {
        display: none;
    }
    .reserve_a_seat .box_body .checkmark {
        width: 1.25rem;
        height: 1.25rem;
        border: 2px solid #e5e4f2;
        border-radius: .375rem;
        position: relative;
        transition: 0.3s ease;
        margin-right: .75rem;
    }
    .reserve_a_seat .box_body .agree-check input:checked + .checkmark {
        background: #50519e;
        border-color: #50519e;
    }
    .reserve_a_seat .box_body .checkmark::after {
        content: "";
        position: absolute;
        left: 0.375rem;
        top: 0.125rem;
        width: 0.313rem;
        height: 0.625rem;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg) scale(0);
        transition: 0.2s ease;
    }
    .reserve_a_seat .box_body .agree-check input:checked + .checkmark::after {
        transform: rotate(45deg) scale(1);
    }

    .reserve_a_seat .confirm_btn, .reserve_a_seat .back_btn {
        font-size: .95rem;
        padding: 1rem;
        width: 100%;
    }

    .reserve_a_seat .right_box{
        background: #fff;
        /* height: 100%;
        min-height: 31rem; */
        border-radius: .375rem;
    }
    .reserve_a_seat .right_box .event_box {
        padding: 1rem;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: .75rem;
        background-image: linear-gradient(to right, #413c6d 80%, #6e436e);
        background: linear-gradient(135deg, #232045 0%, #2e9e61 40%, #38a26a 100%);
    }
    .reserve_a_seat .right_box .event_box .user-info-item .left img{
        border-radius: 8px;
        margin-top: 4px;
    }
    .reserve_a_seat .right_box .event_box .user-info-item .right .bold-line-sm{
        color: #fff;
    }
    .reserve_a_seat .right_box .event_box .user-info-item .right .light-text{
        color: #e6e6e7;
    }
    .event-page .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #5b5bd6 40%, #5b5bd6 100%);
    }
    .workshop-page .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #2e9e61 40%, #38a26a 100%);
    }
    .course-page .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #c43e0e 40%, #c6481c 100%);
    }
    .reserve_a_seat .right_box .event_box::before {
        content: '';
        position: absolute;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        border: 28px solid rgba(255, 255, 255, 0.08);
        right: -40px;
        top: -50px;
    }
    .reserve_a_seat .right_box .event_box .featured_bdg {
        font-weight: 600;
        background: transparent;
        border: 1px solid #aaadb1cf;
        padding: .25rem .75rem;
        text-transform: uppercase;
        color: #e3e0e0;
        border-radius: 1.25rem;
        margin-bottom: .75rem;
    }
    .reserve_a_seat .right_box .event_box .featured_bdg .dot {
        background: #2eca8b;
        width: .5rem;
        height: .5rem;
        display: inline-flex;
        border-radius: 50%;
        top: 0.3rem;
        position: relative;
        margin-right: .25rem;
    }
    .reserve_a_seat .right_box .event_box .title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        line-height: 1.25;
        display: block;
        color: #e3e0e0;
        margin-top: 1rem;
    }
    .reserve_a_seat .right_box .event_box .item {
        padding-bottom: .25rem;
        color: #b1b1b1;
    }
    .reserve_a_seat .right_box .event_box .item .fi {
        position: relative;
        top: 0.1rem;
        margin-right: .5rem;
        color: #b1b1b1b0;
        font-size: .75rem;
    }
    .reserve_a_seat .right_box .event_box .item .bold {
        font-weight: 500;
        font-size: .85rem;
    }

    .reserve_a_seat .right_box .order_other{
        padding: 1rem;
    }
    .reserve_a_seat .right_box .order_other .light_text.light_title {
        font-weight: 400;
        text-transform: uppercase;
        font-size: .85rem;
        color: #5a5780;
    }
    .reserve_a_seat .right_box .order_other .order_box .item{
        display: flex;
        width: 100%;
            padding-bottom: .5rem;
    }
    .reserve_a_seat .right_box .order_other .order_box .item .left{
        width: 50%;
    }
    .reserve_a_seat .right_box .order_other .order_box .item .right{
        width: 50%;
        font-weight: 600;
        text-align: right;
    }
    .reserve_a_seat .right_box .order_other .order_box .item:last-child{
        line-height: 1.25;
        letter-spacing: .25px;
        font-weight: 600;
        padding: .75rem 0;
        border-top: 1px solid #afaad652;
        border-bottom: 1px solid #afaad652;
    }
    .reserve_a_seat .right_box .order_other .order_box .item:last-child .right{
        /* font-weight: 700; */
    }
    .reserve_a_seat .right_box .order_other .tick_list{
        list-style-type: none;
        padding-left: 0;
    }
    .reserve_a_seat .right_box .order_other .tick_list li{
        margin-bottom: .25rem;
    }
    .reserve_a_seat .right_box .order_other .tick_list li .fi{
        font-size: 0.725rem;
        top: .1rem;
        position: relative;
        color: #1ac37f;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
        padding-bottom: 1.25rem;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item:last-child{
        padding-bottom: .5rem;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item .left {
        background: #ddd2db;
        width: 2rem;
        height: 2rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 2rem;
        font-size: .8rem;
        font-weight: 400;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item .right {
        width: calc(100% - 2.05rem);
        align-self: center;
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item .right .bold_text {
        color: #303544;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item .right .light_text {
        text-transform: none !important;
        font-size: .85rem;
        font-weight: 300 !important;
    }
    .reserve_a_seat .right_box .order_other .speaker_box .flex_item .right .uni_name {
        font-weight: 300;
        font-size: .85rem;
        color: #50519e;
    }

    .reserve_a_seat .assurance_box{
        display: flex;
        gap: 1rem;
    }
    .reserve_a_seat .assurance_box .item{
        padding: 1rem;
        /* border: 1px solid #e5e4f2; */
        border-radius: .375rem;
        width: stretch;
        font-size: .8rem;
        font-weight: 400;
        color: #50519e;
        text-align: center;
        background: #ebeaf3;
        border: 1px solid #dbdae2;
    }
    .reserve_a_seat .assurance_box .item .fi{
        display: block;
    }

    /* Wallet balance banner inside payment section */
    .wallet-pay-banner {
        background: #ddd2db;
        border: 1.5px solid rgb(208 206 208);
        border-radius: var(--radius-sm);
        padding: 16px 18px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .wpb-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .wpb-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--primary-soft);
        border: 1.5px solid rgba(91, 91, 214, .2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: var(--primary);
        flex-shrink: 0;
        box-shadow: 0 2px 10px rgba(91, 91, 214, .10);
    }
    .wpb-label {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #6b689a;
        margin-bottom: 3px;
    }
    .wpb-amount {
        font-family: var(--mono);
        font-size: 22px;
        font-weight: 500;
        color: var(--navy);
        letter-spacing: -0.5px;
        line-height: 1;
    }
    .wpb-id {
        font-size: 10px;
        color: var(--primary);
        margin-top: 3px;
        font-weight: 400;
    }
    .wpb-status {
        text-align: right;
        flex-shrink: 0;
    }
    .wpb-verified {
        font-size: 9.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
        background: var(--success-soft);
        color: var(--success);
        border: 1px solid rgba(46, 158, 97, .2);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 4px;
    }
    .wpb-verified-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success);
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.35;
        }
    }
    .wpb-topup {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--primary);
        cursor: pointer;
        text-decoration: none !important;
        display: flex;
        align-items: center;
        gap: 4px;
        justify-content: flex-end;
    }
    .wpb-topup:hover {
        color: var(--primary-light);
    }
    /* Wallet deduction breakdown */
    .wallet-deduct-box {
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        overflow: hidden;
        margin-bottom: 14px;
    }
    .wdb-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 14px;
        font-size: 12.5px;
        border-bottom: 1px solid var(--border);
    }
    .wdb-row:last-child {
        border-bottom: none;
        background: rgba(91, 91, 214, .04);
        font-weight: 700;
    }
    .wdb-row:nth-child(3) {
        background: #fff;
    }
    .wdb-row:nth-child(3) .wdb-lbl {
        font-weight: 600;
        color: var(--navy);
    }
    .wdb-row.shortfall{
        background: var(--accent-soft);
    }
    .wdb-row.shortfall .wdb-val{
        color: var(--accent);
    }
    .wdb-lbl {
        color: #5a5780;
        font-weight: 500;
    }
    .wdb-val {
        color: var(--navy);
        font-family: var(--mono);
        font-size: 13px;
        font-weight: 600;
    }
    .wdb-val.green {
        color: var(--success);
    }
    .wdb-val.total {
        color: var(--navy);
        font-size: 14px;
    }
    .wdb-val.after {
        color: var(--primary);
    }
    /* Wallet sufficient / insufficient states */
    .wallet-state-ok {
        background: var(--success-soft);
        border-radius: var(--radius-sm);
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 500;
        color: var(--success);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wallet-state-warn {
        background: var(--warning-soft);
        border: 1.5px solid rgba(201, 122, 16, .25);
        border-radius: var(--radius-sm);
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 600;
        color: var(--warning);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }
    .wallet-state-err {
        background: var(--accent-soft);
        border-radius: var(--radius-sm);
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 500;
        color: var(--accent);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    /* Disabled wallet Confirm & Pay (shortfall) */
    #wallet-pay-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
        pointer-events: none;
    }
    /* Wallet PIN entry */
    .wallet-pin-section {
        margin-top: 4px;
    }
    .wallet-pin-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #5a5780;
        margin-bottom: 7px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pin-inputs {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 8px;
    }
    .pin-input {
        width: 44px;
        height: 44px;
        text-align: center;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--border);
        background: var(--surface-alt);
        font-family: var(--mono);
        font-size: 18px;
        color: var(--navy);
        outline: none;
        transition: border-color .18s, box-shadow .18s;
        -webkit-text-security: disc;
    }
    .pin-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(91, 91, 214, .12);
    }
    .pin-input.filled {
        border-color: var(--primary);
        background: #f0edfb;
    }
    .pin-sep {
        font-size: 18px;
        color: var(--border);
        font-weight: 300;
        margin: 0 2px;
    }
    .pin-hint {
        font-size: 10.5px;
        font-weight: 500;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .pin-hint a {
        color: var(--primary);
        font-weight: 600;
        cursor: pointer;
    }
    /* Pay option — Wallet tab */
    .reserve_a_seat .box_body .payment_select_box .pay_option.wallet-opt {
        position: relative;
    }
    .wallet-opt-badge {
        position: absolute;
        top: -8px;
        right: 8px;
        background: var(--primary);
        color: #fff;
        font-size: 8.5px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        padding: 2px 7px;
        border-radius: 20px;
    }


    #card-element.form-control.stripe-focus {
        border-color: #afaad6 !important;
    }

    #card-element{
        height: 50px;
        padding-top: 16px;
    }
    /* Button Button--pay{
        background: #fff;
        border-color: #dcdaf1;
    } */

    .user-info-item{
        display: flex;
        gap: .5rem;
    }
    .user-info-item .left {
        width: 2rem;
    }
    .user-info-item .left .fi {
        background: var(--primary-soft);
        font-size: 14px;
        width: 1.875rem;
        height: 1.875rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 32px;
        color: var(--primary);
        display: block;
        margin-top: 0.3rem;
    }
    .user-info-item .right {
        width: calc(100% - 2rem);
        align-self: flex-start;
        line-height: 1.25;
    }

    .event-page .hero .hero-sub .fi{
        color: var(--primary);
    }
    .workshop-page .hero .hero-sub .fi{
        color: var(--success);
    }
    .course-page .hero .hero-sub .fi{
        color: var(--accent-c);
    }
    .workshop-page .user-info-item .left .fi{
        background: #e4f7ee;
        color: #2e9e61;
    }
    .course-page .user-info-item .left .fi{
        background: #fdecea;
        color: #c0392b;
    }
    .workshop-page.espresso .hero .gen-badge{
        background: #d1e8ff;
        color: #0377e9;
    }
    .workshop-page.double-shot .hero .gen-badge{
        background: #fff1cf;
        color: #8d6400;
    }
    .workshop-page.cafe-talk .hero .gen-badge{
        background: #e0e4e4;
        color: #006a6a;
    }
    .workshop-page.espresso .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #1e90ff 40%, #1e90ff 100%);
    }
    .workshop-page.double-shot .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #8d6400 40%, #8d6400c2 100%);
    }
    .workshop-page.cafe-talk .reserve_a_seat .right_box .event_box {
        background: linear-gradient(135deg, #232045 0%, #008b8b 40%, #008b8bc9 100%);
    }

    /* Toast notifications (wallet payment / booking messages) */
    .rc-toast-wrap {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        max-width: 360px;
        pointer-events: none;
    }
    .rc-toast {
        background: #1e1b3a;
        color: #fff;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        box-shadow: 0 10px 30px rgba(30, 27, 58, .25);
        border-left: 4px solid #1e90ff;
        opacity: 1;
        transition: opacity .3s ease;
        animation: rcToastIn .25s ease-out;
        pointer-events: auto;
    }
    .rc-toast.success { border-left-color: #03b459; }
    .rc-toast.danger {
        background: #e5484d;
        border-left-color: #b91c1c;
    }
    .rc-toast.warn { border-left-color: #f5a524; }
    @keyframes rcToastIn {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 575px) {
        .rc-toast-wrap { left: 12px; right: 12px; top: 12px; max-width: none; align-items: stretch; }
    }
</style>
@endpush
@section('content')
<div class="row
@if($featuredEvent->create_type=="event")
event-page
@elseif($featuredEvent->create_type=="workshop")
workshop-page
    @if($featuredEvent->session_type == "espresso")
        espresso
    @elseif($featuredEvent->session_type == "double_shot")
        double-shot
    @elseif($featuredEvent->session_type == "cafe_talk")
        cafe-talk
    @endif
@elseif($featuredEvent->create_type=="course")
course-page
@endif
">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/event/details/'. $featuredEvent->id) }}">Details</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Reserve Seat</li>
                    </ul>
                </nav>

                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">
                                    <div class="gen-badge">
                                        @php
                                            $type = [
                                                'event'=>'Event',
                                                'workshop'=>'Workshop',
                                                'course'=>'Course',
                                            ];
                                        @endphp
                                        @if($featuredEvent->create_type === 'workshop' && in_array($featuredEvent->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true))
                                            {{ event_session_type_label($featuredEvent->session_type) }}
                                        @else
                                            {{ $featuredEvent->create_type ? $type[$featuredEvent->create_type] : '' }}
                                        @endif
                                    </div>
                                    Reserve Your Seat
                                </div>
                                <a href="{{ url('/event/details/'. $featuredEvent->id) }}">
                                    <h1 class="hov_clr">{{ $featuredEvent->title }}</h1>
                                </a>
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="hero-sub">
                                            <i class="fi fi-rr-calendar"></i>
                                            @php
                                                $memberTz = local_tz($cafeUser);
                                                $startDateTime = event_session_start($featuredEvent);
                                                $endDateTime = event_session_end($featuredEvent);
                                                $eventStartDate = $startDateTime ? $startDateTime->copy()->setTimezone($memberTz) : null;
                                                $eventEndDate = $endDateTime ? $endDateTime->copy()->setTimezone($memberTz) : null;
                                                $dateDisplay = $startDateTime ?: $eventStartDate;
                                                //$now = \Carbon\Carbon::now($tz);
                                                //$isEnded = $now->greaterThan($eventEndDate);

                                                $duration = ($eventStartDate && $eventEndDate)
                                                    ? $eventStartDate->diff($eventEndDate)
                                                    : null;

                                                $parts = [];

                                                if ($duration && $duration->d > 0) {
                                                    $parts[] = $duration->d . ' day' . ($duration->d > 1 ? 's' : '');
                                                }

                                                if ($duration && $duration->h > 0) {
                                                    $parts[] = $duration->h . ' hour' . ($duration->h > 1 ? 's' : '');
                                                }

                                                if ($duration && $duration->i > 0) {
                                                    $parts[] = $duration->i . ' minute' . ($duration->i > 1 ? 's' : '');
                                                }

                                                $isOnline = $featuredEvent->session_format == 'online';
                                                $isInPerson = $featuredEvent->session_format == 'in_person';

                                            @endphp
                                            Date : <span class="bold">{{ $dateDisplay ? $dateDisplay->format('l') . ', ' . $dateDisplay->format('d M Y') : '' }}</span>
                                        </span>
                                        <span class="hero-sub d-block mb-0">
                                            <i class="fi fi-rr-clock"></i>
                                            Time & Duration : <span class="bold">{{ $eventStartDate ? $eventStartDate->format('h:i A') : '' }} – {{ $eventEndDate ? $eventEndDate->format('h:i A') : '' }}
                                                    ( {{ implode(' ', $parts) }} )</span>
                                        </span>
                                    </div>
                                    <div class="col-md-6">
                                        @if($isOnline || $isInPerson)
                                        <span class="hero-sub">
                                            @if($isOnline)
                                                <i class="fi fi-rr-computer"></i>
                                            @elseif($isInPerson)
                                                <i class="fi fi-rr-marker"></i>
                                            @endif
                                            Format : <span class="bold">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                                        </span>
                                        @endif

                                        @if($isInPerson)
                                            @php
                                                $venueAddressParts = array_filter([
                                                    $featuredEvent->venue_name,
                                                    $featuredEvent->venue_address,
                                                    $featuredEvent->venue_city,
                                                    $featuredEvent->venue_post_code,
                                                    optional($featuredEvent->venueCountry)->name,
                                                ]);
                                                $venueFullAddress = implode(', ', $venueAddressParts);
                                            @endphp
                                            @if($venueFullAddress)
                                                <span class="hero-sub d-block">
                                                        <i class="fi fi-rr-marker"></i>
                                                    Location : <span class="bold">{{ $venueFullAddress }}</span>
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                {{-- <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $upcomingBooking ?? 0}}</div>
                                        <div class="stat-label">Upcoming</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0</div>
                                        <div class="stat-label">Attended</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalBookings ?? 0}}</div>
                                        <div class="stat-label">Total<br>Bookings</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">{{ $formattedPaid ?? 0}}</div>
                                        <div class="stat-label">Total Paid</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <div class="reserve_a_seat">
                    @php
                        $bookingAbsenceYear = (int) now()->year;
                        $bookingAbsentCount = member_absent_count_for_year(auth('researchcafe')->id(), $bookingAbsenceYear);
                        $bookingFreeResumeOn = free_session_absence_resume_date($bookingAbsenceYear);
                    @endphp
                    @if($bookingAbsentCount === 0)
                        <div class="free-session-notice info">
                            <div class="notice-main">
                                <i class="fi fi-rr-info notice-icon"></i>
                                <span class="notice-pill">Free sessions</span>
                                <span class="notice-copy">If you register but don't show up to more than 2 free sessions in a year, you'll be ineligible for further free sessions for the rest of that year.</span>
                            </div>
                        </div>
                    @elseif($bookingAbsentCount === 1)
                        <div class="free-session-notice warn">
                            <div class="notice-main">
                                <i class="fi fi-rr-triangle-warning notice-icon"></i>
                                <span class="notice-pill">1 Absence</span>
                                <span class="notice-copy">You were absent from 1 free session. Missing another one will prevent you from registering for further free sessions this year.</span>
                            </div>
                        </div>
                    @elseif($bookingAbsentCount >= 2)
                        <div class="free-session-notice blocked">
                            <div class="notice-main">
                                <i class="fi fi-rr-ban notice-icon"></i>
                                <span class="notice-pill">Not eligible</span>
                                <span class="notice-copy">You were absent from {{ $bookingAbsentCount }} free sessions this year, so you can't register for more free sessions until {{ $bookingFreeResumeOn }}.You can still register for paid sessions.</span>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-8">

                            <form action="{{ route('stripe.post') }}" method="post"  id="checkout-form">
                                @csrf
                                <input type='hidden' name='stripeToken' id='stripe-token-id'>
                                <input type='hidden' name='user_id' value="{{ $cafeUser->id}}">
                                <input type='hidden' name='event_id' value="{{ $featuredEvent->id}}">
                                <input type='hidden' name='admission_type' value="{{ $featuredEvent->admission_type}}">
                                <div class="box">
                                    <div class="box_head">
                                        <div class="left">
                                            <i class="fi fi-rr-user"></i>
                                        </div>
                                        <div class="right">
                                            <div class="main_line">Personal Information</div>
                                            <span class="light-text">We'll use this to send your confirmation and joining link</span>
                                        </div>
                                    </div>
                                    <div class="box_body">
                                        <!-- User Info -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="user-info-item">
                                                            <div class="left">
                                                                <i class="fi fi-rr-user"></i>
                                                            </div>
                                                            <div class="right">
                                                                <div class="light-text">Full Name</div>
                                                                <div class="bold-line-sm">{{ $cafeUser->first_name }} {{ $cafeUser->last_name }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="user-info-item">
                                                            <div class="left">
                                                                <i class="fi fi-rr-envelope"></i>
                                                            </div>
                                                            <div class="right">
                                                                <div class="light-text">Email</div>
                                                                <div class="bold-line-sm">{{ $cafeUser->email }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="user-info-item">
                                                            <div class="left">
                                                                <i class="fi fi-rr-marker"></i>
                                                            </div>
                                                            <div class="right">
                                                                <div class="light-text">Present Location</div>
                                                                <div class="bold-line-sm">{{ $cafeUser->presentLocation->name ?? 'N/A' }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @php
                                                        $academicLevel = [
                                                            '00' => 'Below Undergraduate',
                                                            '01' => 'Undergraduate',
                                                            '02' => 'PostGraduate',
                                                            '03' => 'PhD Student',
                                                            '04' => 'PhD Candidate',
                                                            '05' => 'Post PhD or Higher',
                                                            '06' => 'Degree',
                                                            '07' => 'Bachelor',
                                                            '08' => 'Masters',
                                                            '09' => 'MPhil',
                                                            '10' => 'PhD Candidate',
                                                        ];
                                                    @endphp
                                                    <div class="col-md-6 mb-4">
                                                        <div class="user-info-item">
                                                            <div class="left">
                                                                <i class="fi fi-rr-badge"></i>
                                                            </div>
                                                            <div class="right">
                                                                <div class="light-text">Academic Level</div>
                                                                <div class="bold-line-sm">{{ $academicLevel[$cafeUser->height_academic_level] ?? ''}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Form Fields -->
                                        {{-- <div class="row g-3">
                                            <div class="col-md-12 form-group">
                                                <label for="phone" class="form-label">Phone Number<span class="text-danger">*</span></label>
                                                <input type="text" name="phone" class="form-control" placeholder="Provide Phone Number" required="">
                                            </div>
                                        </div> --}}
                                        <!-- Form Fields -->
                                        <div class="row g-3" style="{{ $isOnline ? 'display: none;' : '' }}">
                                            <div class="col-md-12 form-group">
                                                <label for="phone" class="form-label">Phone Number<span class="text-danger">*</span></label>
                                                <input type="text" name="phone" class="form-control" placeholder="Provide Phone Number" {{ $isOnline ? '' : 'required' }}>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box mt-4">
                                    <div class="box_head">
                                        <div class="left">
                                            <i class="fi fi-rr-graduation-cap"></i>
                                        </div>
                                        <div class="right">
                                            <div class="main_line">Academic Background</div>
                                            <span class="light-text">Helps us tailor the session to your needs</span>
                                        </div>
                                    </div>
                                    <div class="box_body">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label for="study_field" class="form-label">Field of Study <span class="text-danger">*</span></label>
                                                <input type="text" name="study_field" class="form-control" placeholder="Provide Field of Study" required="">
                                            </div>
                                            {{-- <div class="col-md-12 form-group">
                                                <label for="challenge" class="form-label">What's your biggest challenge?</label>
                                                <textarea name="challenge" class="form-control" id="" rows="3"></textarea>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="box mt-4">
                                    @php
                                        $totalReg = $featuredEvent->event_reg_members_count ?? 0;
                                        $maxCapacity = (int) ($featuredEvent->capacity ?? 0);

                                        $amount = $featuredEvent->admission_amount ?? 0;
                                        $currency = $featuredEvent->admission_currency ?? '£';
                                        $currencyLabel = getCurrencyLabel($currency);
                                        $max_reservation = (int) ($featuredEvent->max_reservation ?? 0);

                                        $remaining = max($maxCapacity - $totalReg, 0);
                                        $isFull = $remaining === 0;

                                        $percentBooked = $maxCapacity > 0
                                            ? min(100, ($totalReg / $maxCapacity) * 100)
                                            : 0;
                                        $filledPercent = round($percentBooked);
                                        $percentLeft = 100 - $percentBooked;

                                        $showLimited = $percentBooked >= 80; // 20% left
                                    @endphp
                                    <div class="box_head">
                                        <div class="left">
                                            <i class="fi fi-rr-users"></i>
                                        </div>
                                        <div class="right">
                                            <div class="main_line">Number of Seats</div>
                                            <span class="light-text">You can book up to {{ $max_reservation }} seats per registration</span>
                                        </div>
                                    </div>

                                    <div class="box_body">
                                        <div class="row">
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label">Select Quantity</label>
                                                <div class="qty_wrapper">
                                                    <button type="button" class="qty_btn" onclick="decreaseQty()">−</button>
                                                    <input type="text" name="qty" id="qty" value="1" readonly>
                                                    <button type="button" class="qty_btn" onclick="increaseQty()">+</button>
                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group mb-3 text-end">
                                                <label class="form-label mb-0">Price per seat</label>
                                                @if($featuredEvent->admission_type === 'paid')
                                                    <span class="per_seat">{{ $currencyLabel }} {{ number_format($amount) }}</span>
                                                    <input type='hidden' class="payment_amount" name='payment_amount' value="{{ $amount}}">
                                                    <input type='hidden' class="payment_currency" name='currency' value="{{ $currency}}">
                                                @else
                                                    <span class="gen-badge green mt-2">
                                                        Free
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-12 form-group"  style="display: {{ $percentBooked >= 20 ? 'block' : 'none' }};">
                                                <div class="seat-wrapper">
                                                    <div class="seat-info">
                                                        <span class="filled-text">
                                                            <span id="filled">{{ $totalReg }}</span> /
                                                            <span id="total">{{ $maxCapacity }}</span> seats filled
                                                        </span>
                                                        <span class="left-text">
                                                            Only <span id="left">{{ $remaining }}</span> left
                                                        </span>
                                                    </div>
                                                    <div class="progress-bar">
                                                        <div class="progress" id="progress" style="width: {{  $filledPercent }}%;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($featuredEvent->admission_type === 'paid')
                                    <div class="box mt-4">
                                        <div class="box_head">
                                            <div class="left">
                                                <i class="fi fi-rr-credit-card"></i>
                                            </div>
                                            <div class="right">
                                                <div class="main_line">Payment Details</div>
                                                <span class="light-text">Your payment is encrypted and secure</span>
                                            </div>
                                        </div>
                                        <div class="box_body">
                                            <div class="payment_select_box">
                                                <div class="pay_option active" data-target="#card_form">
                                                    Card
                                                    <i class="fi fi-rr-dot-circle"></i>
                                                </div>
                                                {{-- <div class="pay_option" data-target="#paypal_form">
                                                    Paypal
                                                    <i class="fi fi-rr-dot-circle"></i>
                                                </div> --}}
                                                {{-- <div class="pay_option" data-target="#bank_form">
                                                    Bank Transfer
                                                    <i class="fi fi-rr-dot-circle"></i>
                                                </div> --}}
                                                @if($walletAccessible)
                                                <div class="pay_option wallet-opt" data-target="#wallet_form">
                                                    <span class="wallet-opt-badge">Instant</span>
                                                    Research Café Wallet
                                                    <i class="fi fi-rr-dot-circle"></i>
                                                </div>
                                                @endif
                                            </div>
                                            <div id="card_form" class="payment_details" style="display:block">
                                                <div class="row">
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label for="cardholder_name" class="form-label">Cardholder Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="cardholder_name" class="form-control" placeholder="Cardholder Name" required="">
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label for="card_number" class="form-label">Card Number <span class="text-danger">*</span></label>
                                                        <div id="card-element" class="form-control"></div>
                                                    </div>
                                                    <div class="col-md-12 form-group mb-3">
                                                        <label for="postal_code" class="form-label">Postal / ZIP Code <span class="text-danger">*</span></label>
                                                        <input type="text" id="postal_code" name="postal_code" class="form-control" placeholder="e.g. AB12 3UK or 10001" autocomplete="postal-code" maxlength="12" required>
                                                    </div>

                                                </div>
                                            </div>
                                            {{-- <div id="paypal_form" class="payment_details" style="display:none">
                                                Paypal payment
                                            </div>
                                            <div id="bank_form" class="payment_details" style="display:none">
                                                Bank Transfer
                                            </div> --}}
                                            @if($walletAccessible)
                                            <div id="wallet_form" class="payment_details" style="display:none">
                                                <div class="wallet-pay-banner">
                                                    <div class="wpb-left">
                                                        <div class="wpb-icon"><i class="fi fi-rr-wallet"></i></div>
                                                        <div>
                                                            <div class="wpb-label">Research Café Wallet Balance</div>
                                                            <div class="wpb-amount">£<span id="walletBalDisplay">{{ number_format((float) ($cafeWallet->balance ?? 0), 2) }}</span></div>
                                                            <div class="wpb-id">{{ $cafeWallet->wallet_number ?? '' }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="wpb-status">
                                                        <div class="wpb-verified">
                                                            <span class="wpb-verified-dot"></span>
                                                            Active
                                                        </div>
                                                        {{-- <a class="wpb-topup" onclick="openTopup()">
                                                            <i class="fi fi-rr-add" style="font-size:11px;"></i>
                                                            Top up
                                                        </a> --}}
                                                    </div>
                                                </div>
                                                <div class="wallet-deduct-box">
                                                    <div class="wdb-row">
                                                        <span class="wdb-lbl">Seat × <span id="wdb-qty">1</span></span>
                                                        <span class="wdb-val">£<span id="wdb-subtotal">{{ number_format((float) ($amount ?? 0), 2) }}</span></span>
                                                    </div>
                                                    {{-- <div class="wdb-row">
                                                        <span class="wdb-lbl">Booking fee</span>
                                                        <span class="wdb-val green">Free</span>
                                                    </div> --}}
                                                    <div class="wdb-row">
                                                        <span class="wdb-lbl">Total Charge</span>
                                                        <span class="wdb-val total">£<span id="wdb-total">{{ number_format((float) ($amount ?? 0), 2) }}</span></span>
                                                    </div>
                                                    @php $balanceAfter = (float) ($cafeWallet->balance ?? 0) - (float) ($amount ?? 0); @endphp
                                                    <div class="wdb-row" id="wdbAfterRow" style="border-bottom:none;{{ $balanceAfter > 0 ? '' : ' display:none;' }}">
                                                        <span class="wdb-lbl">Balance after payment</span>
                                                        <span class="wdb-val after">£<span id="wdb-after">{{ number_format(max($balanceAfter, 0), 2) }}</span></span>
                                                    </div>
                                                    <div class="wdb-row shortfall" id="wdbShortfallRow" style="border-bottom:none;{{ $balanceAfter < 0 ? '' : ' display:none;' }}">
                                                        <span class="wdb-lbl">Shortfall</span>
                                                        <span class="wdb-val after"><span id="wdb-shortfall">{{ $balanceAfter < 0 ? '-' : '' }}£{{ number_format(max(-(float) $balanceAfter, 0), 2) }}</span></span>
                                                    </div>
                                                </div>
                                                <div class="wallet-state-ok" id="walletStateOk">
                                                    <i class="fi fi-rr-shield-check"></i>
                                                    Your wallet has sufficient funds for this booking.
                                                </div>
                                                <div class="wallet-state-err" id="walletStateErr" style="display:none">
                                                    <i class="fi fi-rr-exclamation"></i>
                                                    Not enough funds to cover this booking. Your wallet is £{{ number_format(max(-(float) $balanceAfter, 0), 2) }} short of the total. Please pay by card to complete this booking.
                                                </div>
                                                {{-- <div class="wallet-pin-section" id="walletPinSection">
                                                    <div class="wallet-pin-label">
                                                        <i class="fi fi-rr-lock" style="font-size:11px;"></i>
                                                        Enter Wallet PIN
                                                    </div>
                                                    <div class="pin-inputs">
                                                        <input class="pin-input" type="password" maxlength="1" inputmode="numeric" pattern="[0-9]*" id="pin1" oninput="pinMove(this,'pin2')" onkeydown="pinBack(event,this,null)"/>
                                                        <input class="pin-input" type="password" maxlength="1" inputmode="numeric" pattern="[0-9]*" id="pin2" oninput="pinMove(this,'pin3')" onkeydown="pinBack(event,this,'pin1')"/>
                                                        <input class="pin-input" type="password" maxlength="1" inputmode="numeric" pattern="[0-9]*" id="pin3" oninput="pinMove(this,'pin4')" onkeydown="pinBack(event,this,'pin2')"/>
                                                        <span class="pin-sep">—</span>
                                                        <input class="pin-input" type="password" maxlength="1" inputmode="numeric" pattern="[0-9]*" id="pin4" oninput="pinMove(this,null)" onkeydown="pinBack(event,this,'pin3')"/>
                                                    </div>
                                                    <div class="pin-hint">
                                                        <i class="fi fi-rr-info" style="font-size:10px;"></i>
                                                        4-digit PIN set during wallet activation.&nbsp;<a onclick="showToastMsg('A PIN reset link has been sent to your email.','warn')">Forgot PIN?</a>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                @if($featuredEvent->admission_type === 'paid')
                                    {{-- Card payment: own agreement checkbox, Cancel and Confirm & Pay --}}
                                    <div id="cardActions">
                                        <div class="box mt-4">
                                            <div class="box_body">
                                                <label class="agree-check">
                                                    <input type="checkbox" id="cardAgree" required>
                                                    <span class="checkmark"></span>
                                                    I agree to the&nbsp;<a href="https://researchadmission.com/terms-of-business" class="hov_clr">Terms of Business</a>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <a href="{{ url('/event/details/'. $featuredEvent->id) }}" type="button" class="btn gen_btn_cl back_btn mt-4">Cancel</a>
                                            </div>
                                            <div class="col-md-10">
                                                <button id='pay-btn' type="button" onclick="createToken()" class="btn gen_btn confirm_btn mt-4">Confirm & Pay <span class="confirm_pay">{{ $currencyLabel}} {{ $amount}} </span></button>
                                            </div>
                                        </div>
                                    </div>
                                    @if($walletAccessible)
                                        {{-- Wallet payment: own agreement checkbox, Cancel and Confirm & Pay --}}
                                        <div id="walletActions" style="display:none;">
                                            <div class="box mt-4">
                                                <div class="box_body">
                                                    <label class="agree-check">
                                                        <input type="checkbox" id="walletAgree">
                                                        <span class="checkmark"></span>
                                                        I agree to the&nbsp;<a href="https://researchadmission.com/terms-of-business" class="hov_clr">Terms of Business</a>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <a href="{{ url('/event/details/'. $featuredEvent->id) }}" type="button" class="btn gen_btn_cl back_btn mt-4">Cancel</a>
                                                </div>
                                                <div class="col-md-10">
                                                    <button id="wallet-pay-btn" type="button" onclick="confirmWalletPayment()" class="btn gen_btn confirm_btn mt-4">Confirm & Pay <span class="confirm_pay">{{ $currencyLabel}} {{ $amount}} </span></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="box mt-4">
                                        <div class="box_body">
                                            <label class="agree-check">
                                                <input type="checkbox" required>
                                                <span class="checkmark"></span>
                                                I agree to the&nbsp;<a href="https://researchadmission.com/terms-of-business" class="hov_clr">Terms of Business</a>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <a href="{{ url('/event/details/'. $featuredEvent->id) }}" type="button" class="btn gen_btn_cl back_btn mt-4">Cancel</a>
                                        </div>
                                        <div class="col-md-10">
                                            <button id="fee_booking_btn" type="button" onclick="createFreeBooking()" class="btn gen_btn confirm_btn mt-4">Confirm</button>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>

                        <div class="col-md-4">
                            <div class="right_box">
                                <div class="event_box">

                                    @php
                                        $hostName = null;
                                        $hostType = null;
                                        $hostUni = null;
                                        $hostDes = null;
                                        $hostCoun = null;
                                        $hostPhoto = null;
                                        $isSessionType = $featuredEvent->create_type === 'workshop' && in_array($featuredEvent->session_type, [\App\Models\Event::SESSION_TYPE_ESPRESSO, \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT, \App\Models\Event::SESSION_TYPE_CAFE_TALK], true);

                                        if ($featuredEvent->host_type === 'member' && !empty($featuredEvent->host_member_id)) {

                                            $hostMember = $featuredEvent->hostMember;

                                            $hostName = trim(
                                                ($hostMember?->first_name ?? '') . ' ' .
                                                ($hostMember?->last_name ?? '')
                                            );

                                            $hostType = 'Member';
                                            $hostUni = $hostMember?->university;
                                            $hostDes = $hostMember?->designation;
                                            $hostCoun = $hostMember?->country?->name;
                                            $hostPhoto = $hostMember?->profile_photo;

                                        } elseif ($featuredEvent->host_type === 'company' && !empty($featuredEvent->host_company_id)) {

                                            $hostCompany = $featuredEvent->hostCompany;

                                            $hostName = $hostCompany?->name;
                                            $hostType = 'Organisation';
                                        }
                                    @endphp
                                   @if(!empty($hostName))
                                        <div class="user-info-item mb-3">
                                            <div class="left">
                                                @if($featuredEvent->host_type === 'member')
                                                    @php
                                                        $host_photo = optional($featuredEvent->hostMember)->profile_photo ?? '';
                                                    @endphp
                                                    @if($host_photo)
                                                        <img src="{{tmp_aws_media($host_photo) }}" class="img-fluid" alt="Logo">
                                                    @else
                                                        <i class="fi fi-rr-user"></i>
                                                    @endif
                                                @else
                                                    <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                                @endif
                                            </div>
                                            <div class="right">
                                                @php
                                                    $roleMeta = [
                                                        'event'    => 'Host',
                                                        'workshop' => 'Tutor',
                                                        'course'   => 'Instructor',
                                                    ];
                                                    $userType = $isSessionType ? 'Speaker' : ($roleMeta[$featuredEvent->create_type] ?? '');
                                                @endphp
                                                <div class="light-text">{{ $userType }}</div>
                                                <div class="bold-line-sm">{{ $hostName }}</div>
                                                @if(!empty($hostDes))
                                                    <div class="light-text">
                                                        {{ $hostDes }}
                                                    </div>
                                                @endif
                                                @if($featuredEvent->host_type === 'member')
                                                    @php
                                                        $locationInfo = collect([$hostUni, $hostCoun])
                                                            ->filter()
                                                            ->implode(', ');
                                                    @endphp

                                                    @if($locationInfo)
                                                        <div class="light-text">
                                                            {{ $locationInfo }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    @if(!$isSessionType)
                                        <div class="user-info-item">
                                            <div class="left">
                                                <img src="{{ asset('/web/images/ra-square-logo-blue.png') }}" height="32" alt="">
                                            </div>
                                            <div class="right">
                                                <div class="light-text">{{ ($type[$featuredEvent->create_type] ?? 'Event') }} By</div>
                                                <div class="bold-line-sm">{{ $featuredEvent->event_by ?: 'Research Café' }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="order_other">
                                    <div class="light_text mb-3 light_title">Order Summary</div>
                                    <div class="order_box">
                                        <div class="item">
                                            <div class="left">Seat x <span class="seat_no">1</span></div>
                                            @if($featuredEvent->admission_type === 'paid')
                                                <div class="right total_order_seat">{{$currencyLabel}} {{ number_format($amount)}}</div>
                                            @else
                                                <div class="right">Free</div>
                                            @endif
                                        </div>

                                        @if($featuredEvent->admission_type === 'paid')
                                            <div class="item">
                                                <div class="left">Total Due</div>
                                                <div class="right total_due">{{$currencyLabel}} {{ number_format($amount)}}</div>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            @if(!($isSessionType && $featuredEvent->admission_type !== 'paid'))
                                <div class="assurance_box mt-4">
                                    <div class="item">
                                        <i class="fi fi-rr-shield"></i>
                                        Secure Payment
                                    </div>
                                    <div class="item">
                                        <i class="fi fi-rr-rotate-right"></i>
                                        Full Refund <br>If not attended
                                    </div>
                                    <div class="item">
                                        <i class="fi fi-rr-shield-trust"></i>
                                        Instant Confirmation
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="rc-toast-wrap" id="rcToastWrap"></div>
@endsection

@push('js')
<script src="https://js.stripe.com/v3/"></script>

<script>

    // FIX: define early so free/paid handlers never hit TDZ if later code throws
    const IS_ONLINE = {{ $isOnline ? 'true' : 'false' }};
    const IS_PAID = {{ $featuredEvent->admission_type === 'paid' ? 'true' : 'false' }};
    const MEMBERSHIP_NUMBER = @json($cafeUser->membership_number ?? '');

    const PRICE_PER_SEAT = {{ (float) ($amount ?? 0) }};

    const CURRENCY = @json($currency ?? '');
    const CURRENCY_LABEL = @json($currencyLabel ?? '');

    let qtyInput = document.getElementById("qty");

    const MAX_QTY = {{ (int) ($max_reservation ?? 1) }};

    function increaseQty() {
        if (!qtyInput) return;
        let current = parseInt(qtyInput.value) || 1;

        if (current < MAX_QTY) {
            current++;
            qtyInput.value = current;

           // if (activePayTarget === '#wallet_form') refreshWalletUI();
            updateConfirmBtn();
        }
    }

    function decreaseQty() {
        if (!qtyInput) return;
        let current = parseInt(qtyInput.value) || 1;

        if (current > 1) {
            current--;
            qtyInput.value = current;

            //if (activePayTarget === '#wallet_form') refreshWalletUI();
            updateConfirmBtn();
        }
    }

    // FIX: null-safe — free bookings have no .per_seat / .confirm_pay etc.
    function updateConfirmBtn() {
        if (!qtyInput) return;

        let qty = parseInt(qtyInput.value) || 1;
        let total = qty * PRICE_PER_SEAT;
        let currency = CURRENCY;
        let currencyLabel = CURRENCY_LABEL || currency;

        const setText = (selector, value) => {
            document.querySelectorAll(selector).forEach(el => el.textContent = value);
        };
        const setValue = (selector, value) => {
            document.querySelectorAll(selector).forEach(el => el.value = value);
        };

        setText('.per_seat', `${currencyLabel} ${total}`);
        setValue('.payment_amount', `${total}`);
        setValue('.payment_currency', `${currency}`);
        setText('.total_order_seat', `${currencyLabel} ${total}`);
        setText('.total_due', `${currencyLabel} ${total}`);
        setText('.confirm_pay', `${currencyLabel} ${total}`);
        setText('.seat_no', `${qty}`);
    }

    let activePayTarget = null;

    document.querySelectorAll(".pay_option").forEach(btn => {
        btn.addEventListener("click", function () {
            document.querySelectorAll(".pay_option").forEach(i => i.classList.remove("active"));
            this.classList.add("active");

            const target = this.getAttribute("data-target");
            activePayTarget = target;

            document.querySelectorAll(".payment_details").forEach(f => f.style.display = "none");
            const targetEl = document.querySelector(target);
            if (targetEl) targetEl.style.display = "block";

            // Card and Wallet each have their own agreement checkbox + Cancel + Confirm & Pay.
            const cardActions = document.getElementById("cardActions");
            const walletActions = document.getElementById("walletActions");
            if (cardActions && walletActions) {
                const isWallet = target === "#wallet_form";
                cardActions.style.display = isWallet ? "none" : "";
                walletActions.style.display = isWallet ? "" : "none";
            }

            // Re-evaluate wallet shortfall state on every tab switch (wallet <-> card).
            refreshWalletUI();
        });
    });

    // FIX: only init/mount Stripe when paid flow + #card-element exists
    var stripe = null;
    var cardElement = null;

    if (IS_PAID && document.getElementById('card-element')) {
        // var stripe = Stripe('{{ env('STRIPE_KEY') }}')
        stripe = Stripe('{{ config("services.stripe.key") }}');
        var elements = stripe.elements({ locale: 'en-GB' });
        // Hide Stripe ZIP (numeric-only for many cards); collect alphanumeric postcode ourselves
        cardElement = elements.create('card', { hidePostalCode: true });
        cardElement.mount('#card-element');

        cardElement.on("focus", function () {
            const el = document.getElementById("card-element");
            if (el) el.classList.add("stripe-focus");
        });
        cardElement.on("blur", function () {
            const el = document.getElementById("card-element");
            if (el) el.classList.remove("stripe-focus");
        });
    }

    /*------------------------------------------
    --------------------------------------------
    Create Token Code
    --------------------------------------------
    --------------------------------------------*/

    function createToken() {
        // FIX: paid-only guard
        if (!IS_PAID || !stripe || !cardElement) {
            pop_up_error_msg("Payment form is not available.");
            return;
        }

        // Validate Cardholder Name
        let cardHolderName = document.querySelector("input[name='cardholder_name']").value.trim();
        let phoneEl = document.querySelector("input[name='phone']");
        let studyFieldEl = document.querySelector("input[name='study_field']");
        let phone = phoneEl ? phoneEl.value.trim() : "";
        let studyField = studyFieldEl ? studyFieldEl.value.trim() : "";

        // Phone validation
        // if (phone === "") {
        //     pop_up_error_msg("Please enter your phone number.");
        //     return;
        // }

        if (!IS_ONLINE && phone === "") {
            pop_up_error_msg("Please enter your phone number.");
            return;
        }

        // Study field validation
        if (studyField === "") {
            pop_up_error_msg("Please enter your field of study.");
            return;
        }

        if (cardHolderName === "") {
            pop_up_error_msg("Please enter the cardholder name.");
            return;
        }

        let postalCodeEl = document.getElementById('postal_code');
        let postalCode = postalCodeEl ? postalCodeEl.value.trim() : '';
        if (postalCode === "") {
            pop_up_error_msg("Please enter your postal / ZIP code.");
            return;
        }

        // let agreeCheckbox = document.querySelector("input[type='checkbox'][required]");
        // if (!agreeCheckbox.checked) {
        //     pop_up_error_msg("You must agree to the Terms & Conditions.");
        //     return;
        // }


        document.getElementById("pay-btn").disabled = true;

        let stripeCardName = cardHolderName;
        if (MEMBERSHIP_NUMBER) {
            stripeCardName = cardHolderName + ', Member Ref - ' + MEMBERSHIP_NUMBER;
        }

        stripe.createToken(cardElement, {
            name: stripeCardName,
            address_zip: postalCode
        }).then(function(result) {

            if(typeof result.error != 'undefined') {
                document.getElementById("pay-btn").disabled = false;
                pop_up_error_msg(result.error.message);
                return; // Stop execution here
            }

            let agreeCheckbox = document.querySelector("input[type='checkbox'][required]");
            if (!agreeCheckbox.checked) {
                document.getElementById("pay-btn").disabled = false; // Re-enable button
                pop_up_error_msg("You must agree to the Terms & Conditions.");
                return; // Stop execution here
            }

            /* creating token success */
            if(typeof result.token != 'undefined') {
                document.getElementById("stripe-token-id").value = result.token.id;
                document.getElementById('checkout-form').submit();
            }
        });

    }

    function createFreeBooking() {
        // Validate Cardholder Name
        let phoneEl = document.querySelector("input[name='phone']");
        let studyFieldEl = document.querySelector("input[name='study_field']");
        let phone = phoneEl ? phoneEl.value.trim() : "";
        let studyField = studyFieldEl ? studyFieldEl.value.trim() : "";

        // Phone validation (Only check if NOT online)
        if (!IS_ONLINE && phone === "") {
            pop_up_error_msg("Please enter your phone number.");
            return;
        }

        // Study field validation
        if (studyField === "") {
            pop_up_error_msg("Please enter your field of study.");
            return;
        }

        let agreeCheckbox = document.querySelector("input[type='checkbox'][required]");
        if (!agreeCheckbox.checked) {
            pop_up_error_msg("You must agree to the Terms & Conditions.");
            return;
        }

        const freeBtn = document.getElementById("fee_booking_btn");
        if (freeBtn) freeBtn.disabled = true;

        document.getElementById('checkout-form').submit();

    }
</script>

<script>

    const filledSeats = 28;
    const totalSeats = 40;
    //const PRICE_PER_SEAT = 50;
    const WALLET_BALANCE = {{ (float) ($cafeWallet->balance ?? 0) }};

    let walletBalance = WALLET_BALANCE;

    const leftSeats = totalSeats - filledSeats;
    const percentage = (filledSeats / totalSeats) * 100;

    document.getElementById("filled").innerText = filledSeats;
    document.getElementById("total").innerText = totalSeats;
    document.getElementById("left").innerText = leftSeats;
    document.getElementById("progress").style.width = percentage + "%";

    // active payment method tracking
    // let activePayTarget = null;

    // document.querySelectorAll(".pay_option").forEach(btn => {
    //     btn.addEventListener("click", function () {
    //         document.querySelectorAll(".pay_option").forEach(i => i.classList.remove("active"));
    //         this.classList.add("active");

    //         const target = this.getAttribute("data-target");
    //         activePayTarget = target;

    //         document.querySelectorAll(".payment_details").forEach(f => f.style.display = "none");
    //         document.querySelector(target).style.display = "block";

    //         if (target === '#wallet_form') refreshWalletUI();
    //     });
    // });

    // let qtyInput = document.getElementById("qty");

    function increaseQty2() {
        const newVal = parseInt(qtyInput.value) + 1;
        qtyInput.value = newVal;
        if (activePayTarget === '#wallet_form') refreshWalletUI();
        updateConfirmBtn2();
    }

    function decreaseQty2() {
        if (qtyInput.value > 1) {
            qtyInput.value = parseInt(qtyInput.value) - 1;
            if (activePayTarget === '#wallet_form') refreshWalletUI();
            updateConfirmBtn2();
        }
    }

    function updateConfirmBtn2() {
        const qty = parseInt(qtyInput.value) || 1;
        const total = qty * PRICE_PER_SEAT;
        document.getElementById('confirmPayBtn').textContent = 'Confirm & Pay £ ' + total;
    }

    // ── Wallet UI refresh ──
    function refreshWalletUI() {
        if (!document.getElementById('walletBalDisplay')) return;

        const qty = parseInt(qtyInput.value) || 1;
        const total = qty * PRICE_PER_SEAT;
        const after = walletBalance - total;
        const shortfall = Math.max(total - walletBalance, 0);

        document.getElementById('wdb-qty').textContent = qty;
        document.getElementById('wdb-subtotal').textContent = total.toFixed(2);
        document.getElementById('wdb-total').textContent = total.toFixed(2);
        document.getElementById('walletBalDisplay').textContent = fmtGBP(walletBalance);
        document.getElementById('wdb-after').textContent = fmtGBP(Math.max(after, 0));
        document.getElementById('wdb-shortfall').textContent = (shortfall > 0 ? '-£' : '£') + fmtGBP(shortfall);

        // "Balance after payment" is only meaningful when something is left over.
        const afterRow = document.getElementById('wdbAfterRow');
        if (afterRow) afterRow.style.display = after > 0 ? '' : 'none';

        // Shortfall row only shows when the wallet cannot cover the total.
        const shortfallRow = document.getElementById('wdbShortfallRow');
        if (shortfallRow) shortfallRow.style.display = shortfall > 0 ? '' : 'none';

        const ok = walletBalance >= total;
        document.getElementById('walletStateOk').style.display  = ok ? 'flex' : 'none';
        document.getElementById('walletStateErr').style.display = ok ? 'none' : 'flex';
        const shortfallMsg = document.getElementById('walletShortfallMsg');
        if (shortfallMsg) shortfallMsg.textContent = fmtGBP(shortfall);

        // Wallet Confirm & Pay is disabled while the wallet cannot cover the total.
        const walletPayBtn = document.getElementById('wallet-pay-btn');
        if (walletPayBtn) walletPayBtn.disabled = !ok;

        const pinSection = document.getElementById('walletPinSection');
        if (pinSection) pinSection.style.display = ok ? 'block' : 'none';
    }

    function fmtGBP(n) {
        return n.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // ── PIN move ──
    function pinMove(el, nextId) {
        el.classList.toggle('filled', el.value.length === 1);
        if (el.value.length === 1 && nextId) {
            document.getElementById(nextId).focus();
        }
    }
    function pinBack(e, el, prevId) {
        if (e.key === 'Backspace' && el.value === '' && prevId) {
            document.getElementById(prevId).focus();
        }
    }

    // ── Confirm handler ──
    function handleConfirm(e) {
        if (activePayTarget !== '#wallet_form') return; // let normal submit handle others
        e.preventDefault();

        const pins = ['pin1','pin2','pin3','pin4'].map(id => document.getElementById(id).value);
        if (pins.some(p => p === '')) {
            showToastMsg('Please enter your 4-digit wallet PIN.', 'danger');
            return;
        }

        const qty = parseInt(qtyInput.value) || 1;
        const total = qty * PRICE_PER_SEAT;

        if (walletBalance < total) {
            showToastMsg('Insufficient wallet balance. Please top up first.', 'danger');
            return;
        }

        // Demo: simulate successful payment
        walletBalance -= total;
        showToastMsg('Payment of £' + total.toFixed(2) + ' confirmed via RC Wallet! Check your email for the joining link.', 'success');
        refreshWalletUI();
        ['pin1','pin2','pin3','pin4'].forEach(id => {
            document.getElementById(id).value = '';
            document.getElementById(id).classList.remove('filled');
        });
    }

    // ── Wallet Confirm & Pay ──
    const WALLET_PAY_URL = @json(route('cafe.wallet.pay'));
    const WALLET_CSRF_TOKEN = @json(csrf_token());
    let walletPaying = false;

    function confirmWalletPayment() {
        const agree = document.getElementById('walletAgree');
        if (!agree || !agree.checked) {
            pop_up_error_msg("You must agree to the Terms & Conditions.");
            return;
        }
        if (walletPaying) return;

        const qty = parseInt(qtyInput.value) || 1;
        const total = qty * PRICE_PER_SEAT;

        if (walletBalance < total) {
            showToastMsg('Insufficient wallet balance. Please top up first.', 'danger');
            return;
        }

        const form = document.getElementById('checkout-form');
        const btn = document.getElementById('wallet-pay-btn');
        const eventId = form.querySelector("input[name='event_id']").value;
        const phoneEl = form.querySelector("input[name='phone']");
        const studyEl = form.querySelector("input[name='study_field']");

        const body = new FormData();
        body.append('event_id', eventId);
        body.append('qty', qty);
        body.append('agree', '1');
        body.append('phone', phoneEl ? phoneEl.value : '');
        body.append('study_field', studyEl ? studyEl.value : '');
        body.append('idempotency_key', 'wallet-pay-' + eventId + '-' + Date.now() + '-' + Math.random().toString(36).slice(2));

        walletPaying = true;
        if (btn) btn.disabled = true;

        fetch(WALLET_PAY_URL, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': WALLET_CSRF_TOKEN,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (!ok) {
                const message = data.msg
                    || (data.errors ? Object.values(data.errors).flat()[0] : 'Wallet payment failed.');
                showToastMsg(message, 'danger');
                walletPaying = false;
                if (btn) btn.disabled = false;
                return;
            }
            walletBalance = parseFloat(data.balance);
            refreshWalletUI();
            showToastMsg(data.msg || 'Payment confirmed via RC Wallet.', 'success');
            // Booking is already created — keep the button locked, then go to My Wallet.
            if (btn) btn.disabled = true;
            setTimeout(function () {
                window.location.href = data.redirect || @json(route('cafe.wallet'));
            }, 1200);
        })
        .catch(() => {
            walletPaying = false;
            if (btn) btn.disabled = false;
            showToastMsg('Wallet payment could not be completed. Please try again.', 'danger');
        });
    }

    // ── Top-up modal ──
    let topupAmt = 0;
    function openTopup() { document.getElementById('topupOverlay').classList.add('open'); }
    function closeTopup() { document.getElementById('topupOverlay').classList.remove('open'); }
    function setTopupAmt(a, btn) {
        topupAmt = a;
        document.getElementById('topupAmt').value = a.toFixed(2);
        document.querySelectorAll('.ta-btn').forEach(b => b.classList.remove('on'));
        btn.classList.add('on');
    }
    function doTopup() {
        const raw = parseFloat(document.getElementById('topupAmt').value) || topupAmt;
        if (raw < 5) { showToastMsg('Minimum top-up is £5.', 'warn'); return; }
        walletBalance += raw;
        closeTopup();
        showToastMsg('£' + raw.toFixed(2) + ' added to your RC Wallet.', 'success');
        if (activePayTarget === '#wallet_form') refreshWalletUI();
        document.getElementById('topupAmt').value = '';
        document.querySelectorAll('.ta-btn').forEach(b => b.classList.remove('on'));
    }

    // ── Toast ──
    function showToastMsg(msg, type) {
        const wrap = document.getElementById('rcToastWrap');
        const t = document.createElement('div');
        t.className = 'rc-toast' + (type ? ' ' + type : '');
        t.textContent = msg;
        wrap.appendChild(t);
        setTimeout(() => {
            t.style.opacity = '0';
            t.style.transition = 'opacity .3s';
            setTimeout(() => t.remove(), 320);
        }, 4000);
    }

    // Initialise wallet panel (balance / shortfall / state) when the tab exists.
    if (document.getElementById('walletBalDisplay')) refreshWalletUI();

</script>

<script>
// let qty = 1;

// function getData() {
//     const box = document.getElementById("eventBox");

//     return {
//         capacity: parseInt(box.dataset.capacity),
//         registered: parseInt(box.dataset.registered),
//         price: parseInt(box.dataset.price)
//     };
// }

// function updateUI() {
//     const data = getData();

//     let filled = data.registered;
//     let total = data.capacity;
//     let left = total - filled;

//     // UI update
//     document.getElementById("qty").value = qty;

//     document.getElementById("filled").innerText = filled;
//     document.getElementById("total").innerText = total;
//     document.getElementById("left").innerText = left;

//     // progress
//     let percent = (filled / total) * 100;
//     document.getElementById("progress").style.width = percent + "%";

//     // total price
//     document.getElementById("totalPrice").innerText = "£" + (qty * data.price);

//     // 20% rule
//     let percentLeft = (left / total) * 100;

//     document.getElementById("autoFillBox").style.display =
//         percentLeft <= 20 ? "block" : "none";

//     // prevent overbooking
//     if (qty > left) {
//         qty = left;
//         document.getElementById("qty").value = qty;
//     }
// }

// function increaseQty() {
//     const data = getData();
//     let left = data.capacity - data.registered;

//     if (qty < left) {
//         qty++;
//         //updateUI();
//     }
// }

// function decreaseQty() {
//     if (qty > 1) {
//         qty--;
//        // updateUI();
//     }
// }

//updateUI();
</script>
@endpush
