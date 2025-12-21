@extends('research_cafe.layouts.master')
@push('title') Question List @endpush
@push('css')
<style>
    .question_list .question_item{
        border-bottom: 1px solid #afaad62e;
        padding: 1rem 0;
    }
    .question_list .question_item:first-child{
        padding-top: 0;
    }
    .question_list .question_item:last-child{
        /* padding-bottom: 0; */
        border-bottom: none;
    }
    .question_list .question_item .question {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .question_list .question_item .question a {
        color: #585757;
    }
    .question_list .question_item .question:hover a {
        color: #f57629;
    }
    .question_list .question_item .answer_line {
        color: chocolate;
    }
    .question_list .question_item  .flex_item{
        display: flex;
        width: 100%;
        gap: .25rem;
    }
    .question_list .question_item  .flex_item .left{
        width: 2rem;
    }
    .question_list .question_item  .flex_item .right{
        width: calc(100% - 2rem);
        align-self: center;
        line-height: 1.15;
    }
    .question_list .question_item  .flex_item .left .user_img {
        width: 1.85rem;
        height: 1.85rem;
        background: #fff;
        padding: .1rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
    }
    .question_list .question_item  .flex_item .left .user_img img {
        border-radius: .375rem;
    }
</style>
@endpush
@section('content')
<div class="row question_list">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-comments-question"></i>
                    Question List
                </h6>
                <div class="white_box pb-0">
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="question">
                                    <a href="{{ url('question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod quia ducimus rem. Voluptatum, doloremque nulla!</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="main_line mb-1">Added by</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">Jemi Anderson</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Professor, University of Nottingham</span>
                                        </div>
                                    </div>
                                    <div class="main_line mb-1 mt-3">Edited an answer</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/male.png') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">John Doe</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Consultant, Aston University</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="question">
                                    <a href="{{ url('question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere a, quo deleniti consequuntur aspernatur ex corporis facilis quasi cum id eaque dolor, rem harum. Architecto autem esse dolor, quod nobis nemo molestiae alias unde voluptatum!</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="main_line mb-1">Added by</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">Jemi Anderson</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Professor, University of Nottingham</span>
                                        </div>
                                    </div>
                                    <div class="main_line mb-1 mt-3">Edited an answer</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/male.png') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">John Doe</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Consultant, Aston University</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="question">
                                    <a href="{{ url('question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius aperiam sunt perferendis quasi ab, impedit vel provident quae cum! Consequuntur?</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="main_line mb-1">Added by</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">Jemi Anderson</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Professor, University of Nottingham</span>
                                        </div>
                                    </div>
                                    <div class="main_line mb-1 mt-3">Edited an answer</div>
                                    <div class="flex_item">
                                        <div class="left">
                                            <div class="user_img">
                                                <img src="{{ asset('web/images/male.png') }}" class="img-fluid" alt="User">
                                            </div>
                                        </div>
                                        <div class="right">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <span class="bold_text d-block">John Doe</span>
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <span class="light_text">13 Dec 2025, 4:45 PM</span>
                                                </div>
                                            </div>
                                            <span class="light_text">Consultant, Aston University</span>
                                        </div>
                                    </div>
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