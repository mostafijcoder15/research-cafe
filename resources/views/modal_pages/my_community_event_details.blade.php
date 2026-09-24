@extends('modal_pages.base')
<style>
.main-info .banner-box {
    position: relative;
    margin: -16px -24px;
}
.main-info .banner-box img{
    width: 100%;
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
.main-info .key-box .event-info .bold-line {
    line-height: 1.25;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="main-info">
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
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        
    </div>
    <button type="submit" class="btn-modal-rc">Register</button>
</div>
@endsection
