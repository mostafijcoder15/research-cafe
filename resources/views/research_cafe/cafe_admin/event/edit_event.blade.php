@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Event Edit @endpush
@push('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css"rel="stylesheet"/>
{{-- <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet"> --}}
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
 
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
        /* border: 1px solid #afaad62e; */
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
        border-bottom-left-radius: .375rem;
        border-bottom-right-radius: .375rem;
        height: 100%;
    }

    /* ------------------------------------------------------------------------------
  *
  *  # Twiter Typeahead
  *
  *  Styles for typeahead.bundle.min.js - input suggestion engine
  *
  * ---------------------------------------------------------------------------- */
    .twitter-typeahead {
        width: 100%;
    }
    .tt-hint {
        color: #999;
    }
    .tt-menu {
        width: 100%;
        margin-top: 0.125rem;
        min-width: 11.25rem;
        padding: 0.5rem 0;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, 0.15);
        max-height: 350px;
        overflow-y: auto;
        border-radius: 0.1875rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
    }
    .typeahead-scrollable .tt-menu {
        max-height: 250px;
    }
    .tt-suggestion {
        color: #333;
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: all ease-in-out 0.15s;
    }
    @media screen and (prefers-reduced-motion: reduce) {
        .tt-suggestion {
        transition: none;
        }
    }
    .tt-suggestion:hover, .tt-suggestion:focus, .tt-suggestion.tt-cursor {
        color: #333;
        background-color: #f5f5f5;
    }
    .tt-heading {
        padding: 0.5rem 1rem;
        display: block;
        font-weight: 700;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .tt-dataset-group:first-child .tt-heading:first-child {
        margin-top: 0;
    }
    .typeahead-template .empty-message {
        padding: 0.5rem 1rem;
        text-align: center;
    }
    /* Fonts */
    .ql-font-sans { font-family: sans-serif; }
    .ql-font-serif { font-family: serif; }
    .ql-font-monospace { font-family: monospace; }
    .ql-font-arial { font-family: Arial, sans-serif; }
    .ql-font-roboto { font-family: 'Roboto', sans-serif; }
    .ql-font-times { font-family: 'Times New Roman', serif; }
    .ql-font-courier { font-family: 'Courier New', monospace; }
    .ql-font-georgia { font-family: Georgia, serif; }
    .ql-font-verdana { font-family: Verdana, sans-serif; }
    .ql-font-tahoma { font-family: Tahoma, sans-serif; }

    /* FONT LABELS */
    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans-serif"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans-serif"]::before {
        content: "sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before {
        content: "serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before {
        content: "monospace";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="arial"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="arial"]::before {
        content: "Arial, sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="roboto"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="roboto"]::before {
        content: "'Roboto', sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="times"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="times"]::before {
        content: "'Times New Roman', serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="courier"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="courier"]::before {
        content: "'Courier New', monospace";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before {
        content: "Georgia, serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="verdana"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="verdana"]::before {
        content: "Verdana, sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="tahoma"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="tahoma"]::before {
        content: "Tahoma, sans-serif";
    }

    /* SIZE LABELS */
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="10px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="10px"]::before {
        content: "10";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before {
        content: "12";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before {
        content: "14";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before {
        content: "16";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before {
        content: "18";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before {
        content: "24";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before {
        content: "32";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before {
        content: "48";
    }

    /* Bold fix */
    .ql-editor strong,
    .ql-editor b {
        font-weight: 700 !important;
    }


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row create_event">
            <div class="col-md-12 step_1_title">
                <h6 class="page_title">
                    <i class="fi fi-rr-calendar-image"></i>
                    Event Edit
                </h6>
            </div>
            <form method="POST" action="{{route('admin.ajax-post', ['name'=>'update_content'])}}" data-redirect="{{route('admin.manage-event')}}" class="content_form">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" name="id" value="{{ $editEvent->id }}" />
                <div class="step_1">
                    <div class="col-md-12">
                        <div class="white_box total_box">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="left_box">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control required-field" placeholder="Title" name="title" value="{{ $editEvent->title }}" autocomplete="off">
                                            </div>
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="summary">
                                                    Summary <span class="text-danger">*</span>
                                                    <small class="text-muted">
                                                    Words Limit: <span id="wordCount">0</span>/150
                                                </small>
                                                </label>
                                                <textarea name="summary" class="form-control required-field" id="summary" rows="3" placeholder="Summary">{{ $editEvent->summary }}</textarea>

                                            </div>
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                                                {{-- <textarea name="description" class="form-control summernote required-field" placeholder="Description">{!! $editEvent->description !!}</textarea> --}}
                                                <textarea
                                                    class="form-control description"
                                                    name="description"
                                                    hidden
                                                >{{ $editEvent->description }}</textarea>

                                                <div class="editor" style="height:250px;">
                                                    {!! $editEvent->description !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="right_box">
                                        <div class="row">
                                            <div class="col-md-12 form-group mb-3">
                                                <label class="form-label" for="session_format">Session Format <span class="text-danger">*</span></label>
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" name="session_format" value="online" {{$editEvent->session_format == 'online' ? 'checked' : ''}}/>
                                                        <span>Online</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="session_format" value="in_person" {{$editEvent->session_format == 'in_person' ? 'checked' : ''}}/>
                                                        <span>In Person</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-group mb-3" id="online_part" style="@if($editEvent->session_format == 'in_person') display: none; @else  @endif">
                                                <label class="form-label" for="venue"> Session Link </label>
                                                <input type="text" class="form-control" placeholder="Session Link" name="venue_session_link" value="{{ $editEvent->venue_session_link }}" autocomplete="off">
                                            </div>
                                            <div class="col-md-12 form-group mb-3" id="in_person_part" style="@if($editEvent->session_format == 'in_person')  @else display: none; @endif">
                                                <div class="row">
                                                    <div class="col-md-3 form-group">
                                                        <label class="form-label" for="venue_address">Venue Address</label>
                                                        <input type="text" class="form-control" placeholder="Venue Address" name="venue_address" value="{{ $editEvent->venue_address }}" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-3 form-group">
                                                        <label class="form-label" for="venue_city">City</label>
                                                        <input type="text" class="form-control" placeholder="City" name="venue_city"  value="{{ $editEvent->venue_city }}" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-3 form-group">
                                                        <label class="form-label" for="venue_post_code">Post Code</label>
                                                        <input type="text" class="form-control" placeholder="Post Code" name="venue_post_code" value="{{ $editEvent->venue_post_code }}" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-3 form-group">
                                                        <label class="form-label" for="venue_country">Country</label>
                                                        <select name="venue_country" class="form-control" id="">
                                                            <option value="" selected disabled>Select one</option>
                                                            @foreach($countries as $country)
                                                            <option value="{{ $country->id }}" {{ $editEvent->venue_country == $country->id ? 'selected' : ''}}>{{ $country->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="start_date">Start Date <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control start_date" name="start_date" value="{{ $editEvent->start_date ? date('d-m-Y', strtotime($editEvent->start_date)) : ''}}" placeholder="Start Date" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="start_time">Start Time <span class="text-danger">*</span></label>
                                                <select name="start_time" class="form-control">
                                                    <option value="" selected disabled>Select time</option>
                                                    @for ($h = 0; $h < 24; $h++)
                                                        @for ($m = 0; $m < 60; $m += 30)
                                                            @php
                                                                $time = sprintf('%02d:%02d', $h, $m);
                                                            @endphp
                                                            <option value="{{ $time }}"
                                                                {{ \Carbon\Carbon::parse($editEvent->start_time)->format('H:i') == $time ? 'selected' : '' }}>
                                                                {{ $time }}
                                                            </option>

                                                        @endfor
                                                    @endfor
                                                </select>

                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="end_date">End Date <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control end_date" name="end_date" value="{{ $editEvent->end_date ? date('d-m-Y', strtotime($editEvent->end_date)) : ''}}" placeholder="End Date" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="end_time">End Time <span class="text-danger">*</span></label>
                                                <select name="end_time" class="form-control" id="">
                                                    <option value="" selected disabled>Select one</option>
                                                    @for ($h = 0; $h < 24; $h++)
                                                        @for ($m = 0; $m < 60; $m += 30)
                                                            @php
                                                                $time = sprintf('%02d:%02d', $h, $m);
                                                            @endphp
                                                            <option value="{{ $time }}"
                                                                {{ \Carbon\Carbon::parse($editEvent->end_time)->format('H:i') == $time ? 'selected' : '' }}>
                                                                {{ $time }}
                                                            </option>
                                                        @endfor
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="reg_deadline">Registration Deadline</label>
                                                <input type="text" class="form-control reg_deadline" name="registration_deadline" value="{{ $editEvent->registration_deadline ? date('d-m-Y', strtotime($editEvent->registration_deadline)) : ''}}"  placeholder="Registration Deadline" autocomplete="off" readonly="readonly">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="reg_deadline_time">Time</label>
                                                <select name="registration_deadline_time" class="form-control">
                                                    <option value="" selected disabled>Select one</option>
                                                    @for ($h = 0; $h < 24; $h++)
                                                        @for ($m = 0; $m < 60; $m += 30)
                                                            @php
                                                                $time = sprintf('%02d:%02d', $h, $m);
                                                            @endphp
                                                             <option value="{{ $time }}"
                                                                {{ \Carbon\Carbon::parse($editEvent->registration_deadline_time)->format('H:i') == $time ? 'selected' : '' }}>
                                                                {{ $time }}
                                                            </option>
                                                        @endfor
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="level">Level</label>
                                                <select name="level" class="form-control">
                                                    <option selected disabled>Select one</option>
                                                    <option value="beginner" {{ $editEvent->level == 'beginner' ? 'selected' : ''}}>Beginner</option>
                                                    <option value="intermediate" {{ $editEvent->level == 'intermediate' ? 'selected' : ''}}>Intermediate</option>
                                                    <option value="advanced" {{ $editEvent->level == 'advanced' ? 'selected' : ''}}>Advanced</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label" for="language">Language</label>
                                                <input type="text" class="form-control language" id="language" placeholder="Add More Language" name="language"  value="{{ $languageList }}" data-role="tagsinput">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="capacity">Participant Capacity</label>
                                                <input type="number" name="capacity" value="{{ old('capacity', $editEvent->capacity ?? '') }}" class="form-control" step="1" placeholder="Participant Capacity">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="max_reservation">Reg. Limit</label>
                                                <input type="number" class="form-control" placeholder="Limit" name="max_reservation" value="{{ old('max_reservation', $editEvent->max_reservation ?? '') }}" step="1" autocomplete="off">
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="certificate_completion">Certificate of Completion</label>
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" name="certificate_completion" value="1" {{ (old('certificate_completion', $editEvent->certificate_completion) === 1) ? 'checked' : '' }}/>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="certificate_completion" value="0" {{ (old('certificate_completion', $editEvent->certificate_completion) === 0) ? 'checked' : '' }}/>
                                                        <span>No</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="certificate_participation">Certificate of Participation</label>
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" name="certificate_participation" value="1" {{ (old('certificate_participation', $editEvent->certificate_participation) === 1) ? 'checked' : '' }}/>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="certificate_participation" value="0" {{ (old('certificate_participation', $editEvent->certificate_participation) === 0) ? 'checked' : '' }}/>
                                                        <span>No</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="host_type">Host Type</label>
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" class="host_type_select" name="host_type" value="member" {{ (old('host_type', $editEvent->host_type ?? 'member') == 'member') ? 'checked' : '' }}/>
                                                        <span>Member</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" class="host_type_select" name="host_type" value="company" {{ (old('host_type', $editEvent->host_type ?? '') == 'company') ? 'checked' : '' }}/>
                                                        <span>Company</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="host">Manage Host</label>  
                                                @php
                                                    $hostMemberId = old('host_member_id', $editEvent->host_member_id ?? '');
                                                    $hostCompanyId = old('host_company_id', $editEvent->host_company_id ?? '');
                                                    $hostName = '';

                                                    if ($hostMemberId && isset($editEvent->hostMember)) {

                                                        $firstName = $editEvent->hostMember->first_name ?? '';
                                                        $lastName  = $editEvent->hostMember->last_name ?? '';
                                                        $email     = $editEvent->hostMember->email ?? '';

                                                        $hostName = trim($firstName . ' ' . $lastName);

                                                        if (!empty($email)) {
                                                            $hostName .= ' (' . $email . ')';
                                                        }

                                                    } elseif ($hostCompanyId && isset($editEvent->hostCompany)) {

                                                        $Name = $editEvent->hostCompany->name ?? ''; 
                                                        $email     = $editEvent->hostCompany->email ?? '';

                                                        $hostName = trim($Name);

                                                        if (!empty($email)) {
                                                            $hostName .= ' (' . $email . ')';
                                                        }
                                                    }
                                                @endphp

                                                <div class="host_search mt-3">
                                                    <input type="text" id="typeahead" value="{{ $hostName }}" class="form-control" placeholder="Search one" autocomplete="off">
                                                    <i class="fi fi-rr-search"></i>
                                                    <input type="hidden" name="host_member_id" id="host_member_id" value="{{ $hostMemberId }}">
                                                    <input type="hidden" name="host_company_id" id="host_company_id" value="{{ $hostCompanyId }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label" for="audience">Audience</label>
                                                <select class="form-control select2-multiple" name="audience[]" multiple="multiple">
                                                    <option value="1" {{ in_array(1, $selectedAudiences) ? 'selected' : '' }}>Student</option>
                                                    <option value="2" {{ in_array(2, $selectedAudiences) ? 'selected' : '' }}>PhD Applicant</option>
                                                    <option value="3" {{ in_array(3, $selectedAudiences) ? 'selected' : '' }}>PhD Candidate</option>
                                                    <option value="4" {{ in_array(4, $selectedAudiences) ? 'selected' : '' }}>Post Doctoral Researcher</option>
                                                    <option value="5" {{ in_array(5, $selectedAudiences) ? 'selected' : '' }}>Academic Faculty</option>
                                                    <option value="6" {{ in_array(6, $selectedAudiences) ? 'selected' : '' }}>Research Professional</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 form-group mb-3">
                                                <label class="form-label" for="aud_country">Audience Country</label>
                                                
                                                @php
                                                    $aud_countries = [
                                                        1 => 'Bangladesh',
                                                        2 => 'United Kingdom',
                                                        3 => 'Finland',
                                                        4 => 'Spain',
                                                        5 => 'Germany',
                                                        6 => 'Switzerland',
                                                    ];

                                                    $oldCountries = old('aud_country', $selectedCountries ?? []);
                                                @endphp

                                                <select class="form-control select2-multiple" name="aud_country[]" multiple>
                                                    @foreach($aud_countries as $id => $name)
                                                        <option value="{{ $id }}" {{ in_array($id, $oldCountries) ? 'selected' : '' }}>
                                                            {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                            <div class="col-md-3 form-group">
                                                <label class="form-label" for="admission_type">Admission Type</label>
                                                @php
                                                    $admissionType = old('admission_type', $editEvent->admission_type ?? 'free');
                                                    $admissionCurrency = old('admission_currency', $editEvent->admission_currency ?? '');
                                                    $admissionAmount = old('admission_amount', $editEvent->admission_amount ?? '');

                                                @endphp
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" name="admission_type" value="free" {{ $admissionType == 'free' ? 'checked' : '' }}/>
                                                        <span>Free</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="admission_type" value="paid" {{ $admissionType == 'paid' ? 'checked' : '' }}/>
                                                        <span>Paid</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group" id="paid_part" style="{{ $admissionType == 'paid' ? '' : 'display:none;' }}">
                                                <div class="row">
                                                    <div class="col-md-6 form-group">
                                                        <label class="form-label" for="admission_currency">Currency</label>
                                                        <select name="admission_currency" class="form-control" id="">
                                                            <option selected disabled>Select one</option>
                                                            <option value="$" {{ $admissionCurrency == '$' ? 'selected' : '' }}>$</option>
                                                            <option value="£" {{ $admissionCurrency == '£' ? 'selected' : '' }}>£</option>
                                                            <option value="€" {{ $admissionCurrency == '€' ? 'selected' : '' }}>€</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="form-label" for="admission_amount">Amount</label>
                                                        <input
                                                            type="number"
                                                            min="0"
                                                            class="form-control"
                                                            placeholder="Amount"
                                                            name="admission_amount"
                                                            autocomplete="off"
                                                            value="{{ $admissionAmount }}"
                                                        >
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3 form-group mb-3">
                                                <label class="form-label" for="featured_status">Featured Event</label>
                                                <div class="radio_box">
                                                    <label>
                                                        <input type="radio" name="featured_status" value="1" {{ old('featured_status', $editEvent->featured_status) === 1 ? 'checked' : '' }}/>
                                                        <span>Yes</span>
                                                    </label>
                                                    <label>
                                                        <input type="radio" name="featured_status" value="0" {{ old('featured_status', $editEvent->featured_status) === 0 ? 'checked' : '' }}/>
                                                        <span>No</span>
                                                    </label>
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
                        <button class="btn gen_btn next_btn" type="button">Next</button>
                    </div>
                </div>
                <div class="col-md-12 step_2">
                    <div class="row step_2_title">
                        <div class="col-md-12">
                            <h6 class="page_title">
                                <i class="fi fi-rr-calendar-image"></i>
                                {{ $editEvent->title }}
                            </h6>
                        </div>
                    </div>
                    <div class="white_box">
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
                        <div class="row" id="append_learn">
                            @if(!empty($learningList))
                                @foreach($learningList as $key=>$learning)
                                    <div class="learn_div col-md-12">
                                        <div class="row">
                                            <div class="col-md-11 mt-3">
                                                <input type="text" class="form-control" placeholder="Add learning" name="learning[{{$key}}]" value="{{ $learning }}">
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
                                @endforeach
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-12 mt-4">
                                <h6 class="white_box_title mb-0">
                                    <i class="fi fi-rr-skill-alt"></i>
                                    Skills you'll gain
                                </h6>
                                <span class="light_text d-block mb-3">You can add multiple</span>
                                <input type="text" class="form-control skills"  placeholder="Add Skills" name="skills" value="{{ old('skills', $skillList ?? '') }}" data-role="tagsinput">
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
                        <!-- Requirements Input Area -->
                        <div class="row" id="append_requirement">

                            {{-- Existing requirements --}}
                            @if($editEvent->requirements->count())
                                @foreach($editEvent->requirements as $req)
                                    <div class="requirement_div mt-2">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input
                                                    type="text"
                                                    class="form-control req_input"
                                                    name="requirements[]"
                                                    value="{{ $req->requirement }}"
                                                    placeholder="Add Requirement"
                                                >
                                            </div>
                                            <div class="col-md-2 text-end ps-0">
                                                <button type="button" class="btn gen_btn_cl remove_requirement_btn">
                                                    <i class="fi fi-rr-cross"></i>
                                                </button>

                                                {{-- track deleted items --}}
                                                <input type="hidden" name="existing_requirement_ids[]" value="{{ $req->id }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>


                        <!-- Saved Requirement List -->

                        <div class="col-md-12 mt-3">
                            <div class="list_item requirement"></div>
                        </div>

                        <!-- Hidden inputs (must be inside form) -->
                        <div id="requirement_hidden_inputs"></div>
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

                        <div class="row" id="append_session">
                            {{-- Existing sessions (Edit mode) --}}
                            @if($editEvent->sessions->count())
                                @foreach($editEvent->sessions as $session)
                                    <div class="session_div col-md-12">
                                        <input type="hidden" name="session_id[]" value="{{ $session->id }}">

                                        <div class="row">
                                            <div class="col-md-8 mt-3">
                                                <input type="text"
                                                    class="form-control"
                                                    name="session[]"
                                                    value="{{ $session->session }}"
                                                    placeholder="Add Session">
                                            </div>

                                            <div class="col-md-3 mt-3">
                                                <input type="text"
                                                    class="form-control session_time_picker"
                                                    name="session_time[]"
                                                    value="{{ \Carbon\Carbon::parse($session->session_time)->format('H:i') }}"
                                                    placeholder="Set time">
                                                <span class="session_time">minutes</span>
                                            </div>

                                            <div class="col-md-1 mb-2 mt-3">
                                                <div class="action_btn remove_session_div mx-auto">
                                                    <a href="javascript:void(0)">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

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
                        <div class="row" id="append_speaker">
                            @if($editEvent->speakers->count())
                                @foreach($editEvent->speakers as $speaker)
                                    <div class="speaker_div mt-3 edit_mode">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <input type="text" class="form-control" placeholder="Speaker Name" name="speakers[name][]" value="{{ $speaker->name }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <input type="text" class="form-control speaker_designation" placeholder="Speaker Designation" name="speakers[designation][]" value="{{ $speaker->designation }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <input type="text" class="form-control speaker_university" placeholder="Speaker University" name="speakers[university][]" value="{{ $speaker->university }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <select class="form-control speaker_country" name="speakers[country_id][]">
                                                    <option value="">Select Country</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}" {{ $speaker->country_id == $country->id ? 'selected' : ''}}>{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-12 text-end">
                                                <button type="button" class="btn gen_btn_cl cancel_speaker">
                                                    <i class="fi fi-rr-cross"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="col-md-12 mt-3">
                            <div class="list_item speaker_list"></div>
                        </div>

                    </div>
                    
                    <div class="col-md-12 text-end mt-4">
                        <button type="button" class="btn gen_btn_cl back_btn">Back</button>
                        <button class="btn gen_btn next_btn">Update</button>
                    </div>
                </div>
           </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- typeahead -->
<script src="{{ asset('/web/typeahead/typeahead.bundle.min.js')}}"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>


<script>
    $(function(){

        // Member Bloodhound
        var memberBH = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                'first_name', 'last_name', 'email', 'membership_number'
            ),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-member/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        // Company Bloodhound
        var companyBH = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace(
                'name','email'
            ),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: "{{ url('/admin/search-company/%QUERY') }}",
                wildcard: '%QUERY'
            }
        });

        function initTypeahead(sourceType) {

            $('#typeahead').typeahead('destroy'); // VERY IMPORTANT

            let source = sourceType === 'company' ? companyBH : memberBH;

            $('#typeahead').typeahead(
                {
                    hint: true,
                    highlight: true,
                    minLength: 1
                },
                {
                    name: sourceType,
                    source: source,
                    display: function (item) {
                        if (sourceType === 'company') {
                            return item.name + ' (' + item.email + ')';
                        } else {
                            return item.first_name + ' ' + (item.last_name ?? '') + ' (' + item.email + ')';
                        }
                    },
                    limit: 10,
                    templates: {
                        suggestion: function (row) {

                            if (sourceType === 'company') {
                                return `
                                    <div class="text-left">
                                        ${row.name}
                                        <strong>(${row.email})</strong>
                                    </div>
                                `;
                            }

                            return `
                                <div class="text-left">
                                    ${row.first_name} ${row.last_name ?? ''}
                                    <strong>(${row.email})</strong>
                                </div>
                            `;
                        }
                    }
                }
            ).on('typeahead:selected', function (event, suggestion) {

                if (sourceType === 'company') {
                    $('#host_company_id').val(suggestion.id);
                    $('#host_member_id').val('');
                    $('#typeahead').val(`${suggestion.name} (${suggestion.email})`);
                } else {
                    $('#host_member_id').val(suggestion.id);
                    $('#host_company_id').val('');
                    $('#typeahead').val(`${suggestion.first_name} ${suggestion.last_name ?? ''} (${suggestion.email})`);
                }

                // $('#typeahead').val(suggestion.email);
                
            });
        }

        $('.host_type_select').on('change', function () {
            let type = $(this).val();

            // clear fields
            $('#typeahead').val('');
            $('#host_member_id').val('');
            $('#host_company_id').val('');

            initTypeahead(type);
        });

         // Init typeahead based on current selected type
        let initialType = $('input[name="host_type"]:checked').val() || 'member';
        initTypeahead(initialType);

        // Pre-fill for edit mode
        let hostName = $('#typeahead').val();
        if (hostName) {
            $('#typeahead').typeahead('val', hostName); // show pre-filled value in input
        }

        // Textarea
        function initQuillEditors() {

            var Font = Quill.import('formats/font');
            Font.whitelist = [
                'sans','serif','monospace','arial','roboto',
                'times','courier','georgia','verdana','tahoma'
            ];
            Quill.register(Font, true);

            var SizeStyle = Quill.import('attributors/style/size');
            SizeStyle.whitelist = [
                '10px','12px','14px','16px','18px','24px','32px','48px'
            ];
            Quill.register(SizeStyle, true);

            var toolbarOptions = [
                [{ header: [1, 2, false] }],
                [{ font: Font.whitelist }],
                [{ size: SizeStyle.whitelist }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link'],
                ['clean']
            ];

            $('.editor').each(function () {

                if ($(this).data('quill')) return;

                var editor = this;
                var textarea = $(this).prev('.description')[0];

                var quill = new Quill(editor, {
                    theme: 'snow',
                    modules: { toolbar: toolbarOptions }
                });

                $(this).data('quill', quill);

                quill.on('text-change', function () {
                    textarea.value = quill.root.innerHTML;
                });

            });
            }

            initQuillEditors();
        /* FONT REGISTER */
    });
</script>



<script>
    document.getElementById('summary').addEventListener('input', function () {
        let text = this.value.trim();

        let words = text.length ? text.split(/\s+/) : [];

        if (words.length > 150) {
            this.value = words.slice(0, 150).join(" ");
            words = words.slice(0, 150);
        }

        document.getElementById('wordCount').innerText = words.length;
    });

</script>

<script>

    $(function(){

        $('.step_2').hide();
        $('.step_2_title').hide();
        // $('.next_btn').on('click', function () {
        //     $('.step_1_title').hide();
        //     $('.step_1').hide();
        //     $('.step_2').show();
        //     $('.step_2_title').show();
        // });

        $(document).on('click', '.next_btn', function () {

            let isValid = true;

            $('.step_1 .required-field').each(function () {
                if ($(this).is(':radio') || $(this).is(':checkbox')) {
                    let name = $(this).attr('name');
                    if ($('input[name="'+name+'"]:checked').length === 0) {
                        isValid = false;
                    }
                } else if (!$(this).val()) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!isValid) {
              //  alert('Please fill all required fields before proceeding.');
                pop_up_msg('Please fill all required fields before proceeding.', 'error');

                return false;
            }

            // If valid → go to step 2
            $('.step_1_title').hide();
            $('.step_1').hide();
            $('.step_2').show();
            $('.step_2_title').show();
        });

        $(document).on('click', '.back_btn', function () {
            $('.step_2_title').hide()
            $('.step_2').hide();
            $('.step_1').show();
            $('.step_1_title').show();
        });

        $(document).ready(function () {
            // Show/hide paid section on page load based on current selection
            if ($('input[name="admission_type"]:checked').val() === 'paid') {
                $('#paid_part').show();
            } else {
                $('#paid_part').hide();
            }

            // Toggle on change
            $('input[name="admission_type"]').on('change', function () {
                if ($(this).val() === 'paid') {
                    $('#paid_part').slideDown(); // nicer animation
                } else {
                    $('#paid_part').slideUp();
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
                        <input type="text" class="form-control" placeholder="Add learning" name="learning[]">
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

        // Add new Requrement
        $('.add_requirement_btn').on('click', function () {
            $('#append_requirement').prepend(`
                <div class="requirement_div mt-2">
                    <div class="row">
                        <div class="col-md-10">
                            <input type="text" class="form-control req_input" placeholder="Add Requirement">
                        </div>
                        <div class="col-md-2 text-end ps-0">
                            <button type="button" class="btn gen_btn_cl remove_requirement_btn">
                                <i class="fi fi-rr-cross"></i>
                            </button>
                            <button type="button" class="btn gen_btn save_requirement_btn">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            `);
        });

        $(document).on('click', '.remove_requirement_btn', function () {
            $(this).closest('.requirement_div').fadeOut(200, function () {
                $(this).remove();
            });
        });

        $(document).on('click', '.save_requirement_btn', function () {

            let wrapper = $(this).closest('.requirement_div');
            let value = wrapper.find('.req_input').val().trim();

            if (value === '') {
                alert('Requirement cannot be empty');
                return;
            }

            let uid = Date.now(); // unique id

            // Show in list
            $('.list_item.requirement').append(`
                <div class="item" data-id="${uid}">
                    <table class="table mb-0">
                        <tr>
                            <td class="req_text">${value}</td>
                            <td>
                                <div class="dropdown action_btn custom_drop ms-auto">
                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item edit_requirement">Edit</a></li>
                                        <li><a class="dropdown-item delete_requirement">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            `);

            // Hidden input for backend
            $('#requirement_hidden_inputs').append(`
                <input type="hidden" name="requirements[]" data-id="${uid}" value="${value}">
            `);

            wrapper.remove();
        });

        $(document).on('click', '.delete_requirement', function () {

            let item = $(this).closest('.item');
            let id = item.data('id');

            $('#requirement_hidden_inputs input[data-id="' + id + '"]').remove();
            item.remove();
        });


        $(document).on('click', '.edit_requirement', function () {

            let item = $(this).closest('.item');
            let id   = item.data('id');
            let text = item.find('.req_text').text().trim();

            // remove old edit box if exists
            $('.edit_mode').remove();
            $('.item').show();

            item.hide();

            $('#append_requirement').append(`
                <div class="requirement_div mt-2 edit_mode" data-id="${id}">
                    <div class="row">
                        <div class="col-md-10">
                            <input type="text" class="form-control req_input" value="${text}">
                        </div>
                        <div class="col-md-2 text-end ps-0">
                            <button type="button" class="btn gen_btn_cl cancel_edit">
                                <i class="fi fi-rr-cross"></i>
                            </button>
                            <button type="button" class="btn gen_btn update_requirement">
                                Update
                            </button>
                        </div>
                    </div>
                </div>
            `);
        });


        $(document).on('click', '.update_requirement', function () {

            let editBox = $(this).closest('.edit_mode');
            let id      = editBox.data('id');
            let newVal  = editBox.find('.req_input').val().trim();

            if (newVal === '') {
                alert('Requirement cannot be empty');
                return;
            }

            // update list text
            $('.item[data-id="' + id + '"] .req_text').text(newVal);
            $('.item[data-id="' + id + '"]').show();

            // update hidden input
            $('#requirement_hidden_inputs input[data-id="' + id + '"]').val(newVal);

            editBox.remove();
        });


        $(document).on('click', '.cancel_edit', function () {

            let editBox = $(this).closest('.edit_mode');
            let id = editBox.data('id');

            $('.item[data-id="' + id + '"]').show();
            editBox.remove();
        });


        // End new Requrement

        // Add new Session

        $(".add_more_session_div").on('click', function () {

            var html = `
                <div class="session_div col-md-12">
                    <div class="row">
                        <div class="col-md-8 mt-3">
                            <input type="text" class="form-control"
                                placeholder="Add Session" name="session[]">
                        </div>
                        <div class="col-md-3 mt-3">
                            <input type="text"
                                class="form-control session_time_picker"
                                placeholder="Set time"
                                name="session_time[]">
                            <span class="session_time">minutes</span>
                        </div>
                        <div class="col-md-1 mb-2 mt-3">
                            <div class="action_btn remove_session_div mx-auto">
                                <a href="javascript:void(0)">
                                    <i class="fi fi-rr-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // append & keep reference
            var $html = $(html);
            $('#append_session').append($html);

            // ONLY new input
            $html.find('.session_time_picker').flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                allowInput: true,
                disableMobile: true
            });
        });


        // Remove Requrement
        $('#append_session').on('click', '.remove_session_div', function() {
            $(this).closest('.session_div').remove();
        });


        // Add new Speaker

        const countries = @json($countries); // Laravel JSON countries



        $('.add_speaker_btn').on('click', function () {

            showSpeakerForm(); // new add form
        });




        function showSpeakerForm(data = null, itemDiv = null) {

            let countryOptions = `<option value="" disabled>Select one</option>`;
            countries.forEach(c => {
                const selected = data && data.country_id == c.id ? 'selected' : '';
                countryOptions += `<option value="${c.id}" ${selected}>${c.name}</option>`;
            });

            let html = `
                <div class="speaker_div mt-3 edit_mode">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control speaker_name" placeholder="Speaker Name" value="${data ? data.name : ''}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control speaker_designation" placeholder="Speaker Designation" value="${data ? data.designation : ''}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control speaker_university" placeholder="Speaker University" value="${data ? data.university : ''}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <select class="form-control speaker_country">${countryOptions}</select>
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn gen_btn_cl ${data ? 'update_cancel_speaker' : 'cancel_speaker'} ">
                                <i class="fi fi-rr-cross"></i>
                            </button>
                            <button type="button" class="btn gen_btn save_speaker">
                                ${data ? 'Update' : 'Save'}
                            </button>
                        </div>
                    </div>
                </div>
            `;


            const formDiv = $(html);

            if (itemDiv) {
                // EDIT mode → insert form **after clicked item**
                formDiv.insertAfter(itemDiv);
                formDiv.data('oldItem', itemDiv); // store original item for cancel
                itemDiv.hide();
            } else {
                // ADD mode → prepend at top
                $('#append_speaker').prepend(formDiv);
            }

            // 👉 ADD MODE
            // if(!itemDiv){
            //     $('#append_speaker').prepend(html);
            //     return;
            // }

            // // 👉 EDIT MODE
            // itemDiv.hide();
            // $('#append_speaker').append(html);
            // $('#append_speaker .speaker_div.edit_mode:last').data('edit-item', itemDiv);
        }


            // Save Speaker
        // $(document).on('click', '.save_speaker', function () {
        //     const div = $(this).closest('.speaker_div');
        //     const name = div.find('.speaker_name').val();
        //     const designation = div.find('.speaker_designation').val();
        //     const university = div.find('.speaker_university').val();
        //     const countryId = div.find('.speaker_country').val();
        //     const countryText = div.find('.speaker_country option:selected').text();

        //     if(!name || !designation || !university || !countryId){
        //         alert('All fields are required');
        //         return;
        //     }

        //     // If editing, remove old hidden inputs
        //     const existingItem = div.data('edit-item');
        //     if(existingItem){
        //         existingItem.remove();
        //     }

        //     // Append new speaker to list
        //     const html = `
        //         <div class="item speaker_item" data-country="${countryId}">
        //             <table class="table mb-0">
        //                 <tbody>
        //                     <tr>
        //                         <td>${name}</td>
        //                         <td>${designation}</td>
        //                         <td>${university}</td>
        //                         <td>${countryText}</td>
        //                         <td>
        //                             <div class="dropdown action_btn custom_drop ms-auto">
        //                                 <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="event.preventDefault();" data-tooltip="More">
        //                                     <i class="fi fi-rr-menu-dots-vertical"></i>
        //                                 </a>
        //                                 <ul class="dropdown-menu">
        //                                     <li><a class="dropdown-item edit_speaker_btn" href="javascript:void(0)">Edit</a></li>
        //                                     <li><a class="dropdown-item delete_speaker_btn" href="javascript:void(0)">Delete</a></li>
        //                                 </ul>
        //                             </div>
        //                         </td>
        //                     </tr>
        //                 </tbody>
        //             </table>

        //             <!-- hidden inputs -->
        //             <input type="hidden" name="speakers[name][]" value="${name}">
        //             <input type="hidden" name="speakers[designation][]" value="${designation}">
        //             <input type="hidden" name="speakers[university][]" value="${university}">
        //             <input type="hidden" name="speakers[country_id][]" value="${countryId}">
        //         </div>
        //     `;

        //     const newItem = $(html);
        //     $('.speaker_list').append(newItem);
        //         div.remove(); // remove form after save
        // });

        $(document).on('click', '.save_speaker', function () {

            const div = $(this).closest('.speaker_div');
            const name = div.find('.speaker_name').val();
            const designation = div.find('.speaker_designation').val();
            const university = div.find('.speaker_university').val();
            const countryId = div.find('.speaker_country').val();
            const countryText = div.find('.speaker_country option:selected').text();

            if(!name || !designation || !university || !countryId){
                alert('All fields are required');
                return;
            }

            const editItem = div.data('edit-item');

            if(editItem){
                editItem.find('td:eq(0)').text(name);
                editItem.find('td:eq(1)').text(designation);
                editItem.find('td:eq(2)').text(university);
                editItem.find('td:eq(3)').text(countryText);

                editItem.find('input[name="speakers[name][]"]').val(name);
                editItem.find('input[name="speakers[designation][]"]').val(designation);
                editItem.find('input[name="speakers[university][]"]').val(university);
                editItem.find('input[name="speakers[country_id][]"]').val(countryId);

                editItem.show();
                div.remove();
                return;
            }

            // 🆕 ADD MODE
            const html = `
                <div class="item speaker_item">
                    <table class="table mb-0">
                        <tr>
                            <td>${name}</td>
                            <td>${designation}</td>
                            <td>${university}</td>
                            <td>${countryText}</td>
                            <td>
                                <div class="dropdown action_btn custom_drop ms-auto">
                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item edit_speaker_btn">Edit</a></li>
                                        <li><a class="dropdown-item delete_speaker_btn">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <input type="hidden" name="speakers[name][]" value="${name}">
                    <input type="hidden" name="speakers[designation][]" value="${designation}">
                    <input type="hidden" name="speakers[university][]" value="${university}">
                    <input type="hidden" name="speakers[country_id][]" value="${countryId}">
                </div>
            `;

            $('.speaker_list').append(html);
            div.remove();
        });


        // Cancel Speaker
        $(document).on('click', '.cancel_speaker', function () {
            $(this).closest('.speaker_div').remove();
        });



        // Edit Speaker
        // $(document).on('click', '.edit_speaker_btn', function () {

        //     const itemDiv = $(this).closest('.item');

        //     const data = {
        //         name: itemDiv.find('input[name="speakers[name][]"]').val(),
        //         designation: itemDiv.find('input[name="speakers[designation][]"]').val(),
        //         university: itemDiv.find('input[name="speakers[university][]"]').val(),
        //         country_id: itemDiv.find('input[name="speakers[country_id][]"]').val(),
        //     };


        //     // Show form in place of this item
        //     showSpeakerForm(data, itemDiv);

        //     // Save old item inside the form div AFTER replacing
        //     const formDiv = $('.speaker_div.edit_mode');
        //     formDiv.data('oldItem', itemDiv); // store jQuery object of original
        // });

        $(document).on('click', '.edit_speaker_btn', function () {

            const itemDiv = $(this).closest('.item');

            const data = {
                name: itemDiv.find('input[name="speakers[name][]"]').val(),
                designation: itemDiv.find('input[name="speakers[designation][]"]').val(),
                university: itemDiv.find('input[name="speakers[university][]"]').val(),
                country_id: itemDiv.find('input[name="speakers[country_id][]"]').val(),
            };

            itemDiv.hide();

            showSpeakerForm(data, itemDiv);
        });



        $(document).on('click', '.update_cancel_speaker', function () {
             const formDiv = $(this).closest('.speaker_div.edit_mode');

            const oldItem = formDiv.data('oldItem');

            if (oldItem) {
                oldItem.show(); // restore the original item in list
            }

            formDiv.remove(); // remove add/edit form
        });



        // Delete Speaker
        $(document).on('click', '.delete_speaker_btn', function () {
            $(this).closest('.item').remove();
        });


        $('.content_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
              // window.location.reload();
              window.location.replace(res.data.redirect_url);
            });
        });

    });
</script>
@endpush
