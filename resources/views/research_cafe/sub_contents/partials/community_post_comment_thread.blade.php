@php
    $threadUser = $cafeUser ?? auth('researchcafe')->user();
    $threadPhoto = $threadUser->profile_photo ?? null;
    $threadInitials = $threadUser ? ($threadUser->initials ?: 'M') : 'M';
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
        <div class="comment-input-av">
            @if(!empty($threadPhoto))
                <img src="{{ tmp_aws_media($threadPhoto) }}" class="img-fluid" alt="User">
            @else
                {{ $threadInitials }}
            @endif
        </div>
        <input class="form-control comment-input" placeholder="Write a comment" maxlength="2000" onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(this);}"/>
        <button type="button" class="btn btn-outline" onclick="submitComment(this)">Post</button>
    </div>
</div>
