@extends('research_cafe.layouts.master')
@push('title') Reserve Your Seat @endpush
@push('css')
<style>
    .page_title .sub_line{
        color: #737578;
        font-weight: 300;
        font-size: .9rem;
        display: block;
        margin-top: -.15rem;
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
        width: stretch;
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

    .reserve_a_seat .confirm_btn {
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
    }
    .reserve_a_seat .right_box .event_box .featured_bdg {
        font-weight: 600;
        background: transparent;
        border: 1px solid #aaadb1cf;
        padding: .25rem .75rem;
        text-transform: uppercase;
        color: #e3e0e0;
        border-radius: 1.25rem;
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
        font-weight: 300;
        text-transform: uppercase;
        font-size: .8rem;
        color: #2f3132;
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
        font-size: .9rem;
        font-weight: 600;
        text-align: right;
    }
    .reserve_a_seat .right_box .order_other .order_box .item:last-child{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        padding: .75rem 0;
        border-top: 1px solid #afaad652;
        border-bottom: 1px solid #afaad652;
    }
    .reserve_a_seat .right_box .order_other .order_box .item:last-child .right{
        font-weight: 700;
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
        font-size: .75rem;
        font-weight: 500;
        color: #50519e;
        text-align: center;
        background: #ebeaf3;
    }
    .reserve_a_seat .assurance_box .item .fi{
        display: block;
    }



</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-reservation-table"></i>
                    Reserve Your Seat
                    <span class="sub_line">Complete the form below to secure your place at the masterclass.</span>
                </h6>

                <div class="reserve_a_seat">
                    <div class="row">
                        <div class="col-md-8">

                            <div class="form-steps mb-4">
                                <div class="step active">
                                    <div class="circle">1</div>
                                    <span>Your Details</span>
                                </div>
                                <div class="step">
                                    <div class="circle">2</div>
                                    <span>Payment</span>
                                </div>
                                <div class="step">
                                    <div class="circle">3</div>
                                    <span>Confirmation</span>
                                </div>
                            </div>

                            <div class="box">
                                <div class="box_head">
                                    <div class="left">
                                        <i class="fi fi-rr-user"></i>
                                    </div>
                                    <div class="right">
                                        <div class="main_line">Personal Information</div>
                                        <span class="light_text">We'll use this to send your confirmation and joining link</span>
                                    </div>
                                </div>
                                <div class="box_body">
                                    <div class="row">
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                            <input type="text" name="first_name" class="form-control" placeholder="First Name" value="Cafe" readonly required="">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="User" readonly required="">
                                        </div>
                                        <div class="col-md-12 form-group mb-3">
                                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="text" name="email" class="form-control" placeholder="you@example.com" value="cafe@gmail.com" readonly required="">
                                            <span class="light_text email_line">Your Zoom joining link will be sent here.</span>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" name="phone" class="form-control" placeholder="Phone Number" required="">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                            <select name="country" class="form-control" id="">
                                                <option selected="" disabled="">Select one</option>
                                                <option value="">Opt one</option>
                                                <option value="">Opt two</option>
                                                <option value="">Opt three</option>
                                            </select>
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
                                        <span class="light_text">Helps us tailor the session to your needs</span>
                                    </div>
                                </div>
                                <div class="box_body">
                                    <div class="row">
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="level" class="form-label">Current Academic Level <span class="text-danger">*</span></label>
                                            <select name="level" class="form-control" id="">
                                                <option selected="" disabled="">Select one</option>
                                                <option value="">Opt one</option>
                                                <option value="">Opt two</option>
                                                <option value="">Opt three</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="study_field" class="form-label">Field of Study <span class="text-danger">*</span></label>
                                            <input type="text" name="study_field" class="form-control" placeholder="Field of Study" required="">
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <label for="challenge" class="form-label">What's your biggest challenge?</label>
                                            <textarea name="challenge" class="form-control" id="" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box mt-4">
                                <div class="box_head">
                                    <div class="left">
                                        <i class="fi fi-rr-users"></i>
                                    </div>
                                    <div class="right">
                                        <div class="main_line">Number of Seats</div>
                                        <span class="light_text">You can book up to 3 seats per registration</span>
                                    </div>
                                </div>
                                <div class="box_body">
                                    <div class="row">
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="form-label">Select Quantity</label>
                                            <div class="qty_wrapper">
                                                <button class="qty_btn" onclick="decreaseQty()">−</button>
                                                <input type="text" id="qty" value="1" readonly>
                                                <button class="qty_btn" onclick="increaseQty()">+</button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group mb-3 text-end">
                                            <label class="form-label mb-0">Price per seat</label>
                                            <span class="per_seat">£50</span>
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <div class="seat-wrapper">
                                                <div class="seat-info">
                                                    <span class="filled-text">
                                                        <span id="filled">28</span> / 
                                                        <span id="total">40</span> seats filled
                                                    </span>
                                                    <span class="left-text">
                                                        Only <span id="left">12</span> left
                                                    </span>
                                                </div>
                                                <div class="progress-bar">
                                                    <div class="progress" id="progress"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box mt-4">
                                <div class="box_head">
                                    <div class="left">
                                        <i class="fi fi-rr-credit-card"></i>
                                    </div>
                                    <div class="right">
                                        <div class="main_line">Payment Details</div>
                                        <span class="light_text">Your payment is encrypted and secure</span>
                                    </div>
                                </div>
                                <div class="box_body">
                                    <div class="payment_select_box">
                                        <div class="pay_option" data-target="#card_form">
                                            Card
                                            <i class="fi fi-rr-dot-circle"></i>
                                        </div>
                                        <div class="pay_option" data-target="#paypal_form">
                                            Paypal
                                            <i class="fi fi-rr-dot-circle"></i>
                                        </div>
                                        <div class="pay_option" data-target="#bank_form">
                                            Bank Transfer
                                            <i class="fi fi-rr-dot-circle"></i>
                                        </div>
                                    </div>
                                    <div id="card_form" class="payment_details" style="display:none">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label for="cardholder_name" class="form-label">Cardholder Name <span class="text-danger">*</span></label>
                                                <input type="text" name="cardholder_name" class="form-control" placeholder="Cardholder Name" required="">
                                            </div>
                                            <div class="col-md-12 form-group mb-3">
                                                <label for="card_number" class="form-label">Card Number <span class="text-danger">*</span></label>
                                                <input type="number" name="card_number" class="form-control" placeholder="0000 0000 0000 0000" required="">
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label for="expiry_date" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                                <input type="number" name="expiry_date" class="form-control" placeholder="MM / YY" required="">
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label for="cvv" class="form-label">CVV <span class="text-danger">*</span></label>
                                                <input type="number" name="cvv" class="form-control" placeholder="***" required="">
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label for="postcode" class="form-label">Billing Postcode</label>
                                                <input type="text" name="postcode" class="form-control" placeholder="e.g. SW1A 1AA" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="paypal_form" class="payment_details" style="display:none">
                                        Paypal payment
                                    </div>
                                    <div id="bank_form" class="payment_details" style="display:none">
                                        Bank Transfer
                                    </div>
                                </div>
                            </div>
                            <div class="box mt-4">
                                <div class="box_body">
                                    <label class="agree-check">
                                        <input type="checkbox">
                                        <span class="checkmark"></span>
                                        I agree to the&nbsp;<a href="javascript:void()" class="hov_clr">Terms & Conditions</a>
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn gen_btn confirm_btn mt-4">Confirm & Pay £ 50</button>
                        </div>

                        <div class="col-md-4">
                            <div class="right_box">
                                <div class="event_box">
                                    <span class="simpl_bdg featured_bdg">
                                        <span class="dot">&nbsp;</span>
                                        Featured Event
                                    </span>
                                    <div class="title">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Facere, tempore.</div>
                                    <div class="item">
                                        <i class="fi fi-rr-calendar"></i>
                                        <span class="bold">Saturday, 13 Dec 2025</span>
                                    </div>
                                    <div class="item">
                                        <i class="fi fi-rr-clock"></i>
                                        <span class="bold">4:45 PM - 6:15 PM (90 minutes)</span>
                                    </div>
                                    <div class="item">
                                        <i class="fi fi-rr-live-alt"></i>
                                        <span class="bold">Online - (Live via Zoom)</span>
                                    </div>
                                    <div class="item pb-0">
                                        <i class="fi fi-rr-network"></i>
                                        <span class="bold">Hosted by ABC Consultation</span>
                                    </div>
                                </div>
                                <div class="order_other">
                                    <div class="light_text mb-3 light_title">Order Summary</div>
                                    <div class="order_box">
                                        <div class="item">
                                            <div class="left">Seat x 1</div>
                                            <div class="right">£50</div>
                                        </div>
                                        <div class="item">
                                            <div class="left">Booking Fee</div>
                                            <div class="right text-success">Free</div>
                                        </div>
                                        <div class="item">
                                            <div class="left">Total Due</div>
                                            <div class="right">£50</div>
                                        </div>
                                    </div>
                                    <div class="light_text mb-3 light_title mt-4">What's Included</div>
                                    <ul class="tick_list">
                                        <li>
                                            <i class="fi fi-rr-check me-2"></i>
                                            Live 90-minute expert session
                                        </li>
                                        <li>
                                            <i class="fi fi-rr-check me-2"></i>
                                            Handout & resources
                                        </li>
                                        <li>
                                            <i class="fi fi-rr-check me-2"></i>
                                            Live Q&A with all three speakers
                                        </li>
                                        <li>
                                            <i class="fi fi-rr-check me-2"></i>
                                            Certificate of completion
                                        </li>
                                    </ul>
                                    <div class="light_text mb-3 light_title mt-4">Speakers</div>
                                    <div class="speaker_box">
                                        <div class="flex_item">
                                            <div class="left">
                                                DR
                                            </div>
                                            <div class="right">
                                                <div class="bold_text">Dr. Arif Rahman</div>
                                                <div class="light_text">Senior Admissions Consultant</div>
                                                <div class="uni_name">Oxform Futures Institute</div>
                                            </div>
                                        </div>
                                        <div class="flex_item">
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
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="assurance_box mt-4">
                                <div class="item">
                                    <i class="fi fi-rr-shield"></i>
                                    Secure Payment
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-rotate-right"></i>
                                    Full Refund before Dec 10
                                </div>
                                <div class="item">
                                    <i class="fi fi-rr-shield-trust"></i>
                                    Instant Confirmation
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>

    const filledSeats = 28;
    const totalSeats = 40;

    const leftSeats = totalSeats - filledSeats;
    const percentage = (filledSeats / totalSeats) * 100;

    document.getElementById("filled").innerText = filledSeats;
    document.getElementById("total").innerText = totalSeats;
    document.getElementById("left").innerText = leftSeats;
    document.getElementById("progress").style.width = percentage + "%";

    document.querySelectorAll(".pay_option").forEach(btn => {
		btn.addEventListener("click", function () {

			// active UI
			document.querySelectorAll(".pay_option").forEach(i => i.classList.remove("active"));
			this.classList.add("active");

			// show/hide forms
			const target = this.getAttribute("data-target");

			document.querySelectorAll(".payment_details").forEach(f => f.style.display = "none");
			document.querySelector(target).style.display = "block";
		});
	});

    let qtyInput = document.getElementById("qty");

    function increaseQty() {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    }

    function decreaseQty() {
        if (qtyInput.value > 1) {
            qtyInput.value = parseInt(qtyInput.value) - 1;
        }
    }

</script>
@endpush