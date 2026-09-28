@php
    $commenterAdmin = $comment->admin;
    $commenterMember = $comment->member;
    if ($commenterMember) {
        $cName = $commenterMember->full_name;
        $cInitials = $commenterMember->initials;
        $cPhoto = $commenterMember->profile_photo ?? null;
        $cRole = 'Member';
    } elseif ($commenterAdmin) {
        $cName = $commenterAdmin->name ?? 'Admin';
        $adminNameParts = preg_split('/\s+/', trim((string) $cName), -1, PREG_SPLIT_NO_EMPTY) ?: ['A'];
        $cInitials = name_initials($adminNameParts[0], $adminNameParts[count($adminNameParts) - 1]);
        $cPhoto = $commenterAdmin->attachment_id ?? null;
        $cRole = 'Admin';
        if ($community) {
            $advisorIds = ($community->advisors && $community->advisors->isNotEmpty())
                ? $community->advisors->pluck('advisor_id')->filter()->map(fn ($id) => (int) $id)->all()
                : array_filter([(int) ($community->advisor_id ?? 0)]);
            if (in_array((int) $commenterAdmin->id, $advisorIds, true) || (int) $community->advisor_id === (int) $commenterAdmin->id) {
                $cRole = 'Advisor';
            } elseif ((int) $community->ambassador_id === (int) $commenterAdmin->id) {
                $cRole = 'Ambassador';
            } elseif ((int) $community->secretary_id === (int) $commenterAdmin->id) {
                $cRole = 'Secretary';
            }
        }
    } else {
        $cName = 'Unknown';
        $cInitials = 'NA';
        $cPhoto = null;
        $cRole = '';
    }
    $canManage = $adminUser && $comment->admin_id && (int) $comment->admin_id === (int) $adminUser->id;
@endphp
<div class="comment-row" data-comment-id="{{ $comment->id }}">
    <div class="comment-av">
        @if($cPhoto)
            <img src="{{ tmp_aws_media($cPhoto) }}" class="img-fluid" alt="User">
        @else
            {{ $cInitials }}
        @endif
    </div>
    <div class="comment-bubble">
        <div class="comment-author">
            {{ $cName }}
            @if($cRole)
                <span class="role-member">{{ $cRole }}</span>
            @endif
            <span class="light-text">{{ $comment->created_at ? utc_to_ltz($comment->created_at, $feedDateFormat, $feedLocalTz) : '—' }}</span>
        </div>
        <div class="comment-text">{{ $comment->body }}</div>
        <div class="comment-edit-wrap" style="display:none;">
            <input type="text" class="form-control comment-edit-input" value="{{ $comment->body }}" maxlength="2000">
            <div class="mt-1">
                <button type="button" class="btn btn-outline btn-sm" onclick="saveCommentEdit(this)">Save</button>
                <button type="button" class="btn btn-outline btn-sm" onclick="cancelCommentEdit(this)">Cancel</button>
            </div>
        </div>
    </div>
    @if($canManage)
        <div class="btns">
            <div class="action_btn" data-tooltip="Edit">
                <a href="javascript:void(0)" onclick="startCommentEdit(this)">
                    <i class="fi fi-rr-pencil"></i>
                </a>
            </div>
            <div class="action_btn" data-tooltip="Delete">
                <a href="javascript:void(0)" onclick="deleteComment(this)">
                    <i class="fi fi-rr-trash"></i>
                </a>
            </div>
        </div>
    @endif
</div>
