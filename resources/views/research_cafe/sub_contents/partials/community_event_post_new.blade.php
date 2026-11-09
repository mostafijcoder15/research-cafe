@once
<style>
    .post.event.new{
        overflow: inherit;
    }
    .post.event.new .flex-item {
        align-items: flex-start;
    }
    .post.event.new .flex-item .right {
        line-height: 1.25;
    }
    .post.event.new .flex-item .event-post-meta{
        gap: 4px 6px;
        align-items: start;
    }
    .post.event.new .body-box {
        display: flex;
    }
    .post.event.new .body-box .left {
        width: 47px;
    }
    .post.event.new .body-box .right {
        width: calc(100% - 47px);
    }
    .post.event.new .body-box .banner-box {
        width: 100%;
        height: 150px;
        overflow: hidden;
        border-radius: 0.75rem;
        margin: 1rem 0 0 !important;
    }
    .post.event.new .body-box .banner-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }
    .post.event.new .body-box .event-body {
        margin: 1.25rem 0 .85rem;
    }
    .post.event.new .body-box .event-body .event-date-box {
        padding: .25rem .5rem;
        line-height: 1;
        border: none;
    }
    .post.event.new .body-box .event-body .event-date-box .event-day {
        font-size: 20px;
    }
    .post.event.new .body-box .event-body .event-date-box .event-month {
        font-size: 9px;
        font-weight: 700;
    }
    .post.event.new .body-box .event-body .event-info {
        align-self: center;
    }
    .post.event.new .body-box .event-body .event-info .theme-bold.open_modal_page{
        cursor: pointer;
    }
    .post.event.new .body-box .suitable {
        font-size: inherit;
        font-weight: 400;
    }
    .post.event.new .body-box .suitable span {
        font-weight: 300;
    }
    .post.event.new .body-box .suitable i {
        color: var(--primary);
        font-size: 14px;
        top: 2px;
        position: relative;
        margin-right: 6px;
    }
    .post.event.new .post-actions {
        border-bottom-left-radius: var(--radius);
        border-bottom-right-radius: var(--radius);
    }
    .post.event.new .event-body-edit {
        padding: 0 1rem 1rem;
    }
    .post.event .post-actions .inner .cancel-btn{
        background: #e43f52;
        border-color: #e43f52;
    }
    .post.event .post-actions .inner .cancel-btn:hover{
        background: #fff;
        color: #e43f52;
        border-color: #e43f52;
    }
</style>
@endonce

@php
    $audienceLabels = $audienceLabels ?? [
        1 => 'Student',
        2 => 'PhD Applicant',
        3 => 'PhD Candidate',
        4 => 'Post Doctoral Researcher',
        5 => 'Academic Faculty',
        6 => 'Research Professional',
    ];
    $avatarColors = $avatarColors ?? ['person-av--navy', 'person-av--green', 'person-av--amber', 'person-av--purple'];
    $start = $event->start_date
        ? \Carbon\Carbon::parse($event->start_date, 'UTC')->setTimezone($feedLocalTz)
        : null;
    $isOnline = $event->session_format === 'online';
    $goingCount = (int) ($event->event_reg_members_count ?? 0);
    $attendees = $event->event_reg_members ?? collect();
    $suitable = ($event->audiences ?? collect())
        ->pluck('audience')
        ->map(function ($id) use ($audienceLabels) {
            return $audienceLabels[(int) $id] ?? null;
        })
        ->filter()
        ->values();
    $summaryText = $event->summary ?: trim(strip_tags($event->description ?? ''));
    $eventAuthor = community_event_author_display($event);
    $authorName = $eventAuthor['name'];
    $authorInitials = $eventAuthor['initials'];
    $eventHostMember = (!$eventAuthor['is_official']) ? ($event->hostMember ?? null) : null;
    $authorHasPhoto = $eventHostMember && !empty($eventHostMember->profile_photo);
    $eventAdmissionType = strtolower(trim((string) ($event->admission_type ?? 'free')));
    $isFreeEvent = $eventAdmissionType !== 'paid';
    $isEventRegistered = in_array((int) $event->id, ($bookedEventIds ?? []), true);
    $eventPostedAt = filled($event->created_at)
        ? utc_to_ltz($event->created_at, $feedDateFormat, $feedLocalTz)
        : '—';
    $eventBannerUrl = !empty($event->banner) ? tmp_aws_media($event->banner) : null;
    $hasEventBanner = filled($eventBannerUrl);
    $feedFilterDataType = $feedFilterDataType ?? null;
@endphp

<div class="rc-card post event new {{ $isOnline ? '' : 'in-person' }} community-event-card"
    data-event-id="{{ $event->id }}"
    data-format="{{ $event->session_format }}"
    @if($feedFilterDataType) data-type="{{ $feedFilterDataType }}" @endif>
    <div class="flex-item">
        <div class="left">
            @if($authorHasPhoto)
                <img src="{{ tmp_aws_media($eventHostMember->profile_photo) }}" class="img-fluid" alt="{{ $authorName }}">
            @else
                {{ $authorInitials }}
            @endif
        </div>
        <div class="right">
            <div class="event-post-meta">
                <span class="bold-line-sm">{{ $authorName }}</span>
                created an event.
            </div>
            <span class="item event-post-meta-time">
                <i class="fi fi-rr-clock"></i>
                {{ $eventPostedAt }}
            </span>
        </div>
        @php
            $showEventManage = isset($canManageCommunityEvent)
                ? (bool) $canManageCommunityEvent
                : (auth('admin')->check() || community_member_can_lead($cafeUser ?? auth('researchcafe')->user(), $community ?? null));
        @endphp
        @if($showEventManage)
        <div class="dropdown action_btn custom_drop">
            <a class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fi fi-rr-menu-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu">
                <li>
                    <button type="button" class="dropdown-item" onclick="editCommunityEvent({{ $event->id }}, this)">Edit</button>
                </li>
                <li>
                    <button type="button" class="dropdown-item text-danger" onclick="deleteCommunityEvent({{ $event->id }}, this)">Delete</button>
                </li>
            </ul>
        </div>
        @endif
    </div>
    <div class="event-body-view">
        <div class="body-box">
            <div class="left"></div>
            <div class="right">
                @if($hasEventBanner)
                    <div class="banner-box">
                        <img src="{{ $eventBannerUrl }}" class="img-fluid" alt="Banner Image">
                    </div>
                @endif
                <div class="event-body">
                    <div class="event-date-box">
                        <div class="event-weekday">{{ $start ? $start->format('D') : '—' }}</div>
                        <div class="event-day">{{ $start ? $start->format('d') : '—' }}</div>
                        <div class="event-month">{{ $start ? $start->format('M') : '—' }}</div>
                    </div>
                    <div class="event-info">
                        <div class="theme-bold open_modal_page hov_clr" data-url="{{ route('modal-get',['name'=>'my_community_event_details'])}}" data-eye_brow="United Kingdom" data-title="United Kingdom Community">{{ $event->title }}</div>
                        <div class="icon-text mt-0">
                            <span class="gen-badge {{ $isOnline ? 'orange' : 'green' }}">{{ $isOnline ? 'Online' : 'In-Person' }}</span>
                            <span class="item">
                                <i class="fi fi-rr-clock"></i>
                                @if($event->start_date && $event->end_date)
                                    {{ utc_to_ltz($event->start_date, 'g:i A', $feedLocalTz) }}
                                    –
                                    {{ utc_to_ltz($event->end_date, 'g:i A', $feedLocalTz) }}
                                @elseif($event->start_date)
                                    {{ utc_to_ltz($event->start_date, 'g:i A', $feedLocalTz) }}
                                @else
                                    —
                                @endif
                            </span>
                            <span class="item">
                                @if($isOnline)
                                    <i class="fi fi-rr-computer"></i>
                                    Zoom (link on RSVP)
                                @else
                                    <i class="fi fi-rr-marker"></i>
                                    {{ $event->venue_name ?: 'In Person' }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                @if($summaryText)
                    <div class="post-text">{{ $summaryText }}</div>
                @endif
                @if($suitable->isNotEmpty())
                    <div class="suitable mt-3">
                        <i class="fi fi-rr-users"></i>
                        <span>Suitable for:</span> {{ $suitable->implode(', ') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="event-body-edit" style="display:none;"></div>
    <div class="post-actions event-actions-view">
        <div class="inner">
            @if($goingCount > 0)
                <div class="event-attendees">
                    @foreach($attendees->take(4) as $i => $reg)
                        @php
                            $m = $reg->member;
                            $ini = $m ? $m->initials : 'NA';
                            $color = $avatarColors[$i % count($avatarColors)];
                        @endphp
                        <div class="attendee-av {{ $color }}">{{ $ini }}</div>
                    @endforeach
                </div>
            @endif
            <span class="event-rsvp-count" data-event-id="{{ $event->id }}" @if($goingCount <= 0) style="display:none" @endif>
                @if($goingCount > 0)
                    +{{ $goingCount }} going
                @endif
            </span>
            @if($isFreeEvent)
                <button type="button"
                    class="btn gen_btn rsvp {{ $isEventRegistered ? 'going' : '' }}"
                    data-event-id="{{ $event->id }}"
                    data-admission-type="{{ $eventAdmissionType }}"
                    data-member-id="{{ $registerMemberId ?? '' }}"
                    onclick="registerCommunityEvent(this)"
                    @if($isEventRegistered) disabled @endif
                >
                    @if($isEventRegistered)
                        <i class="fi fi-rr-badge-check"></i> You've Registered
                    @else
                        <i class="fi fi-rr-check"></i> Register
                    @endif
                </button>
                <button type="button"
                    class="gen_btn cancel-btn ms-1 community-event-cancel-reg"
                    data-event-id="{{ $event->id }}"
                    onclick="cancelCommunityEventRegistration(this)"
                    @if(!$isEventRegistered) style="display:none;" @endif
                >Cancel</button>
            @endif
        </div>
    </div>
</div>
