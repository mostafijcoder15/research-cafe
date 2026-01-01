@extends('research_cafe.layouts.master')
@push('title') Manage Workshop @endpush
@push('css')
<style>
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-10">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Manage Workshop
                </h6>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ ('create-workshop') }}" type="button" class="btn gen_btn">Create New Workshop</a>
            </div>
            <div class="col-md-12">
                <div class="no_info_box">No Workshop available</div>
            </div>
        </div>
    </div>
</div>
@endsection