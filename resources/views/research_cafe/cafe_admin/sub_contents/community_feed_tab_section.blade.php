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
>
    @csrf
    <input type="hidden" name="community_id" value="{{ $community->id }}">
    <input type="hidden" name="type" id="composeType" value="post">
    <input type="hidden" name="is_pinned" id="composeIsPinned" value="0">

    <div class="compose-head">
        @php
            $composeUser = $adminUser ?? auth('admin')->user();
            $composeNameParts = preg_split('/\s+/', trim((string) ($composeUser->name ?? 'A')), -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
            $composeInitials = name_initials($composeNameParts[0], $composeNameParts[count($composeNameParts) - 1]);
            $composePhotoId = $composeUser->attachment_id ?? null;
            $composePhotoUrl = $composePhotoId ? tmp_aws_media($composePhotoId) : null;
        @endphp
        <div class="compose-av">
            @if($composePhotoUrl)
                <img src="{{ $composePhotoUrl }}" class="img-fluid" alt="{{ $composeUser->name ?? 'Profile' }}">
            @else
                {{ $composeInitials }}
            @endif
        </div>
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
    <button type="button" class="filter-chip" onclick="filterFeed('posts',this)">Posts @if(($postsCount ?? 0) > 0)<span class="filter-count-badge">{{ $postsCount }}</span>@endif</button>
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
            $authorNameParts = preg_split('/\s+/', trim($authorName), -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
            $authorInitials = name_initials(
                $authorNameParts[0],
                $authorNameParts[count($authorNameParts) - 1]
            );
            $goingCount = (int) ($event->event_reg_members_count ?? 0);
            $attendees = $event->event_reg_members ?? collect();
            $isOnline = $event->session_format === 'online';
            $hostName = optional($event->hostMember)->full_name
                ?: optional($event->hostCompany)->name
                ?: $authorName;
            $isFreeEvent = ($event->admission_type ?? '') === 'free';
            $isEventRegistered = in_array((int) $event->id, ($bookedEventIds ?? []), true);
        @endphp
        <!-- EVENT PREVIEW POST -->
        <div class="rc-card post event" data-type="events" data-event-id="{{ $event->id }}">
            <div class="btns">
                <div class="action_btn" data-tooltip="Edit">
                    <a href="javascript:void(0)" onclick="editCommunityEvent({{ $event->id }}, this)">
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
                    <div class="event-post-meta">
                        <span class="bold-line-sm">{{ $authorName }}</span>
                        <span class="item event-post-meta-time">
                            <i class="fi fi-rr-clock"></i>
                            {{ $event->created_at ? utc_to_ltz($event->created_at, $feedDateFormat, $feedLocalTz) : '—' }}
                        </span> 
                    </div>
                    <span class="gen-badge dark-blue">Research Café Official</span>
                </div>
            </div>
            <div class="event-body">
                <div class="event-body-view">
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
                            <!-- <span class="item">
                                <i class="fi fi-rr-user"></i>
                                {{ $hostName }}
                            </span> -->
                        </div>
                        <div class="post-text">{!! nl2br(e($event->summary ?: strip_tags($event->description ?? ''))) !!}</div>
                    </div>
                </div>
                <div class="event-body-edit" style="display:none;"></div>
            </div>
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
                    <span class="event-rsvp-count" data-event-id="{{ $event->id }}">
                        @if($goingCount > 0)
                            +{{ $goingCount }} going
                        @else
                            No Registration
                        @endif
                    </span>
                    @if($isFreeEvent)
                        <button type="button"
                            class="btn gen_btn rsvp {{ $isEventRegistered ? 'going' : '' }}"
                            data-event-id="{{ $event->id }}"
                            data-admission-type="{{ $event->admission_type }}"
                            data-member-id="{{ $registerMemberId ?? '' }}"
                            onclick="registerCommunityEvent(this)"
                            @if($isEventRegistered) disabled @endif
                        >
                            @if($isEventRegistered)
                                <i class="fi fi-rr-check-circle"></i> Registered
                            @else
                                <i class="fi fi-rr-check"></i> Register
                            @endif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @else
        @php
            $post = $item->post;
            $author = $post->member;
            $authorName = $author
                ? $author->full_name
                : (optional($post->createdBy)->name ?? 'Research Café Official');
            $authorNameParts = preg_split('/\s+/', trim($authorName), -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
            $authorInitials = $author
                ? $author->initials
                : name_initials($authorNameParts[0], $authorNameParts[count($authorNameParts) - 1]);
            $hasPhoto = $author && !empty($author->profile_photo);
            $roleBadge = ['label' => 'Research Café Official', 'class' => 'dark-blue'];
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
            <div class="rc-card post" data-type="resources" data-post-id="{{ $post->id }}">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload), this)'>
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
                    <div class="post-body-view">
                        @if($post->title)
                          <div class="bold-line">📚 {{ $post->title }}</div>
                        @endif
                        @if($post->body)
                            <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                        @endif
                        @if($post->image)
                            <div class="mt-2 post-media">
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
                        <!-- <div class="resource-link-block post-responded-block" data-post-id="{{ $post->id }}" @if((int)$post->comments_count < 1) style="display:none" @endif>
                            <span class="text-info post-responded-count" data-post-id="{{ $post->id }}" role="button" tabindex="0" onclick="toggleComments('{{ $commentId }}')">{{ (int)$post->comments_count }} {{ (int)$post->comments_count === 1 ? 'person' : 'people' }}</span> have responded to this discussion
                        </div> -->
                    </div>
                    <div class="post-body-edit" style="display:none;"></div>
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi fi-rr-heart post-like-icon" @if($likedByMe) style="display:none" @endif></i><span class="post-like-count" @if(!$likedByMe || (int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        <button type="button" class="post-act-btn post-act-ml {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif title="Liked by"><i class="fi fi-sr-heart"></i></button>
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
            <div class="rc-card post" data-type="announcements" data-post-id="{{ $post->id }}">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload), this)'>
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
                    <div class="post-body-view">
                        @if($post->title)
                            <div class="bold-line">📣 {{ $post->title }}</div>
                        @endif
                        @if($post->body)
                            <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                        @endif
                        @if($post->image)
                            <div class="mt-2 post-media">
                                <img src="{{ tmp_aws_media($post->image) }}" class="img-fluid" alt="Post image">
                            </div>
                        @endif
                    </div>
                    <div class="post-body-edit" style="display:none;"></div>
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi fi-rr-heart post-like-icon" @if($likedByMe) style="display:none" @endif></i><span class="post-like-count" @if(!$likedByMe || (int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        <button type="button" class="post-act-btn post-act-ml {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif title="Liked by"><i class="fi fi-sr-heart"></i></button>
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
            <div class="rc-card post" data-type="posts" data-post-id="{{ $post->id }}">
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void(0)" onclick='editCommunityPost(@json($editPostPayload), this)'>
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
                    <div class="post-body-view">
                        @if($post->title)
                            <div class="bold-line">{{ $post->title }}</div>
                        @endif
                        @if($post->body)
                            <div class="post-text">{!! nl2br(e($post->body)) !!}</div>
                        @endif
                        @if($post->image)
                            <div class="mt-2 post-media">
                                <img src="{{ tmp_aws_media($post->image) }}" class="img-fluid" alt="Post image">
                            </div>
                        @endif
                        <!-- <div class="resource-link-block post-responded-block" data-post-id="{{ $post->id }}" @if((int)$post->comments_count < 1) style="display:none" @endif>
                            <span class="text-info post-responded-count" data-post-id="{{ $post->id }}" role="button" tabindex="0" onclick="toggleComments('{{ $commentId }}')">{{ (int)$post->comments_count }} {{ (int)$post->comments_count === 1 ? 'person' : 'people' }}</span> have responded to this discussion
                        </div> -->
                    </div>
                    <div class="post-body-edit" style="display:none;"></div>
                </div>
                <div class="post-actions">
                    <div class="inner">
                        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)"><i class="fi fi-rr-heart post-like-icon" @if($likedByMe) style="display:none" @endif></i><span class="post-like-count" @if(!$likedByMe || (int)$post->likes_count < 1) style="display:none" @endif>{{ (int)$post->likes_count > 0 ? (int)$post->likes_count : '' }}</span></button>
                        <div class="post-act-sep"></div>
                        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')"><i class="fi fi-rr-comment"></i> <span class="post-comment-count" @if((int)$post->comments_count < 1) style="display:none" @endif>{{ (int)$post->comments_count > 0 ? (int)$post->comments_count : '' }}</span></button>
                        <button type="button" class="post-act-btn post-act-ml {{ (int)$post->likes_count > 0 ? 'open_modal_page' : '' }} post-liked-by-btn" data-url="{{ $likedModalUrl }}" data-title="LIKED BY" data-post-id="{{ $post->id }}" @if((int)$post->likes_count < 1) style="display:none" @endif title="Liked by"><i class="fi fi-sr-heart"></i></button>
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

{{-- Shared inline edit form (moved into the active post card on Edit) --}}
<div id="inlinePostEditHolder" style="display:none;">
    <form
        class="compose-box focused post-inline-edit"
        id="inlinePostEditForm"
        method="post"
        enctype="multipart/form-data"
        action="{{ route('admin.ajax-post', ['name' => 'community_post_update']) }}"
    >
        @csrf
        <input type="hidden" name="community_id" value="{{ $community->id }}">
        <input type="hidden" name="post_id" id="inlineEditPostId" value="">
        <input type="hidden" name="type" id="inlineEditType" value="post">
        <input type="hidden" name="is_pinned" id="inlineEditIsPinned" value="0">

        <div class="compose-expanded open">
            <div class="compose-type-tabs">
                <button type="button" class="ctype-tab act" data-type="post" disabled style="pointer-events:none;"><i class="fi fi-rr-document"></i> Post</button>
                <button type="button" class="ctype-tab" data-type="resource" disabled style="pointer-events:none;"><i class="fi fi-rr-link"></i> Resource</button>
            </div>
            <input
                type="text"
                class="form-control mb-2"
                name="title"
                id="inlineEditTitle"
                placeholder="Title"
                autocomplete="off"
            >
            <textarea
                class="form-control"
                name="body"
                id="inlineEditBody"
                rows="4"
                placeholder="What would you like to share with the UK Community?"
            ></textarea>
            <div class="compose-toolbar post-inline-toolbar">
                <label class="compose-tool compose-tool-photo" for="inlineEditFile" id="inlineEditPhotoLabel" title="">
                    <i class="fi fi-rr-picture"></i>
                    <span class="compose-tool-label">Photo</span>
                    <span class="compose-tool-hint" id="inlineEditFileText"></span>
                </label>
                <input
                    type="file"
                    name="file"
                    id="inlineEditFile"
                    accept=".jpg,.png,.jpeg"
                    class="d-none"
                >
                <button type="button" class="compose-tool add-link" id="inlineEditAddLinkBtn">
                    <i class="fi fi-rr-link"></i> Link
                </button>
                <div class="compose-tool link-field p-0" id="inlineEditLinkField" style="display:none;">
                    <input type="text" class="form-control" name="link_url" id="inlineEditLinkUrl" placeholder="Enter link here">
                </div>
                <label class="compose-tool ms-2" id="inlineEditPinWrap" style="cursor:pointer;">
                    <input type="checkbox" id="inlineEditPinCheck" style="margin-right:4px;"> Pin (Announcement)
                </label>
                <div class="compose-toolbar-actions">
                    <button type="button" class="btn gen_btn_cl compose-cancel-btn" id="inlineEditCancelBtn" title="Cancel">
                        <i class="fi fi-rr-cross"></i>
                    </button>
                    <button type="submit" class="btn gen_btn compose-submit btn-submit">
                        <i class="fi fi-rr-check"></i>
                        <span>Update</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    $(function () {
        var $form = $('#composeBox');
        var community_id = "{{ $community->id }}";
        var $inlineForm = $('#inlinePostEditForm');
        var $inlineHolder = $('#inlinePostEditHolder');
        var $activeEditCard = null;

        window.filterFeed = function (type, btn) {
            document.querySelectorAll('.feed-filter .filter-chip').forEach(function (b) {
                b.classList.remove('act');
            });
            if (btn) btn.classList.add('act');
            document.querySelectorAll('#feedContainer .rc-card.post[data-type]').forEach(function (card) {
                card.style.display = (type === 'all' || card.getAttribute('data-type') === type) ? '' : 'none';
            });
        };

        function closeInlinePostEdit() {
            $inlineHolder.append($inlineForm);
            if ($activeEditCard && $activeEditCard.length) {
                $activeEditCard.find('.post-body-view').show();
                $activeEditCard.find('.post-body-edit').hide().empty();
            }
            resetInlineEditForm();
            $activeEditCard = null;
        }

        function resetInlineEditForm() {
            $('#inlineEditPostId').val('');
            $('#inlineEditType').val('post');
            $('#inlineEditIsPinned').val('0');
            $('#inlineEditPinCheck').prop('checked', false);
            $('#inlineEditTitle').val('');
            $('#inlineEditBody').val('');
            $('#inlineEditLinkUrl').val('');
            $('#inlineEditFile').val('');
            $('#inlineEditFileText').text('').removeClass('is-visible');
            $('#inlineEditPhotoLabel').attr('title', '').removeClass('has-existing');
            $('#inlineEditLinkField').hide();
            $('#inlineEditPinWrap').show();
            $inlineForm.find('.ctype-tab').removeClass('act');
            $inlineForm.find('.ctype-tab[data-type="post"]').addClass('act');
        }

        function setInlinePhotoHint(text, title, hasExisting) {
            var $hint = $('#inlineEditFileText');
            var $label = $('#inlineEditPhotoLabel');
            if (text) {
                $hint.text(text).addClass('is-visible');
            } else {
                $hint.text('').removeClass('is-visible');
            }
            $label.attr('title', title || '');
            $label.toggleClass('has-existing', !!hasExisting);
        }

        window.editCommunityPost = function (payload, btn) {
            if (!payload || !payload.id) return;

            var $card = $(btn).closest('.rc-card.post');
            if (!$card.length) return;

            if ($activeEditCard && $activeEditCard[0] === $card[0]) {
                return;
            }

            closeInlinePostEdit();

            var type = payload.type === 'resource' ? 'resource' : 'post';
            $('#inlineEditPostId').val(payload.id);
            $('#inlineEditType').val(type);
            $('#inlineEditTitle').val(payload.title || '');
            $('#inlineEditBody').val(payload.body || '');
            $('#inlineEditLinkUrl').val(payload.link_url || '');
            $('#inlineEditFile').val('');
            if (payload.has_image) {
                setInlinePhotoHint('Kept', 'Current photo will be kept. Choose a new file to replace it.', true);
            } else {
                setInlinePhotoHint('', 'Add a photo', false);
            }
            $('#inlineEditPinCheck').prop('checked', type === 'post' && !!payload.is_pinned);
            $('#inlineEditIsPinned').val(type === 'post' && payload.is_pinned ? 1 : 0);

            $inlineForm.find('.ctype-tab').removeClass('act');
            $inlineForm.find('.ctype-tab[data-type="' + type + '"]').addClass('act');
            if (type === 'resource') {
                $('#inlineEditLinkField').show();
                $('#inlineEditPinWrap').hide();
            } else {
                $('#inlineEditLinkField').toggle(!!payload.link_url);
                $('#inlineEditPinWrap').show();
            }

            var $editSlot = $card.find('.post-body-edit').first();
            $card.find('.post-body-view').hide();
            $editSlot.append($inlineForm).show();
            $activeEditCard = $card;

            setTimeout(function () {
                var titleEl = document.getElementById('inlineEditTitle');
                if (titleEl) titleEl.focus();
            }, 50);
        };

        $('#inlineEditPinCheck').off('change.inlinePin').on('change.inlinePin', function () {
            $('#inlineEditIsPinned').val(this.checked ? 1 : 0);
        });

        $('#inlineEditAddLinkBtn').off('click.inlineLink').on('click.inlineLink', function (e) {
            e.preventDefault();
            var $field = $('#inlineEditLinkField');
            $field.toggle();
            if ($field.is(':visible')) {
                $('#inlineEditLinkUrl').focus();
            }
        });

        $('#inlineEditFile').off('change.inlineFile').on('change.inlineFile', function () {
            var name = (this.files && this.files.length > 0) ? this.files[0].name : '';
            if (name) {
                setInlinePhotoHint(name, name, false);
            } else if ($('#inlineEditPhotoLabel').hasClass('has-existing')) {
                setInlinePhotoHint('Kept', 'Current photo will be kept. Choose a new file to replace it.', true);
            } else {
                setInlinePhotoHint('', 'Add a photo', false);
            }
        });

        $('#inlineEditCancelBtn').off('click.inlineCancel').on('click.inlineCancel', function () {
            closeInlinePostEdit();
        });

        $inlineForm.off('submit.inlineEdit').on('submit.inlineEdit', function (e) {
            e.preventDefault();
            var activeType = $inlineForm.find('.ctype-tab.act').attr('data-type') || 'post';
            if (activeType !== 'post' && activeType !== 'resource') {
                activeType = 'post';
            }
            $('#inlineEditType').val(activeType);
            $('#inlineEditIsPinned').val($('#inlineEditPinCheck').is(':checked') && activeType === 'post' ? 1 : 0);

            ajax_form($(this), function () {
                closeInlinePostEdit();
                if (typeof loadedCommunityTabs !== 'undefined') {
                    delete loadedCommunityTabs['feed_' + community_id];
                }
                if (typeof loadCommunityTab === 'function') {
                    loadCommunityTab('feed', community_id, true);
                }
            });
        });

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
            closeInlinePostEdit();
            var activeType = $form.find('.ctype-tab.act').attr('data-type') || 'post';
            if (activeType !== 'post' && activeType !== 'resource') {
                activeType = 'post';
            }
            $('#composeType').val(activeType);
            $('#composeIsPinned').val($('#composePinCheck').is(':checked') && activeType === 'post' ? 1 : 0);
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
            $('#composeType').val('post');
            $('#composeIsPinned').val('0');
            $('#composePinCheck').prop('checked', false);
            $('#composeTitle').val('');
            $('#composeBody').val('');
            $('#composeLinkUrl').val('');
            $('#composeFile').val('');
            $('#fileText').text('');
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
