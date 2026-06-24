@extends('modal_pages.base')
<style>
/* ── Check Grid ── */
#hostInterestGrid .rc-check-item {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 12.5px;
	font-weight: 600;
	color: var(--navy);
	background: var(--surface-alt);
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 10px 12px;
	cursor: pointer;
	transition: all 0.15s;
	margin-bottom: 0;
	height: 100%;
}
#hostInterestGrid .rc-check-item.workshop:hover {
	border-color: #a8ddd5;
}
#hostInterestGrid .rc-check-item.course:hover {
	border-color: #f5b89a;
}
#hostInterestGrid .rc-check-item input {
	width: 15px;
	height: 15px;
	flex-shrink: 0;
	cursor: pointer;
}
#hostInterestGrid .rc-check-item.workshop input {
	accent-color: var(--success);
}
#hostInterestGrid .rc-check-item.course input {
	accent-color: var(--accent-c);
}
#hostInterestGrid .rc-check-item.workshop.checked {
	border-color: var(--success);
    background: var(--success-soft);
}
#hostInterestGrid .rc-check-item.course.checked {
	border-color: var(--accent-c);
    background: var(--accent-soft);
}
.rc-hint {
    font-size: 10.5px; 
    font-weight: 500; 
    color: var(--text-muted);
    margin-top: 4px;
}
</style>
@section('main')
<form class="host_profile_form" action="{{route('admin.ajax-post', ['name'=>'host_profile_update']) }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $hostUser->id }}">
    <div class="body-inner">
        <div class="row">
            <div class="col-12 col-sm-12 form-group mb-3">
                <label class="form-label">Field of Research / Discipline <span class="req">*</span></label>
                <input class="form-control" type="text" name="field_of_research" value="{{ $hostUser->field_of_research }}" placeholder="e.g. Computational Biology">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <label class="form-label">Academic Profile Link</label>
                <input class="form-control" type="url" name="academic_profile_linkedin" value="{{ $hostUser->academic_profile_linkedin }}" placeholder="LinkedIn">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <input class="form-control" type="url" name="academic_profile_orcid" value="{{ $hostUser->academic_profile_orcid }}" placeholder="ORCID">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <input class="form-control" type="url" name="academic_profile_google_scholar" value="{{ $hostUser->academic_profile_google_scholar }}" placeholder="Google Scholar">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <label class="form-label">What would you like to host? <span class="req">*</span></label>
                <div class="row" id="hostInterestGrid">
                    <div class="col-6">
                        <label class="rc-check-item w-100 workshop">
                            <input type="checkbox" name="like_to_host_workshop" value="1" onchange="toggleCheckItem(this)" {{ $hostUser->like_to_host_workshop == 1 ? 'checked' : '' }}> Workshops
                        </label>
                    </div>
                    <div class="col-6">
                        <label class="rc-check-item w-100 course">
                            <input type="checkbox" name="like_to_host_course" value="1" onchange="toggleCheckItem(this)" {{ $hostUser->like_to_host_course == 1 ? 'checked' : '' }}> Courses
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <label class="form-label">Short Bio / Areas of Expertise <span class="req">*</span></label>
                <textarea class="form-control" name="about_yourself" placeholder="Briefly describe your research background, expertise, and what you could offer to the Research Café community…">{{ $hostUser->about_yourself }}</textarea>
                <div class="rc-hint">This help members to learn about your background and expertise before they reserve their spot.</div>
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <label class="form-label">Admin Notes (internal only)</label>
                <textarea class="form-control" name="host_notes" placeholder="Add verification notes, reasons for decision, or follow-up items…">{{ $hostUser->host_notes }}</textarea>
            </div>
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-label">Host Share</div>
                        <div class="input-group">
                            <input type="number" name="host_share" id="host_share" inputmode="decimal" step="0.01" min="0" max="100" class="form-control" placeholder="Host Share" value="{{ $hostUser->host_share ?? 70 }}">
                            <span class="input-group-text fw-bold text-success" id="host_percent">
                                {{ $hostUser->host_share ?? 70 }}%
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-label">Research Café Share</div>
                        <div class="input-group">
                            <input type="number" name="research_share" id="research_share" inputmode="decimal" step="0.01" min="0" max="100" class="form-control" placeholder="Research Café Share" value="{{ $hostUser->research_share ?? 30 }}">
                            <span class="input-group-text fw-bold text-success" id="research_percent">
                                {{ $hostUser->research_share ?? 30 }}%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer-rc">
        <div class="modal-footer-actions">

        </div>
        <button  class="btn-modal-rc"><i class="fi fi-rr-disk"></i>Update</button>
    </div>
</form>
@endsection

<script>
    function toggleCheckItem(input) {
        input.closest('.rc-check-item').classList.toggle('checked', input.checked);
    }

    $(function(){
        $('.host_profile_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
               // pop_up_msg(res.msg);
                window.location.reload();
            });
        }); 
    });

    document.addEventListener('DOMContentLoaded', function () {

        const host = document.getElementById('host_share');
        const research = document.getElementById('research_share');

        const hostPercent = document.getElementById('host_percent');
        const researchPercent = document.getElementById('research_percent');

        let syncing = false;

        function clamp(value) {
            value = parseFloat(value);

            if (isNaN(value)) {
                return 0;
            }

            return Math.max(0, Math.min(100, value));
        }

        function format(value) {
            return parseFloat(value.toFixed(2));
        }

        function updatePercentLabels() {
            hostPercent.textContent = (host.value || 0) + '%';
            researchPercent.textContent = (research.value || 0) + '%';
        }

        function onHostInput() {
            if (syncing) return;

            syncing = true;

            let hostValue = clamp(host.value);

            host.value = format(hostValue);
            research.value = format(100 - hostValue);

            updatePercentLabels();

            syncing = false;
        }

        function onResearchInput() {
            if (syncing) return;

            syncing = true;

            let researchValue = clamp(research.value);

            research.value = format(researchValue);
            host.value = format(100 - researchValue);

            updatePercentLabels();

            syncing = false;
        }

        host.addEventListener('input', onHostInput);
        research.addEventListener('input', onResearchInput);

        host.addEventListener('blur', function () {
            host.value = format(clamp(host.value));
            research.value = format(100 - host.value);
            updatePercentLabels();
        });

        research.addEventListener('blur', function () {
            research.value = format(clamp(research.value));
            host.value = format(100 - research.value);
            updatePercentLabels();
        });

        // Edit page-এর existing value 그대로 show করবে
        updatePercentLabels();
    });
</script>

