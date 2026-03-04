@extends('research_cafe.cafe_admin.layouts.master')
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
    .form-steps {
        display: flex;
        align-items: center;
        width: 100%;
    }
    .step {
        display: flex;
        align-items: center;
        gap: .5rem;
        position: relative;
        font-weight: 500;
        color: #737578;
    }
    /* make middle steps grow */
    .step:not(:last-child) {
        flex: 1;
    }
    /* circle */
    .circle {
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
    /* active */
    .step.active {
        color: #50519e;
        font-weight: 500;
    }
    .step.active .circle {
        background: #50519e;
        color: #fff;
    }
    /* ✅ AUTO FILL CONNECTOR */
    .step:not(:last-child)::after {
        content: "";
        flex: 1;
        height: 2px;
        background: #e2e4e7;
        margin-left: .75rem;
        margin-right: .75rem;
    }
    /* active connector color */
    /* .step.active:not(:last-child)::after {
        background: #dc2626;
    }
     */
    /* .reserve_a_seat{
        background: #fff;
        border-radius: 0.375rem;
    } */
    .reserve_a_seat .box_top{
        border-bottom: 1px solid #afaad652;
        padding: 2rem;
        position: relative;
    }
    .reserve_a_seat .box_top .back_btn{
        position: absolute;
        right: 0.25rem;
        top: .75rem;
        font-size: .85rem;
        padding-top: 2px;
    }
    .reserve_a_seat .box_top .title{
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .reserve_a_seat .box_top .icon_text{
        font-weight: 400;
    }
    .reserve_a_seat .box_top .icon_text .fi{
        position: relative;
        top: .1rem;
        margin-right: .5rem;
    }
    .reserve_a_seat .box_top .type_bdg {
        padding: 0.25rem 1rem;
        font-size: .85rem;
        font-weight: 500;
        background: #ddd2db;
    }
    .reserve_a_seat .left_box{
        padding: 2rem;
    }
    .reserve_a_seat .left_box .user_info .icon_text{
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: .75rem;
    }
    .reserve_a_seat .left_box .user_info .icon_text .fi{
        background: #afaad626;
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
    .reserve_a_seat .left_box .limit_box{
        border: 1px solid #afaad652;
        border-radius: .375rem;
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
    .reserve_a_seat .left_box .limit_box table{
        margin-bottom: 0;
    }
    .reserve_a_seat .left_box .limit_box table tr:last-child td{
        border-bottom: none;
    }
    .reserve_a_seat .left_box .limit_box table tr td{
        padding: 0.75rem 1rem;
    }
    .reserve_a_seat .left_box .limit_box .qty_wrapper {
        margin-left: auto;
        width: fit-content;
        display: flex;
    }
    .reserve_a_seat .left_box .limit_box .qty_btn {
        width: 1.5rem;
        height: 1.5rem;
        border: none;
        border-radius: .25rem;
        background: #e9e9e9;
        font-size: 1.25rem;
        cursor: pointer;
        line-height: 1.25rem;
    }
    .reserve_a_seat .left_box .limit_box .qty_btn:hover {
        background: #dcdcdc;
    }
    .reserve_a_seat .left_box .limit_box #qty {
        width: 40px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 16px;
        font-weight: 600;
    }
    .reserve_a_seat .left_box .user_name{
        font-weight: 600;
        font-size: .8rem;
    }
    .reserve_a_seat .box_bottom{
        border-top: 1px solid #afaad652;
        padding: 2rem;
    }
    .reserve_a_seat .box_bottom .simpl_bdg.ticket_left_bdg{
        background: bisque;
        font-weight: 500;
        font-size: .8rem;
    }
    .reserve_a_seat .box_bottom .simpl_bdg.ticket_left_bdg .fi{
        top: .1rem;
        position: relative;
        margin-right: .25rem;
    }
    .reserve_a_seat .left_box.billing_part .title {
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .reserve_a_seat .left_box.billing_part .payment_select_box {
        display: flex;
        gap: 10px;
    }
    .reserve_a_seat .left_box.billing_part .pay_option {
        border: 1px solid #8b83cf4d;
        padding: .5rem .75rem;
        text-align: center;
        cursor: pointer;
        border-radius: .375rem;
        font-size: .85rem;
        transition: 0.2s;
        width: -webkit-fill-available;
        font-weight: 400;
    }
    .reserve_a_seat .left_box.billing_part .pay_option.active {
        background: #e5e4f2;
    }
    .reserve_a_seat .left_box.billing_part .payment_details {
        border: 1px solid #8b83cf4d;
        border-radius: .375rem;
        padding: .75rem;
        margin-top: .5rem;
        background: #afaad626;
        display: none;
    }
    .reserve_a_seat .left_box.billing_part .payment_details .title_blue {
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        margin-bottom: .75rem;
        color: #0093ab !important;
    }
    .reserve_a_seat .left_box.billing_part .payment_details .title_blue .fi {
        font-size: .95rem;
        top: .2rem;
        position: relative;
        margin-right: .5rem;
    }
    .reserve_a_seat .left_box.billing_part .form-label {
        font-size: .75rem;
        font-weight: 500;
        display: block;
    }
    .reserve_a_seat .left_box.billing_part .line_box .line {
        display: flex;
        width: 100%;
        border-bottom: 1px solid #afaad62e;
        padding: .25rem 0;
    }
    .reserve_a_seat .left_box.billing_part .line_box .line:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .reserve_a_seat .left_box.billing_part .line_box .line .left {
        width: 7.5rem;
        align-self: center;
        font-size: 0.85rem;
    }
    .reserve_a_seat .left_box.billing_part .line_box .line .right {
        width: calc(100% - 7.5rem);
        font-weight: 400;
        font-size: .785rem;
        align-self: center;
    }
    .reserve_a_seat .right_box{
        background: #ddd2db;
        padding: 2rem;
        height: 100%;
        min-height: 31rem;
        border-top-right-radius: .375rem;
        border-bottom-right-radius: .375rem;
    }
    .reserve_a_seat .right_box table tr td{
        padding: 0.75rem 0;
    }
    .reserve_a_seat .right_box table tr:last-child td{
        border-bottom: none;
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
    }
    .reserve_a_seat .right_box .title{
        font-weight: 600;
        font-size: .8rem;
        margin-bottom: 1rem;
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
                    <div class="row step_1">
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
                            <style>
                                .box{
                                    background: #fff;
                                    border-radius: 0.375rem;
                                }
                                .box_head{
                                    padding: 1rem;
                                    display: flex;
                                    width: 100%;
                                    gap: .75rem;
                                    border-bottom: 1px solid #afaad652;
                                }
                                .box_head .left{
                                    width: 2.05rem;
                                }
                                .box_head .right {
                                    width: calc(100% - 2.05rem);
                                }
                                .box_head .right .main_line {
                                    line-height: 1.25;
                                    font-size: .9rem;
                                    letter-spacing: .25px;
                                    font-weight: 600;
                                }
                                .box_head .left .fi {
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
                                .box_body{
                                    padding: 1rem;
                                }
                                .box_body .email_line{
                                    font-size: .825rem;
                                }
                                .box_body .form-control {
                                    font-size: .825rem;
                                    line-height: 22px;
                                }
                            </style>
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
                                            <input type="text" name="first_name" class="form-control" placeholder="First Name" required="">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required="">
                                        </div>
                                        <div class="col-md-12 form-group mb-3">
                                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="text" name="email" class="form-control" placeholder="you@example.com" required="">
                                            <span class="light_text email_line">Your Zoom joining link will be sent here.</span>
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" name="phone" class="form-control" placeholder="Phone Number" required="">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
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
                            <div class="box_top">
                                <div class="title">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius, amet.</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="icon_text mb-1">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Feb 2025 - 10.00am to 5.00pm
                                        </div>
                                        <div class="icon_text mb-1">
                                            <i class="fi fi-rr-video-camera-alt"></i>
                                            Online
                                        </div>
                                        {{-- <div class="icon_text mb-1">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </div> --}}
                                        <div class="icon_text">
                                            <i class="fi fi-rr-fee-receipt"></i>
                                            £50
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                    </div>
                                </div>
                            </div>
                            <div class="left_box">
                                <div class="light_text">Details</div>
                                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Veniam laboriosam non itaque ipsam culpa dolore.
                                <div class="user_info mt-3">
                                    <div class="light_text">User Details</div>
                                    <div class="row mt-1">
                                        <div class="col-md-6">
                                            <div class="icon_text">
                                                <i class="fi fi-rr-user"></i>
                                                John Philip
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="icon_text">
                                                <i class="fi fi-rr-envelope"></i>
                                                johnphilip@gmail.com
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="limit_box mt-4">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <td>Registration Fee</td>
                                                <td>
                                                    <div class="qty_wrapper">
                                                        <button class="qty_btn" onclick="decreaseQty()">−</button>
                                                        <input type="text" id="qty" value="1" readonly>
                                                        <button class="qty_btn" onclick="increaseQty()">+</button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Free</td>
                                                <td>-</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="box_bottom">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="simpl_bdg ticket_left_bdg">
                                            <i class="fi fi-rr-ticket-alt"></i>
                                            Few tickets left
                                        </span>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="{{ url('event-details-new') }}" type="button" class="btn gen_btn_cl">Cancel</a>
                                        <button type="button" class="btn gen_btn step_1_btn">Register</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="right_box">
                                <img src="{{ asset('/web/images/ra-cafe-logo.png') }}" class="l-light mb-4" height="30" alt="">
                                <div class="title">Order Summary</div>
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>1 x Registration Fee</td>
                                            <td>£0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td>£0.00</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row step_2">
                        <div class="col-md-8">
                            <div class="box_top">
                                <div class="title">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius, amet.</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="icon_text mb-1">
                                            <i class="fi fi-rr-calendar-clock"></i>
                                            13 Feb 2025 - 10.00am to 5.00pm
                                        </div>
                                        <div class="icon_text mb-1">
                                            <i class="fi fi-rr-video-camera-alt"></i>
                                            Online
                                        </div>
                                        {{-- <div class="icon_text mb-1">
                                            <i class="fi fi-rr-marker"></i>
                                            In Person
                                        </div> --}}
                                        <div class="icon_text">
                                            <i class="fi fi-rr-fee-receipt"></i>
                                            £50
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="simpl_bdg type_bdg">Event</span>
                                    </div>
                                </div>
                                <div class="action_btn step_2_back back_btn" data-tooltip="Back">
                                    <a href="javascript:void()">
                                        <i class="fi fi-rr-arrow-left"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="left_box billing_part">
                                <div class="title">Billing</div>
                                <div class="payment_select_box mt-2">
                                    <div class="pay_option" data-target="#wallet_form">
                                        Pay by RA Wallet
                                    </div>
                                    <div class="pay_option" data-target="#card_form">
                                        Pay by Credit Card
                                    </div>
                                </div>
                                <div id="wallet_form" class="payment_details">
                                    <div class="title_blue">
                                        <i class="fi fi-rr-deposit-alt"></i>
                                        Pay by RA Wallet
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="line_box">
                                                <div class="line">
                                                    <div class="left">Beneficiary Name</div>
                                                    <div class="right">CAS Academy Ltd.</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">Account Number</div>
                                                    <div class="right">2340 3920</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">Sort Code</div>
                                                    <div class="right">20-76-92 (Inside UK Only)</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">IBAN Number</div>
                                                    <div class="right">GB63BUKB20769223403920</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">SWIFTBIC</div>
                                                    <div class="right">BUKBGB22</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">Bank Address</div>
                                                    <div class="right">Leicester LE87 2BB</div>
                                                </div>
                                                <div class="line">
                                                    <div class="left">Bank Country</div>
                                                    <div class="right">United Kingdom</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-end">
                                            @php
                                                $hours = $remaining_hours ?? null;
                                            @endphp
                                            <span class="btn gen_btn @if($hours > 0) @else ref_btn @endif">Get Payment Reference</span>
                                        </div>
                                        <div id="payment_ref_details"></div>
                                    </div>
                                </div>
                                <div id="card_form" class="payment_details" style="display:none">
                                    <div class="title_blue">
                                        <i class="fi fi-rr-credit-card"></i>
                                        Pay by Credit Card
                                    </div>
                                    <form action="" method="post"  id="checkout-form">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label for="" class="form-label">Cardholder Name</label>
                                                <input type="text" name="cardholder_name" class="form-control" placeholder="Cardholder Name" required>
                                            </div>
                                            <input type='hidden' name='stripeToken' id='stripe-token-id'>
                                            <input type='hidden' name='payment_amount' value="25">
                                            <div class="col-md-12 form-group mb-3">
                                                <label for="" class="form-label">Card Number</label>
                                                <div id="card-element" class="form-control"></div>
                                            </div>

                                            <div class="col-md-12 form-group text-end">
                                                <button id='pay-btn' type="button" class="btn gen_btn" onclick="createToken()">Pay Now</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="box_bottom">
                                <div class="row">
                                    <div class="col-md-6">
                                        
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="{{ url('event-details-new') }}" type="button" class="btn gen_btn_cl">Cancel</a>
                                        <button type="button" class="btn gen_btn step_2_btn">Register</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="right_box">
                                <img src="{{ asset('/web/images/ra-cafe-logo.png') }}" class="l-light mb-4" height="30" alt="">
                                <div class="title">Order Summary</div>
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>1 x Registration Fee</td>
                                            <td>£0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td>£0.00</td>
                                        </tr>
                                    </tbody>
                                </table>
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

    $(document).ready(function(){

        $('.step_2').hide();

        function showStep(step) {
            $('.step_1, .step_2').stop(true, true).hide();
            $(step).fadeIn(300);
        }

        $('.step_1_btn').on('click', function () {
            showStep('.step_2');
        });

        $('.step_2_back').on('click', function () {
            showStep('.step_1');
        });

    });
</script>
@endpush