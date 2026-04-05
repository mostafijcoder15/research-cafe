@extends('modal_pages.base')
<style>
    .list_item{
        border-bottom: 1px dotted #d9dbdd;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .list_item:last-child{
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    .list_item .top_flex{
        display: flex;
        gap: .75rem;
    }
    .list_item .top_flex .left{
        width: 3rem;
    }
    .list_item .top_flex .left img{
        width: 3rem;
        border-radius: .375rem;
        margin-top: 0.25rem;
    }
    .list_item .top_flex .right{
        width: calc(100% - 3rem);
    }
    .list_item .top_flex .right .bold_line{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        margin-bottom: 0.1rem;
    }
    .list_item .top_flex .right .bold_line a{
        color: #585757;
    }
    .list_item .top_flex .right .bold_line:hover a{
        color: #f57629;
    }
    .list_item .top_flex .btn-group{
        height: fit-content;
    }
    .list_item .top_flex .btn-group .btn{
        padding: .05rem .5rem;
        font-size: .8rem;
        border-color: #afaad66b;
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
@endsection
