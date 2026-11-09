<div class="tab-header">
    <div>
        <div class="sec-label">Community Members</div>
        <div class="light-text mt-0">{{ $community->groupMembers->count() }} members across the United Kingdom</div>
    </div>
    <input class="members-search" placeholder="Search members…"/>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-star"></i>
        </div>
        <span class="card-title-rc">Community Leadership</span>
    </div>
    <div class="flex-item-list mt-4">
        @php
            $leaderAdvisors = ($community->advisors && $community->advisors->isNotEmpty())
                ? $community->advisors->pluck('advisor')->filter()
                : collect($community->advisor ? [$community->advisor] : []);
        @endphp
        @foreach($leaderAdvisors as $leaderAdvisor)
            @php
                $hasPhoto = !empty($leaderAdvisor->profile_photo);
            @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr($leaderAdvisor->first_name ?? '', 0, 1) . substr($leaderAdvisor->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media($leaderAdvisor->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">
                        <a href="{{ '#' }}">
                            {{ $leaderAdvisor->first_name ?? ''}} {{ $leaderAdvisor->last_name ?? ''}}
                        </a>
                    </div>
                    <div class="light-text mt-0">{{ $leaderAdvisor->designation ?? ''}} · {{ $leaderAdvisor->university ?? ''}}</div>
                </div>
                <span class="gen-badge dark-blue">Advisor</span>
            </div>
        @endforeach

        @if(!empty($community->ambassador_id) && $community->ambassador)
                @php
                    $hasPhoto = !empty($community->ambassador->profile_photo);
                @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->ambassador)->first_name ?? '', 0, 1) . substr(optional($community->ambassador)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->ambassador)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">
                        <a href="{{ '#' }}">
                            {{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}
                        </a>
                    </div>
                    <div class="light-text mt-0">{{ optional($community->ambassador)->designation ?? ''}} · {{ optional($community->ambassador)->university ?? ''}}</div>
                </div>
            <span class="gen-badge red">Ambassador</span>
            </div>
        @endif

        @if(!empty($community->secretary_id) && $community->secretary)
                @php
                    $hasPhoto = !empty($community->secretary->profile_photo);
                @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->secretary)->first_name ?? '', 0, 1) . substr(optional($community->secretary)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->secretary)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">
                        <a href="{{ '#' }}">
                            {{ optional($community->secretary)->first_name ?? ''}} {{ optional($community->secretary)->last_name ?? ''}}
                        </a>
                    </div>
                    <div class="light-text mt-0">{{ optional($community->secretary)->designation ?? ''}} · {{ optional($community->secretary)->university ?? ''}}</div>
                </div>
            <span class="gen-badge">Secretary</span>
            </div>
        @endif

    </div>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-users"></i>
        </div>
        <span class="card-title-rc">Members</span>
    </div>
    <div class="row mt-3 member-list">
        @forelse($community->groupMembers as $groupMember)
            @php
                $member = $groupMember->member;
            @endphp
            @continue(!$member)
            <div class="col-md-6 mb-3">
                <div class="flex-item">
                    @php $hasPhoto = !empty($member->profile_photo); @endphp
                    <div class="left">
                        <span class="{{ $hasPhoto ? 'd-none' : '' }}">{{ $member->initials }}</span>
                        <img src="{{ tmp_aws_media($member->profile_photo) }}"
                            class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}" alt="Profile">
                    </div>
                    <div class="right">
                        <div class="bold-line-sm">
                            <a href="{{ '#' }}">
                                {{ $member->full_name }}
                            </a>
                        </div>
                        @php
                            $levelMap = [
                                1 => 'Student',
                                2 => 'PhD Applicant',
                                3 => 'PhD Student',
                                4 => 'Postdoctoral Researcher',
                                5 => 'Academic Faculty',
                                6 => 'Research Professional',
                            ];
                        @endphp
                        <div class="light-text mt-0">{{ $levelMap[$member->current_level] ?? '' }}</div>
                        <div class="icon-text mt-0">
                            <span class="item">
                                Joined: {{ optional($groupMember->joined_at ?? $groupMember->approved_at)->format('d M Y') ?? '—' }}
                            </span>
                        </div>
                    </div>
                    @php
                        $memberViewer = $cafeUser ?? auth('researchcafe')->user();
                        $canBlockMember = community_member_can_lead($memberViewer, $community);
                        $canRemoveMember = community_member_is_ambassador($memberViewer, $community);
                        $isSelf = $memberViewer && (int) $member->id === (int) $memberViewer->id;
                    @endphp
                    @if(($groupMember->is_blocked) || ((!$isSelf) && ($canBlockMember || $canRemoveMember)))
                    <div class="d-flex">
                        @if($groupMember->is_blocked)
                            <span class="gen-badge red me-1">Blocked</span>
                        @endif
                        @if($canBlockMember && !$isSelf)
                        <div class="action_btn block-member-btn" data-tooltip="{{ $groupMember->is_blocked ? 'Unblock' : 'Block' }}" data-id="{{ $groupMember->id }}" data-blocked="{{ $groupMember->is_blocked ? 1 : 0 }}">
                            <a href="javascript:void(0)">
                                <i class="fi {{ $groupMember->is_blocked ? 'fi-rr-unlock' : 'fi-rr-user-forbidden' }}"></i>
                            </a>
                        </div>
                        @endif
                        @if($canRemoveMember && !$isSelf)
                        <div class="action_btn delete-member-btn" data-tooltip="Remove" data-id="{{ $groupMember->id }}">
                            <a href="javascript:void(0)">
                                <i class="fi fi-rr-trash"></i>
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="light-text text-danger">No approved members yet.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
    $(function(){
        var community_id = "{{ $community->id }}";

        $('.block-member-btn').on('click', function(){
            var id = $(this).attr('data-id');
            var blocked = $(this).attr('data-blocked') === '1' ? 0 : 1;
            var form_data = {
                _token: "{{ csrf_token() }}",
                id: id,
                blocked: blocked,
            };
            swal({
                title: "Are you sure?",
                text: blocked ? "You want to block this member." : "You want to unblock this member.",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('ajax-post', ['name'=>'community_member_block']) }}", form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                           fetch_sub_content(
                            '#memberContainer',
                                "{!! route('cafe.sub-content', ['name'=>'community_member_tab_section']) !!}"+ "?community_id=" + community_id,
                            );
                        }, 800);
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        $('.delete-member-btn').on('click', function(){
            var id = $(this).attr('data-id');
            var form_data = {
                _token: "{{ csrf_token() }}",
                id: id,
            };
            swal({
                title: "Are you sure?",
                text: "This member will be removed from the community.",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('ajax-post', ['name'=>'community_member_delete']) }}", form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                           fetch_sub_content(
                            '#memberContainer',
                                "{!! route('cafe.sub-content', ['name'=>'community_member_tab_section']) !!}"+ "?community_id=" + community_id,
                            );
                            var nextMembers = Math.max(0, getCommunityTabBadgeCount('#membersCount') - 1);
                            setCommunityTabBadge('#membersCount', nextMembers);
                        }, 800);
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

    });
</script>
