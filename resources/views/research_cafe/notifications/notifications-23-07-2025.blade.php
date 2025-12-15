@extends('applicant.layouts.master')

@section('content')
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
</style> 
<div class="row">
    <div class="container">
        <div class="col-lg-12 mt-5" style="padding: 10px 41px 0px 2px; padding-top: 6rem!important;">
            <div class="row">
                <div class="col-lg-9">
                    <h5 class="mb-0"><span class="badge badge-primary" id="enroll_badge"><i class="fa fa-bell" style="background: #dbe4ea; padding: 7px; border-radius: 50%; font-size: 13px;"></i><strong class="ms-2" style="font-size: 16px !important;">All Notifications</strong></span></h5>
                </div>
                <div class="col-lg-3" style="text-align: end;">
                    <button class="btn btn2 btn-sm mt-3" onclick="markAllAsRead();">Mark all as read</button>
                </div>
            </div>
            <ul class="exp-timeline" id="notification_load" style="padding-left: 10px;">

            </ul>
        </div>
    </div>
</div>
    
<input type="hidden" id="base" value="{{url('/')}}">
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
@endsection
