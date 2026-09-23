@php
    $likesCount = (int) ($post->likes_count ?? 0);
    $commentsCount = (int) ($post->comments_count ?? 0);
    // Right summary: hidden when 0; when >= 1 show filled heart + "N Member(s)"
    $showLikesSummary = $likesCount > 0;
    $membersLabel = \Str::plural('Member', $likesCount);
    $likedByModal = !empty($likedByModal);
@endphp
<div class="inner post-actions-row">
    <div class="post-act-left">
        <button type="button" class="post-act-btn post-like-btn {{ $likedByMe ? 'liked' : '' }}" data-post-id="{{ $post->id }}" onclick="toggleLike(this)">
            <i class="fi {{ $likedByMe ? 'fi-sr-heart' : 'fi-rr-heart' }} post-like-icon"></i>
            <span class="post-like-label">{{ $likedByMe ? 'Liked it.' : 'Like it' }}</span>
        </button>
        <div class="post-act-sep post-comment-sep" data-post-id="{{ $post->id }}" @if($commentsCount < 1) style="display:none" @endif></div>
        <button type="button" class="post-act-btn post-comment-btn" data-post-id="{{ $post->id }}" onclick="toggleComments('{{ $commentId }}')" @if($commentsCount < 1) style="display:none" @endif>
            <i class="fi fi-rr-comment"></i>
            <span class="post-comment-count">{{ $commentsCount > 0 ? $commentsCount : '' }}</span>
        </button>
    </div>
    @if($likedByModal)
        <button type="button"
            class="post-liked-by-summary post-act-ml {{ $likesCount > 0 ? 'open_modal_page' : '' }}"
            data-post-id="{{ $post->id }}"
            data-url="{{ $likedModalUrl }}"
            data-title="LIKED BY"
            title="Liked by"
            @if(!$showLikesSummary) style="display:none" @endif
        >
            <i class="fi fi-sr-heart post-liked-by-heart"></i>
            <span class="post-liked-by-count">{{ $showLikesSummary ? $likesCount : '' }}</span>
            <span class="post-liked-by-members-label">{{ $membersLabel }}</span>
        </button>
    @else
        {{-- Member portal: display only — no open_modal_page, no click popup --}}
        <span class="post-liked-by-summary post-liked-by-summary--static post-act-ml" data-post-id="{{ $post->id }}" @if(!$showLikesSummary) style="display:none" @endif>
            <i class="fi fi-sr-heart post-liked-by-heart"></i>
            <span class="post-liked-by-count">{{ $showLikesSummary ? $likesCount : '' }}</span>
            <span class="post-liked-by-members-label">{{ $membersLabel }}</span>
        </span>
    @endif
</div>
