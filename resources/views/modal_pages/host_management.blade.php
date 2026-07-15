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
                    @if($host_user->academic_profile_linkedin || $host_user->academic_profile_google_schlar || $host_user->academic_profile_orcid)
                        <div class="col-md-6 mb-3">
                            <div class="text-label">Academic Profile</div>
                            <div class="text-value">
                                <div class="d-flex social">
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
                                        min="1"
                                        max="70"
                                        class="form-control"
                                        placeholder="Host Share"
                                        value="{{ ($host_user->host_share !== null && $host_user->host_share !== '') ? $host_user->host_share : 0 }}">

                                    <span class="input-group-text fw-bold text-success" id="hostPercent">
                                        70%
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
                                        min="1"
                                        max="30"
                                        class="form-control"
                                        placeholder="Research Café Share"
                                        value="{{ ($host_user->research_share !== null && $host_user->research_share !== '') ? $host_user->research_share : 0 }}">

                                    <span class="input-group-text fw-bold text-success" id="researchPercent">
                                        30%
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

        // Side text stays fixed at 70% / 30% — never change those labels
        // Input values only:
        //   Host Share     → 1 to 70 (never above 70)
        //   Research Share → 1 to 30 (never above 30)

        const HOST_MIN = 1;
        const HOST_MAX = 70;
        const RESEARCH_MIN = 1;
        const RESEARCH_MAX = 30;

        let syncing = false;

        function format(n) {
            return Math.round(n * 100) / 100;
        }

        function clamp(n, min, max) {
            if (Number.isNaN(n)) return null;
            return Math.max(min, Math.min(max, n));
        }

        function onHostInput() {
            if (syncing) return;
            if (host.value === '') return;

            syncing = true;
            const h = clamp(parseFloat(host.value), HOST_MIN, HOST_MAX);
            if (h !== null) {
                host.value = format(h);
                // Complement research, also within 1–30
                research.value = format(clamp(100 - h, RESEARCH_MIN, RESEARCH_MAX));
            }
            syncing = false;
        }

        function onResearchInput() {
            if (syncing) return;
            if (research.value === '') return;

            syncing = true;
            const r = clamp(parseFloat(research.value), RESEARCH_MIN, RESEARCH_MAX);
            if (r !== null) {
                research.value = format(r);
                // Complement host, also within 1–70
                host.value = format(clamp(100 - r, HOST_MIN, HOST_MAX));
            }
            syncing = false;
        }

        function onBlur(e) {
            const el = e.target;
            if (el === host) {
                if (el.value === '' || parseFloat(el.value) === 0) el.value = HOST_MIN;
                onHostInput();
            } else {
                if (el.value === '' || parseFloat(el.value) === 0) el.value = RESEARCH_MIN;
                onResearchInput();
            }
        }

        host.addEventListener('input', onHostInput);
        research.addEventListener('input', onResearchInput);
        host.addEventListener('blur', onBlur);
        research.addEventListener('blur', onBlur);

        // Clamp any saved values into allowed ranges on load
        if (host.value !== '' && parseFloat(host.value) > 0) {
            host.value = format(clamp(parseFloat(host.value), HOST_MIN, HOST_MAX));
        }
        if (research.value !== '' && parseFloat(research.value) > 0) {
            research.value = format(clamp(parseFloat(research.value), RESEARCH_MIN, RESEARCH_MAX));
        }

    });
</script>
@endsection

