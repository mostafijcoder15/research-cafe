<style>
    .approve-btn, .deny-btn {
        border: 1px solid;
        background: transparent;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        margin-left: 6px;
    }
    .approve-btn { border-color: #1D9E75; color: #0F6E56; }
    .deny-btn { border-color: #E24B4A; color: #A32D2D; }

    .status-approved { background: #EAF3DE; color: #27500A; padding: 5px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; }
    .status-denied   { background: #FCEBEB; color: #791F1F; padding: 5px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; }
</style>

<div class="tab-header">
    <!-- <div>
        <div class="bold-line">Approval Waiting Members</div>
        <div class="light-text">{{ $community->groupMembers->count() }} members waiting for approval</div>
    </div> -->
    <input class="members-search" placeholder="Search members…"/>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc with-sub">
        <div class="card-icon">
            <i class="fi fi-rr-star"></i>
        </div>
        <span class="card-title-rc">Approval Waiting Members</span>
        <span class="light-text">{{ $community->groupMembers->count() }} members waiting for approval</span>
    </div>
    <div class="flex-item-list mt-4">
        @forelse($community->groupMembers as $groupMember)
            @php
                $member = $groupMember->member;
            @endphp
            @continue(!$member)
            <div class="flex-item">
                @php
                    $hasPhoto = !empty($member->profile_photo);
                @endphp
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ $member->initials }}
                    </span>

                    <img
                    src="{{ tmp_aws_media($member->profile_photo)}}"
                    id="profilePreview"
                    class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                    alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">{{ $member->full_name }}</div>
                    <div class="light-text mt-0">{{ $member->designation }} · {{ $member->university }}</div>
                </div>
                <div class="action-area" data-id="{{ $groupMember->id }}"> 
                    <button class="gen-badge approve-btn approve-deny-btn" data-id="{{ $groupMember->id }}" data-val="1">Approve</button>
                    <button class="gen-badge deny-btn approve-deny-btn" data-id="{{ $groupMember->id }}" data-val="2">Deny</button>
                </div>
            </div>
        @empty
            <p class="light-text text-danger">No members waiting for approval.</p>
        @endforelse
    </div>
</div>

<script>
    $(function(){
        var community_id = "{{ $community->id }}";

        $('.approve-deny-btn').on('click', function(){
            var id = $(this).attr("data-id");
            var status = $(this).attr("data-val");
            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                status: status,
            }
            swal({
                title: "Are you sure?",
                text: "You want to change this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'community_member_approve']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                           fetch_sub_content(
                            '#approvalContainer',
                                "{!! route('admin.sub-content', ['name'=>'community_approval_tab_section']) !!}"+ "?community_id=" + community_id,
                            );
                            // Refresh tab badges after approve/deny
                            var waitingBadge = $('#approvalWaitingCount');
                            var membersBadge = $('#membersCount');
                            if (status == 1) {
                                waitingBadge.text(Math.max(0, parseInt(waitingBadge.text() || 0, 10) - 1));
                                membersBadge.text(parseInt(membersBadge.text() || 0, 10) + 1);
                            } else {
                                waitingBadge.text(Math.max(0, parseInt(waitingBadge.text() || 0, 10) - 1));
                            }
                        }, 1500); // 1.5 seconds delay
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

    });
</script>
