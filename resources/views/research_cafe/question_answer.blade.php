@extends('research_cafe.layouts.master')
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
                <a href="javascript:void(0)" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <div class="login-btn-primary"><span class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="settings" class="fea icon-sm"></i></span></div>
                            <div class="login-btn-light"><span class="btn btn-icon btn-pills btn-light"><i data-feather="settings" class="fea icon-sm"></i></span></div>
                        </a>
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

<!-- Offcanvas Start -->
<div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header p-4 border-bottom">
        <h5 id="offcanvasRightLabel" class="mb-0">
            <img src="images/logo-dark.png" height="24" class="light-version" alt="">
            <img src="images/logo-light.png" height="24" class="dark-version" alt="">
        </h5>
        <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="uil uil-times fs-4"></i></button>
    </div>
    <div class="offcanvas-body p-4">
        <div class="row">
            <div class="col-12">
                <img src="images/contact.svg" class="img-fluid d-block mx-auto" style="max-width: 256px;" alt="">
                <div class="card border-0 mt-5" style="z-index: 1">
                    <div class="card-body p-0">
                        <form method="post" name="myForm" onsubmit="return validateForm()">
                            <p id="error-msg" class="mb-0"></p>
                            <div id="simple-msg"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="user" class="fea icon-sm icons"></i>
                                            <input name="name" id="name" type="text" class="form-control ps-5" placeholder="Name :">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="mail" class="fea icon-sm icons"></i>
                                            <input name="email" id="email" type="email" class="form-control ps-5" placeholder="Email :">
                                        </div>
                                    </div> 
                                </div><!--end col-->

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="book" class="fea icon-sm icons"></i>
                                            <input name="subject" id="subject" class="form-control ps-5" placeholder="subject :">
                                        </div>
                                    </div>
                                </div><!--end col-->

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Comments <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <i data-feather="message-circle" class="fea icon-sm icons clearfix"></i>
                                            <textarea name="comments" id="comments" rows="4" class="form-control ps-5" placeholder="Message :"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-grid">
                                        <button type="submit" id="submit" name="send" class="btn btn-primary">Send Message</button>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </form>
                    </div>
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div>

    <div class="offcanvas-footer p-4 border-top text-center">
        <ul class="list-unstyled social-icon social mb-0">
            <li class="list-inline-item mb-0"><a href="https://1.envato.market/4n73n" target="_blank" class="rounded"><i class="uil uil-shopping-cart align-middle" title="Buy Now"></i></a></li>
            <li class="list-inline-item mb-0"><a href="https://dribbble.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-dribbble align-middle" title="dribbble"></i></a></li>
            <li class="list-inline-item mb-0"><a href="https://www.facebook.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-facebook-f align-middle" title="facebook"></i></a></li>
            <li class="list-inline-item mb-0"><a href="https://www.instagram.com/shreethemes/" target="_blank" class="rounded"><i class="uil uil-instagram align-middle" title="instagram"></i></a></li>
            <li class="list-inline-item mb-0"><a href="https://twitter.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-twitter align-middle" title="twitter"></i></a></li>
            <li class="list-inline-item mb-0"><a href="mailto:support@shreethemes.in" class="rounded"><i class="uil uil-envelope align-middle" title="email"></i></a></li>
            <li class="list-inline-item mb-0"><a href="https://shreethemes.in" target="_blank" class="rounded"><i class="uil uil-globe align-middle" title="website"></i></a></li>
        </ul><!--end icon-->
    </div>
</div>
<!-- Offcanvas End -->

@endsection