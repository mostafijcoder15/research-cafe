@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Manage Service @endpush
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
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-time-twenty-four"></i>
                    Manage Service
                </h6>
                <div class="no_info_box">No Service available</div>
            </div>
        </div>
    </div>
</div>
@endsection