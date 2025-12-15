@extends('modal_pages.base')
<style>
    .listFlag{
        height: 20px;
        border-radius: 50%;
        width: 20px;
        margin-right: 5px;
    }
    .btn1{
    background-color: #141639c4 !important;
    color:white !important;
    border-radius: 20px;
    box-shadow:none !important;
    }
    .btn1:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
</style>
@section('main')

    <div class="container" style="background-color: white; border-radius: 6px;">
        <div class="row">
            <div class="co-md-12 p-3">
                <form class="modal-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label"></label>
                                <div class="form-icon position-relative">
                                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="off" placeholder="Email Address">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12" style="margin-top:-18px;">
                            <div class="mb-3">
                                <label class="form-label"></label>
                                <div class="form-icon position-relative">
                                    <input id="password" type="password" class="form-control" name="password" required autocomplete="off" placeholder="Password">
                                </div>
                            </div>
                        </div><!--end col-->

                        <div class="col-md-12">
                            <div class="mt-2 text-center">
                                <button type="submit" class="btn btn1" style="padding: 3px 18px; width:20%; ">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset('css/moment/min/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('css/moment-timezone/builds/moment-timezone-with-data.min.js') }}"></script>
   <script>
    $(function(){
        $('#modal_page_footer').hide();

        $('#last_logged_timezone').val(moment.tz.guess());

    });

    </script>


@endsection
