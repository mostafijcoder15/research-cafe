@extends('modal_pages.base')
<style>
    .create_event .radio_box {
        display: flex;
        flex-wrap: wrap;
    }
    .create_event .radio_box label {
        display: flex;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        margin-top: 0.25rem;
    }
    .create_event .radio_box label input {
        position: absolute;
        left: -9999px;
    }
    .create_event .radio_box label input:checked + span:before {
        box-shadow: inset 0 0 0 0.3em #50519e99;
    }
    .create_event .radio_box label span {
        display: flex;
        align-items: center;
        padding: 0 0.35em 0 0;
        border-radius: .375rem;
        transition: 0.25s ease;
    }
    .create_event .radio_box label span:before {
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

<div class="row create_event">
    <div class="col-md-12">
        <form class="modal-form" action="" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12 form-group mb-3">
                    <label class="form-label" for="title">Title</label>
                    <input type="text" class="form-control required-field" placeholder="Title" name="title" autocomplete="off">
                </div>
                <div class="col-md-12 form-group mb-3">
                    <label class="form-label" for="summary">
                        Summary
                        <small class="text-muted">
                            Words Limit: <span id="wordCount">0</span>/150
                        </small>
                    </label>
                    <textarea name="summary" class="form-control required-field" id="summary" rows="3" placeholder="Summary"></textarea>
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label class="form-label" for="start_date">Start Date</label>
                    <input type="text" class="form-control start_date" name="start_date" value="" placeholder="Start Date" autocomplete="off" readonly="readonly">
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label class="form-label" for="start_time">Start Time</label>
                    <select name="start_time" class="form-control">
                        <option value="" selected disabled>Select time</option>
                        @for ($h = 0; $h < 24; $h++)
                            @for ($m = 0; $m < 60; $m += 30)
                                @php
                                    $time = sprintf('%02d:%02d', $h, $m);
                                @endphp
                                <option value="{{ $time }}">{{ $time }}</option>
                            @endfor
                        @endfor
                    </select>
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label class="form-label" for="end_date">End Date</label>
                    <input type="text" class="form-control end_date" name="end_date" value="" placeholder="End Date" autocomplete="off" readonly="readonly">
                </div>
                <div class="col-md-3 form-group mb-3">
                    <label class="form-label" for="end_time">End Time</label>
                    <select name="end_time" class="form-control" id="">
                        <option value="" selected disabled>Select one</option>
                        @for ($h = 0; $h < 24; $h++)
                            @for ($m = 0; $m < 60; $m += 30)
                                @php
                                    $time = sprintf('%02d:%02d', $h, $m);
                                @endphp
                                <option value="{{ $time }}">{{ $time }}</option>
                            @endfor
                        @endfor
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="form-label" for="admission_currency">Currency</label>
                            <select name="admission_currency" class="form-control" id="">
                                <option selected disabled>Select one</option>
                                <option value="$">$</option>
                                <option value="£">£</option>
                                <option value="€">€</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label" for="admission_amount">Amount</label>
                            <input type="number" min="0" class="form-control" placeholder="Amount" name="admission_amount" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" for="admission_type">Admission Type</label>
                    <div class="radio_box">
                        <label>
                            <input type="radio" name="admission_type" value="free" checked/>
                            <span>Free</span>
                        </label>
                        <label class="ms-3">
                            <input type="radio" name="admission_type" value="paid"/>
                            <span>Paid</span>
                        </label>
                    </div>
                </div>

                <div class="col-md-12 text-end mt-3">
                    <button type="submit" class="btn gen_btn">
                        {{ __('Save') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

<script>
    $(".start_date").flatpickr({
        dateFormat: 'd-m-Y',
    });

    $(".end_date").flatpickr({
        dateFormat: 'd-m-Y',
    });
</script>
