@extends('research_cafe.layouts.master')
@push('title') Event Details @endpush
@push('css')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<style>
.hero .hero-content .sec-eyebrow::before{
    display: none;
}
.hero h1 img {
    width: 36px;
    border-radius: 4px;
    margin-right: 6px;
}
.hero .hero-content .hero-sub{
    max-width: 100%;
}
.main-info .banner-box {
    position: relative;
    margin: -1rem;
}
.main-info .banner-box img{
    width: 100%;
    border-radius: var(--radius);
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}
.main-info .banner-box .format-badge{
    background: var(--primary);
    color: #fff;
    gap: 6px;
    border-radius: 20px;
    position: absolute;
    top: 1rem;
    left: 1rem;
}
.main-info .banner-box .format-badge .fi {
    top: 2px;
    font-size: 10px;
    position: relative;
    margin-right: 0;
}
.main-info .key-box {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    flex: 1;
    min-width: 0;
    width: 100%;
    margin: 2.5rem 0 1.5rem;
}
.main-info .key-box .event-date-box {
    text-align: center;
    flex-shrink: 0;
    border-radius: var(--radius-sm);
    padding: .6rem .5rem;
    border: 1px solid;
    min-width: 75px;
    background: var(--primary-soft);
    border-color: #c8c8f0;
    line-height: 1.5;
}
.main-info .key-box .event-date-box .event-weekday {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-muted);
    margin-top: 1px;
    text-transform: uppercase;
}
.main-info .key-box .event-date-box .event-day {
    font-size: 22px;
    font-weight: 800;
    color: var(--primary);
}
.main-info .key-box .event-date-box .event-month {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--primary);
}
.main-info .key-box .event-info {
    flex: 1;
    min-width: 0;
}
.main-info .key-box .event-info .host .fi {
    color: var(--primary);
    font-size: 14px;
    top: 2px;
    position: relative;
    margin-right: 8px;
}
.going-box .event-attendees {
    display: flex;
    align-items: center;
    margin-top: 6px;
}
.going-box .event-attendees .attendee-av {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 2px solid var(--surface);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 9px;
    font-weight: 500;
    color: #fff;
    background: #50519e;
}
.going-box .event-attendees .attendee-av+.attendee-av {
    margin-left: -6px;
}
.going-box .event-attendees .event-rsvp-count {
    font-weight: 400;
    color: var(--text-muted);
    margin-left: 8px;
}
.going-box .gen_btn {
    padding: .5rem .75rem;
    font-size: .85rem;
    width: 100%;
}
.going-box .gen_btn .fi {
    top: 2px;
    position: relative;
    margin-right: 8px;
}
.organizer {
    display: flex;
    gap: 11px;
}
.organizer .left {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft);
    line-height: 32px;
    text-align: center;
    margin-top: 3px;
}
.organizer .left .fi {
    font-size: 14px;
    color: var(--primary);
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('cafe-dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('cafe-my-community-new') }}">My Community</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('community-group/{id}') }}">United Kingdom</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Event Details</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                <button type="button" class="preference-btn open_modal_page" data-url="{{ route('modal-get',['name'=>'my_community_event_details'])}}" data-eye_brow="United Kingdom" data-title="United Kingdom Community">
                    <i class="fi fi-rr-settings" data-tooltip="Update your preference"></i>
                </button>
            </div>
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow"><i class="fi fi-rr-marker"></i> United Kingdom</div>
                                <h1>
                                    <img src="{{ asset('/assets/img/flags/4x3/gb.svg') }}" alt="Flag">
                                    United Kingdom Community
                                </h1>
                                <p class="hero-sub">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>

                <div class="row g-4 align-items-start">
                    <div class="col-lg-8 col-xl-8">
                        <div class="rc-card main-info">
                            <div class="banner-box">
                                <img src="{{ asset('web/images/1200360.png') }}" classs="img-fluid" alt="Banner Image">
                                <span class="gen-badge format-badge">
                                    <i class="fi fi-rr-marker"></i>
                                    In Person
                                </span>
                            </div>
                            <div class="key-box">
                                <div class="event-date-box">
                                    <div class="event-weekday">Sun</div>
                                    <div class="event-day">04</div>
                                    <div class="event-month">Oct</div>
                                </div>
                                <div class="event-info">
                                    <div class="bold-line">The standard Lorem Ipsum passage, used since 1966</div>
                                    <div class="icon-text mt-0 mb-2">
                                        <span class="item">
                                            <i class="fi fi-rr-clock"></i>
                                            1:00 AM – 2:00 AM
                                        </span>
                                        <span class="item">
                                            <i class="fi fi-rr-marker"></i>
                                            Sydney, Australia
                                        </span>
                                    </div>
                                    <p class="host mb-0"><i class="fi fi-rr-network"></i>Hosted by <strong>United Kingdom Community</strong></p>
                                </div>
                            </div>
                            <div class="sec-label">Event Description</div>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Minus vitae dolorem sint aperiam quisquam ea alias omnis officia dolorum quos beatae ab, sed non, facilis nemo temporibus assumenda voluptatum quam. Aut praesentium ratione provident perferendis nam eius reiciendis aliquam laborum nihil assumenda. Earum reiciendis vel aut voluptates rem debitis neque.</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat quaerat reprehenderit ipsum quasi eligendi modi nobis possimus id recusandae reiciendis aut quisquam nihil, atque laboriosam?</p>
                            <div class="sec-label mt-4">Suitable for</div>
                            <div>
                                <span class="gen-badge me-1">PhD Applicant</span>
                                <span class="gen-badge me-1">PhD Candidate</span>
                                <span class="gen-badge me-1">Academic Faculty</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xl-4">
                        <div class="rc-card going-box mb-4">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="event-attendees">
                                        <div class="attendee-av">J</div>
                                        <div class="attendee-av">A</div>
                                        <div class="attendee-av">K</div>
                                        <span class="event-rsvp-count">+7 going</span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <button class="btn gen_btn">
                                        <i class="fi fi-rr-check"></i>
                                        Register
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="rc-card">
                            <div class="sec-label">Organizer</div>
                            <div class="organizer">
                                <div class="left">
                                    <i class="fi fi-rr-star"></i>
                                </div>
                                <div class="right">
                                    <div class="bold-line-sm">Cafe User</div>
                                    <div class="light-text mt-0">Advisor, United Kingdom Community</div>
                                </div>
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
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
    
</script>
@endpush
