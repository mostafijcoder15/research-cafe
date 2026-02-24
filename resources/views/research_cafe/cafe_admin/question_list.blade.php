@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Question List @endpush
@push('css')
<style>
    .question_list .question_item{
        border-bottom: 1px solid #afaad62e;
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
    .question_list .question_item .asked_by {
        color: #737578;
        font-size: .85rem;
        margin-bottom: .75rem;
    }
    .question_list .question_item .asked_by .bold {
        font-weight: 500;
    }
    .question_list .question_item .asked_by .fi {
        color: #737578;
        top: 0.05rem;
        position: relative;
        font-size: .75rem;
        margin-right: .25rem;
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
                <div class="white_box question_list mt-4">
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="asked_by">
                                    <i class="fi fi-rr-user-pen"></i>
                                    You asked this question on 13 Dec 2025, 4:45 PM
                                </div>
                                <div class="question">
                                    <a href="{{ url('/admin/question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod quia ducimus rem. Voluptatum, doloremque nulla!</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="asked_by mt-0">
                                        <i class="fi fi-rr-user-pen"></i>
                                        <span class="bold">John Doe</span> <br>Consultant, Aston University <br>answered on 13 Dec 2025, 4:45 PM
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="white_box question_list mt-4">
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="asked_by">
                                    <i class="fi fi-rr-user-pen"></i>
                                    You asked this question on 13 Dec 2025, 4:45 PM
                                </div>
                                <div class="question">
                                    <a href="{{ url('/admin/question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere a, quo deleniti consequuntur aspernatur ex corporis facilis quasi cum id eaque dolor, rem harum. Architecto autem esse dolor, quod nobis nemo molestiae alias unde voluptatum!</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="asked_by mt-0">
                                        <i class="fi fi-rr-user-pen"></i>
                                        <span class="bold">John Doe</span> <br>Consultant, Aston University <br>answered on 13 Dec 2025, 4:45 PM
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="white_box question_list mt-4">
                    <div class="question_item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="asked_by">
                                    <i class="fi fi-rr-user-pen"></i>
                                    You asked this question on 13 Dec 2025, 4:45 PM
                                </div>
                                <div class="question">
                                    <a href="{{ url('/admin/question-answer') }}">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius aperiam sunt perferendis quasi ab, impedit vel provident quae cum! Consequuntur?</a>
                                </div>
                                <span class="simpl_bdg">Architecture</span>
                                <span class="bold_text ms-2 answer_line">3 answers</span>
                            </div>
                            <div class="col-md-4">
                                <div class="activity">
                                    <div class="asked_by mt-0">
                                        <i class="fi fi-rr-user-pen"></i>
                                        <span class="bold">John Doe</span> <br>Consultant, Aston University <br>answered on 13 Dec 2025, 4:45 PM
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