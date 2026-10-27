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
                <input class="form-control" type="url" name="university_profile_link" value="{{ $hostUser->university_profile_link }}" placeholder="Provide the URL of your profile on your institution's website.">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <input class="form-control" type="url" name="academic_profile_linkedin" value="{{ $hostUser->academic_profile_linkedin }}" placeholder="Enter your LinkedIn profile link">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <input class="form-control" type="url" name="academic_profile_orcid_link" value="{{ $hostUser->academic_profile_orcid }}" placeholder="Enter your ORCID profile link">
            </div>
            <div class="col-12 col-sm-12 form-group mb-3">
                <input class="form-control" type="url" name="academic_profile_google_scholar" value="{{ $hostUser->academic_profile_google_scholar }}" placeholder="Enter your Google Scholar profile link">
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
                <textarea class="form-control" name="about_yourself" id="about_yourself" rows="4"
                placeholder="Briefly describe your research background, expertise, and what you could offer to the Research Café community…"
                onbeforeinput="return blockBioWordLimit(event, this)"
                oninput="limitBioWords(this)"
                >{{ $hostUser->about_yourself }}</textarea>
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="rc-hint">This help members to learn about your background and expertise before they reserve their spot.</div>
                    <div class="rc-hint text-nowrap"><span id="bio-word-count">0</span> / 150 words</div>
                </div>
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
                            <input type="number" name="host_share" id="host_share" inputmode="decimal" step="0.01" min="0" max="100" class="form-control" placeholder="Host Share" value="{{ $hostUser->host_share ?? 0 }}">
                            <span class="input-group-text fw-bold text-success" id="host_percent">
                                {{ $hostUser->host_share ?? 0 }}%
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-label">Research Café Share</div>
                        <div class="input-group">
                            <input type="number" name="research_share" id="research_share" inputmode="decimal" step="0.01" min="0" max="100" class="form-control" placeholder="Research Café Share" value="{{ $hostUser->research_share ?? 0 }}">
                            <span class="input-group-text fw-bold text-success" id="research_percent">
                                {{ $hostUser->research_share ?? 0 }}%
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

<script>
    function toggleCheckItem(input) {
        input.closest('.rc-check-item').classList.toggle('checked', input.checked);
    }

    window.BIO_MAX_WORDS = 150;

    function countWords(text) {
        return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
    }

    // Block input only when it would push the bio past 150 words
    function blockBioWordLimit(e, el) {
        if (e.inputType && (
            e.inputType.startsWith('delete') ||
            e.inputType === 'historyUndo' ||
            e.inputType === 'historyRedo'
        )) {
            return true;
        }

        // Paste/drop: allow, then hard-trim in limitBioWords
        if (e.inputType === 'insertFromPaste' || e.inputType === 'insertFromDrop') {
            return true;
        }

        const max = window.BIO_MAX_WORDS || 150;
        const start = el.selectionStart ?? el.value.length;
        const end = el.selectionEnd ?? el.value.length;
        const insert = (typeof e.data === 'string') ? e.data : '';
        const tentative = el.value.slice(0, start) + insert + el.value.slice(end);

        if (countWords(tentative) > max) {
            e.preventDefault();
            return false;
        }

        return true;
    }

    // Fallback safety net (covers paste, drag-and-drop, older browsers without beforeinput)
    function limitBioWords(el) {
        const max = window.BIO_MAX_WORDS || 150;
        const words = el.value.trim() === '' ? [] : el.value.trim().split(/\s+/);
        if (words.length > max) {
            el.value = words.slice(0, max).join(' ');
        }
        const countEl = document.getElementById('bio-word-count');
        if (countEl) {
            countEl.textContent = countWords(el.value);
        }
    }

    (function () {
        const bioEl = document.getElementById('about_yourself');
        if (bioEl) {
            limitBioWords(bioEl);
        }

        $('.host_profile_form').off('submit.hostBio').on('submit.hostBio', function(event){
            event.preventDefault();
            var self = $(this);
            const bio = this.querySelector('[name="about_yourself"]');
            const max = window.BIO_MAX_WORDS || 150;
            if (bio && countWords(bio.value) > max) {
                if (typeof pop_up_error_msg === 'function') {
                    pop_up_error_msg('Short bio must be 150 words or fewer.');
                } else {
                    alert('Short bio must be 150 words or fewer.');
                }
                return;
            }
            ajax_form(self, function(res){
               // pop_up_msg(res.msg);
                window.location.reload();
            });
        });

        const host = document.getElementById('host_share');
        const research = document.getElementById('research_share');
        const hostPercent = document.getElementById('host_percent');
        const researchPercent = document.getElementById('research_percent');
        if (!host || !research || !hostPercent || !researchPercent) {
            return;
        }

        function updatePercentLabels() {
            hostPercent.textContent = (host.value || 0) + '%';
            researchPercent.textContent = (research.value || 0) + '%';
        }

        let syncing = false;

        function clamp(n) {
            if (Number.isNaN(n)) return null;
            return Math.max(0, Math.min(100, n));
        }

        function format(n) {
            return Math.round(n * 100) / 100;
        }

        function onHostInput() {
            if (syncing) return;
            syncing = true;
            const v = parseFloat(host.value);
            const n = clamp(v);
            if (n === null) {
                research.value = '';
            } else {
                research.value = format(100 - n);
            }
            updatePercentLabels();
            syncing = false;
        }

        function onResearchInput() {
            if (syncing) return;
            syncing = true;
            const v = parseFloat(research.value);
            const n = clamp(v);
            if (n === null) {
                host.value = '';
            } else {
                host.value = format(100 - n);
            }
            updatePercentLabels();
            syncing = false;
        }

        function onBlurClamp(e) {
            const el = e.target;
            const v = parseFloat(el.value);
            const n = clamp(v);
            if (n === null) {
                el.value = '';
            } else {
                el.value = format(n);
                if (el === host) research.value = format(100 - n);
                else host.value = format(100 - n);
            }
            updatePercentLabels();
        }

        host.addEventListener('input', onHostInput);
        research.addEventListener('input', onResearchInput);
        host.addEventListener('blur', onBlurClamp);
        research.addEventListener('blur', onBlurClamp);

        const hv = parseFloat(host.value);
        if (!Number.isNaN(hv)) {
            research.value = format(100 - clamp(hv));
        } else {
            const rv = parseFloat(research.value);
            if (!Number.isNaN(rv)) host.value = format(100 - clamp(rv));
        }
        updatePercentLabels();
    })();
</script>
@endsection

