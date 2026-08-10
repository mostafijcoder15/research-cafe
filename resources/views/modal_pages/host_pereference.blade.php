@extends('modal_pages.base')
<style>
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
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="row" id="hostInterestGrid">
                <div class="col-12 mb-3">
                    <label class="rc-check-item w-100 workshop">
                        <input type="checkbox" name="like_to_host_workshop" value="1" onchange="toggleCheckItem(this)">
                        <div class="content">
                            <div>Workshop Facilitator</div>
                            <span class="light-text">Deliver online and/or in-person workshops for our members on relevant topics and professional skills.</span>
                        </div>
                    </label>
                </div>
                <div class="col-12 mb-3">
                    <label class="rc-check-item w-100 course">
                        <input type="checkbox" name="like_to_host_course" value="1" onchange="toggleCheckItem(this)">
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
    </div>
</div>
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        
    </div>
    <button class="btn-modal-rc">Save</button>
</div>
@endsection

<script>
    function toggleCheckItem(input) {
        input.closest('.rc-check-item').classList.toggle('checked', input.checked);
    }
</script>
