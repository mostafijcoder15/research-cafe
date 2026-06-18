@extends('modal_pages.base')
<style>
    .host-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .host-row .host-ava {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: linear-gradient(145deg, #2a2060 0%, #1e1b3a 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .gray-box {
        align-items: center;
        justify-content: space-between;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        position: relative;
    }
    .social{
        gap: 0.5rem;
    }
    .social a:hover{
        opacity: .5;
    }
    .social a img{
        width: 1.25rem;
    }
    .modal-footer-rc .btn-rc-light .fi-rr-cross {
        font-size: 9px;
        top: 0;
    }
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="host-row">
                <div class="host-ava mt-1">
                   @php
                        $hasPhoto = !empty($host_user->profile_photo);
                    @endphp
                    @if($hasPhoto)
                        <img
                            src="{{ tmp_aws_media($host_user->profile_photo) }}"
                            class="img-fluid"
                            alt="Profile">
                    @else 
                        {{
                            strtoupper(
                                substr($host_user->first_name ?? '', 0, 1) .
                                substr($host_user->last_name ?? '', 0, 1)
                            )
                        }} 

                    @endif
                </div>
                <div>
                    <div class="bold-line mb-0">{{$host_user->first_name }} {{$host_user->last_name }}</div>
                    @php
                        $levelMap = [
                            1 => 'Student',
                            2 => 'PhD Applicant',
                            3 => 'PhD Student',
                            4 => 'Postdoctoral Researcher',
                            5 => 'Academic Faculty',
                            6 => 'Research Professional',
                        ];

                        $classMap = [
                            1 => 'role-student',
                            2 => 'role-phd-applicant',
                            3 => 'role-phd-student',
                            4 => 'role-postdoc',
                            5 => 'role-faculty',
                            6 => 'role-research',
                        ]; 
                        
                    @endphp
                    <span class="light-text">
                        @if($host_user->current_level)
                            {{ in_array($host_user->current_level, array_keys($levelMap)) ? $levelMap[$host_user->current_level] : '' }}
                        @endif
                        &bull;
                        2502-1008-02
                    </span>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="text-label">Email Address</div>
                    <div class="text-value">hana.suzuki@kyoto-u.ac.jp</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Designation</div>
                    <div class="text-value">Academic Faculty</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">University / Institution</div>
                    <div class="text-value">Kyoto University</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Field of Research</div>
                    <div class="text-value">Linguistics & Cognitive Science</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Academic Profile</div>
                    <div class="text-value">
                        <div class="d-flex social">
                            <a href="javascript:void" data-tooltip="LinkedIn"><img src="{{ asset('web/images/linkedin.svg') }}" alt="LinkedIn"></a>
                            <a href="javascript:void" data-tooltip="Google Scholar"><img src="{{ asset('web/images/googlescholar.svg') }}" alt="Google Scholar"></a>
                            <a href="javascript:void" data-tooltip="ORCID"><img src="{{ asset('web/images/orcid.svg') }}" alt="ORCID"></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Submitted On</div>
                    <div class="text-value">14 Jun 2026, 1:11 AM</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Wants to Host</div>
                    <div class="d-flex">
                        <span class="gen-badge me-2">Courses</span>
                        <span class="gen-badge me-2">Webinars / Talks</span>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="text-label">Bio / Areas of Expertise</div>
                    <div class="gray-box">
                        <div class="text-value">Professor of cognitive linguistics interested in offering an introductory course on psycholinguistics for graduate students worldwide, alongside occasional public talks.</div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-label">Current Status</div>
                    <span class="gen-badge orange">Pending</span>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="text-label">Admin Notes (internal only)</div>
                    <textarea class="form-control" placeholder="Add verification notes, reasons for decision, or follow-up items…"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button class="btn-rc-light"><i class="fi fi-rr-cross"></i>Reject</button>
    </div>
    <button class="btn-modal-rc"><i class="fi fi-rr-check"></i>Approve Host</button>
</div>
@endsection
