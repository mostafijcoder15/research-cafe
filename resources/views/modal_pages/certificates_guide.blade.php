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
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="rc-card">
                <div class="sec-label">Certificates</div>
                <div class="rc-card-body p-0">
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
                                        <td>Certificate of Completion</td>
                                        <td>Yes/No — whether attendees who complete it receive a certificate.</td>
                                    </tr>
                                    <tr>
                                        <td>Certificate of Participation</td>
                                        <td>Yes/No — whether attendees who simply attend receive a certificate.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
