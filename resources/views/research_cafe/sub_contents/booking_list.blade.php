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
</style>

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

                
                // $hostUni = null;
                // $presentLocation = null;

                // if ($booking->host_type === 'member' && !empty($booking->host_member_id)) {
                //     $hostName = trim(($booking->hostMember->first_name ?? '') . ' ' . ($booking->hostMember->last_name ?? ''));
                //     $hostType = 'Member';
                //     // $hostUni = $booking->hostMember->university;
                //     // $presentLocation = $booking->hostMember->presentLocation->name ?? '';
                // } elseif ($booking->host_type === 'company' && !empty($booking->host_company_id)) {
                //     $hostName = $booking->hostCompany->name ?? '';
                //     $hostType = 'Organisation';
                //     // $hostUni = '';
                //     // $presentLocation = '';
                // }

                $hostName = null;
                $hostType = null;

                if ($booking->host_type === 'member' && !empty($booking->host_member_id)) {
                    $hostName = trim(($booking->member_first_name ?? '') . ' ' . ($booking->member_last_name ?? ''));
                    $hostType = 'Member';
                } elseif ($booking->host_type === 'company' && !empty($booking->host_company_id)) {
                    $hostName = $booking->company_name ?? '';
                    $hostType = 'Organisation';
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
                    {{-- <div class="time"><i class="fi fi-rr-clock"></i>{{ $startDateTime->format('g:i') }} – {{ $endDateTime->format('g:i') }}</div> --}}
                </div> 
                <div class="col card-info">
                    <div class="bk-top-row">
                        <span class="gen-badge {{$typeClassLevel[$booking->create_type] ?? ''}}">{{ $create_type[$booking->create_type] ?? '' }}</span>
                        <span class="gen-badge green">✓ Confirmed @if(!$isFree) &amp; Paid @endif</span>
                        <span class="gen-bdg-semi" data-bs-toggle="tooltip" data-bs-placement="top" title="Booking Reference">{{ $booking->ref_no ?? 'N/A'}}</span>
                    </div>
                    <a href="{{ url('/event/details/'.$booking->id) }}">
                        <div class="bold-line-sm">{{ $booking->title }} </div>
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
                            {{ $startDateTime->format('g:i') }} – {{ $endDateTime->format('g:i') }}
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
                        @if($hostName && ($booking->create_type === 'course' || $booking->create_type === 'workshop'))
                        <div class="item">
                            <i class="fi fi-rr-user"></i>
                            {{ $hostName }}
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
                    <div class="text-end mb-2">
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
                    <div class="btns">
                        {{-- <button class="btn-rc btn-rc-primary d-block mb-2"><i class="fi fi-rr-video-camera me-2"></i>Join Now</button> --}}
                        {{-- @if($isInPerson) --}}
                            <button class="btn-rc-light d-block open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_entry_pass','id'=>$booking->event_id])}}" data-eye_brow="Booking Entry Pass" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }} - ENTRY PASS"><i class="fi fi-rr-ticket me-2"></i>Entry Pass</button>
                        {{-- @endif --}}
                        {{-- <button class="btn-rc-light d-block mb-2" onclick="openPass(1)"><i class="fi fi-rr-diploma me-2"></i>Certificate</button> --}}
                        {{-- @if(!$isFree && !empty($amount)) --}}
                            <button class="btn-rc-light mt-2 open_modal_page" data-url="{{ route('modal-get',['name'=>'cafe_booking_confirmation','id'=>$booking->event_id])}}" data-eye_brow="Booking Confirmation" data-title="{{ strtoupper($create_type[$booking->create_type] ?? '') }} - RESERVE A SEAT" data-eye_brow="Booking Confirmation">Confirmation</button>
                        {{-- @endif --}}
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