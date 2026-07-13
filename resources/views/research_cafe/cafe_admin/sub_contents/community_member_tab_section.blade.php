<div class="tab-header">
    <div>
        <div class="bold-line">Community Members</div>
        <div class="light-text">1,247 members across the United Kingdom</div>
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
        @if(!empty($community->advisor_id) && $community->advisor)
            @php
                $hasPhoto = !empty($community->advisor->profile_photo);
            @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->advisor)->first_name ?? '', 0, 1) . substr(optional($community->advisor)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->advisor)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">{{ optional($community->advisor)->first_name ?? ''}} {{ optional($community->advisor)->last_name ?? ''}}</div>
                    <div class="light-text mt-0">{{ optional($community->advisor)->designation ?? ''}} · {{ optional($community->advisor)->university ?? ''}}</div>
                </div>
                <span class="gen-badge dark-blue">Advisor</span>
            </div>
        @endif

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
                    <div class="bold-line-sm">{{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}</div>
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
                    <div class="bold-line-sm">{{ optional($community->secretary)->first_name ?? ''}} {{ optional($community->secretary)->last_name ?? ''}}</div>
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

        @forelse($members as $member)
            <div class="col-md-6 mb-3">
                <div class="flex-item">
                    @php $hasPhoto = !empty($member->profile_photo); @endphp
                    <div class="left">
                        <span class="{{ $hasPhoto ? 'd-none' : '' }}">{{ $member->initials }}</span>
                        <img src="{{ tmp_aws_media($member->profile_photo) }}"
                            class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}" alt="Profile">
                    </div>
                    <div class="right">
                        <div class="bold-line-sm">{{ $member->full_name }}</div>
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
                        <div class="light-text mt-0">{{ $levelMap[$member->current_level] }}</div>
                        <div class="icon-text mt-0">
                            <span class="item">
                                Joined: {{ $member->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="action_btn delete-member-btn" data-tooltip="Delete" data-id="{{ $member->id }}">
                        <a href="javascript:void(0)">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="light-text">No approved members yet.</p>
            </div>
        @endforelse
        {{-- <div class="col-md-6 mb-3">
            <div class="flex-item">
                <div class="left">
                    AM
                </div>
                <div class="right">
                    <div class="bold-line-sm">Alex Murphy</div>
                    <div class="light-text mt-0">BSc Psychology</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="flex-item">
                <div class="left">
                    DW
                </div>
                <div class="right">
                    <div class="bold-line-sm">Daniel Wright</div>
                    <div class="light-text mt-0">PhD Economics</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="flex-item">
                <div class="left">
                    KL
                </div>
                <div class="right">
                    <div class="bold-line-sm">Kezia Lim</div>
                    <div class="light-text mt-0">MSc Neuroscience</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div> --}}
    </div>
</div>

<script>
    $(function(){
        var community_id = "{{ $community->id }}";

        $('.delete-member-btn').on('click', function(){
            var id = $(this).attr("data-id");

            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
            }
            swal({
                title: "Are you sure?",
                text: "You want to delete this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'community_member_delete']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        setTimeout(function(){
                           fetch_sub_content(
                            '#memberContainer',
                                "{!! route('admin.sub-content', ['name'=>'community_member_tab_section']) !!}"+ "?community_id=" + community_id,
                            );
                        }, 1500); // 1.5 seconds delay
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

    });
</script>
