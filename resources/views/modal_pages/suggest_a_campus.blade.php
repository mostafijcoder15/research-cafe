@extends('modal_pages.base')
<style>
    .suggest-campus .box{
        background: #ecddde;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .suggest-campus .text-value {
        font-size: 13px;
        font-weight: 500;
        color: var(--navy);
        line-height: 1.35;
    }
    .suggest-campus .text-value .fi {
        color: #444c58c9;
        margin-right: 0.5rem;
        top: 1.5px;
        position: relative;
    }
    .suggest-campus .radio_box {
        display: flex;
        flex-wrap: wrap;
    }
    .suggest-campus .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        margin-top: 0.25rem;
    }
    .suggest-campus .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .suggest-campus .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #50519e99;
    }
    .suggest-campus .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em 0 0;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .suggest-campus .radio_box label span:before {
        display: flex;
        flex-shrink: 0;
        content: "";
        background-color: #fff;
        width: 1em;
        height: 1em;
        border-radius: .25rem;
        margin-right: 0.375em;
        transition: 0.25s ease;
        box-shadow: inset 0 0 0 0.125em #50519e61;
    }
</style>
@section('main')
<form class="" action="" method="POST" enctype="multipart/form-data">
<div class="body-inner suggest-campus">
    <div class="box">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">University Name</label>
                <div class="text-value"><i class="fi fi-rr-school"></i>Aston University</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Country</label>
                <div class="text-value"><i class="fi fi-rr-marker"></i>United Kingdom</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Your Name</label>
                <div class="text-value"><i class="fi fi-rr-user"></i>John Smith</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Your Email</label>
                <div class="text-value"><i class="fi fi-rr-envelope"></i>johnsmith@gmail.com</div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 mb-3">
            <label for="" class="form-label">Which programme does your university offer</label>
            <div class="radio_box">
                <label>
                    <input type="checkbox" name="subject" value="bachelor" checked="">
                    <span>Bachelor</span>
                </label>
                <label class="ms-3">
                    <input type="checkbox" name="subject" value="masters">
                    <span>Masters</span>
                </label>
                <label class="ms-3">
                    <input type="checkbox" name="subject" value="mphil">
                    <span>MPhil</span>
                </label>
                <label class="ms-3">
                    <input type="checkbox" name="subject" value="phd">
                    <span>PhD</span>
                </label>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <label for="" class="form-label">Can you recommend a faculty who may show interest to join as Advisor ?</label>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <input type="text" class="form-control" placeholder="Faculty name">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Faculty designation">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Faculty email">
                </div>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <label for="" class="form-label">How many students are currently showing interest to join the community ?</label>
            <input type="text" class="form-control" placeholder="e.g. 10">
        </div>
        <div class="col-md-12">
            <label for="" class="form-label">Additional else you think we should know?</label>
            <textarea name="" class="form-control" id="" rows="3" placeholder="e.g. Any additional notes that you think would help to review your request"></textarea>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        
    </div>
    <button type="submit" class="btn-modal-rc">Submit Suggestion</button>
</div>
</form>
@endsection
