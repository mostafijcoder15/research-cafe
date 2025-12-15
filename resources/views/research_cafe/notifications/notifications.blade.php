@extends('applicant.layouts.master')
@push('title') All Notifications @endpush
@push('css')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<style type="text/css">
    #enroll_badge {
        border-color: transparent;
        /* background-color: rgba(11, 1, 70, 0.2); */
        color: rgba(11, 1, 70, 1);
        padding: .5rem .7rem !important;
        border-radius: 30px;
        font-size: 14px !important;
    }
    .mark_as_btn{
        padding: 0px 12px !important;
        height: 24px;
        background-color: #2e58a6 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 0 12px !important;
    }
    .mark_as_btn:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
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
    .notification_page .item {
        padding: .5rem 0;
        border-bottom: 1px solid #afaad62e;
        display: flex;
        width: 100%;
    }
    .notification_page .item:last-child {
        border-bottom: none;
    }
    .notification_page .item.unread{
        /* background: #f3f2f9; */
    }
    .notification_page .item .left {
        width: 2.5rem;
    }
    .notification_page .item .right {
        width: calc(100% - 2.5rem);
        position: relative;
    }
    .notification_page .item .left .fi {
        color: #737578;
        width: 1.75rem;
        height: 1.75rem;
        line-height: 1.75rem;
        text-align: center;
        border: 1px solid #afaad65c;
        border-radius: 0.25rem;
        font-size: .7rem;
        display: block;
    }
    .notification_page .item .right .bold_text{
        line-height: 1.35;
    }
    .notification_page .item .right .bold_text a {
        color: #10a3bb;
    }
    .notification_page .item .right .bold_text a:hover {
        color: #f57629;
    }
    .blink {
        width: .5rem;
        height: .5rem;
        border-radius: 50%;
        background: #372580;
        position: absolute;
        right: 0;
        top: .15rem;
        animation: blink 4s ease-in-out infinite;
    }

    @keyframes blink {
    50% {
        opacity: 0;
    }
    }
</style> 
@endpush

@section('content')
<div class="container-fluid notification_page">
    <div class="row">
        <div class="col-md-10 mb-4">
            <div class="page_title">
                <h4>All Notifications</h4>
            </div>
        </div>
        <div class="col-md-2 text-end mb-4">
            <button type="button" class="btn gen_btn" onclick="markAllAsRead();">Mark all as read</button>
        </div>
        <div class="col-md-12">
            <div class="white_box" id="notification_load"></div>
        </div>
    </div>
</div>
<input type="hidden" id="base" value="{{url('/')}}">
@endsection

@push('js')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function(){
        load_page();
    });

    function load_page(){
        var base = $('#base').val();
        $('#notification_load').load(base+'/applicant/notifications/get-notifications-partial');
    }

    function markAllAsRead(){
        var base = $('#base').val();
        swal({
            title: "Are you sure?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-success",
            confirmButtonText: "Yes, sure!",
            cancelButtonText: "No, cancel!",
        });

        $('button.confirm').one('click',function(f){
          f.preventDefault();
          window.location.replace(base+'/applicant/notifications/mark-all-as-read');
        });
    }
</script>
@endpush

