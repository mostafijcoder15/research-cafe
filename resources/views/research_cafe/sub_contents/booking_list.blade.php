@if($allBookingList->count() > 0)
    @foreach($allBookingList as $booking)
            @php
                $tz = 'UTC';
                $now = \Carbon\Carbon::now($tz);  
                $startDateTime = \Carbon\Carbon::parse($booking->start_date, $tz);
                $eventStartDate =  $startDateTime;
                $endDateTime = \Carbon\Carbon::parse($booking->end_date, $tz);  

                $duration = $startDateTime->diff($endDateTime); 

                $hours = $duration->h;
                $minutes = $duration->i; 

                $isEnded = $now->greaterThan($endDateTime);

                $isOnline = $booking->session_format == 'online';
                $isInPerson = $booking->session_format == 'in_person'; 

                $showMeetingLink = false;  

                $showMeetingLink = $now->between(
                    $startDateTime->copy()->subHours(2),
                    $endDateTime
                );

                $eventEnded = $now->greaterThan($endDateTime);

                $hostName = null;
                $hostType = null;
                // $hostUni = null;
                // $presentLocation = null;

                if ($booking->host_type === 'member' && !empty($booking->host_member_id)) {
                    $hostName = trim(($booking->hostMember->first_name ?? '') . ' ' . ($booking->hostMember->last_name ?? ''));
                    $hostType = 'Member';
                    // $hostUni = $booking->hostMember->university;
                    // $presentLocation = $booking->hostMember->presentLocation->name ?? '';
                } elseif ($booking->host_type === 'company' && !empty($booking->host_company_id)) {
                    $hostName = $booking->hostCompany->name ?? '';
                    $hostType = 'Organisation';
                    // $hostUni = '';
                    // $presentLocation = '';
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

                // Event ended হলে
                if ($now->greaterThan($endDateTime)) {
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
                        <div class="date">{{ $startDateTime->format('d') }}</div>
                        <div class="month">{{ $startDateTime->format('M') }}</div>
                        <div class="year">{{ $startDateTime->format('Y') }}</div>
                    </div>
                    <div class="time"><i class="fi fi-rr-clock"></i>{{ $startDateTime->format('g:i') }} – {{ $endDateTime->format('g:i') }}</div>
                </div> 
                <div class="col card-info">
                    <div class="bk-top-row">
                        <span class="gen-badge {{$typeClassLevel[$booking->create_type] ?? ''}}">{{ $create_type[$booking->create_type] ?? '' }}</span>
                        <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                        <span class="gen-bdg-semi">{{$booking->ref_no ?? 'N/A'}}</span>
                    </div>
                    <a href="{{ url('/event/details/'.$booking->id) }}">
                        <div class="bold-line-sm">{{ $booking->title }} </div>
                    </a>
                    
                    @if($hostName)
                        <div class="icon-text mb-2">
                            <div class="item"><i class="fi fi-rr-user"></i>Hosted by: 
                                <strong>
                                    {{ $hostName }}
                                    {{-- @if($hostUni) &nbsp;·&nbsp; {{ $hostUni}} @endif 
                                    @if($presentLocation) &nbsp;·&nbsp; {{ $presentLocation}} @endif --}}
                                </strong> 
                                {{-- &nbsp;·&nbsp; Dept. of Social Science Research --}}
                            </div>
                        </div>
                    @endif
                    <div class="icon-text mb-2">
                        <div class="item"><i class="fi fi-rr-clock"></i>
                            @if($hours > 0)
                                {{ $hours }} {{ \Str::plural('Hour', $hours) }} 
                            @endif 
                            @if($minutes > 0)  
                                {{ $minutes }} {{ \Str::plural('min', $minutes) }}  
                            @endif
                        </div>
                        <div class="item">
                            @if($isOnline)
                                <i class="fi fi-rr-computer"></i>
                            @elseif($isInPerson)
                                <i class="fi fi-rr-marker"></i>
                            @endif 
                            {{ $isOnline ? 'Online' : 'In Person' }}
                        </div>
                        @if($booking->level)
                            <div class="item"><i class="fi fi-rr-book-alt"></i>{{ $expert_level[$booking->level] ?? ''}}</div>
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
                        <div class="link-reveal">
                            <i class="fi fi-rr-marker"></i> 
                            <div class="lr-label">
                                {{ $booking->venue_name ?? '' }}
                                @if($booking->venue_address) 
                                    ,{{ $booking->venue_address ?? '' }}
                                @endif
                                @if($booking->venue_city) 
                                    ,{{ $booking->venue_city ?? '' }}
                                    @endif 
                            </div> 
                        </div>
                    @endif 
                </div>
                <div class="col-auto text-end">
                    <div class="text-end mb-3">
                        @if(!$isFree)
                            <div class="amount-green-bold">
                                <i class="fi fi-rr-check me-1"></i> 
                                {{$booking->currency }} {{$formattedAmount}} Paid
                            </div>
                        @else
                            <div class="amount-gold-bold">
                                <i class="fi fi-rr-check me-1"></i> 
                                Free
                            </div> 
                        @endif
                        <div class="light-text mt-0">Admission fee</div>
                    </div>
                    {{-- <button class="btn-rc btn-rc-primary d-block mb-2"><i class="fi fi-rr-video-camera me-2"></i>Join Now</button> --}}
                    @if($isInPerson)
                        <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass','id'=>$booking->event_id])}}" data-eye_brow="Booking Entry Pass" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }} - ENTRY PASS"><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                    @endif
                    {{-- <button class="btn-rc-light d-block mb-2" onclick="openPass(1)"><i class="fi fi-rr-diploma me-2"></i>Certificate</button> --}}
                    @if(!$isFree && !empty($amount))
                        <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation','id'=>$booking->event_id])}}" data-eye_brow="Booking Confirmation" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }} - RESERVE A SEAT" data-eye_brow="Booking Confirmation">Confirmation</button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@else
<div class="col-12">
    <div class="d-flex justify-content-center align-items-center"> 
        <div class="bg-white shadow-sm rounded-4 p-5 text-center border">  
            <h4 class="text-danger fw-bold mt-3 mb-0">
                You don't have any booking available
            </h4>  
        </div> 
    </div>
</div>
@endif
<!-- 2 | WORKSHOP · In-Person · Venue Locked -->
{{-- <div class="rc-card">
    <div class="row g-3 align-items-start">
        <div class="col-auto big-date">
            <div class="date-box date-box-workshop">
                <div class="date">08</div>
                <div class="month">Mar</div>
                <div class="year">2026</div>
            </div>
            <div class="time"><i class="fi fi-rr-clock"></i>10:00–13:30</div>
        </div>
        <div class="col card-info">
            <div class="bk-top-row">
                <span class="gen-badge workshop">Workshop</span>
                <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                <span class="gen-bdg-bold">RC-2026-0308-B</span>
            </div>
            <div class="bold-line-sm">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Dr. Leon Marchetti</strong> &nbsp;·&nbsp; Centre for Academic Communication</div>
            </div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
                <div class="item"><i class="fi fi-rr-tools"></i>Hands-on</div>
            </div>
            <div class="link-reveal locked">
                <i class="fi fi-rr-lock"></i>
                <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
            </div>
        </div>
        <div class="col-auto text-end">
            <div class="text-end mb-3">
                <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£65.00 Paid</div>
                <div class="light-text mt-0">Admission fee</div>
            </div>
            <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
            <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
        </div>
    </div>
</div> --}}
<!-- 3 | EVENT · Online · Link Locked -->
{{-- <div class="rc-card">
    <div class="row g-3 align-items-start">
        <div class="col-auto big-date">
            <div class="date-box date-box-event">
                <div class="date">14</div>
                <div class="month">Mar</div>
                <div class="year">2026</div>
            </div>
            <div class="time"><i class="fi fi-rr-clock"></i>18:00–20:00</div>
        </div>
        <div class="col card-info">
            <div class="bk-top-row">
                <span class="gen-badge event">Event</span>
                <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                <span class="gen-bdg-bold">RC-2026-0314-C</span>
            </div>
            <div class="bold-line-sm">Keynote Lecture Series: The Future of AI in Research — Ethics, Applications &amp; Governance</div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-user"></i>Presented by: <strong>Prof. Sarah O'Brien</strong> &nbsp;·&nbsp; Research Café Annual Keynote Series</div>
            </div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-clock"></i>2 hours</div>
                <div class="item"><i class="fi fi-rr-computer"></i>Online</div>
                <div class="item"><i class="fi fi-rr-star"></i>Keynote &amp; Q&amp;A</div>
            </div>
            <div class="link-reveal locked">
                <i class="fi fi-rr-lock"></i>
                <div class="label"><i class="fi fi-rr-link-alt"></i> Meeting link will appear here 2 hours before the event</div>
            </div>
        </div>
        <div class="col-auto text-end">
            <div class="text-end mb-3">
                <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£25.00 Paid</div>
                <div class="light-text mt-0">Event ticket</div>
            </div>
            <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
        </div>
    </div>
</div> --}}
{{-- <div class="rc-card">
    <div class="row g-3 align-items-start">
        <div class="col-auto big-date">
            <div class="date-box date-box-course">
                <div class="date">01</div>
                <div class="month">Mar</div>
                <div class="year">2026</div>
            </div>
            <div class="time"><i class="fi fi-rr-clock"></i>14:00–17:00</div>
        </div>
        <div class="col card-info">
            <div class="bk-top-row">
                <span class="gen-badge course">Course</span>
                <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                <span class="gen-bdg-bold">RC-2026-0301-A</span>
            </div>
            <div class="bold-line-sm">Advanced Qualitative Research: Grounded Theory &amp; Narrative Analysis</div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Prof. Amara Nwosu</strong> &nbsp;·&nbsp; Dept. of Social Science Research</div>
            </div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-clock"></i>3 hours</div>
                <div class="item"><i class="fi fi-rr-computer"></i>Online</div>
                <div class="item"><i class="fi fi-rr-book-alt"></i>Expert level</div>
            </div>
            <div class="link-reveal locked">
                <i class="fi fi-rr-lock"></i>
                <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
            </div>
        </div>
        <div class="col-auto text-end">
            <div class="text-end mb-3">
                <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£85.00 Paid</div>
                <div class="light-text mt-0">Admission fee</div>
            </div>
            <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
            <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
        </div>
    </div>
</div> --}}
<!-- 2 | WORKSHOP · In-Person · Venue Locked -->
{{-- <div class="rc-card">
    <div class="row g-3 align-items-start">
        <div class="col-auto big-date">
            <div class="date-box date-box-workshop">
                <div class="date">08</div>
                <div class="month">Mar</div>
                <div class="year">2026</div>
            </div>
            <div class="time"><i class="fi fi-rr-clock"></i>10:00–13:30</div>
        </div>
        <div class="col card-info">
            <div class="bk-top-row">
                <span class="gen-badge workshop">Workshop</span>
                <span class="gen-badge green">✓ Confirmed &amp; Paid</span>
                <span class="gen-bdg-bold">RC-2026-0308-B</span>
            </div>
            <div class="bold-line-sm">Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals</div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-user"></i>Led by: <strong>Dr. Leon Marchetti</strong> &nbsp;·&nbsp; Centre for Academic Communication</div>
            </div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-clock"></i>3.5 hours</div>
                <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
                <div class="item"><i class="fi fi-rr-tools"></i>Hands-on</div>
            </div>
            <div class="link-reveal locked">
                <i class="fi fi-rr-lock"></i>
                <div class="label"><i class="fi fi-rr-marker"></i> Venue address will appear here 2 hours before the workshop</div>
            </div>
        </div>
        <div class="col-auto text-end">
            <div class="text-end mb-3">
                <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£65.00 Paid</div>
                <div class="light-text mt-0">Admission fee</div>
            </div>
            <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
            <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
        </div>
    </div>
</div> --}}
<!-- 4 | EVENT · In-Person · Past / Attended -->
{{-- <div class="rc-card past">
    <div class="row g-3 align-items-start">
        <div class="col-auto big-date">
            <div class="date-box date-box-past">
                <div class="date">20</div>
                <div class="month">Feb</div>
                <div class="year">2026</div>
            </div>
            <div class="time"><i class="fi fi-rr-clock"></i>10:00–16:00</div>
        </div>
        <div class="col card-info">
            <div class="bk-top-row">
                <span class="gen-badge event">Event</span>
                <span class="gen-badge">✓ Attended</span>
                <span class="gen-bdg-bold">RC-2026-0220-G</span>
            </div>
            <div class="bold-line-sm">Research Ethics in the Digital Age: Annual Colloquium</div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-user"></i>Hosted by: <strong>Research Café</strong> &nbsp;·&nbsp; Imperial College London, Great Hall</div>
            </div>
            <div class="icon-text mb-2">
                <div class="item"><i class="fi fi-rr-marker"></i>Imperial College London, Great Hall</div>
                <div class="item"><i class="fi fi-rr-clock"></i>6 hours</div>
                <div class="item"><i class="fi fi-rr-marker"></i>In-Person</div>
            </div>
        </div>
        <div class="col-auto text-end">
            <div class="text-end mb-3">
                <div class="amount-green-bold"><i class="fi fi-rr-check me-1"></i>£35.00 Paid</div>
            </div>
            <button class="btn-rc-light d-block mb-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass'])}}" data-eye_brow="Booking Entry Pass" data-title="Lorem Ipsum is simply dummy text of the printing and typesetting industry."><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
            <button class="btn-rc-light d-block mb-2" onclick="openPass(1)"><i class="fi fi-rr-diploma me-2"></i>Certificate</button>
            <button class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation'])}}" data-eye_brow="Booking Confirmation" data-title="Academic Writing Clinic: Structuring Your Research Paper for High-Impact Journals">Confirmation</button>
        </div>
    </div>
</div> --}}

<script>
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