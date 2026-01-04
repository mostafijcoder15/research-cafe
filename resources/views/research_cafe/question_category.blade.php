@extends('research_cafe.layouts.master')
@push('title') Question Category @endpush
@push('css')
<style>
    .question_answer .ask_question_form .inner{
        display: flex;
        width: 100%;
        margin-top: 1rem;
        background: #ddd2db;
        padding: 1rem;
        border-radius: .375rem;
    }
    .question_answer .ask_question_form .inner .left{
        width: calc(100% - 9rem);
        padding-right: 1.5rem;
    }
    .question_answer .ask_question_form .inner .right{
        width: 9rem;
        align-self: center;
    }
    .question_answer .ask_question_form .icon_line .fi{
        top: .125rem;
        position: relative;
        color: #737578ab;
    }
    .question_answer .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
        padding: .75rem;
        /* background: #afaad626; */
        border-radius: 0.375rem;
        border: 1px solid #afaad652;
        cursor: pointer;
        margin-bottom: 1.5rem;
    }
    .question_answer .flex_item:hover{
        background: #afaad626;
    }
    .question_answer .flex_item .left{
        width: 2rem;
    }
    .question_answer .flex_item .right{
        width: calc(100% - 2rem);
        align-self: center;
    }
    .question_answer .flex_item .left .counter{
        background: #afaad626;
        font-size: .9rem;
        font-weight: 600;
        width: 1.75rem;
        height: 1.75rem;
        border-radius: .375rem;
        text-align: center;
        line-height: 1.75rem;
        color: #50519e;
    }
    .question_answer .flex_item .right .bold_text{
        font-size: .825rem;
    }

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
        padding: 0;
        border: none;
        margin-bottom: 0;
        cursor: default;
    }
    .question_list .question_item  .flex_item:hover{
        background: none;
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
<div class="row question_answer">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-comments-question"></i>
                    Question Category
                </h6>
                <div class="ask_question_form mb-4">
                    <div class="inner">
                        <div class="left">
                            <div class="row">
                                <div class="col-md-9">
                                    <input type="text" class="form-control" placeholder="If you have any research related questions, please submit them. An expert will review and responed">
                                </div>
                                <div class="col-md-3">
                                    <select name="" class="form-control" id="">
                                        <option value="" selected disabled>Select one</option>
                                        <option value="">Opt one</option>
                                        <option value="">Opt two</option>
                                        <option value="">Opt three</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <button type="button" class="btn gen_btn_cl ask_question_form_close">Cancel</button>
                            <button type="button" class="btn gen_btn">Submit</button>
                        </div>
                    </div>
                    <span class="icon_line d-block mt-2 light_text">
                        <i class="fi fi-rr-square-info me-1"></i>
                        Limit 1 Question's monthly
                    </span>
                </div>
                <div class="white_box pb-0">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">5</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Architecture</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">8</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Business</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">3</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Health & Medicine</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">17</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Computer Science</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">25</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Engineering</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">2</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Life Science</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ url('question-list') }}">
                                <div class="flex_item">
                                    <div class="left">
                                        <div class="counter">13</div>
                                    </div>
                                    <div class="right">
                                        <span class="bold_text d-block">Others</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="white_box pb-0 question_list mt-4">
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="question">
                                    <a href="{{ url('question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod quia ducimus rem. Voluptatum, doloremque nulla!</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                                <div class="main_line mb-1 mt-3">Asked by</div>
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
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    {{-- <div class="main_line mb-1">Added by</div>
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
                                    </div> --}}
                                    <div class="main_line mb-1">Edited by</div>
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
                                <div class="main_line mb-1 mt-3">Asked by</div>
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
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="main_line mb-1">Edited by</div>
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
                                <div class="main_line mb-1 mt-3">Asked by</div>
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
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="main_line mb-1">Edited by</div>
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