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
                <div class="rc-card-body p-0">
                    <div class="sec-label">Audience & Access</div>
                    <p>This step covers who the workshop or course is for, who the consultant is, and what attendees will gain.</p>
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
                                        <td>Level</td>
                                        <td>Beginner, Intermediate, Advanced, or All Levels.</td>
                                    </tr>
                                    <tr>
                                        <td>Target Audience</td>
                                        <td>Student (Bachelor & Masters Level), PhD Applicant, PhD Candidate, Post Doctoral Researcher, Academic Faculties, Research Professional (Non-Academic Member)</td>
                                    </tr>
                                    <tr>
                                        <td>Audience Country</td>
                                        <td>e.g. United Kingdom, or Global for an international audience.</td>
                                    </tr>
                                    <tr>
                                        <td>Language(s)</td>
                                        <td>The language(s) it will be delivered in.</td>
                                    </tr>
                                    <tr>
                                        <td>Participant Capacity / Registration Limit</td>
                                        <td>Total capacity, and an optional per-member registration limit.</td>
                                    </tr>
                                    <tr>
                                        <td>Admission Type <span class="gen-badge red ms-2">Required</span></td>
                                        <td>Free or Paid. Selecting Paid reveals a Ticket Price field.</td>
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
