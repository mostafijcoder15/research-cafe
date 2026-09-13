<div class="welcome-banner" id="welcomeBanner">
    <div class="welcome-icon">
        <i class="fi fi-rr-hand-wave"></i>
    </div>
    <div>
        <div class="bold-line-sm">Welcome to the UK Community, Sara!</div>
        <div class="welcome-text-sub">{{ $community->welcome_msg }}</div>
    </div>
    <button class="welcome-close" onclick="document.getElementById('welcomeBanner').remove()">×</button>
</div>

<!-- Compose box -->
<form
    class="compose-box"
    id="composeBox"
    method="post"
    enctype="multipart/form-data"
    action="{{ route('admin.ajax-post', ['name' => 'community_post_store']) }}"
    data-store-action="{{ route('admin.ajax-post', ['name' => 'community_post_store']) }}"
    data-update-action="{{ route('admin.ajax-post', ['name' => 'community_post_update']) }}"
>
    @csrf
    <input type="hidden" name="community_id" value="{{ $community->id }}">
    <input type="hidden" name="post_id" id="composePostId" value="">
    <input type="hidden" name="type" id="composeType" value="post">
    <input type="hidden" name="is_pinned" id="composeIsPinned" value="0">

    <div class="compose-head">
        <div class="compose-av">SR</div>
        <input class="compose-input" id="composeToggle" placeholder="Share an update, resource or announcement…" onfocus="openCompose()" readonly/>
    </div>
    <div class="compose-expanded" id="composeExpanded">
        <div class="compose-type-tabs">
            <button type="button" class="ctype-tab act" data-type="post" onclick="setComposeType('post',this)"><i class="fi fi-rr-document"></i> Post</button>
            {{-- <button class="ctype-tab event" onclick="openEventModal()"><i class="fi fi-rr-calendar"></i> Create Event</button> --}}
            <button type="button" class="ctype-tab" data-type="resource" onclick="setComposeType('resource',this)"><i class="fi fi-rr-link"></i> Resource</button>
            {{-- <button class="ctype-tab" onclick="setComposeType('poll',this)"><i class="fi fi-rr-chart-pie"></i> Poll</button> --}}
        </div>
        <input
            type="text"
            class="form-control mb-2"
            name="title"
            id="composeTitle"
            placeholder="Title"
            autocomplete="off"
        >
        <textarea
            class="form-control"
            name="body"
            id="composeBody"
            rows="4"
            placeholder="What would you like to share with the UK Community?"
        ></textarea>
        <div class="compose-toolbar">
            <label class="compose-tool" for="composeFile">
                <i class="fi fi-rr-picture"></i>
                Photo
                <span id="fileText"></span>
            </label>
            <input
                type="file"
                name="file"
                id="composeFile"
                accept=".jpg,.png,.jpeg"
                class="d-none"
                onchange="showFileName(this)"
            >
            <button type="button" class="compose-tool add-link" id="composeAddLinkBtn">
                <i class="fi fi-rr-link"></i> Link
            </button>
            <div class="compose-tool link-field p-0" id="composeLinkField" style="display:none;">
                <input type="text" class="form-control" name="link_url" id="composeLinkUrl" placeholder="Enter link here">
            </div>
            <label class="compose-tool ms-2" id="composePinWrap" style="cursor:pointer;">
                <input type="checkbox" id="composePinCheck" style="margin-right:4px;"> Pin (Announcement)
            </label>
            {{-- <button class="compose-tool"><i class="fi fi-rr-tags"></i> Tag</button> --}}
            <button type="button" class="btn gen_btn_cl ms-auto" id="composeCancelBtn"><i class="fi fi-rr-cross"></i></button>
            <button type="submit" class="btn gen_btn compose-submit btn-submit"><i class="fi fi-rr-paper-plane me-1"></i> Post</button>
        </div>
    </div>
</form>
<!-- Feed filter -->
<div class="feed-filter mb-4">
    <span class="filter-label">Filter:</span>
    <button type="button" class="filter-chip act" onclick="filterFeed('all',this)">All @if(($allFeedCount ?? 0) > 0)<span class="filter-count-badge">{{ $allFeedCount }}</span>@endif</button>
    <button type="button" class="filter-chip" onclick="filterFeed('announcements',this)">Announcements @if(($announcementsCount ?? 0) > 0)<span class="filter-count-badge">{{ $announcementsCount }}</span>@endif</button>
    <button type="button" class="filter-chip" onclick="filterFeed('events',this)">Events @if(($eventsCount ?? 0) > 0)<span class="filter-count-badge">{{ $eventsCount }}</span>@endif</button>
    <button type="button" class="filter-chip" onclick="filterFeed('resources',this)">Resources @if(($resourcesCount ?? 0) > 0)<span class="filter-count-badge">{{ $resourcesCount }}</span>@endif</button>
</div>

@php
    $advisorIds = ($community->advisors && $community->advisors->isNotEmpty())
        ? $community->advisors->pluck('advisor_id')->filter()->all()
        : array_filter([$community->advisor_id]);
    $avatarColors = ['person-av--navy', 'person-av--green', 'person-av--amber', 'person-av--purple'];
    // Stored as UTC (UK entry saved to UTC); show in viewer's local timezone
    $feedLocalTz = local_tz(auth('admin')->user(), 'Europe/London');
    $feedDateFormat = 'd M Y, g:i A';
@endphp

@forelse(($feedItems ?? collect()) as $item)
    @if($item->kind === 'event')
        @php
            $event = $item->event;
            $start = $event->start_date
                ? \Carbon\Carbon::parse($event->start_date, 'UTC')->setTimezone($feedLocalTz)
                : null;
            $end = $event->end_date
                ? \Carbon\Carbon::parse($event->end_date, 'UTC')->setTimezone($feedLocalTz)
                : null;
            $authorName = optional($event->added_by)->name ?? 'Admin';
            $authorInitials = strtoupper(substr(preg_replace('/\s+/', '', $authorName), 0, 2));
            $goingCount = (int) ($event->event_reg_members_count ?? 0);
            $attendees = $event->event_reg_members ?? collect();
            $isOnline = $event->session_format === 'online';
            $hostName = optional($event->hostMember)->full_name
                ?: optional($event->hostCompany)->name
                ?: $authorName;
        @endphp
        <!-- EVENT PREVIEW POST -->
        <div class="rc-card post event" data-type="events">
            <div class="btns">
                <div class="action_btn" data-tooltip="Edit">
                    <a href="javascript:void(0)" onclick="editCommunityEvent({{ $event->id }})">
                        <i class="fi fi-rr-pencil"></i>
                    </a>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void(0)" onclick="deleteCommunityEvent({{ $event->id }}, this)">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
            <div class="flex-item">
                <div class="left">
                    {{ $authorInitials }}
                </div>
                <div class="right">
                    <span class="bold-line-sm">{{ $authorName }}</span>
                    <span class="gen-badge dark-blue ms-1">Admin</span>
                    <div class="icon-text mt-0">
                        <span class="item">
                            <i class="fi fi-rr-clock"></i>
                            {{ $event->created_at ? utc_to_ltz($event->created_at, $feedDateFormat, $feedLocalTz) : '—' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="event-body">
                <div class="event-date-box">
                    <div class="event-month">{{ $start ? $start->format('M') : '—' }}</div>
                    <div class="event-day">{{ $start ? $start->format('d') : '—' }}</div>
                    <div class="event-weekday">{{ $start ? $start->format('D') : '—' }}</div>
                </div>
                <div class="event-info">
                    <div class="bold-line">{{ $event->title }}</div>
                    <div class="icon-text mt-0 mb-3">
                        <span class="gen-badge {{ $isOnline ? 'orange' : 'green' }}">{{ $isOnline ? 'Online' : 'In Person' }}</span>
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
                            <i class="fi {{ $isOnline ? 'fi-rr-computer' : 'fi-rr-marker' }}"></i>
                            {{ $isOnline ? ($event->venue_session_link ? 'Zoom (link on RSVP)' : 'Online') : ($event->venue_name ?: 'Venue TBA') }}
                        </span>
                        <span class="item">
                            <i class="fi fi-rr-user"></i>
                            {{ $hostName }}
                        </span>
                    </div>
                    <div class="post-text">{!! nl2br(e($event->summary ?: strip_tags($event->description ?? ''))) !!}</div>
                </div>
            </div>
            <div class="post-actions">
                <div class="inner">
                    <div class="event-attendees">
                        @forelse($attendees->take(4) as $i => $reg)
                            @php
                                $m = $reg->member;
                                $ini = $m ? $m->initials : 'NA';
                                $color = $avatarColors[$i % count($avatarColors)];
                            @endphp
                            <div class="attendee-av {{ $color }}">{{ $ini }}</div>
                        @empty
                            <div class="attendee-av person-av--navy">—</div>
                        @endforelse
                    </div>
                    <span class="event-rsvp-count">+{{ max(0, $goingCount) }} going</span>
                    <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> Register</button>
                </div>
            </div>
        </div>
    @else
        @php
            $post = $item->post;
            $author = $post->member;
            $authorName = $author
                ? $author->full_name
                : (optional($post->createdBy)->name ?? 'Admin');
            $authorInitials = $author
                ? $author->initials
                : strtoupper(substr(preg_replace('/\s+/', '', $authorName), 0, 2));
            $hasPhoto = $author && !empty($author->profile_photo);
            $roleBadge = ['label' => 'Admin', 'class' => 'dark-blue'];
            if ($author) {
                if (in_array($author->id, $advisorIds, true) || (int) $community->advisor_id === (int) $author->id) {
                    $roleBadge = ['label' => 'Advisor', 'class' => 'dark-blue'];
                } elseif ((int) $community->ambassador_id === (int) $author->id) {
                    $roleBadge = ['label' => 'Ambassador', 'class' => 'red'];
                } elseif ((int) $community->secretary_id === (int) $author->id) {
                    $roleBadge = ['label' => 'Secretary', 'class' => ''];
                } else {
                    $roleBadge = ['label' => 'Member', 'class' => ''];
                }
            }
            $commentId = 'c' . $post->id;
            $likedByMe = in_array($post->id, ($likedPostIds ?? []), true);
            $likedModalUrl = route('admin.modal-get', [
                'name' => 'community_post_liked',
                'id' => $post->id,
            ]);
            $editPostType = strtolower(trim((string) $post->type));
            if (in_array($editPostType, ['resourse', 'resources'], true)) {
                $editPostType = 'resource';
            }
            if (!in_array($editPostType, ['post', 'resource'], true)) {
                $editPostType = 'post';
            }
            $editPostPayload = [
                'id' => (int) $post->id,
                'type' => $editPostType,
                'title' => (string) ($post->title ?? ''),
                'body' => (string) ($post->body ?? ''),
                'link_url' => (string) ($post->link_url ?? ''),
                'is_pinned' => (int) ((bool) $post->is_pinned),
                'has_image' => !empty($post->image),
            ];
        @endphp

        @if($item->kind === 'resource')
            <!-- RESOURCE POST -->
            <div class="rc-card post" data-type="resources">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload))'>
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void(0)" onclick="deleteCommunityPost({{ $post->id }}, this)">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="flex-item">
                    <div class="left">
                        @if($hasPhoto)
                            <img src="{{ tmp_aws_media($author->profile_photo) }}" class="img-fluid" alt="Profile">
                        @else
                            {{ $authorInitials }}
                        @endif
                    </div>
                    <div class="right">
                        <span class="bold-line-sm">{{ $authorName }}</span>
                        <span class="gen-badge {{ $roleBadge['class'] }} ms-1">{{ $roleBadge['label'] }}</span>
                        <div class="icon-text mt-0">
                            <span class="item">
                                <i class="fi fi-rr-clock"></i>
                                {{ $post->created_at ? utc_to_ltz($post->created_at, $feedDateFormat, $feedLocalTz) : '—' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="post-body">
                    @if($post->title)
                      <div class="bold-line">📚 {{ $post->title }}</div>
                    @endif
                    @if($post->body)
                        <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                    @endif
                    @if($post->image)
                        <div class="mt-2">
                            <img src="{{ tmp_aws_media($post->image) }}" class="img-fluid" alt="Post image">
                        </div>
                    @endif
                    <div class="resource-link-block">
                        <div class="resource-link-icon">📄</div>
                        <div>
                            <div class="bold-line-sm">{{ $post->link_title ?: ($post->link_url ?: $post->title) }}</div>
                            @if($post->link_meta)
                                <div class="resource-link-meta">{{ $post->link_meta }}</div>
                            @endif
                        </div>
                        @if($post->link_url)
                            <a href="{{ $post->link_url }}" class="btn-rc-light-sm" target="_blank" rel="noopener noreferrer">Open →</a>
                        @endif
                    </div>
                    <div class="resource-link-block post-responded-block" data-post-id="{{ $post->id }}" @if((int)$post->comments_count < 1) style="display:none" @endif>
                        <span class="text-info post-responded-count" data-post-id="{{ $post->id }}" role="button" tabindex="0" onclick="toggleComments('{{ $commentId }}')">{{ (int)$post->comments_count }} {{ (int)$post->comments_count === 1 ? 'person' : 'people' }}</span> have responded to this discussion
                    </div>
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi {{ $likedByMe ? 'fi-sr-heart' : 'fi-rr-heart' }}"></i> <span class="post-like-count" @if((int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <button type="button" class="post-act-btn {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif><i class="fi fi-rr-heart"></i> <span class="post-like-count">{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        {{-- <div class="post-act-sep"></div>
                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                    </div>
                    @include('research_cafe.cafe_admin.sub_contents.partials.community_post_comment_thread', [
                        'commentId' => $commentId,
                        'post' => $post,
                        'community' => $community,
                        'adminUser' => $adminUser ?? auth('admin')->user(),
                        'feedLocalTz' => $feedLocalTz,
                        'feedDateFormat' => $feedDateFormat,
                    ])
                </div>
            </div>
        @elseif($item->kind === 'announcement')
            <!-- POST: Pinned announcement -->
            <div class="rc-card post" data-type="announcements">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload))'>
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void(0)" onclick="deleteCommunityPost({{ $post->id }}, this)">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="flex-item">
                    <div class="left">
                        @if($hasPhoto)
                            <img src="{{ tmp_aws_media($author->profile_photo) }}" class="img-fluid" alt="Profile">
                        @else
                            {{ $authorInitials }}
                        @endif
                    </div>
                    <div class="right">
                        <span class="bold-line-sm">{{ $authorName }}</span>
                        <span class="gen-badge {{ $roleBadge['class'] }} ms-1">{{ $roleBadge['label'] }}</span>
                        <span class="gen-badge orange ms-1">
                            <i class="fi fi-rr-thumbtack"></i>
                            Pinned
                        </span>
                        <div class="icon-text mt-0">
                            <span class="item">
                                <i class="fi fi-rr-clock"></i>
                                {{ $post->created_at ? utc_to_ltz($post->created_at, $feedDateFormat, $feedLocalTz) : '—' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="post-body">
                    @if($post->title)
                        <div class="bold-line">📣 {{ $post->title }}</div>
                    @endif
                    @if($post->body)
                        <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                    @endif
                    @if($post->image)
                        <div class="mt-2">
                            <img src="{{ tmp_aws_media($post->image) }}" class="img-fluid" alt="Post image">
                        </div>
                    @endif
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi {{ $likedByMe ? 'fi-sr-heart' : 'fi-rr-heart' }}"></i> <span class="post-like-count" @if((int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <button type="button" class="post-act-btn {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif><i class="fi fi-rr-heart"></i> <span class="post-like-count">{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        {{-- <div class="post-act-sep"></div>
                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                    </div>
                    @include('research_cafe.cafe_admin.sub_contents.partials.community_post_comment_thread', [
                        'commentId' => $commentId,
                        'post' => $post,
                        'community' => $community,
                        'adminUser' => $adminUser ?? auth('admin')->user(),
                        'feedLocalTz' => $feedLocalTz,
                        'feedDateFormat' => $feedDateFormat,
                    ])
                </div>
            </div>
        @elseif($item->kind === 'post')
            <!-- REGULAR POST -->
            <div class="rc-card post" data-type="posts">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload))'>
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void(0)" onclick="deleteCommunityPost({{ $post->id }}, this)">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="flex-item">
                    <div class="left">
                        @if($hasPhoto)
                            <img src="{{ tmp_aws_media($author->profile_photo) }}" class="img-fluid" alt="Profile">
                        @else
                            {{ $authorInitials }}
                        @endif
                    </div>
                    <div class="right">
                        <span class="bold-line-sm">{{ $authorName }}</span>
                        <span class="gen-badge {{ $roleBadge['class'] }} ms-1">{{ $roleBadge['label'] }}</span>
                        <div class="icon-text mt-0">
                            <span class="item">
                                <i class="fi fi-rr-clock"></i>
                                {{ $post->created_at ? utc_to_ltz($post->created_at, $feedDateFormat, $feedLocalTz) : '—' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="post-body">
                    @if($post->title)
                        <div class="bold-line">{{ $post->title }}</div>
                    @endif
                    @if($post->body)
                        <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                    @endif
                    @if($post->image)
                        <div class="mt-2">
                            <img src="{{ tmp_aws_media($post->image) }}" class="img-fluid" alt="Post image">
                        </div>
                    @endif
                    <div class="resource-link-block post-responded-block" data-post-id="{{ $post->id }}" @if((int)$post->comments_count < 1) style="display:none" @endif>
                        <span class="text-info post-responded-count" data-post-id="{{ $post->id }}" role="button" tabindex="0" onclick="toggleComments('{{ $commentId }}')">{{ (int)$post->comments_count }} {{ (int)$post->comments_count === 1 ? 'person' : 'people' }}</span> have responded to this discussion
                    </div>
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi {{ $likedByMe ? 'fi-sr-heart' : 'fi-rr-heart' }}"></i> <span class="post-like-count" @if((int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <button type="button" class="post-act-btn {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif><i class="fi fi-rr-heart"></i> <span class="post-like-count">{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        {{-- <div class="post-act-sep"></div>
                        <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
                        <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
                    </div>
                    @include('research_cafe.cafe_admin.sub_contents.partials.community_post_comment_thread', [
                        'commentId' => $commentId,
                        'post' => $post,
                        'community' => $community,
                        'adminUser' => $adminUser ?? auth('admin')->user(),
                        'feedLocalTz' => $feedLocalTz,
                        'feedDateFormat' => $feedDateFormat,
                    ])
                </div>
            </div>
        @endif
    @endif
@empty
    <div class="rc-card mb-4">
        <p class="light-text text-danger mb-0">No feed items yet.</p>
    </div>
@endforelse

<script>
    $(function () {
        var $form = $('#composeBox');
        var community_id = "{{ $community->id }}";
        var storeAction = $form.attr('data-store-action') || $form.attr('action');
        var updateAction = $form.attr('data-update-action');

        window.filterFeed = function (type, btn) {
            document.querySelectorAll('.feed-filter .filter-chip').forEach(function (b) {
                b.classList.remove('act');
            });
            if (btn) btn.classList.add('act');
            document.querySelectorAll('#feedContainer .rc-card.post[data-type]').forEach(function (card) {
                card.style.display = (type === 'all' || card.getAttribute('data-type') === type) ? '' : 'none';
            });
        };

        window.editCommunityPost = function (payload) {
            if (!payload || !payload.id) return;

            var type = payload.type === 'resource' ? 'resource' : 'post';
            $('#composePostId').val(payload.id);
            $('#composeType').val(type);
            $('#composeTitle').val(payload.title || '');
            $('#composeBody').val(payload.body || '');
            $('#composeLinkUrl').val(payload.link_url || '');
            $('#composeFile').val('');
            $('#fileText').text(payload.has_image ? 'Current photo kept (choose new to replace)' : '');
            $('#composePinCheck').prop('checked', type === 'post' && !!payload.is_pinned);
            $('#composeIsPinned').val(type === 'post' && payload.is_pinned ? 1 : 0);

            $form.find('.ctype-tab').removeClass('act');
            $form.find('.ctype-tab[data-type="' + type + '"]').addClass('act');
            if (type === 'resource') {
                $('#composeLinkField').show();
                $('#composePinWrap').hide();
            } else {
                $('#composeLinkField').toggle(!!payload.link_url);
                $('#composePinWrap').show();
            }

            $form.attr('action', updateAction);
            $form.find('.compose-submit').html('<i class="fi fi-rr-check me-1"></i> Update');
            $form.find('.ctype-tab').prop('disabled', true).css('pointer-events', 'none');

            if (typeof openCompose === 'function') {
                openCompose();
            } else {
                $('#composeExpanded').addClass('open');
                $form.addClass('focused');
            }

            var composeBox = document.getElementById('composeBox');
            if (composeBox && typeof composeBox.scrollIntoView === 'function') {
                composeBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        };

        $('#composePinCheck').off('change.composePin').on('change.composePin', function () {
            $('#composeIsPinned').val(this.checked ? 1 : 0);
        });

        $('#composeAddLinkBtn').off('click.composeLink').on('click.composeLink', function (e) {
            e.preventDefault();
            var $field = $('#composeLinkField');
            $field.toggle();
            if ($field.is(':visible')) {
                $('#composeLinkUrl').focus();
            }
        });

        $('#composeCancelBtn').off('click.composeCancel').on('click.composeCancel', function () {
            resetComposeCreateForm();
        });

        $form.off('submit.composeCreate').on('submit.composeCreate', function (e) {
            e.preventDefault();
            var isEdit = !!$('#composePostId').val();
            var activeType = $form.find('.ctype-tab.act').attr('data-type') || 'post';
            if (activeType !== 'post' && activeType !== 'resource') {
                activeType = 'post';
            }
            $('#composeType').val(activeType);
            $('#composeIsPinned').val($('#composePinCheck').is(':checked') && activeType === 'post' ? 1 : 0);
            if (isEdit) {
                $form.attr('action', updateAction);
            } else {
                $form.attr('action', storeAction);
            }
            ajax_form($(this), function () {
                resetComposeCreateForm();
                if (typeof loadedCommunityTabs !== 'undefined') {
                    delete loadedCommunityTabs['feed_' + community_id];
                }
                if (typeof loadCommunityTab === 'function') {
                    loadCommunityTab('feed', community_id, true);
                }
            });
        });

        function resetComposeCreateForm() {
            $('#composePostId').val('');
            $('#composeType').val('post');
            $('#composeIsPinned').val('0');
            $('#composePinCheck').prop('checked', false);
            $('#composeTitle').val('');
            $('#composeBody').val('');
            $('#composeLinkUrl').val('');
            $('#composeFile').val('');
            $('#fileText').text('');
            $form.attr('action', storeAction);
            $form.find('.ctype-tab').prop('disabled', false).css('pointer-events', '');
            $form.find('.ctype-tab').removeClass('act');
            $form.find('.ctype-tab[data-type="post"]').addClass('act');
            $('#composeLinkField').hide();
            $('#composePinWrap').show();
            $form.find('.compose-submit').html('<i class="fi fi-rr-paper-plane me-1"></i> Post');
            $('#composeExpanded').removeClass('open');
            $form.removeClass('focused');
        }
    });
</script>
