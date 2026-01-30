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
<div class="row">
    <div class="col-md-12">
        <div class="list_item">
            <div class="top_flex">
                <div class="left">
                    <img src="{{ asset('/assets/img/flags/4x3/bd.svg') }}" alt="Flag" data-tooltip="Bangladesh" alt="">
                </div>
                <div class="right">
                    <div class="bold_line"><a href="javascript:void()">Md Abdur Rahman</a></div>
                    <span>2503-1006-01</span> <br>
                    <span>Dhaka University</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                    <button type="button" class="btn btn-outline-secondary">Suspended</button>
                    <button type="button" class="btn btn-outline-danger">Delete</button>
                </div>
            </div>
        </div>
        <div class="list_item">
            <div class="top_flex">
                <div class="left">
                    <img src="{{ asset('/assets/img/flags/4x3/at.svg') }}" alt="Flag" data-tooltip="Austria" alt="">
                </div>
                <div class="right">
                    <div class="bold_line"><a href="javascript:void()">Test Cafe Account</a></div>
                    <span>2503-1006-01</span> <br>
                    <span>Dhaka University</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                    <button type="button" class="btn btn-outline-secondary">Suspended</button>
                    <button type="button" class="btn btn-outline-danger">Delete</button>
                </div>
            </div>
        </div>
        <div class="list_item">
            <div class="top_flex">
                <div class="left">
                    <img src="{{ asset('/assets/img/flags/4x3/dz.svg') }}" alt="Flag" data-tooltip="Algeria" alt="">
                </div>
                <div class="right">
                    <div class="bold_line"><a href="javascript:void()">Cafe Five</a></div>
                    <span>2503-1006-01</span> <br>
                    <span>Dhaka University</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                    <button type="button" class="btn btn-outline-secondary">Suspended</button>
                    <button type="button" class="btn btn-outline-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
