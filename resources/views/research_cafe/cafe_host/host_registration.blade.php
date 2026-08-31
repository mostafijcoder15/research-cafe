@extends('research_cafe.layouts.master')
@push('title') Register as Consultant @endpush
@push('css')
<style>
.hero .hero-content .sec-eyebrow {
    color: var(--text-muted);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--text-muted);
}
.hero .hero-content .hero-sub {
    max-width: 650px;
}
.hero .hero-sub .bold {
    font-weight: 700;
}
.hero .hero-content .right-box{
    /* background: #fff;
    padding: 1rem;
    border-radius: 20px; */
    width: 10rem;
}
.hero .hero-content .right-box .join-consult{
    font-weight: 700;
    background: #a0c8c1;
}
.hero .hero-content .right-box .role-type{
    display: table-caption;
}
.hero .hero-content .right-box .role-type .gen-badge{
    background: transparent !important;
    font-weight: 600;
    padding: 3px 0;
}
.hero .hero-content .gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.hero .hero-content .gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.hero .hero-content .gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.hero .hero-content .gen-badge.role-faculty {
	background: var(--warning-soft);
    color: var(--warning);
}
.hero .hero-content .gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.hero .hero-content .gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
}



.form-control[readonly] {
    background-color: #ede8ec;
}
.form-control:disabled {
    background-color: #ede8ec;
}
/* ── Check Grid ── */
#hostInterestGrid .rc-check-item {
	display: flex;
	/* align-items: center; */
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
    margin-top: 4px;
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
#hostInterestGrid .rc-check-item.consultant {
	cursor: default;
    background: #e6f7f5;
    border: 1px solid rgba(13, 148, 136, 0.25);
}
#hostInterestGrid .rc-check-item .light-text {
	font-weight: 400;
}
#hostInterestGrid .rc-check-item.consultant .gen-badge {
	margin-left: auto;
    border: 1px solid rgba(13, 148, 136, 0.25);
    height: fit-content;
}
.rc-hint {
    font-size: 10.5px;
    font-weight: 500;
    color: var(--text-muted);
    margin-top: 4px;
}
/* ── Terms ── */
.rc-terms {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	font-size: 13px;
	font-weight: 500;
	color: var(--text-muted);
	line-height: 1.55;
	margin-bottom: 22px;
}
.rc-terms input {
	accent-color: #372580;
	width: 15px;
	height: 15px;
	flex-shrink: 0;
	margin-top: 2px;
	cursor: pointer;
}
.rc-terms .bold_text {
	cursor: pointer;
    font-weight: 700;
}
.rc-free-note {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #2e9e61;
}
.rc-free-note::before {
    content: '✓';
    font-weight: 900;
}
/* ── Success State ── */
.rc-success {
	display: none;
	flex-direction: column;
	align-items: center;
	text-align: center;
	padding: 50px 20px;
	gap: 14px;
}
.rc-success.show {
	display: flex;
}
.rc-success .rc-success-icon {
	width: 60px;
	height: 60px;
	border-radius: 50%;
	background: var(--success-soft);
	color: var(--success);
	font-size: 28px;
	font-weight: 900;
}
.rc-success .rc-success-title {
	font-size: 18px;
	font-weight: 800;
	color: var(--navy);
}
.rc-success .rc-success-text {
	font-size: 13px;
	font-weight: 500;
	color: var(--text-muted);
	line-height: 1.65;
	max-width: 380px;
}
/* ── Steps ── */
.get-started{
    /* background: rgb(0 0 0 / 8%); */
}
.rc-step {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	padding: 6px 0;
}
.rc-step .rc-step-num {
	width: 22px;
	height: 22px;
	border-radius: 50%;
	flex-shrink: 0;
	background: var(--primary-soft);
	border: 1px solid var(--border);
	color: var(--primary);
	font-size: 11px;
	font-weight: 700;
	display: flex;
	align-items: center;
	justify-content: center;
}
.rc-step .rc-step-text {
	font-size: 13px;
	font-weight: 500;
	line-height: 1.45;
	padding-top: 2px;
}
.rc-step-connector {
	width: 1px;
	height: 12px;
	background: rgb(215 212 229);
	margin-left: 10.5px;
}
/* ── Perks ── */
.rc-perk {
	display: flex;
	align-items: flex-start;
	gap: 9px;
	font-size: 13px;
	font-weight: 500;
	line-height: 1.45;
}
.rc-perk-icon {
	width: 22px;
	height: 22px;
	border-radius: 7px;
	flex-shrink: 0;
	background: var(--primary-soft);
	color: var(--primary);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: 900;
}

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
				<!-- ── Hero Banner ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Become a Consultant</div>
                                <h1>Offer your expertise through paid sessions worldwide.</h1>
                                <p class="hero-sub">Join Research Café as a consultant and offer workshops, short courses, and one-to-one sessions to our global community of future researchers, doctoral candidates and early stage of academics. <br> <span class="bold">Earn from your sessions — registration is completely free.</span></p>
                            </div>
                            <div class="col-md-3">
                                <div class="right-box">
                                    <div class="gen-badge green mb-2 join-consult">
                                        <i class="fi fi-rr-free me-2"></i>
                                        Join as a Consultant
                                    </div>
                                    <div class="gen-badge green">
                                        <i class="fi fi-rr-user me-2"></i>
                                        You qualify as
                                        <span class="role-type ms-1">

                                            {{-- <span class="gen-badge user-type role-phd-applicant">PhD Applicant</span>
                                            <span class="gen-badge role-faculty">Academic Faculty</span>
                                            <span class="gen-badge role-research">Research Professional</span> --}}

                                            @php
                                                $levelType = [
                                                    1 => [
                                                        'label' => 'Student',
                                                        'class' => 'role-student'
                                                    ],
                                                    2 => [
                                                        'label' => 'PhD Applicant',
                                                        'class' => 'role-phd-applicant'
                                                    ],
                                                    3 => [
                                                        'label' => 'PhD Student',
                                                        'class' => 'role-phd-student'
                                                    ],
                                                    4 => [
                                                        'label' => 'Postdoctoral Researcher',
                                                        'class' => 'role-postdoc'
                                                    ],
                                                    5 => [
                                                        'label' => 'Academic Faculty',
                                                        'class' => 'role-faculty'
                                                    ],
                                                    6 => [
                                                        'label' => 'Research Professional',
                                                        'class' => 'role-research'
                                                    ]
                                                ];
                                            @endphp

                                            @if(isset($levelType[$hostUser->current_level]))
                                                <span class="gen-badge user-type {{ $levelType[$hostUser->current_level]['class'] }}">
                                                    {{ $levelType[$hostUser->current_level]['label'] }}
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="row g-4 align-items-start">
                    <div class="col-12 col-lg-8">
                        <div class="rc-card pb">
                            <div id="hostFormView">
                                <div class="card-header-rc with-sub">
                                    <div class="card-icon">
                                        <i class="fi fi-rr-registration-paper"></i>
                                    </div>
                                    <span class="card-title-rc">Registration Form</span>
                                    <span class="light-text">Tell us a bit about yourself and what you'd like to host. Our team usually reviews applications within 2–3 business days.</span>
                                </div>
                                {{-- <div class="sec-label mb-1">Registration Form</div> --}}
                                <form method="POST"  id="hostRegisterForm" action="{{route('ajax-post', ['name'=>'host_registration'])}}"  class="host_reg_form">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />

                                    <div class="row mt-4">
                                        <div class="col-12 col-sm-6 form-group mb-3">
                                            <label class="form-label">Full Name <span class="req">*</span></label>
                                            <input class="form-control" type="text" name="fullName" placeholder="e.g. Dr. Amara Okafor" value="{{ $hostUser->first_name}} {{ $hostUser->last_name }}" readonly required>
                                        </div>
                                        <div class="col-12 col-sm-6 form-group mb-3">
                                            <label class="form-label">Registared Email Address <span class="req">*</span></label>
                                            <input class="form-control" type="email" name="email" placeholder="you@university.edu" value="{{ $hostUser->email }}" readonly required>
                                        </div>
                                        <div class="col-12 col-sm-6 form-group mb-3">
                                            <label class="form-label">Designation <span class="req">*</span></label>
                                            @php
                                                $studentDesignations = [
                                                    1 => 'PhD Student',
                                                    2 => 'PhD Student',
                                                    3 => 'PhD Student',
                                                ];
                                                $designationValue = $studentDesignations[$hostUser->current_level] ?? $hostUser->designation;
                                            @endphp
                                            <input class="form-control" type="text" name="designation" value="{{ $designationValue }}" readonly>
                                        </div>
                                        <div class="col-12 col-sm-6 form-group mb-3">
                                            <label class="form-label">Institute currently associated with <span class="req">*</span></label>
                                            <input class="form-control" type="text" name="institution" placeholder="e.g. University of Manchester" value="{{ $hostUser->university }}" readonly>
                                        </div>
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
                                            <input class="form-control" type="url" name="academic_profile_orcid" value="{{ $hostUser->academic_profile_orcid }}" placeholder="Enter your ORCID profile link">
                                        </div>
                                        <div class="col-12 col-sm-12 form-group mb-3">
                                            <input class="form-control" type="url" name="academic_profile_google_scholar" value="{{ $hostUser->academic_profile_google_scholar }}" placeholder="Enter your Google Scholar profile link">
                                        </div>
                                        <div class="col-12 col-sm-12 form-group mb-3">
                                            <label class="form-label">What would you like to offer? <span class="req">*</span></label>
                                            <div class="row" id="hostInterestGrid">
                                                <div class="col-12 mb-3">
                                                    <label class="rc-check-item w-100 workshop">
                                                        <input type="checkbox" name="like_to_host_workshop" value="1" onchange="toggleCheckItem(this)" {{ $hostUser->like_to_host_workshop == 1 ? 'checked' : '' }}>
                                                        <div class="content">
                                                            <div>Workshop Facilitator</div>
                                                            <span class="light-text">Deliver online and/or in-person workshops for our members on relevant topics and professional skills.</span>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="rc-check-item w-100 course">
                                                        <input type="checkbox" name="like_to_host_course" value="1" onchange="toggleCheckItem(this)" {{ $hostUser->like_to_host_course == 1 ? 'checked' : '' }}>
                                                        <div class="content">
                                                            <div>Course Instructor</div>
                                                            <span class="light-text">Design and deliver online and/or in-person courses to support our members' learning and professional development.</span>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-12">
                                                    <label class="rc-check-item w-100 consultant">
                                                        <input type="checkbox" name="like_to_host_course" value="" disabled> <div class="content">
                                                            <div>Freelance Consultant</div>
                                                            <span class="light-text">Provide consultation services to members, support their research projects and offer guidance throughout their PhD journey.</span>
                                                        </div>
                                                        <span class="gen-badge green">Coming soon</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 form-group mb-3">
                                            <label class="form-label">Short Bio / Areas of Expertise <span class="req">*</span></label>
                                            <textarea class="form-control" name="about_yourself"
                                            id="about_yourself" rows="4"
                                            placeholder="Briefly describe your research background, expertise, and what you could offer to the Research Café community…"
                                            onbeforeinput="return blockBioWordLimit(event, this)"
                                            oninput="limitBioWords(this)"
                                            >{{ $hostUser->about_yourself }}</textarea>
                                            <div class="d-flex justify-content-between align-items-start gap-3">
                                                <div class="rc-hint">This help members to learn about your background and expertise before they reserve their spot.</div>
                                                <div class="rc-hint text-nowrap"><span id="bio-word-count">0</span> / 150 words</div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 form-group">
                                            <label class="rc-terms">
                                                <input type="checkbox" name="terms_condition" {{ $hostUser->terms_condition == 1 ? 'checked' : '' }}>
                                                <span>I agree to the <span class="bold_text hov_clr open_modal_page" data-url="{{ route('modal-get',['name'=>'consultancy_terms'])}}" data-eye_brow="Applicable to all new consultants" data-title="Consultant Terms" data-modal-class="consultancy-terms-modal">Consultancy Terms</span> and <a href="{{ url('community-guideline') }}" target="__blank" class="bold_text hov_clr">Community Guidelines</a>, and confirm the information provided is accurate.</span>
                                            </label>
                                        </div>
                                        <div class="col-12 col-sm-12 form-group">
                                            <div class="d-flex align-items-center flex-wrap gap-3">
                                                <div class="rc-free-note">Free to register — no payment required</div>
                                                <div class="ms-auto">
                                                    <a href="{{ url('dashboard') }}" type="button" class="btn gen_btn_cl">Cancel</a>
                                                    <button class="btn gen_btn">Submit Application</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Success View -->
                            <div id="hostSuccessView" class="rc-success">
                                <div class="rc-success-icon d-flex align-items-center justify-content-center">✓</div>
                                <div class="rc-success-title">Application Received!</div>
                                <div class="rc-success-text">Thanks for registering as a host on Research Café. Our team typically reviews applications within 2–3 business days — we'll email you with next steps once you're verified.</div>
                                <div class="d-flex flex-wrap gap-2 justify-content-center mt-2">
                                    <button class="btn-rc-light" onclick="resetHostForm()">Back to Dashboard</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <!-- How To Get Started -->
                        <div class="rc-card mb-4 get-started pb">
                            <div class="sec-label">How To Get Started</div>
                            <div class="rc-step">
                                <div class="rc-step-num">1</div>
                                <div class="rc-step-text">Register your interest by filling out the form</div>
                            </div>
                            <div class="rc-step-connector"></div>
                            <div class="rc-step">
                                <div class="rc-step-num">2</div>
                                <div class="rc-step-text">Get verified by our team</div>
                            </div>
                            <div class="rc-step-connector"></div>
                            <div class="rc-step">
                                <div class="rc-step-num">3</div>
                                <div class="rc-step-text">List your first session</div>
                            </div>
                        </div>
                        <!-- Why Host With Us -->
                        <div class="rc-card pb">
                            <div class="sec-label">Why Offer Session With Us</div>
                            <div class="d-flex flex-column gap-3 mt-4">
                                <div class="rc-perk">
                                    <div class="rc-perk-icon">✓</div>
                                    Free to register — no fees, ever
                                </div>
                                <div class="rc-perk">
                                    <div class="rc-perk-icon">✓</div>
                                    Flexible scheduling around your academic commitments
                                </div>
                                <div class="rc-perk">
                                    <div class="rc-perk-icon">✓</div>
                                    Reach a global community of PhDs, faculty and researchers
                                </div>
                                <div class="rc-perk">
                                    <div class="rc-perk-icon">✓</div>
                                    Earn from workshops, courses and mentorship sessions
                                </div>
                                <div class="rc-perk">
                                    <div class="rc-perk-icon">✓</div>
                                    Build your academic profile and professional network
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>

function toggleCheckItem(input) {
    input.closest('.rc-check-item').classList.toggle('checked', input.checked);
}

// function countBioWords(text) {
//     const trimmed = (text || '').trim();
//     return trimmed === '' ? 0 : trimmed.split(/\s+/).length;
// }

const BIO_MAX_WORDS = 150;

function countWords(text) {
    return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
}

// Hard-blocks ANY new character once the word limit is reached
function blockBioWordLimit(e, el) {
    // Always allow deletions/backspace/cut
    if (e.inputType && e.inputType.startsWith('delete')) {
        return true;
    }

    const currentWordCount = countWords(el.value);

    if (currentWordCount >= BIO_MAX_WORDS) {
        e.preventDefault();
        return false;
    }

    return true;
}

// Fallback safety net (covers paste, drag-and-drop, older browsers without beforeinput)
function limitBioWords(el) {
    const words = el.value.trim() === '' ? [] : el.value.trim().split(/\s+/);
    if (words.length > BIO_MAX_WORDS) {
        el.value = words.slice(0, BIO_MAX_WORDS).join(' ');
    }
    const countEl = document.getElementById('bio-word-count');
    if (countEl) {
        countEl.textContent = countWords(el.value);
    }
}

// Run once on load in case the textarea is pre-filled (edit form)
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('about_yourself');
    if (el) limitBioWords(el);
});

// function limitBioWords(el) {
//     const max = 150;
//     const words = el.value.trim() === '' ? [] : el.value.trim().split(/\s+/);
//     if (words.length > max) {
//         el.value = words.slice(0, max).join(' ');
//     }
//     const countEl = document.getElementById('bio-word-count');
//     if (countEl) {
//         countEl.textContent = countBioWords(el.value);
//     }
// }

function submitHostForm(e) {
    e.preventDefault();
    const checked = document.querySelectorAll('#hostInterestGrid input:checked');
    if (checked.length === 0) {
        alert('Please select at least one hosting interest.');
        return;
    }
    document.getElementById('hostFormView').style.display = 'none';
    document.getElementById('hostSuccessView').classList.add('show');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
function resetHostForm() {
    document.getElementById('hostRegisterForm').reset();
    document.querySelectorAll('.rc-check-item.checked').forEach(el => el.classList.remove('checked'));
    document.getElementById('hostSuccessView').classList.remove('show');
    document.getElementById('hostFormView').style.display = 'block';
}

$(function(){
    const bioEl = document.getElementById('about_yourself');
    if (bioEl) {
        limitBioWords(bioEl);
    }

    $('.host_reg_form').on('submit', function(event){
        event.preventDefault();
        var self = $(this);
        const bio = this.querySelector('[name="about_yourself"]');
        if (bio && countWords(bio.value) > 150) {
            if (typeof pop_up_error_msg === 'function') {
                pop_up_error_msg('Short bio must be 150 words or fewer.');
            } else {
                alert('Short bio must be 150 words or fewer.');
            }
            return;
        }
        ajax_form(self, function(form, res){
            const baseUrl = window.location.origin;
            window.location.href = `${baseUrl}/cafe/dashboard`;
        });
    });
});
</script>
@endpush
