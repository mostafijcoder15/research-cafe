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
        height: 4.75rem;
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
        padding: 1rem;
        background: #faf2f9;
        border-radius: var(--radius);
    }
    .msg-card .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 0 0 1rem 0;
        border-bottom: 1.5px solid var(--border);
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
        padding: 1rem 0 0;
    }
    .msg-card .messages .msg {
        display: flex;
        gap: 12px;
        margin-bottom: 22px;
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
    .msg-card .messages .msg.left .avatar {
        background: #ebeaee;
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
        margin-bottom: 5px;
        font-size: 12.5px;
        color: #75747e;
        font-weight: 300;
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
        background: #ebeaee;
        border-top-left-radius: 0;
    }
    .msg-card .messages .msg.right .bubble {
        background: var(--primary-soft);
        border-top-right-radius: 0;
    }
    .msg-card .composer {
        border-top: 1.5px solid var(--border);
        padding: 0;
    }
    .msg-card .composer .row {
        display: flex;
        flex-wrap: nowrap;
        gap: 12px;
        margin: 1rem 0;
    }
    .msg-card .composer .row input {
        flex: 1;
        font: inherit;
        font-size: 14px;
        padding: 12px 16px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        outline: none;
    }
    .msg-card .composer .row input:focus {
        border-color: #afaad6;
    }
    .msg-card .composer .row button {
        width: 5rem;
        flex-shrink: 0;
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
    .toggle-msg {
        cursor: pointer;
        font-size: 13px;
    }
    .toggle-msg i {
        top: 2px;
        position: relative;
        margin-left: 4px;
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
                    @if($isOnline)
                        @if($eventEnded)
                            <div class="link-reveal locked">
                                <div class="label">
                                    <i class="fi fi-rr-clock-three"></i>
                                    {{-- {{ $create_type[$booking->create_type] ?? '' }} Ended --}}
                                    Link expired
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
                        <div class="toggle-msg">
                            Conversations <i class="fi fi-rr-angle-down"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="msg-card">
                <div class="header">
                    <div class="d-flex gap-3 icon-with-text">
                        <div class="d-flex align-items-center justify-content-center icon">
                            <i class="fi fi-rr-messages-question"></i>
                        </div>
                        <div>
                            <span class="title">Questions for your tutor</span>
                            <span class="light-text d-block">Ask anything about this session. Your tutor will reply here, and you can keep the conversation going for 10 days after the session ends.</span>
                        </div>
                    </div>
                    <span class="gen-badge green">Open</span>
                </div>
                <div class="messages">
                    <div class="msg left">
                        <div class="avatar">DS</div>
                        <div class="body">
                            <div class="meta"><strong>Demo Student Account</strong> 30 Sept, 14:00</div>
                            <div class="bubble">Thanks for the session! Could you point me to a couple of readings on structuring a literature review?</div>
                        </div>
                    </div>
                    <div class="msg right">
                        <div class="avatar">DA</div>
                        <div class="avatar">
                            <img src="{{ asset('web/images/01.jpg') }}" alt="User">
                        </div>
                        <div class="body">
                            <div class="meta">
                                <strong>Dr. A. Rahman</strong> 1 Oct, 14:00
                                <span class="d-block">Consultant, Aston University, United Kingdom</span>
                            </div>
                            <div class="bubble">Happy to — start with Ridley's "The Literature Review" for structure.</div>
                        </div>
                    </div>
                </div>
                <div class="composer">
                    <div class="row">
                        <input type="text" placeholder="Type your question..." autocomplete="off">
                        <button type="button" class="btn gen_btn">Send</button>
                    </div>
                    <div class="notice">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                        This conversation locked 10 days after the session and can no longer receive new messages.
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else
<div class="rc-card text-danger bold-line-sm">
    You don't have any booking available
</div>
@endif


<script>

    $('.toggle-msg').on('click', function () {
        $('.msg-card').slideToggle(300);

        $(this).find('i').toggleClass('fi-rr-angle-down fi-rr-angle-up');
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