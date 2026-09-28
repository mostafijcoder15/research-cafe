@php
    $threadAdmin = $adminUser ?? auth('admin')->user();
    $threadNameParts = preg_split('/\s+/', trim((string) ($threadAdmin->name ?? 'A')), -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
    $threadInitials = name_initials($threadNameParts[0], $threadNameParts[count($threadNameParts) - 1]);
    $threadPhotoId = $threadAdmin->attachment_id ?? null;
    $threadPhotoUrl = $threadPhotoId ? tmp_aws_media($threadPhotoId) : null;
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
        <div class="comment-input-av">
            @if($threadPhotoUrl)
                <img src="{{ $threadPhotoUrl }}" class="img-fluid" alt="{{ $threadAdmin->name ?? 'Profile' }}">
            @else
                {{ $threadInitials }}
            @endif
        </div>
        <input class="form-control comment-input" placeholder="Write a comment" maxlength="2000" onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(this);}"/>
        <button type="button" class="btn btn-outline" onclick="submitComment(this)">Post</button>
    </div>
</div>
