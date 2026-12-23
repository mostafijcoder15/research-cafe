<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
    .link-reveal.address{
        border-top: 1px solid var(--border);
        border-radius: 0;
        padding: 0;
        background: none;
        padding-top: .5rem;
        margin-top: 0.75rem;
        gap: .5rem;
        margin-right: 2rem;
    }
    .link-reveal.address .fi{
        color: inherit;
        font-size: .825rem;
        margin-top: 2px;
    }
    .link-reveal.address .lr-label{
        color: inherit;
        font-size: .825rem;
        font-weight: 400;
        text-transform: none;
        letter-spacing: normal;
    }
    .btns{
        /* min-height: 3.75rem; */
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }
    .bk-top-row .gen-badge.espresso {
        background: #e8f4ff;
        color: dodgerblue;
    }
    .bk-top-row .gen-badge.double-shot {
        background: #fdf4e3;
        color: #8d6400;
    }
    .bk-top-row .gen-badge.cafe-talk {
        background: #e6f5f5;
        color: darkcyan;
    }

    .msg-card {
        overflow: hidden;
        margin-top: 1rem;
        display: none;
        border-radius: var(--radius);
    }
    .msg-card .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 1rem;
        border-bottom: 1.5px solid var(--border);
        background: #faf2f9;
    }
    .msg-card .header .icon {
        width: 58px;
        height: 44px;
        border-radius: 8px;
        background: #fff;
        font-size: 18px;
    }
    .msg-card .header .title {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-muted);
    }
    .msg-card .messages {
        padding: 1rem;
        background: #f7f5f59c;
        max-height: 16rem;
    }
    .msg-card .messages .msg {
        display: flex;
        gap: 12px;
        margin-bottom: 22px;
    }
    .msg-card .messages .msg:last-child {
        margin-bottom: 0;
    }
    .msg-card .messages .msg.right {
        flex-direction: row-reverse;
    }
    .msg-card .messages .msg .avatar {
        flex: none;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e8e8ee;
    }
    .msg-card .messages .msg .avatar img {
        width: 100%;
        border-radius: 8px;
    }
    .msg-card .messages .msg.left .avatar {
        background: #ececf8c9;
    }
    .msg-card .messages .msg.right .avatar {
        background: var(--primary-soft);
    }
    .msg-card .messages .msg .body {
        max-width: 775px;
    }
    .msg-card .messages .msg.right .body {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }
    .msg-card .messages .msg .body .meta {
        margin-bottom: 8px;
        font-size: 12.5px;
        color: #75747e;
        font-weight: 300;
        line-height: 1.25;
    }
    .msg-card .messages .msg .body .meta strong {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--navy);
        top: -1px;
        position: relative;
        display: block;
    }
    .msg-card .messages .msg.right .body .meta {
        /* gap: 8px;
        display: flex; */
        text-align: right;
    }
    .msg-card .messages .msg.right .body .meta strong {
        display: inline-block;
        margin-right: 4px;
    }
    .msg-card .messages .msg:not(.right) .meta strong {
        margin-left: 0;
    }
    .msg-card .messages .msg .body .bubble {
        padding: 1rem;
        border-radius: var(--radius);
    }
    .msg-card .messages .msg.left .bubble {
        background: #ececf8c9;
        border-top-left-radius: 0;
    }
    .msg-card .messages .msg.right .bubble {
        background: var(--primary-soft);
        border-top-right-radius: 0;
    }
    .msg-card .composer {
        border-top: 1.5px solid var(--border);
        padding: 1rem;
        background: #f0f0f09c;
    }
    .msg-card .composer .btn-box {
        width: fit-content;
        margin-left: auto;
        margin-top: 1rem;
        display: block;
    }
    .msg-card .composer .notice {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 14px;
        padding: 14px 18px;
        background: #edeaf5;
        border-radius: var(--radius-sm);
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 400;
    }
    .msg-card .composer .notice svg {
        flex: none;
    }
    .msg-card .composer .editor.is-locked {
        pointer-events: none;
        opacity: .65;
    }
    .msg-card .composer .btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
    .toggle-msg {
        cursor: pointer;
        border: none;
        background: transparent;
    }
    .toggle-msg i {
        top: 2px;
        position: relative;
        margin-right: 4px;
    }
    .toggle-msg:hover {
        background: transparent;
        color: #f57629;
    }
    .composer .btn-rc-light{
        padding: .25rem .75rem;
        margin-top: 16px;
    }

    .link-row{
        margin-top: 8px;
    }
    .link-row .col.card-info, .link-row .col-auto.text-end{
        border-top: 1px dotted var(--border);
        padding-top: 6px;
    }
    .link-row .big-date .date-box{
        visibility: hidden;
    }

    /* ═══════════════════════════════════════
    FORM FIELDS
    ═══════════════════════════════════════ */
    textarea {
        resize: vertical;
        min-height: 80px;
        line-height: 1.6;
    }

    /* ═══════════════════════════════════════
    RICH TEXT EDITOR
    ═══════════════════════════════════════ */
    /* Fonts */
    .ql-font-sans { font-family: sans-serif; }
    .ql-font-serif { font-family: serif; }
    .ql-font-monospace { font-family: monospace; }
    .ql-font-arial { font-family: Arial, sans-serif; }
    .ql-font-roboto { font-family: 'Roboto', sans-serif; }
    .ql-font-times { font-family: 'Times New Roman', serif; }
    .ql-font-courier { font-family: 'Courier New', monospace; }
    .ql-font-georgia { font-family: Georgia, serif; }
    .ql-font-verdana { font-family: Verdana, sans-serif; }
    .ql-font-tahoma { font-family: Tahoma, sans-serif; }

    /* FONT LABELS */
    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans-serif"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans-serif"]::before {
        content: "sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before {
        content: "serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before {
        content: "monospace";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="arial"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="arial"]::before {
        content: "Arial, sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="roboto"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="roboto"]::before {
        content: "'Roboto', sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="times"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="times"]::before {
        content: "'Times New Roman', serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="courier"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="courier"]::before {
        content: "'Courier New', monospace";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before {
        content: "Georgia, serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="verdana"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="verdana"]::before {
        content: "Verdana, sans-serif";
    }

    .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="tahoma"]::before,
    .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="tahoma"]::before {
        content: "Tahoma, sans-serif";
    }

    /* SIZE LABELS */
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="10px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="10px"]::before {
        content: "10";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before {
        content: "12";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before {
        content: "14";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before {
        content: "16";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before {
        content: "18";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before {
        content: "24";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before {
        content: "32";
    }

    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before {
        content: "48";
    }

    /* Bold fix */
    .ql-editor strong,
    .ql-editor b {
        font-weight: 700 !important;
    }
    .ql-editor.ql-blank:focus::before {
        content: none !important;
    }

    .ql-toolbar.ql-snow {
        background: #fff;
        border: none;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }
    .ql-snow * {
        background: #fff;
        border-bottom-left-radius: 8px;
        border-bottom-right-radius: 8px;
    }
    .ql-container.ql-snow {
        border: none;
    }
</style>

@if($allBookingList->count() > 0)
    @foreach($allBookingList as $booking)
            @php
                $memberTz = local_tz(auth('researchcafe')->user());
                $startDateTime = event_session_start($booking);
                $endDateTime = event_session_end($booking);
                $startMemberLocal = $startDateTime ? $startDateTime->copy()->setTimezone($memberTz) : null;
                $endMemberLocal = $endDateTime ? $endDateTime->copy()->setTimezone($memberTz) : null;
                $eventStartDate = $startDateTime;

                $durationStart = $startDateTime ? $startDateTime->copy() : null;
                $durationEnd = $endDateTime ? $endDateTime->copy() : null;
                if ($durationStart && $durationEnd && $durationEnd->lessThan($durationStart)) {
                    $durationEnd->addDay();
                }
                $duration = ($durationStart && $durationEnd) ? $durationStart->diff($durationEnd) : null;

                $hours = $duration->h ?? 0;
                $minutes = $duration->i ?? 0;

                $nowUtc = \Carbon\Carbon::now('UTC');
                $startUtc = $startDateTime ? $startDateTime->copy()->utc() : null;
                $endUtc = $endDateTime ? $endDateTime->copy()->utc() : null;

                $isEnded = $startUtc && $endUtc ? $nowUtc->greaterThan($endUtc) : false;
                $eventEnded = $isEnded;

                $isOnline = $booking->session_format == 'online';
                $isInPerson = $booking->session_format == 'in_person';

                $showMeetingLink = $startUtc && $endUtc
                    ? $nowUtc->between($startUtc->copy()->subHours(2), $endUtc)
                    : false;

                $hostName = null;
                $hostMeta = null;

                if ($booking->host_type === 'member' && !empty($booking->host_member_id)) {
                    $hostName = trim(($booking->member_first_name ?? '') . ' ' . ($booking->member_last_name ?? ''));
                    $hostMeta = collect([
                        $booking->member_designation ?? null,
                        $booking->member_university ?? null,
                    ])->filter()->implode(' · ');
                } elseif ($booking->host_type === 'company' && !empty($booking->host_company_id)) {
                    $hostName = $booking->company_name ?? '';
                }

                $create_type = [
                    'event' => 'Event',
                    'workshop' => 'Workshop',
                    'course' => 'Course',
                ];

                $expert_level = [
                    'beginner' => 'Beginner',
                    'intermediate' => 'Intermediate',
                    'advanced' => 'Advanced',
                    'all_levels' => 'All Levels',
                ];

                $isFree = $booking->admission_type === 'free';
                $amount = $booking->paid_amount ?? 0;
                $formattedAmount = fmod($amount, 1) == 0
                    ? number_format($amount, 0)
                    : number_format($amount, 2);

                $dateClassLevel = [
                    'event'=>'date-box-event',
                    'workshop'=>'date-box-workshop',
                    'course'=>'date-box-course',
                ];

                $dateClass = $dateClassLevel[$booking->create_type] ?? '';

                if ($booking->create_type === 'workshop') {
                    if ($booking->session_type === 'espresso') {
                        $dateClass = 'date-box-espresso';
                    } elseif ($booking->session_type === 'double_shot') {
                        $dateClass = 'date-box-double-shot';
                    } elseif ($booking->session_type === 'cafe_talk') {
                        $dateClass = 'date-box-cafe-talk';
                    }
                }

                if ($eventEnded) {
                    $dateClass = 'date-box-past';
                }

                $typeClassLevel = [
                    'event'=>'event',
                    'workshop'=>'workshop',
                    'course'=>'course',
                ];

                // "Contact your Consultant" conversation lock (10 days after session end)
                $conversationLockAt = $endUtc ? $endUtc->copy()->addDays(10) : null;
                $conversationLocked = $conversationLockAt ? $nowUtc->greaterThanOrEqualTo($conversationLockAt) : false;

                // "Contact your Consultant" visibility:
                // 1) paid session only, 2) session has ended (end date + time),
                // 3) if the host is a member, participant attendance must be "attended".
                $canContactConsultant = !$isFree
                    && $booking->payment_status === 'paid'
                    && $eventEnded
                    && ($booking->host_type !== 'member' || $booking->attendance_status === 'attended');
            @endphp
        <div class="rc-card">
            <div class="row g-3 align-items-start">
                <div class="col-auto big-date">
                    <div class="date-box {{ $dateClass ?? ''}}">
                        <div class="date">{{ $startMemberLocal ? $startMemberLocal->format('d') : '' }}</div>
                        <div class="month">{{ $startMemberLocal ? $startMemberLocal->format('M') : '' }}</div>
                        <div class="year">{{ $startMemberLocal ? $startMemberLocal->format('Y') : '' }}</div>
                    </div>
                    {{-- <div class="time"><i class="fi fi-rr-clock"></i>{{ $startDateTime->format('g:i') }} – {{ $endDateTime->format('g:i') }}</div> --}}
                </div>
                <div class="col card-info">
                    <div class="bk-top-row">

                        @if($booking->create_type === 'workshop')
                            @if($booking->session_type === 'espresso')
                                <span class="gen-badge espresso">Espresso Session</span>
                            @elseif($booking->session_type === 'double_shot')
                                <span class="gen-badge double-shot">Double Shot</span>
                            @elseif($booking->session_type === 'cafe_talk')
                                <span class="gen-badge cafe-talk">Café Talk</span>
                            @else
                                <span class="gen-badge {{$typeClassLevel[$booking->create_type] ?? ''}}">{{ $create_type[$booking->create_type] ?? '' }}</span>
                            @endif
                        @else
                            <span class="gen-badge {{$typeClassLevel[$booking->create_type] ?? ''}}">{{ $create_type[$booking->create_type] ?? '' }}</span>
                        @endif
                        <span class="gen-badge green">✓ Confirmed @if(!$isFree) &amp; Paid @endif</span>
                        <span class="gen-bdg-semi">Booking ref. {{ $booking->ref_no ?? 'N/A'}}</span>
                    </div>
                    <a href="{{ url('/event/details/'.$booking->id) }}">
                        <div class="bold-line-sm hov_clr">{{ $booking->title }} </div>
                    </a>

                    {{-- @if($hostName && ($booking->create_type === 'course' || $booking->create_type === 'workshop'))
                        <div class="icon-text mb-2">
                            <div class="item"><i class="fi fi-rr-user"></i>Hosted by:
                                <strong>
                                    {{ $hostName }}
                                    @if($hostUni) &nbsp;·&nbsp; {{ $hostUni}} @endif
                                    @if($presentLocation) &nbsp;·&nbsp; {{ $presentLocation}} @endif
                                </strong>

                            </div>
                        </div>
                    @endif --}}
                    <div class="icon-text mb-2">
                        <div class="item">
                            <i class="fi fi-rr-clock"></i>
                            {{ $startMemberLocal ? $startMemberLocal->format('h:i A') : '' }} – {{ $endMemberLocal ? $endMemberLocal->format('h:i A') : '' }}
                            <span class="mx-1">&bull;</span>
                            @if($hours > 0)
                                {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                            @endif
                            @if($minutes > 0)
                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                            @endif
                        </div>
                        {{-- <div class="item"><i class="fi fi-rr-clock"></i>
                            @if($hours > 0)
                                {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                            @endif
                            @if($minutes > 0)
                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                            @endif
                        </div> --}}
                        <div class="item">
                            @if($isOnline)
                                <i class="fi fi-rr-computer"></i>
                            @elseif($isInPerson)
                                <i class="fi fi-rr-marker"></i>
                            @endif
                            {{ $isOnline ? 'Online' : 'In Person' }}
                        </div>
                        {{-- @if($booking->level)
                            <div class="item">
                                <i class="fi fi-rr-book-alt"></i>
                                {{ $expert_level[$booking->level] ?? ''}}
                            </div>
                        @endif --}}
                        @if(!empty($hostName) && ($booking->create_type === 'course' || $booking->create_type === 'workshop'))
                        <div class="item">
                            <i class="fi fi-rr-user"></i>
                            {{ $hostName }}
                            @if(!empty($hostMeta))
                                <span class="text-muted"> · {{ $hostMeta }}</span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-auto text-end">
                    <div class="text-end mb-2">
                        @if(!$isFree)
                            <div class="amount-green-bold">
                                <i class="fi fi-rr-check me-1"></i>
                                {{ getCurrencySymbol($booking->currency) }} {{$formattedAmount}}
                            </div>
                        @else
                            <div class="amount-gold-bold">
                                <i class="fi fi-rr-check me-1"></i>
                                Free
                            </div>
                        @endif
                        <div class="light-text mt-0">Admission fee</div>
                    </div>
                    <div class="btns">
                        {{-- <button class="btn-rc btn-rc-primary d-block mb-2"><i class="fi fi-rr-video-camera me-2"></i>Join Now</button> --}}
                        @if($isInPerson && !$eventEnded)
                            <button class="btn-rc-light d-block open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass','id'=>$booking->event_id])}}" data-eye_brow="Booking Entry Pass" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }}"><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                        @endif
                        {{-- <button class="btn-rc-light d-block mb-2" onclick="openPass(1)"><i class="fi fi-rr-diploma me-2"></i>Certificate</button> --}}
                        @if(!$isFree && !empty($amount))
                            <button class="btn-rc-light mt-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation','id'=>$booking->event_id])}}" data-eye_brow="Booking Confirmation" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }}" data-eye_brow="Booking Confirmation">Confirmation</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row g-3 align-items-start link-row">
                <div class="col-auto big-date mt-0">
                    <div class="date-box date-box-event"></div>
                </div>
                <div class="col card-info mt-0">
                    @if($isOnline)
                        @if($eventEnded)
                            <div class="link-reveal locked">
                                <div class="label">
                                    <i class="fi fi-rr-link-alt"></i>
                                    {{-- {{ $create_type[$booking->create_type] ?? '' }} Ended --}}
                                    Session ended, link expired.
                                </div>
                            </div>
                        @elseif($showMeetingLink && $booking->venue_session_link)
                            <div class="link-reveal">
                                <i class="fi fi-rr-video-camera"></i>
                                <div>
                                <div class="lr-label">Meeting Link — Now Active</div>
                                <a class="lr-url" href="{{ $booking->venue_session_link }}"  target="_blank">{{ $booking->venue_session_link }}</a>
                                </div>
                                <button type="button" class="btn-rc-light-sm" onclick="copyMeetingLink(this)" data-link="{{ $booking->venue_session_link }}">Copy Link</button>
                            </div>
                        @else
                            <div class="link-reveal locked">
                                <div class="label"><i class="fi fi-rr-link-alt"></i> Meeting link will appear here 2 hours before the event</div>
                            </div>
                        @endif
                    @elseif($isInPerson)
                        <div class="link-reveal address">
                            <i class="fi fi-rr-marker"></i>
                            <div class="lr-label">
                                @php
                                    $venueParts = array_values(array_filter([
                                        $booking->venue_name ?? null,
                                        $booking->venue_address ?? null,
                                        $booking->venue_city ?? null,
                                        $booking->venue_post_code ?? null,
                                        $booking->venue_country_name ?? null,
                                    ]));
                                @endphp
                                {{ !empty($venueParts) ? implode(', ', $venueParts) : '-' }}
                            </div>
                        </div>
                    @endif
                </div>
                @if($canContactConsultant)
                <div class="col-auto text-end mt-0">
                    <div class="toggle-msg btn-rc-light-sm" data-event-id="{{ $booking->id }}" role="button" tabindex="0">
                        <i class="fi fi-rr-messages-question"></i>
                        Contact your Consultant
                    </div>
                </div>
                @endif
            </div>
            @if($canContactConsultant)
            <div class="msg-card"
                data-event-id="{{ $booking->id }}"
                data-locked="{{ $conversationLocked ? '1' : '0' }}"
                data-thread-url="{{ route('cafe.consultant-conversation.show', $booking->id) }}"
                data-send-url="{{ route('cafe.consultant-conversation.send', $booking->id) }}">
                <div class="header">
                    <div class="d-flex gap-3 icon-with-text">
                        <div class="d-flex align-items-center justify-content-center icon">
                            <i class="fi fi-rr-messages-question"></i>
                        </div>
                        <div>
                            <span class="title">Questions for your consultant</span>
                            <span class="light-text d-block">Ask anything about this session. Your consultant will reply here, and you can keep the conversation going for 10 days after the session ends.</span>
                        </div>
                    </div>
                    <span class="gen-badge {{ $conversationLocked ? 'red' : 'green' }}">{{ $conversationLocked ? 'Closed' : 'Open' }}</span>
                </div>
                <div class="messages scroll_bar"></div>
                <div class="composer">
                    <textarea
                        class="form-control description"
                        name="description"
                        hidden
                        @if($conversationLocked) disabled @endif
                    ></textarea>
                    <div class="editor {{ $conversationLocked ? 'is-locked' : '' }}" style="height:100px;"></div>
                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-rc-light close-msg">Close</button>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-box">
                                <button type="button" class="btn gen_btn_cl"{{ $conversationLocked ? ' disabled' : '' }}>Clear</button>
                                <button type="button" class="btn gen_btn send-msg"{{ $conversationLocked ? ' disabled' : '' }}>Send Response</button>
                            </div>
                        </div>
                    </div>
                    <div class="notice">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                        <span class="notice-text">{{ $conversationLocked ? 'This conversation can no longer receive new messages.' : 'This conversation locked 10 days after the session and can no longer receive new messages.' }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @endforeach
@else
<div class="rc-card text-danger bold-line-sm">
    You don't have any booking available
</div>
@endif

<script>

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
                placeholder: 'Type your question...',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });

        });
    }

    initQuillEditors();

    // ── "Contact your Consultant" conversation ──────────────────────────
    var CONSULTANT_CSRF = @json(csrf_token());

    function consultantEsc(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function consultantInitials(name) {
        var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return 'C';
        var first = parts[0].charAt(0);
        var last = parts.length > 1 ? parts[parts.length - 1].charAt(0) : '';
        return (first + last).toUpperCase();
    }

    function buildConsultantMessageHtml(m) {
        var isAdmin = m.sender === 'admin';
        var cls = isAdmin ? 'msg right' : 'msg left';
        var initials = m.initials || consultantInitials(m.name);
        var avatarHtml;

        if (m.avatar_url) {
            avatarHtml = '<div class="avatar"><img src="' + consultantEsc(m.avatar_url) + '" alt="' + consultantEsc(m.name || 'Member') + '"></div>';
        } else {
            avatarHtml = '<div class="avatar">' + consultantEsc(initials) + '</div>';
        }

        var metaHtml = isAdmin
            ? '<strong>' + consultantEsc(m.name || 'Consultant') + '</strong> ' + consultantEsc(m.time || '') +
              (m.meta ? '<span class="d-block">' + consultantEsc(m.meta) + '</span>' : '')
            : '<strong>' + consultantEsc(m.name || 'Member') + ' <span class="gen-badge ms-1">You</span></strong> ' + consultantEsc(m.time || '');

        return '<div class="' + cls + '">' +
            avatarHtml +
            '<div class="body">' +
                '<div class="meta">' + metaHtml + '</div>' +
                '<div class="bubble">' + (m.body || '') + '</div>' +
            '</div>' +
        '</div>';
    }

    function renderConsultantMessages(card, data) {
        var $messages = card.find('.messages');
        $messages.empty();

        var list = (data && data.messages) || [];

        if (!list.length) {
            $messages.append('<div class="light-text text-center consultant-empty">No messages yet. Ask your consultant anything about this session.</div>');
        } else {
            list.forEach(function (m) {
                $messages.append(buildConsultantMessageHtml(m));
            });
        }

        if ($messages.length) {
            $messages.scrollTop($messages[0].scrollHeight);
        }
    }

    function applyConsultantLock(card, locked) {
        card.data('locked', locked ? 1 : 0);

        card.find('.header .gen-badge').first()
            .toggleClass('green', !locked)
            .toggleClass('red', locked)
            .text(locked ? 'Closed' : 'Open');

        var quill = card.find('.editor').data('quill');
        if (quill) {
            if (locked) { quill.disable(); } else { quill.enable(); }
        }
        card.find('.editor').toggleClass('is-locked', !!locked);
        card.find('.composer textarea.description').prop('disabled', !!locked);

        card.find('.send-msg, .gen_btn_cl').prop('disabled', !!locked);
        card.find('.notice-text').text(locked
            ? 'This conversation can no longer receive new messages.'
            : 'This conversation locked 10 days after the session and can no longer receive new messages.');
    }

    function loadConsultantThread(card) {
        var url = card.data('thread-url');
        if (!url) return;

        card.find('.messages').html('<div class="light-text text-center consultant-empty">Loading conversation…</div>');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function (res) {
            card.data('loaded', 1);
            renderConsultantMessages(card, res);
            applyConsultantLock(card, !!(res && res.locked));
        }).fail(function () {
            card.data('loaded', 0);
            card.find('.messages').html('<div class="text-danger light-text text-center">Failed to load conversation. Please try again.</div>');
        });
    }

    // Open / close only the clicked booking's card
    $(document).off('click.consultantMsg', '.toggle-msg').on('click.consultantMsg', '.toggle-msg', function () {
        var $toggle = $(this);
        var $card = $toggle.closest('.rc-card').children('.msg-card').first();
        if (!$card.length) return;

        if ($card.is(':visible')) {
            $card.slideUp(300);
            $toggle.find('i').removeClass('fi-rr-angle-up').addClass('fi-rr-angle-down');
            return;
        }

        $toggle.find('i').removeClass('fi-rr-angle-down').addClass('fi-rr-angle-up');
        $card.slideDown(300);
        loadConsultantThread($card);
    });

    $(document).off('click.consultantMsg', '.msg-card .close-msg').on('click.consultantMsg', '.msg-card .close-msg', function () {
        var $card = $(this).closest('.msg-card');
        $card.slideUp(300);
        $card.closest('.rc-card').find('.toggle-msg i').removeClass('fi-rr-angle-up').addClass('fi-rr-angle-down');
    });

    $(document).off('click.consultantMsg', '.msg-card .gen_btn_cl').on('click.consultantMsg', '.msg-card .gen_btn_cl', function () {
        var $card = $(this).closest('.msg-card');
        if ($card.data('locked')) return;

        var quill = $card.find('.editor').data('quill');
        if (quill) quill.setContents([]);
        $card.find('.description').val('');
    });

    $(document).off('click.consultantMsg', '.msg-card .send-msg').on('click.consultantMsg', '.msg-card .send-msg', function () {
        var $btn = $(this);
        var $card = $btn.closest('.msg-card');

        if ($card.data('locked') || $btn.data('sending')) return;

        var quill = $card.find('.editor').data('quill');
        if (!quill) return;

        var body = quill.root.innerHTML;
        var text = quill.getText().trim();

        if (!text) {
            pop_up_msg('Please type your message first.', 'error');
            return;
        }

        $btn.data('sending', 1).prop('disabled', true);

        $.ajax({
            url: $card.data('send-url'),
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': CONSULTANT_CSRF,
                'X-Requested-With': 'XMLHttpRequest'
            },
            data: { body: body }
        }).done(function (res) {
            quill.setContents([]);
            $card.find('.description').val('');

            var $messages = $card.find('.messages');
            $messages.find('.consultant-empty').remove();
            $messages.append(buildConsultantMessageHtml(res.message || {}));
            if ($messages.length) {
                $messages.scrollTop($messages[0].scrollHeight);
            }

            pop_up_msg(res.msg || 'Message sent.');
        }).fail(function (err) {
            if (err.responseJSON && err.responseJSON.locked) {
                applyConsultantLock($card, true);
            }
            pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Failed to send your message. Please try again.', 'error');
        }).always(function () {
            $btn.data('sending', 0).prop('disabled', !!$card.data('locked'));
        });
    });

    // Locked conversations start read-only
    $('.msg-card').each(function () {
        var $card = $(this);
        if ($card.data('locked')) {
            applyConsultantLock($card, true);
        }
    });

    //Copy Link
    function copyMeetingLink(button) {

        let link = button.getAttribute('data-link');

        // Fallback copy method
        let tempInput = document.createElement('input');
        tempInput.value = link;

        document.body.appendChild(tempInput);

        tempInput.select();
        tempInput.setSelectionRange(0, 99999);

        document.execCommand('copy');

        document.body.removeChild(tempInput);

        // Button text change
        let oldText = button.innerText;

        button.innerText = 'Copied!';

        pop_up_msg('Copied!');

        setTimeout(() => {
            button.innerText = oldText;
        }, 2000);
    }
</script>
