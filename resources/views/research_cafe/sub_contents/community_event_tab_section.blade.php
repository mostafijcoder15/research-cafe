@php
    $audienceLabels = [
        1 => 'Student',
        2 => 'PhD Applicant',
        3 => 'PhD Candidate',
        4 => 'Post Doctoral Researcher',
        5 => 'Academic Faculty',
        6 => 'Research Professional',
    ];
    $avatarColors = ['person-av--navy', 'person-av--green', 'person-av--amber', 'person-av--purple'];
@endphp

<div class="tab-header">
    <div>
        <div class="sec-label mb-0">Upcoming Events</div>
        {{-- <div class="light-text mt-0">{{ $allEventsCount }} {{ $allEventsCount === 1 ? 'event' : 'events' }} scheduled for this community</div> --}}
    </div>
    <!-- <button type="button" class="btn gen_btn" onclick="openEventModal()">
        Create Event
    </button> -->
</div>
@php
    $allEventsCountInt = (int) ($allEventsCount ?? 0);
    $onlineEventsCountInt = (int) ($onlineEventsCount ?? 0);
    $inPersonEventsCountInt = (int) ($inPersonEventsCount ?? 0);
    $showEventsTypeFilter = $allEventsCountInt > 0 || $onlineEventsCountInt > 0 || $inPersonEventsCountInt > 0;
@endphp
<!-- Feed filter -->
@if($showEventsTypeFilter)
<div class="feed-filter mb-4">
    <span class="filter-label">Type:</span>
    @if($allEventsCountInt > 0)
        <button type="button" class="filter-chip act events-tab-filter" data-format="all">All <span class="filter-count-badge">{{ $allEventsCountInt }}</span></button>
    @endif
    @if($onlineEventsCountInt > 0)
        <button type="button" class="filter-chip events-tab-filter" data-format="online">Online <span class="filter-count-badge">{{ $onlineEventsCountInt }}</span></button>
    @endif
    @if($inPersonEventsCountInt > 0)
        <button type="button" class="filter-chip events-tab-filter" data-format="in_person">In-Person <span class="filter-count-badge">{{ $inPersonEventsCountInt }}</span></button>
    @endif
</div>
@endif

@php
    $feedLocalTz = local_tz($cafeUser ?? auth('researchcafe')->user(), 'Europe/London');
    $feedDateFormat = 'd M Y, g:i A';
@endphp

@if($communityEvents->isNotEmpty())
    @foreach($communityEvents as $event)
        @include('research_cafe.sub_contents.partials.community_event_post_new', [
            'event' => $event,
            'feedLocalTz' => $feedLocalTz,
            'feedDateFormat' => $feedDateFormat,
            'audienceLabels' => $audienceLabels,
            'avatarColors' => $avatarColors,
            'bookedEventIds' => $bookedEventIds ?? [],
            'registerMemberId' => $registerMemberId ?? '',
        ])
    @endforeach
@else
    <div class="rc-card post event">
        <div class="text-center text-danger py-4">No upcoming events</div>
    </div>
@endif
