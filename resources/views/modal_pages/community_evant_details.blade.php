@extends('modal_pages.base')
<style>
    
    .post.event .post-actions .event-attendees {
        display: flex;
        align-items: center;
    }
    .post.event .post-actions .attendee-av {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 2px solid var(--surface);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        font-weight: 800;
        color: #fff;
        background: #50519e;
    }
    .post.event .post-actions .attendee-av+.attendee-av {
        margin-left: -6px;
    }
    .post.event .post-actions .event-rsvp-count {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        margin-left: 8px;
    }
    .post.event .post-actions .rsvp {
        background: #372580;
        color: #fff;
        border: 1px solid #372580;
        border-radius: 0.375rem;
        padding: .25rem .75rem;
        font-size: .8rem;
        gap: 6px;
        display: flex;
        margin-left: auto;
    }
    .post.event .post-actions .rsvp:hover {
        background: #fff;
        color: #372580;
    }
    .post.event .post-actions .rsvp.going {
        background: var(--success-soft);
        color: var(--success);
        border: 1.5px solid rgba(46, 158, 97, 0.3);
    }
    .post.event.in-person .event-body .event-date-box{
        background: var(--success-soft);
        border-color: rgba(46, 158, 97, 0.12);
    }
    .post.event.in-person .event-body .event-date-box .event-month{
        color: var(--success);
    }
    .post.event.in-person .event-body .event-date-box .event-day{
        color: var(--success);
    }
    .post.event .event-body .event-info .post-text span{
        font-size: .85rem !important;
        color: inherit !important;
    }
</style>
@section('main') 
<div class="body-inner">
    <div class="post event">
        <div class="event-body">
            @php
               $formats = [
                            'online' => ['icon' => 'orange', 'label' => 'Online'],
                            'in_person' => ['icon' => 'green', 'label' => 'In Person'],
                        ];

                $format = $formats[$community_events->session_format] ?? null;
                
                $tz = 'UTC';

                $now = \Carbon\Carbon::now($tz);

                $startDateTime = \Carbon\Carbon::parse($community_events->start_date, $tz);
                $endDateTime = \Carbon\Carbon::parse($community_events->end_date, $tz);
                $isEnded = $now->greaterThan($endDateTime); 

                $month = $startDateTime->format('M');      // May
                $day = $startDateTime->format('d');        // 17
                $weekday = $startDateTime->format('D');    // Sat
            @endphp

            <div class="event-date-box">
                <div class="event-month">{{ $month }}</div>
                <div class="event-day">{{ $day }}</div>
                <div class="event-weekday">{{ $weekday }}</div>
            </div>
           
            <div class="event-info">
                <div class="bold-line-sm">{{ $community_events->title }}</div>
                <div class="icon-text mt-1 mb-3"> 
                     
                     @if($format)
                        <span class="gen-badge {{ $format['icon'] }}"> 
                            {{ $format['label'] }}
                        </span>
                    @endif
                    <span class="item">
                        <i class="fi fi-rr-clock"></i>
                        {{ $startDateTime->format('g:i A') }}
                            -
                        {{ $endDateTime->format('g:i A') }}
                    </span>
                    {{-- <span class="item">
                        <i class="fi fi-rr-computer"></i>
                        Zoom (link on RSVP)
                    </span> --}}
                    {{-- <span class="item">
                        <i class="fi fi-rr-user"></i>
                        Dr. Rachel Moore
                    </span> --}}
                </div>
                <div class="post-text">{!! $community_events->description !!}</div>
            </div>
        </div>
    </div>
</div>
@endsection
