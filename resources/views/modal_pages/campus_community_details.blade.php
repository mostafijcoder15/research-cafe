@extends('modal_pages.base')
@section('main')
@php
    $countryName = optional($community->country)->name ?? '';
    $locationLine = collect([$community->city, $countryName])->filter()->implode(', ');
@endphp
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="rc-card">
                <div class="rc-card-body p-0">
                    <div class="sec-label">Short Description</div>
                    <p>{{ $community->short_description ?: '—' }}</p>
                    <div class="sec-label">Community Bio</div>
                    <p>{!! nl2br(e($community->community_bio ?: '—')) !!}</p>
                    <div class="sec-label">Institute</div>
                    <p>{{ $community->institute ?: '—' }}</p>
                    <div class="sec-label">Location</div>
                    <p>{{ $locationLine ?: '—' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
