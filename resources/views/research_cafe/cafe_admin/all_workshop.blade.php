@extends('research_cafe.cafe_admin.layouts.master')
@push('title') All Workshops @endpush
@push('css')
<style>
    .research_course .card_box{
        padding: .75rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        color: #161c2d;
        margin-bottom: 1.5rem;
        min-height: 18rem;
        background: #fff;
    }
    .research_course .card_box:hover{
        background: #afaad626;
    }
    .research_course .card_box .img_box img{
        border-radius: .375rem;
        width: 100%;
        aspect-ratio: 12/6;
        object-fit: cover;
    }
    .research_course .card_box .university_box{
        display: flex;
        width: 100%;
        gap: .5rem;
        margin: .75rem 0;
    }
    .research_course .card_box .university_box .left {
        width: 2rem;
        height: 2rem;
        background: #fff;
        padding: .25rem;
        border: 1px solid #afaad65e;
        border-radius: .375rem;
        z-index: 1;
        align-content: center;
        line-height: 1rem;
    }
    .research_course .card_box .university_box .left img {
        border-radius: .375rem;
    }
    .research_course .card_box .university_box .right{
        width: calc(100% - 2rem);
        align-self: center;
        font-weight: 500;
        line-height: 1.2;
    }
    .research_course .card_box .title{
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .research_course .card_box .bottom{
        line-height: 1.25;
    }
    .research_course .card_box .bottom .review_line .star{
        font-weight: 400;
    }
    .research_course .card_box .bottom .review_line .star .fi{
        top: .1rem;
        position: relative;
    }
    .research_course .card_box .bottom .speaker{
        line-height: 1.25;
        font-size: .85rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <h6 class="page_title">
            <i class="fi fi-rr-calendar-image"></i>
            All Workshops
        </h6>
        <div class="row">
            <div class="col-md-12 research_course">
                <div class="row">
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">In Person</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">In Person</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="javacript:void()">
                            <div class="card_box">
                                <div class="university_box mt-0">
                                    <div class="left">
                                        <img src="{{ asset('uni_logo_test/Boston-University-Logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                    <div class="right light_text">
                                        <span class="bold_text d-block">Host</span>
                                        Boston University
                                    </div>
                                </div>
                                <div class="title">Lorem ipsum dolor sit amet consectetur adipisicing.</div>
                                <p class="mb-2">Lorem ipsum dolor amet consectetur adipisicing elit. Nisi, necessitatibus.</p>
                                <div class="bottom">
                                    <div class="bold_text">
                                        Beginner
                                        <span class="mx-1">&bull;</span>
                                        <span class="simpl_bdg">Online</span>
                                        <span class="mx-1">&bull;</span>
                                        2 Hours
                                    </div>
                                    <div class="light_text mt-3">Session Speaker</div>
                                    <div class="speaker">John Doe</div>
                                    <div>Consultant</div>
                                    <div>Nutinghum University</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection