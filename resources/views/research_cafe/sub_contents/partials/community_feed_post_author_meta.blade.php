@if($isOfficialAuthor)
    <div class="event-post-meta">
        <span class="bold-line-sm">{{ $authorName }}</span>
        <span class="ms-1">{{ $roleBadge['label'] }}</span>
    </div>
    <span class="item event-post-meta-time">
        <i class="fi fi-rr-clock"></i>
        {{ $postCreatedAt ? utc_to_ltz($postCreatedAt, $feedDateFormat, $feedLocalTz) : '—' }}
    </span>
@else
    <div class="event-post-meta">
        <span class="bold-line-sm">{{ $authorName }}</span>
        <span class="item event-post-meta-time">
            <i class="fi fi-rr-clock"></i>
            {{ $postCreatedAt ? utc_to_ltz($postCreatedAt, $feedDateFormat, $feedLocalTz) : '—' }}
        </span>
    </div>
    <span class="">{{ $roleBadge['label'] }}</span>
@endif
