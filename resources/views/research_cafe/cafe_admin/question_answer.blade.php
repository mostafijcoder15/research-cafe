@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Question with Answer @endpush
@push('css')
<style>
    .question_list .question_item{
        border-bottom: 1px solid #afaad62e;
        border-bottom: 1px solid #afaad652;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .question_list .question_item .question {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #585757;
        margin-bottom: .5rem;
    }
    .question_list  .flex_item{
        display: flex;
        width: 100%;
        gap: .5rem;
    }
    .question_list  .flex_item .left{
        width: 3rem;
    }
    .question_list  .flex_item .right{
        width: calc(100% - 3rem);
        align-self: center;
        line-height: 1.15;
    }
    .question_list  .flex_item .left .user_img {
        width: 2.75rem;
        height: 2.75rem;
        background: #fff;
        padding: .1rem;
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        align-content: center;
    }
    .question_list  .flex_item .left .user_img img {
        border-radius: .375rem;
    }
    .question_list .counter_line {
        line-height: 1.25;
        font-size: .9rem;
        letter-spacing: .25px;
        font-weight: 600;
        color: #50519e;
        margin-bottom: 1rem;
    }
    .question_list .answer_list{
        border: 1px solid #afaad62e;
        padding: 1rem;
    }
    .question_list .answer_list .flex_item{
        gap: .25rem;
    }
    .question_list .answer_list .flex_item .left{
        width: 2rem;
    }
    .question_list .answer_list .flex_item .right{
        width: calc(100% - 2rem);
    }
    .question_list .answer_list .flex_item .left .user_img {
        width: 1.85rem;
        height: 1.85rem;
    }
    .question_list .asked_by {
        color: #737578;
        font-size: .85rem;
        margin-bottom: .75rem;
    }
    .question_list .asked_by .bold {
        font-weight: 500;
    }
    .question_list .asked_by .fi {
        color: #737578;
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
    }
    .question_list .answer_list p {
        line-height: 1.25;
    }
    .question_list .answer_list .answer_item {
        margin-bottom: 1rem;
        background: #afaad626;
        padding: 1rem;
        border-radius: .375rem;
    }
    .question_list .answer_list .answer_item:last-child {
        margin-bottom: 0;
    }
</style>
@endpush
@section('content')
<div class="row question_list">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="javascript:void()">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('question-category') }}">Question</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Question with Answer</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-comments-question"></i>
                    Question with Answer
                </h6>
                <div class="white_box">
                    <div class="question_item">
                        <div class="asked_by">
                            <i class="fi fi-rr-user-pen"></i>
                            You asked this question on 13 Dec 2025, 4:45 PM
                        </div>
                        {{-- <div class="flex_item mb-2">
                            <div class="left">
                                <div class="user_img">
                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                </div>
                            </div>
                            <div class="right">
                                <span class="bold_text d-block">Jemi Anderson</span>
                                <span class="light_text">13 Dec 2025, 4:45 PM</span>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="question">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere a, quo deleniti consequuntur aspernatur ex corporis facilis quasi cum id eaque dolor, rem harum. Architecto autem esse dolor, quod nobis nemo molestiae alias unde voluptatum!
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                            </div>
                        </div>
                    </div>
                    <div class="counter_line">3 answers</div>
                    <div class="answer_list">
                        <div class="answer_item">
                            <div class="asked_by mt-0">
                                <i class="fi fi-rr-user-pen"></i>
                                <span class="bold">Jemi Anderson</span> Consultant, Aston University answered on 13 Dec 2025, 4:45 PM
                            </div>
                            {{-- <div class="flex_item mb-2">
                                <div class="left">
                                    <div class="user_img">
                                        <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                    </div>
                                </div>
                                <div class="right">
                                    <span class="bold_text d-block">Jemi Anderson</span>
                                    <span class="light_text">Professor, University of Nottingham, United Kingdom</span>
                                </div>
                            </div> --}}
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod quia ducimus rem. Voluptatum, doloremque nulla!</p>
                        </div>
                        <div class="answer_item">
                            <div class="asked_by mt-0">
                                <i class="fi fi-rr-user-pen"></i>
                                <span class="bold">John Doe</span> Professor, University of Nottingham answered on 13 Dec 2025, 4:45 PM
                            </div>
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere a, quo deleniti consequuntur aspernatur ex corporis facilis quasi cum id eaque dolor, rem harum. Architecto autem esse dolor, quod nobis nemo molestiae alias unde voluptatum!</p>
                        </div>
                        <div class="answer_item">
                            <div class="asked_by mt-0">
                                <i class="fi fi-rr-user-pen"></i>
                                <span class="bold">Jemi Anderson</span> Consultant, Aston University answered on 13 Dec 2025, 4:45 PM
                            </div>
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius aperiam sunt perferendis quasi ab, impedit vel provident quae cum! Consequuntur?</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection