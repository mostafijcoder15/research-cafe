@php
    $threadAdmin = $adminUser ?? auth('admin')->user();
    $adminName = $threadAdmin->name ?? 'Admin';
    $adminInitials = strtoupper(substr(preg_replace('/\s+/', '', $adminName), 0, 2)) ?: 'AD';
@endphp
<div class="comment-thread" id="{{ $commentId }}" data-post-id="{{ $post->id }}">
    <div class="comment-list" style="display:none;" data-collapsed="1">
        @foreach(($post->activeComments ?? []) as $comment)
            @include('research_cafe.cafe_admin.sub_contents.partials.community_post_comment_row', [
                'comment' => $comment,
                'community' => $community,
                'adminUser' => $adminUser ?? null,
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
