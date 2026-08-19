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
<form class="verification_form" action="{{route('admin.ajax-post', ['name'=>'host_dashboard_approved']) }}" method="POST" enctype="multipart/form-data">
{{ csrf_field() }}
<input type="hidden" name="id" value="{{ $host_user->id }}">
<input type="hidden" id="host_type_value" name="host_type">
    <div class="body-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="host-row">
                    <div class="host-ava mt-1">
                        @php
                            $hostUser = $host_user->user;
                            $hasPhoto = !empty($hostUser->profile_photo);
                        @endphp
                        @if($hasPhoto)
                            <img
                                src="{{ tmp_aws_media($hostUser->profile_photo) }}"
                                class="img-fluid"
                                alt="Profile">
                        @else
                            {{
                                strtoupper(
                                    substr($hostUser->first_name ?? '', 0, 1) .
                                    substr($hostUser->last_name ?? '', 0, 1)
                                )
                            }}

                        @endif
                    </div>
                    <div>
                        <div class="bold-line mb-0">{{$hostUser->first_name }} {{$hostUser->last_name }}</div>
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
                            @if($hostUser->current_level)
                                {{ in_array($hostUser->current_level, array_keys($levelMap)) ? $levelMap[$hostUser->current_level] : '' }}
                            @endif
                            @if($hostUser->current_level && $host_user->host_code)
                                &bull;
                                {{$host_user->host_code}}
                            @endif
                        </span>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="text-label">Email Address</div>
                        <div class="text-value">{{ $hostUser->email }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-label">Designation</div>
                        <div class="text-value">{{ $hostUser->designation }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-label">University / Institution</div>
                        <div class="text-value">{{ $hostUser->university }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-label">Field of Research</div>
                        <div class="text-value">{{ $host_user->field_of_research }}</div>
                    </div>
                    @if($host_user->academic_profile_linkedin || $host_user->university_profile_link || $host_user->academic_profile_google_schlar || $host_user->academic_profile_orcid)
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Academic Profile</div>
                            <div class="text-value">
                                <div class="d-flex social">
                                    @if($host_user->university_profile_link)
                                        <a href="{{ $host_user->university_profile_link }}" class="act-link">University ↗</a>
                                    @endif
                                    @if($host_user->academic_profile_linkedin)
                                        <a href="{{ $host_user->academic_profile_linkedin }}" class="act-link">LinkedIn ↗</a>
                                    @endif 
                                    @if($host_user->academic_profile_google_scholar)
                                        <a href="{{ $host_user->academic_profile_google_scholar }}" class="act-link">Google Scholar ↗</a>
                                    @endif
                                    @if($host_user->academic_profile_orcid)
                                        <a href="{{ $host_user->academic_profile_orcid }}" class="act-link">ORCID ↗</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($host_user->host_submitted_at)
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Submitted On</div>
                            <div class="text-value">
                                {{ date('d M Y, g:i A', strtotime($host_user->host_submitted_at)) }}
                            </div>
                        </div>
                    @endif
                    @if($host_user->like_to_host_workshop == 1 || $host_user->like_to_host_course == 1)
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Wants to Host</div>
                            <div class="d-flex">
                                @if($host_user->like_to_host_course == 1)
                                    <span class="gen-badge me-2">Courses</span>
                                @endif
                                @if($host_user->like_to_host_workshop == 1)
                                    <span class="gen-badge me-2">Workshop</span>
                                @endif
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12 mb-3">
                        <div class="text-label">Bio / Areas of Expertise</div>
                        <div class="gray-box">
                            <div class="text-value">{{ $host_user->about_yourself }}</div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-label">Current Status</div>
                        @if($host_user->status == 0)
                            <span class="gen-badge orange">Pending</span>
                        @elseif($host_user->status == 1)
                            <span class="gen-badge green">Approved</span>
                        @elseif($host_user->status == 2)
                            <span class="gen-badge red">Rejected</span>
                        @endif
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="text-label">Admin Notes (internal only)</div>
                        <textarea class="form-control" name="host_notes" placeholder="Add verification notes, reasons for decision, or follow-up items…">{{ $host_user->host_notes }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="text-label">Host Share</div>

                                <div class="input-group">
                                    <input type="number"
                                        name="host_share"
                                        id="hostShare"
                                        inputmode="decimal"
                                        step="0.01"
                                        min="0"
                                        max="70"
                                        class="form-control"
                                        placeholder="Host Share"
                                        value="{{ ($host_user->host_share !== null && $host_user->host_share !== '') ? $host_user->host_share : 70 }}">

                                    <span class="input-group-text fw-bold text-success" id="hostPercent">
                                        {{ ($host_user->host_share !== null && $host_user->host_share !== '') ? $host_user->host_share : 70 }}%
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-label">Research Café Share</div>

                                <div class="input-group">
                                    <input type="number"
                                        name="research_share"
                                        id="researchShare"
                                        inputmode="decimal"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        class="form-control"
                                        placeholder="Research Café Share"
                                        value="{{ ($host_user->research_share !== null && $host_user->research_share !== '') ? $host_user->research_share : 30 }}"
                                        readonly>

                                    <span class="input-group-text fw-bold text-success" id="researchPercent">
                                        {{ ($host_user->research_share !== null && $host_user->research_share !== '') ? $host_user->research_share : 30 }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($hostUser->host_dashboard_access != 2)
        <div class="modal-footer-rc">
            <div class="modal-footer-actions">
                <button  class="btn-rc-light verified_btn" data-status="2"><i class="fi fi-rr-cross"></i>Reject</button>
            </div>
            <button  class="btn-modal-rc verified_btn"  data-status="1"><i class="fi fi-rr-check"></i>Approve Host</button>
        </div>
    @endif
</form>
<script>
    $(function(){

        $('.verified_btn').on('click', function () {
            let host_status = $(this).data('status');

            // hidden/text input এ value set
            $('#host_type_value').val(host_status);
        });

        $('.verification_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
                //pop_up_msg(res.msg);
               window.location.reload();
            });
        });

        const host = document.getElementById('hostShare');
        const research = document.getElementById('researchShare');
        const hostPercent = document.getElementById('hostPercent');
        const researchPercent = document.getElementById('researchPercent');

        // Left (Host) max 70%, Right = rest → always 100%
        const HOST_MAX = 70;

        function format(n) {
            return Math.round(n * 100) / 100;
        }

        function clamp(n) {
            if (Number.isNaN(n)) return null;
            return Math.max(0, Math.min(HOST_MAX, n));
        }

        function syncFromHost() {
            const h = clamp(parseFloat(host.value));
            if (h === null) {
                research.value = '';
                hostPercent.textContent = '0%';
                researchPercent.textContent = '0%';
                return;
            }

            const rest = format(100 - h);
            host.value = format(h);
            research.value = rest;
            hostPercent.textContent = format(h) + '%';
            researchPercent.textContent = rest + '%';
        }

        host.addEventListener('input', function () {
            if (host.value === '') {
                research.value = '';
                hostPercent.textContent = '0%';
                researchPercent.textContent = '0%';
                return;
            }

            let h = parseFloat(host.value);
            if (Number.isNaN(h)) return;

            // Cap at 70 while typing
            if (h > HOST_MAX) {
                h = HOST_MAX;
                host.value = format(h);
            }

            if (h >= 0 && h <= HOST_MAX) {
                const rest = format(100 - h);
                research.value = rest;
                hostPercent.textContent = format(h) + '%';
                researchPercent.textContent = rest + '%';
            }
        });

        host.addEventListener('blur', syncFromHost);

        // Init from left value
        syncFromHost();

    });
</script>
@endsection

