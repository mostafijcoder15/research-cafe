@extends('modal_pages.base')
<style>
.manage-community-view .btn-close {
    background: none;
    float: right;
    margin-right: .75rem;
}
.manage-community-view .top-flex{
    display: flex;
    gap: .75rem;
}
.manage-community-view .top-flex .left{
    width: 3rem;
}
.manage-community-view .top-flex .left img{
    width: 3rem;
    border-radius: .375rem;
    margin-top: 0.25rem;
}
.manage-community-view .top-flex .right{
    width: calc(100% - 3rem);
}
</style>
@section('main')
<div class="row">
    <div class="col-md-12 manage-community-view">
        <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="uil uil-times fs-4"></i>
        </button>

        <div class="top-flex">
            <div class="left">
                <img src="{{ asset('/assets/img/flags/4x3/bd.svg') }}" alt="Flag" data-tooltip="Bangladesh" alt="">
            </div>
            <div class="right">
                <div class="bold-line mb-0">UK Community</div>
                <div class="icon-text mt-0">
                    <span class="item">
                        <i class="fi fi-rr-marker"></i>
                        United Kingdom, Europe
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    $(function(){
        $('.offcanvas-header').hide();
    })
</script>
