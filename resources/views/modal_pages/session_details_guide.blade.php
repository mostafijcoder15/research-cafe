@extends('modal_pages.base')
<style>
.body-inner .table-card {
    border-radius: 0;
}
.body-inner .table-card table tbody td:first-child {
    font-size: 0.825rem;
    font-weight: 500;
    color: var(--navy);
}
.body-inner .rc-card .msg-box {
    display: flex;
    gap: 12px;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin: 16px 0 0;
    font-size: 13px;
    color: #3c3960;
    line-height: 1.6;
    background: var(--surface-alt);
}
.body-inner .rc-card .msg-box .icon {
    flex-shrink: 0;
    margin-top: 2px;
    font-size: 14px;
}
.body-inner .rc-card .msg-box strong {
    font-weight: 600;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="rc-card">
                <div class="rc-card-body p-0">
                    <div class="sec-label">Session Details</div>
                    <p>Set how and when the workshop or course takes place.</p>
                    <div class="sec-label">Format</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 32%;">Field</th>
                                        <th class="text-start">What to enter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Session Link</td>
                                        <td>Shown only for Online sessions. Enter the meeting URL (e.g. your Zoom or Meet link).</td>
                                    </tr>
                                    <tr>
                                        <td>Venue Name / Address</td>
                                        <td>Shown only for In Person sessions. Enter the venue name, street address, city, postcode, and country.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="sec-label mt-3">Date & Time</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 32%;">Field</th>
                                        <th class="text-start">What to enter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Start Date & Time <span class="gen-badge red ms-2">Required</span></td>
                                        <td>When it begins.</td>
                                    </tr>
                                    <tr>
                                        <td>End Date & Time <span class="gen-badge red ms-2">Required</span></td>
                                        <td>When it ends.</td>
                                    </tr>
                                    <tr>
                                        <td>Registration Deadline</td>
                                        <td>The last date and time members can register.</td>
                                    </tr>
                                    <tr>
                                        <td>Timezone</td>
                                        <td>Select the timezone the times above are shown in (e.g. UTC, EST, PST, IST, CET).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="msg-box">
                            <i class="fi fi-rr-info icon"></i>
                            <div><strong>Tip:</strong> Double-check the timezone — it's easy to overlook, and it determines how the schedule displays to members in other regions.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
