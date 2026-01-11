@extends('research_cafe.layouts.master')
@push('title') Event Create @endpush
@push('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css"rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .create_event .white_box .radio_box {
        display: flex;
        flex-wrap: wrap;
    }
    .create_event .white_box .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    .create_event .white_box .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .create_event .white_box .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #50519e99;
    }
    .create_event .white_box .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em 0 0;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .create_event .white_box .radio_box label span:before {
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
    .create_event .white_box  h6.white_box_title {
        font-size: .9rem !important;
        color: #50519e;
        line-height: 1.5;
        font-weight: 600 !important;
    }
    .create_event .white_box h6.white_box_title .fi {
        font-size: .75rem;
        margin-right: 0.25rem;
        top: .075rem;
        position: relative;
    }
    .create_event .bootstrap-tagsinput {
        width: 100%;
        border-color: #dee2e6;
        box-shadow: none;
    }
    .create_event .bootstrap-tagsinput .label{
        background: #e5e4f2;
        border-radius: 0.25rem;
        padding: 0.2rem 0.5rem;
        font-size: .75rem !important;
        font-weight: 400;
        color: #161c2d !important;
    }
    .create_event .bootstrap-tagsinput input {
        border: none;
        box-shadow: none;
        outline: none;
        background-color: transparent;
        padding: 0 6px;
        margin: 0;
        font-size: .8rem;
    }
    .create_event .bootstrap-tagsinput .tag [data-role="remove"] {
        margin-left: .5rem;
        cursor: pointer;
        top: -.08rem;
        position: relative;
        color: #e43f52;
    }
    .create_event .host_search{
        position: relative;
    }
    .create_event .host_search .fi{
        position: absolute;
        right: .75rem;
        bottom: .15rem;
        color: #737578;
    }

    .note-editor.note-airframe, .note-editor.note-frame {
        border: 1px solid rgb(222 226 230) !important;
    }
    .note-toolbar {
        background: hsl(248.57deg 36.84% 96.27%) !important;
        border-bottom: none;
    }
    .note-btn-group .note-btn {
        font-size: 0.65rem !important;
        font-weight: 400;
    }
    .note-btn-group .btn.btn-light:hover, .note-btn-group .btn.btn-light:focus, .note-btn-group .btn.btn-light:active, .note-btn-group .btn.btn-light.active, .note-btn-group .btn.btn-light.focus {
        background-color: #e5e4f2 !important;
    }
    .note-btn-group.btn-group .dropdown-toggle:after {
        border: solid #585757;
        border-width: 0 1px 1px 0;
    }
    .note-editor.note-airframe .note-statusbar, .note-editor.note-frame .note-statusbar {
        background-color: hsl(248.57deg 36.84% 96.27%) !important;
        border-top: none !important;
    }
    .note-editor.note-airframe .note-editing-area .note-editable, .note-editor.note-frame .note-editing-area .note-editable {
        height: 155px !important;
    }
    .note-editor.note-airframe .note-editing-area .note-editable, .note-editor.note-frame .note-editing-area .note-editable {
        font-size: .8rem;
        font-weight: 400;
    }
    .note-editor.note-airframe .note-editing-area .note-editable, .note-editor.note-frame .note-editing-area .note-editable ul li span {
        font-size: .8rem;
        font-weight: 400;
    }
    .note-editor .note-toolbar .btn-group .dropdown-menu {
        background: #fff;
    }
    .note-editor.note-airframe .note-placeholder, .note-editor.note-frame .note-placeholder {
        font-size: .8rem;
        color: #212529;
    }
    .note-editor.note-frame .note-editing-area .note-editable p{
        font-size: .8rem;
        font-weight: 400;
    }
    .note-editor.note-frame .note-editing-area .note-editable p span {
        font-size: .8rem !important;
        font-family: "Assistant", serif !important;
        color: #000000d6 !important;
    }
    .note-btn-group .note-btn.dropdown-toggle::after{
        display: none;
    }

    .select2-container--bootstrap-5 .select2-selection {
        padding: .375rem .75rem;
        min-height: calc(1.1em + .75rem + 2px);
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search .select2-search__field {
        font-size: .8rem;
        line-height: 16px;
        padding: 0;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection, .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #afaad6 !important;
        box-shadow: none;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search {
        height: 0.5rem;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice {
        padding: .25em .5em;
        font-size: .8rem;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice .select2-selection__choice__remove {
        width: .5rem;
        height: .5rem;
        margin-right: .35rem;
        margin-top: .025rem;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option {
        padding: .3rem .75rem;
        font-weight: 300;
        line-height: 1.25;
        font-size: .85rem;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected {
        color: inherit;
        background-color: #e5e4f2;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected, .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option[aria-selected=true]:not(.select2-results__option--highlighted) {
        color: inherit;
        background-color: #e5e4f2;
    }
    #append_session .session_time{
        top: .325rem;
        right: 1.5rem;
        position: absolute;
        font-size: .8rem;
    }
    #append_speaker .speaker_div{
        background: #afaad626;
        padding: 1rem;
        border-radius: .375rem;
    }
    #append_speaker .speaker_div .remove_speaker_div .fi{
        font-size: 0.6rem;
    }
    #append_requirement .requirement_div {
        background: #afaad626;
        padding: 1rem;
        border-radius: .375rem;
    }
    .list_item{
        border: 1px solid #afaad62e;
        border-radius: .375rem;
        background: #afaad626;
    }
    .list_item .item{
        border-bottom: 1px solid #afaad62e;
        padding: 0.25rem 0.5rem;
    }
    .list_item .item:last-child{
        border-bottom: none;
    }
    .list_item .item .action_btn{
        border: 1px solid #d7d6dd;
    }
    .list_item .item .table>:not(caption)>*>* {
        border-bottom: none;
        padding: 0;
        align-content: space-evenly;
    }
    .speaker_list .item .table tr td:nth-child(1) {
        width: 25%;
    }
    .speaker_list .item .table tr td:nth-child(2) {
        width: 15%;
    }
    .speaker_list .item .table tr td:nth-child(3) {
        width: 25%;
    }
    .speaker_list .item .table tr td:nth-child(4) {
        width: 25%;
    }
    .requirement_list .item .table tr td:nth-child(1) {
        width: 90%;
    }
    .create_event .total_box{
        background: #fff;
        border-radius: 0.375rem;
        padding: 0;
    }
    .create_event .total_box .left_box{
        padding: 1.5rem;
    }
    .create_event .total_box .right_box{
        background: #afaad659;
        padding: 1.5rem;
        border-top-right-radius: .375rem;
        border-bottom-right-radius: .375rem;
        height: 100%;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row create_event">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Event Create
                </h6>
            </div>
            <div class="col-md-12">
                <div class="white_box total_box">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="left_box">
                                <div class="row">
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="title">Title</label>
                                        <input type="text" class="form-control" placeholder="Title" name="title" autocomplete="off">
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="description">
                                            Summary
                                            <span class="light_text ms-1">Word Limit 150</span>
                                        </label>
                                        <textarea name="description" class="form-control" rows="3" placeholder="Summary"></textarea>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="details">Description</label>
                                        <textarea name="details" class="form-control summernote" placeholder="Description"></textarea>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-11"> 
                                        <h6 class="white_box_title mb-0">
                                            <i class="fi fi-rr-e-learning"></i>
                                            What you'll learn
                                        </h6>
                                        <span class="light_text d-block mb-1">You can add multiple, Click on "Plus" button to add.</span>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <div class="action_btn add_more_learn_div mx-auto">
                                            <a href="javascript:void(0)" class="" data-tooltip="Add Learning">
                                                <i class="fi fi-rr-plus"></i>
                                            </a>
                                        </div>                          
                                    </div>
                                </div>
                                <div class="row" id="append_learn"></div>
                                <div class="row">
                                    <div class="col-md-12 mt-4">
                                        <h6 class="white_box_title mb-0">
                                            <i class="fi fi-rr-skill-alt"></i>
                                            Skills you'll gain
                                        </h6>
                                        <span class="light_text d-block mb-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita, dignissimos.</span>
                                        <input type="text" class="form-control skills" id="skills" placeholder="Add Skills" name="skills" data-role="tagsinput">
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-11"> 
                                        <h6 class="white_box_title mb-0">
                                            <i class="fi fi-rr-clip-file"></i>
                                            Requirements
                                        </h6>
                                        <span class="light_text d-block mb-1">You can add multiple, Click on "Plus" button to add.</span>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <div class="action_btn add_requirement_btn mx-auto">
                                            <a href="javascript:void(0)" class="" data-tooltip="Add Requirement">
                                                <i class="fi fi-rr-plus"></i>
                                            </a>
                                        </div>                          
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 add_requirement" id="append_requirement">
                                        <div class="requirement_div">
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="Add Requirement" name="requirement">
                                                </div>
                                                <div class="col-md-2 text-end ps-0">
                                                    <button type="button" class="btn gen_btn_cl remove_requirement_btn">
                                                        <i class="fi fi-rr-cross"></i>    
                                                    </button>
                                                    <button class="btn gen_btn" type="button">Save</button>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="list_item requirement">
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ab, amet.
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                Lorem ipsum dolor sit amet.
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                Lorem ipsum dolor sit amet consectetur adipisicing.
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-11"> 
                                        <h6 class="white_box_title mb-0">
                                            <i class="fi fi-rr-time-fast"></i>
                                            Session Breakdown
                                        </h6>
                                        <span class="light_text d-block mb-1">You can add multiple, Click on "Plus" button to add.</span>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <div class="action_btn add_more_session_div mx-auto">
                                            <a href="javascript:void(0)" class="" data-tooltip="Add Session">
                                                <i class="fi fi-rr-plus"></i>
                                            </a>
                                        </div>                          
                                    </div>
                                </div>
                                <div class="row" id="append_session"></div>
                                <div class="row mt-4">
                                    <div class="col-md-11"> 
                                        <h6 class="white_box_title mb-0">
                                            <i class="fi fi-rr-speaker"></i>
                                            Session Speaker
                                        </h6>
                                        <span class="light_text d-block mb-1">You can add multiple, Click on "Plus" button to add.</span>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <div class="action_btn add_speaker_btn mx-auto">
                                            <a href="javascript:void(0)" class="" data-tooltip="Add Speaker">
                                                <i class="fi fi-rr-plus"></i>
                                            </a>
                                        </div>                          
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 add_speaker" id="append_speaker">
                                        <div class="speaker_div mt-3">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" class="form-control" placeholder="Speaker Name" name="speaker_name">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" class="form-control" placeholder="Speaker Designation" name="speaker_designation">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" class="form-control" placeholder="Speaker University" name="speaker_university">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <select name="speaker_country" class="form-control" id="">
                                                        <option value="" selected disabled>Select one</option>
                                                        <option value="">Opt one</option>
                                                        <option value="">Opt two</option>
                                                        <option value="">Opt three</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 text-end">
                                                    <button type="button" class="btn gen_btn_cl remove_speaker_btn">
                                                        <i class="fi fi-rr-cross"></i>    
                                                    </button>
                                                    <button class="btn gen_btn" type="button">Save</button>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="list_item speaker_list">
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                Jemi Anderson
                                                            </td>
                                                            <td>
                                                                Professor
                                                            </td>
                                                            <td>
                                                                University of Nottingham
                                                            </td>
                                                            <td>
                                                                United Kingdom
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                John Doe
                                                            </td>
                                                            <td>
                                                                Consultant
                                                            </td>
                                                            <td>
                                                                Aston University
                                                            </td>
                                                            <td>
                                                                United Kingdom
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="item">
                                                <table class="table mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                Jemi Anderson
                                                            </td>
                                                            <td>
                                                                Professor
                                                            </td>
                                                            <td>
                                                                University of Nottingham
                                                            </td>
                                                            <td>
                                                                United Kingdom
                                                            </td>
                                                            <td>
                                                                <div class="dropdown action_btn custom_drop ms-auto">
                                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
                                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item">Edit</a></li>
                                                                        <li><a class="dropdown-item">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="right_box">
                                <div class="row">
                                    {{-- <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="user_type">User Type</label>
                                        <div class="radio_box">
                                            <label>
                                                <input type="radio" name="user_type" checked/>
                                                <span>PhD Student</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="user_type"/>
                                                <span>Supervisor</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="user_type"/>
                                                <span>Café Members</span>
                                            </label>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="session_format">Session Format</label>
                                        <div class="radio_box">
                                            <label>
                                                <input type="radio" name="session_format" value="online" checked/>
                                                <span>Online</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="session_format" value="in_person"/>
                                                <span>In Person</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3" id="online_part">
                                        <label class="form-label" for="venue">Vennue / Session Link</label>
                                        <input type="text" class="form-control" placeholder="Vennue / Session Link" name="venue" autocomplete="off">
                                    </div>
                                    <div class="col-md-12 form-group mb-3" id="in_person_part" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="venue_address">Venue Address</label>
                                                <input type="text" class="form-control" placeholder="Venue Address" name="venue_address" autocomplete="off">
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label" for="venue_city">City</label>
                                                <input type="text" class="form-control" placeholder="City" name="venue_city" autocomplete="off">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="form-label" for="venue_post_code">Post Code</label>
                                                <input type="text" class="form-control" placeholder="Post Code" name="venue_post_code" autocomplete="off">
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <label class="form-label" for="venue_country">Country</label>
                                                <select name="venue_country" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    <option value="">Opt one</option>
                                                    <option value="">Opt two</option>
                                                    <option value="">Opt three</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label" for="start_date">Start Date</label>
                                                <input type="text" class="form-control start_date" name="start_date" value="" placeholder="Start Date" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="start_time">Start Time</label>
                                                <select name="start_time" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    <option value="">Opt one</option>
                                                    <option value="">Opt two</option>
                                                    <option value="">Opt three</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label" for="end_date">End Date</label>
                                                <input type="text" class="form-control end_date" name="end_date" value="" placeholder="End Date" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="end_time">End Time</label>
                                                <select name="end_time" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    <option value="">Opt one</option>
                                                    <option value="">Opt two</option>
                                                    <option value="">Opt three</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label" for="reg_deadline">Registration Deadline</label>
                                                <input type="text" class="form-control reg_deadline" name="reg_deadline" value="" placeholder="Registration Deadline" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="reg_deadline_time">Time</label>
                                                <select name="reg_deadline_time" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    <option value="">Opt one</option>
                                                    <option value="">Opt two</option>
                                                    <option value="">Opt three</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="level">Level</label>
                                        <select name="level" class="form-control" id="">
                                            <option value="" selected disabled>Select one</option>
                                            <option value="">Beginner</option>
                                            <option value="">Intermediate</option>
                                            <option value="">Advanced</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="level">Language</label>
                                        <input type="text" class="form-control language" id="language" placeholder="Add Language" name="language" data-role="tagsinput">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="form-label" for="capacity">Participant Capacity</label>
                                        <input type="number" name="capacity" class="form-control" placeholder="Participant Capacity">
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="form-label" for="max_reservation">Reg. Limit</label>
                                        <input type="number" class="form-control" placeholder="Limit" name="max_reservation" step="1" autocomplete="off">
                                    </div>
                                    {{-- <div class="col-md-6 form-group mb-3">
                                        <label class="form-label" for="currency">Add Currency</label>
                                        <select name="level" class="form-control" id="">
                                            <option value="" selected disabled>Select one</option>
                                            <option value="">$</option>
                                            <option value="">£</option>
                                            <option value="">€</option>
                                        </select>
                                    </div> --}}
                                    <div class="col-md-12 form-group mb-3">
                                        <label class="form-label" for="certificate_completion">Certificate of Completion</label>
                                        <div class="radio_box">
                                            <label>
                                                <input type="radio" name="certificate_completion" checked/>
                                                <span>Yes</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="certificate_completion"/>
                                                <span>No</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3"> 
                                        <label class="form-label" for="host">Host</label>
                                        <div class="host_search mt-3">
                                            <input type="text" class="form-control" placeholder="Search one" name="host" autocomplete="off">
                                            <i class="fi fi-rr-search"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mb-3"> 
                                        <label class="form-label" for="audience">Audience</label>
                                        <select class="form-control select2-multiple" name="audience" multiple="multiple">
                                            <option value="one">Student</option>
                                            <option value="two">PhD Applicant</option>
                                            <option value="three">PhD Candidate</option>
                                            <option value="four">Post Doctoral Researcher</option>
                                            <option value="five">Academic Faculty</option>
                                            <option value="five">Research Professional</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group mb-3"> 
                                        <label class="form-label" for="aud_country">Audience Country</label>
                                        <select class="form-control select2-multiple" multiple="multiple">
                                            <option value="one">Bangladesh</option>
                                            <option value="two">United Kingdom</option>
                                            <option value="three">Finland</option>
                                            <option value="four">Spain</option>
                                            <option value="five">Germany</option>
                                            <option value="five">Switzerland</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label class="form-label" for="admission_type">Admission Type</label>
                                        <div class="radio_box">
                                            <label>
                                                <input type="radio" name="admission_type" value="free" checked/>
                                                <span>Free</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="admission_type" value="paid"/>
                                                <span>Paid</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 form-group mt-3" id="paid_part">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label class="form-label" for="admission_currency">Currency</label>
                                                <select name="admission_currency" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    <option value="">$</option>
                                                    <option value="">£</option>
                                                    <option value="">€</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="form-label" for="admission_amount">Amount</label>
                                                <input type="number" class="form-control" placeholder="Amount" name="admission_amount" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 text-end mt-4">
                <a type="button" class="btn gen_btn_cl">Cancel</a>
                <button class="btn gen_btn" type="button">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(function(){

        $(document).ready(function () {
            $('#paid_part').hide();

            $('input[name="admission_type"]').on('change', function () {
                if ($(this).val() === 'paid') {
                    $('#paid_part').show();
                } else {
                    $('#paid_part').hide();
                }
            });
        });

        document.querySelectorAll('input[name="session_format"]').forEach((radio) => {
            radio.addEventListener('change', function () {
                if (this.value === 'in_person') {
                    document.getElementById('in_person_part').style.display = 'block';
                    document.getElementById('online_part').style.display = 'none';
                } else {
                    document.getElementById('online_part').style.display = 'block';
                    document.getElementById('in_person_part').style.display = 'none';
                }
            });
        });

        $(document).ready(function () {
            $('.select2-multiple').select2({
                theme: 'bootstrap-5',
                placeholder: "Select Audiance",
                allowClear: true
            });
        });

        $(".start_date").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $(".end_date").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $(".reg_deadline").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $(document).ready(function() {
            $('.summernote').summernote({
                placeholder: 'Add a Description ...',
                height: 155,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['font', ['strikethrough']],
                    ['fontsize', ['fontsize']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['color', ['color']],  
                ], 

                fontNames: ['Arial', 'Quicksand', 'Oswald'],
                fontNamesIgnoreCheck: ['Quicksand', 'Oswald'],
                
                buttons: {
                    color: function () {
                        return this.createGroupButton('color', function (button) {
                            button.$panelBody.find('.note-color').append(
                                $('<button />').addClass('note-btn').attr({
                                    'data-event': 'foreColor',
                                    'data-value': 'red',
                                    'title': 'Red'
                                }).css({
                                    'background-color': 'red'
                                }).data('toggle', 'dropdown').text('Red')
                            );
                        });
                    }
                }
            });
        });

        // Add new Learn
        $(".add_more_learn_div").on('click', function() {
        var html = `    
            <div class="learn_div col-md-12">
                <div class="row">
                    <div class="col-md-11 mt-3">
                        <input type="text" class="form-control" placeholder="Add learning" name="learning">
                    </div>
                    <div class="col-md-1 mb-2 mt-3">
                        <div class="action_btn remove_learn_div mx-auto">
                            <a href="javascript:void(0)" class="" data-tooltip="Remove">
                                <i class="fi fi-rr-trash"></i>
                            </a>
                        </div>
                    </div>
                </div> 
            </div>
        `;
        $('#append_learn').append(html);
        }); 
    
        // Remove Learn
        $('#append_learn').on('click', '.remove_learn_div', function() {
            $(this).closest('.learn_div').remove();
        });

        $(".add_requirement").hide();
        $(".add_requirement_btn").click(function () {
            $(".add_requirement").toggle();
        });
        $(".remove_requirement_btn").click(function () {
            $(".add_requirement").hide();
        });

        // Add new Requrement
        $(".add_more_requirement_div").on('click', function() {
        var html = `    
            <div class="requirement_div col-md-12">
                <div class="row">
                    <div class="col-md-11 mt-3">
                        <input type="text" class="form-control" placeholder="Add Requirement" name="requirement">
                    </div>
                    <div class="col-md-1 mb-2 mt-3">
                        <div class="action_btn remove_requirement_div mx-auto">
                            <a href="javascript:void(0)" class="" data-tooltip="Remove">
                                <i class="fi fi-rr-trash"></i>
                            </a>
                        </div>
                    </div>
                </div> 
            </div>
        `;
        $('#append_requirement').append(html);
        }); 
    
        // Remove Requrement
        $('#append_requirement').on('click', '.remove_requirement_div', function() {
            $(this).closest('.requirement_div').remove();
        });

        // Add new Requrement
        $(".add_more_session_div").on('click', function() {
        var html = `    
            <div class="session_div col-md-12">
                <div class="row">
                    <div class="col-md-8 mt-3">
                        <input type="text" class="form-control" placeholder="Add Session" name="session">
                    </div>
                    <div class="col-md-3 mt-3">
                        <input type="text" class="form-control" placeholder="Set time" name="session_time">
                        <span class="session_time">minutes</span>
                    </div>
                    <div class="col-md-1 mb-2 mt-3">
                        <div class="action_btn remove_session_div mx-auto">
                            <a href="javascript:void(0)" class="" data-tooltip="Remove">
                                <i class="fi fi-rr-trash"></i>
                            </a>
                        </div>
                    </div>
                </div> 
            </div>
        `;
        $('#append_session').append(html);
        }); 
    
        // Remove Requrement
        $('#append_session').on('click', '.remove_session_div', function() {
            $(this).closest('.session_div').remove();
        });

        $(".add_speaker").hide();
        $(".add_speaker_btn").click(function () {
            $(".add_speaker").toggle();
        });
        $(".remove_speaker_btn").click(function () {
            $(".add_speaker").hide();
        });

        // Add new Speaker
        $(".add_more_speaker_div").on('click', function() {
        var html = `    
            <div class="speaker_div mt-3">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control" placeholder="Speaker Name" name="speaker_name">
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control" placeholder="Speaker Designation" name="speaker_designation">
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control" placeholder="Speaker University" name="speaker_university">
                    </div>
                    <div class="col-md-6 mb-3">
                        <select name="speaker_country" class="form-control" id="">
                            <option value="" selected disabled>Select one</option>
                            <option value="">Opt one</option>
                            <option value="">Opt two</option>
                            <option value="">Opt three</option>
                        </select>
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="button" class="btn gen_btn_cl remove_speaker_div">
                            <i class="fi fi-rr-cross"></i>    
                        </button>
                        <button class="btn gen_btn" type="button">Save</button>
                    </div>
                </div> 
            </div>
        `;
        $('#append_speaker').append(html);
        }); 
    
        // Remove Speaker
        $('#append_speaker').on('click', '.remove_speaker_div', function() {
            $(this).closest('.speaker_div').remove();
        });

    });
</script>
@endpush