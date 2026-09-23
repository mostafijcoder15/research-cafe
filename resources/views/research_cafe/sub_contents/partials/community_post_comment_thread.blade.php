@php
    $threadUser = $cafeUser ?? auth('researchcafe')->user();
    $adminName = trim(($threadUser->first_name ?? '') . ' ' . ($threadUser->last_name ?? '')) ?: 'Member';
    $adminInitials = strtoupper(substr(preg_replace('/\s+/', '', $adminName), 0, 1)) ?: 'AD';
@endphp
<div class="comment-thread" id="{{ $commentId }}" data-post-id="{{ $post->id }}">
    <div class="comment-list" style="display:none;" data-collapsed="1">
        @foreach(($post->activeComments ?? []) as $comment)
            @include('research_cafe.sub_contents.partials.community_post_comment_row', [
                'comment' => $comment,
                'community' => $community,
                'cafeUser' => $cafeUser ?? null,
                'feedLocalTz' => $feedLocalTz,
                'feedDateFormat' => $feedDateFormat,
            ])
        @endforeach
    </div>
    <div class="comment-input-row">
        <div class="comment-input-av">{{ $adminInitials }}</div>
        <input class="form-control comment-input" placeholder="Write a comment…" maxlength="2000" onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(this);}"/>
        <button type="button" class="btn btn-outline" onclick="submitComment(this)">Post</button>
    </div>
</div>
