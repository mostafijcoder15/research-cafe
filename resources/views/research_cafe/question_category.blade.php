@extends('research_cafe.layouts.master')
@push('title') Question Category @endpush
@push('css')
<style>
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
            </div>
        </div>
    </div>
</div>
@endsection