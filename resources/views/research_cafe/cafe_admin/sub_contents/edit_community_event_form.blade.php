<div class="create-event-form rc-card mb-4">
    <form method="POST" action="{{route('admin.ajax-post', ['name'=>'community_event_update'])}}" enctype="multipart/form-data" id="edit-community-event-form" class="event_form">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" /> 
        <input type="hidden" name="id" value="{{ $editEvent->id }}"/> 
        <div class="row">
            <div class="col-md-12 form-group mb-3">
                <label class="form-label">Event Title <span class="req">*</span></label>
                <input type="text" name="title" value="{{$editEvent->title}}" class="form-control" id="eTitle" placeholder="e.g. Research Methods Workshop">
            </div>
            @php
                $communityEventBannerUrl = !empty($editEvent->banner) ? tmp_aws_media($editEvent->banner) : '';
            @endphp
            <div class="col-md-6 form-group mb-3">
                <label class="form-label">Summary <span class="req">*</span></label>
                <textarea id="summary-input" name="summary" class="form-control" placeholder="Brief overview of what attendees can expect…" oninput="updateSummaryCount(this)" style="resize:none; min-height:140px;">{{$editEvent->summary}}</textarea>
            </div>
            @include('research_cafe.sub_contents.partials.community_event_banner_field', [
                'bannerFieldKey' => 'edit',
                'existingBannerUrl' => $communityEventBannerUrl,
            ])
            <div class="col-md-12 form-group mb-3">
                <label class="form-label">Description <span class="req">*</span></label>
                <textarea
                    class="form-control description"
                    name="description"
                    hidden
                >{{ $editEvent->description }}</textarea>
                <div class="editor" style="height:100px;">
                    <p>{!! $editEvent->description !!}</p>
                </div>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Start Date <span class="req">*</span></label>
                <input id="evt-start-date-edit" name="start_date_online" value="{{ $editEvent->start_date ? \Carbon\Carbon::parse($editEvent->start_date)->format('Y-m-d') : '' }}" class="form-control start_date" type="date" min="2026-10-01" onfocus="if(!this.value)this.value='2026-10-01'" oninput="setEditEventMinEndDate(); updateEditEventDuration()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Start Time <span class="req">*</span></label>
                <input id="evt-start-time-edit" class="form-control" type="time" name="start_time_online" value="{{ $editEvent->start_date ? \Carbon\Carbon::parse($editEvent->start_date)->format('H:i') : '' }}" oninput="updateEditEventDuration()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">End Date <span class="req">*</span></label>
                <input id="evt-end-date-edit" class="form-control end_date" type="date" name="end_date_online" value="{{ $editEvent->end_date ? \Carbon\Carbon::parse($editEvent->end_date)->format('Y-m-d') : '' }}" oninput="setEditEventMinEndDate(); updateEditEventDuration()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">End Time <span class="req">*</span></label>
                <input id="evt-end-time-edit" class="form-control" type="time" name="end_time_online" value="{{ $editEvent->end_date ? \Carbon\Carbon::parse($editEvent->end_date)->format('H:i') : '' }}" oninput="updateEditEventDuration()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Participant Capacity</label>
                <input type="number" class="form-control" name="capacity" value="{{ old('capacity', $editEvent->capacity ?? '') }}" placeholder="e.g. 200"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Session Format <span class="req">*</span></label>
                <select name="session_format" class="form-control" id="sessionFormat2">
                    <option value="">Select Format</option>
                    <option value="online" {{$editEvent->session_format === 'online' ? 'selected' : ''}}>Online</option>
                    <option value="in_person" {{$editEvent->session_format === 'in_person' ? 'selected' : ''}} >In-Person</option>
                </select>
            </div>
            <div class="col-md-6 form-group mb-3" id="sessionLinkField2">
                <label class="form-label">Session Link</label>
                <input type="text" class="form-control" name="venue_session_link" value="{{ $editEvent->venue_session_link }}" placeholder="https://meet.example.com/your-event-link"/>
            </div>
            <div class="col-md-6 form-group mb-3 d-none" id="venueField2">
                <label class="form-label">Venue Name</label>
                <input type="text" class="form-control" name="venue_name" value="{{ $editEvent->venue_name }}" placeholder="e.g. Grand Hyatt Convention Centre"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Registration Deadline</label>
                <input type="date" name="registration_deadline_online" id="evt-reg-deadline-edit" value="{{ $editEvent->registration_deadline ? \Carbon\Carbon::parse($editEvent->registration_deadline)->format('Y-m-d') : '' }}" class="form-control reg_deadline" oninput="setEditEventMinEndDate()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Deadline Time</label>
                <input type="time" name="registration_deadline_time_online" id="evt-reg-deadline-time-edit" value="{{ $editEvent->registration_deadline ? \Carbon\Carbon::parse($editEvent->registration_deadline)->setTimezone('UTC')->format('H:i') : '' }}" class="form-control" oninput="setEditEventMinEndDate()"/>
            </div>
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Audience</label>
                <select class="form-control select2-multiple" name="audience[]" multiple="multiple">
                    <option value="1" {{ in_array(1, $selectedAudiences) ? 'selected' : '' }}>Student</option>
                    <option value="2" {{ in_array(2, $selectedAudiences) ? 'selected' : '' }}>PhD Applicant</option>
                    <option value="3" {{ in_array(3, $selectedAudiences) ? 'selected' : '' }}>PhD Candidate</option>
                    <option value="4" {{ in_array(4, $selectedAudiences) ? 'selected' : '' }}>Post Doctoral Researcher</option>
                    <option value="5" {{ in_array(5, $selectedAudiences) ? 'selected' : '' }}>Academic Faculty</option>
                    <option value="6" {{ in_array(6, $selectedAudiences) ? 'selected' : '' }}>Research Professional</option>
                </select>
            </div>
            @php
                $admissionType = old('admission_type', $editEvent->admission_type ?? 'free');
                $admissionCurrency = old('admission_currency', $editEvent->admission_currency ?? '');
                $admissionAmount = old('admission_amount', $editEvent->admission_amount ?? ''); 
            @endphp
            <div class="col-md-3 form-group mb-3">
                <label class="form-label">Admission Type <span class="req">*</span></label>
                <select name="admission_type" class="form-control" id="admissionType2">
                    <!-- <option value="">Select Type</option> -->
                    <option value="free" {{ $admissionType == 'free' ? 'selected' : ''}}>Free</option>
                    <!-- <option value="paid" {{ $admissionType == 'paid' ? 'selected' : ''}}>Paid</option> -->
                </select>
            </div>
            <div class="col-md-3 form-group mb-3 d-none" id="ticketPrice2">
                <label class="form-label">Ticket Price <span class="req">*</span></label>
                <input type="number" name="admission_amount" value="{{ $admissionAmount }}" class="form-control" placeholder="0.00" min="0" step="0.01"/>
            </div>
            <div class="col-md-3 form-group mb-3 d-none" id="admissionCurrency2">
                <label class="form-label">Currency <span class="req">*</span></label>
                <select name="admission_currency" class="form-control">
                    <option selected disabled>Select currency</option>
                    <option value="$" {{ $admissionCurrency == '$' ? 'selected' : ''}}>$</option>
                    <option value="£" {{ $admissionCurrency == '£' ? 'selected' : ''}}>£</option>
                    <option value="€" {{ $admissionCurrency == '€' ? 'selected' : ''}}>€</option>
                    <option value="৳" {{ $admissionCurrency == '৳' ? 'selected' : ''}}>৳</option>
                                        </select>
            </div>
            <div class="col-md-12 text-end">
                <button type="button" class="btn gen_btn_cl me-2 close-edit-event-form-btn">Close</button>
                <button class="btn gen_btn">Update</button>
            </div>
        </div>
    </form>
</div>

<script>
     /* ── EDITOR ── */
    function initQuillEditors() {

        var Font = Quill.import('formats/font');
        Font.whitelist = [
            'sans','serif','monospace','arial','roboto',
            'times','courier','georgia','verdana','tahoma'
        ];
        Quill.register(Font, true);

        var SizeStyle = Quill.import('attributors/style/size');
        SizeStyle.whitelist = [
            '10px','12px','14px','16px','18px','24px','32px','48px'
        ];
        Quill.register(SizeStyle, true);

        var toolbarOptions = [
            [{ header: [1, 2, false] }],
            [{ font: Font.whitelist }],
            [{ size: SizeStyle.whitelist }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link'],
            ['clean']
        ];

        $('.editor').each(function () {

            if ($(this).data('quill')) return;

            var editor = this;
            var textarea = $(this).prev('.description')[0];

            var quill = new Quill(editor, {
                theme: 'snow',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });

        });
    }

    initQuillEditors();

    function toggleSessionFormat() {

        const value = $('#sessionFormat2').val();

        $('#sessionLinkField2').addClass('d-none');
        $('#venueField2').addClass('d-none');

        if (value === 'online') {
            $('#sessionLinkField2').removeClass('d-none');
        }

        if (value === 'in_person') {
            $('#venueField2').removeClass('d-none');
        }
    }

    function toggleAdmissionType() {

        const value = $('#admissionType2').val();

        if (value === 'paid') {
            $('#ticketPrice2').removeClass('d-none');
            $('#admissionCurrency2').removeClass('d-none');
        } else {
            $('#ticketPrice2').addClass('d-none');
            $('#admissionCurrency2').addClass('d-none');
        }
    }

    // Change Event
    $(document).on('change', '#sessionFormat2', toggleSessionFormat);
    $(document).on('change', '#admissionType2', toggleAdmissionType);

    /* ── DATE / TIME VALIDATION (same as cafe host edit course) ── */
    const EDIT_MIN_EVENT_START_DATE = '2026-10-01';

    function getEditEventDateEls() {
        const form = document.getElementById('edit-community-event-form');
        if (!form) return {};
        return {
            form: form,
            startDate: form.querySelector('[name="start_date_online"]'),
            endDate: form.querySelector('[name="end_date_online"]'),
            startTime: form.querySelector('[name="start_time_online"]'),
            endTime: form.querySelector('[name="end_time_online"]'),
            regDeadline: form.querySelector('[name="registration_deadline_online"]'),
            regDeadlineTime: form.querySelector('[name="registration_deadline_time_online"]'),
        };
    }

    function constrainEditRegDeadline(el, startDate) {
        if (!el) return;
        el.setCustomValidity('');
        const now = new Date();
        const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
        el.min = today;
        if (startDate) {
            const maxDate = new Date(startDate + 'T00:00:00');
            maxDate.setDate(maxDate.getDate() - 1);
            const yyyy = maxDate.getFullYear();
            const mm = String(maxDate.getMonth() + 1).padStart(2, '0');
            const dd = String(maxDate.getDate()).padStart(2, '0');
            el.max = `${yyyy}-${mm}-${dd}`;
            if (el.value && el.value >= startDate) el.value = '';
        } else {
            el.removeAttribute('max');
        }
        if (el.value && el.value < today) el.value = '';
    }

    function setEditEventMinEndDate() {
        const { startDate, endDate, regDeadline, regDeadlineTime } = getEditEventDateEls();
        const startVal = startDate ? startDate.value : '';

        if (startDate) startDate.min = EDIT_MIN_EVENT_START_DATE;
        if (endDate) endDate.min = startVal || EDIT_MIN_EVENT_START_DATE;

        constrainEditRegDeadline(regDeadline, startVal);

        if (regDeadline) {
            regDeadline.setCustomValidity('');
            if (regDeadline.value && startVal && regDeadline.value >= startVal) {
                regDeadline.setCustomValidity('Registration deadline must be before the start date');
                regDeadline.reportValidity();
            }
        }

        if (regDeadlineTime) {
            regDeadlineTime.setCustomValidity('');
            const startTime = document.querySelector('#edit-community-event-form [name="start_time_online"]');
            if (regDeadline && regDeadline.value && startVal && startTime && startTime.value && regDeadlineTime.value) {
                const deadlineAt = new Date(`${regDeadline.value}T${regDeadlineTime.value}`);
                const startAt = new Date(`${startVal}T${startTime.value}`);
                if (deadlineAt >= startAt) {
                    regDeadlineTime.setCustomValidity('Registration deadline must be before the start date/time');
                    regDeadlineTime.reportValidity();
                }
            }
        }
    }

    function updateEditEventDuration() {
        const { startDate, endDate, startTime, endTime } = getEditEventDateEls();
        if (!endDate) return;

        endDate.setCustomValidity('');

        const sd = startDate ? startDate.value : '';
        const st = startTime ? startTime.value : '';
        const ed = endDate.value;
        const et = endTime ? endTime.value : '';

        if (sd && st && ed && et) {
            const start = new Date(`${sd}T${st}`);
            const end   = new Date(`${ed}T${et}`);

            if (end <= start) {
                endDate.setCustomValidity('End date/time must be greater than start date/time');
                endDate.reportValidity();
            }
        }
    }

    $(document).ready(function () {
        toggleSessionFormat();
        toggleAdmissionType();
        setEditEventMinEndDate();
        updateEditEventDuration();
    });

    $(function(){
        if (typeof initCommunityEventAudienceSelect === 'function') {
            initCommunityEventAudienceSelect('#edit-community-event-form');
        } else {
            var $audienceSelect = $('#edit-community-event-form .select2-multiple');
            if ($audienceSelect.length) {
                if ($audienceSelect.hasClass('select2-hidden-accessible')) {
                    $audienceSelect.select2('destroy');
                }
                $audienceSelect.select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select Audience',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#edit-community-event-form')
                });
            }
        }

        var community_id = "{{ $editEvent->community_id }}";

         $('#edit-community-event-form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            var formEl = this;
            setEditEventMinEndDate();
            updateEditEventDuration();
            if (typeof formEl.checkValidity === 'function' && !formEl.checkValidity()) {
                formEl.reportValidity();
                return;
            }
            ajax_form(self, function(form, res){  
               fetch_sub_content(
                '#manage_event_list',
                    "{!! route('admin.sub-content', ['name'=>'manage_community_event_list']) !!}"+ "?community_id=" + community_id,
                );
                if (typeof afterCommunityEventUpdated === 'function') {
                    afterCommunityEventUpdated();
                } else if (typeof refreshCommunityEventsTab === 'function') {
                    refreshCommunityEventsTab();
                }
            });
        });

        $(document).off('click.closeCommunityEventEdit').on('click.closeCommunityEventEdit', '.close-edit-event-form-btn', function() {
            if (typeof closeCommunityEventEditForm === 'function') {
                closeCommunityEventEditForm();
            } else {
                $('.edit_data').addClass('d-none');
                $('#community-feed-edit-event-wrap').empty();
            }
        });

    });
</script>
 