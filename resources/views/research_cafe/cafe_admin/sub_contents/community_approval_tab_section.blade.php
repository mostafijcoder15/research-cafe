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
    <div>
        <div class="bold-line">Approval Waiting Members</div>
        <div class="light-text">{{ $waitingMembers->count() }} members across the United Kingdom</div>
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
        @forelse($waitingMembers as $member)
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
                <div class="action-area" data-id="{{ $member->id }}">
                    <button class="gen-badge approve-btn approve-deny-btn" data-id="{{ $member->id }}" data-val="approve">Approve</button>
                    <button class="gen-badge deny-btn approve-deny-btn" data-id="{{ $member->id }}" data-val="deny">Deny</button>
                </div>
                 
            </div>
        @empty
            <p class="light-text">No members waiting for approval.</p>
        @endforelse
        {{-- <div class="flex-item">
            <div class="left">
                RM
            </div>
            <div class="right">
                <div class="bold-line-sm">Dr. Rachel Moore</div>
                <div class="light-text mt-0">Senior Research Fellow · University of Birmingham</div>
            </div>
            <!-- <span class="gen-badge dark-blue">Advisor</span> -->
            <div class="dropdown badge-drop">
                <div class="gen-badge dropdown-toggle red" data-bs-toggle="dropdown" aria-expanded="false">
                    Approve <i class="fi fi-rr-angle-small-down"></i>
                </div>
                <ul class="dropdown-menu att-drop-menu">
                    <li><a class="dropdown-item">Approve</a></li>
                    <li><a class="dropdown-item">Deny</a></li>
                </ul>
            </div>
        </div>
        <div class="flex-item">
            <div class="left">
                JM
            </div>
            <div class="right">
                <div class="bold-line-sm">Prof. James Miller</div>
                <div class="light-text mt-0">Academic Advisor · University of Oxford</div>
            </div>
            <div class="dropdown badge-drop">
                <div class="gen-badge dropdown-toggle red" data-bs-toggle="dropdown" aria-expanded="false">
                    Approve <i class="fi fi-rr-angle-small-down"></i>
                </div>
                <ul class="dropdown-menu att-drop-menu">
                    <li><a class="dropdown-item">Approve</a></li>
                    <li><a class="dropdown-item">Deny</a></li>
                </ul>
            </div>
        </div>
        <div class="flex-item">
            <div class="left">
                SR
            </div>
            <div class="right">
                <div class="bold-line-sm">Sara Reynolds</div>
                <div class="light-text mt-0">PhD Computational Biology, Year 1</div>
            </div>
            <div class="dropdown badge-drop">
                <div class="gen-badge dropdown-toggle red" data-bs-toggle="dropdown" aria-expanded="false">
                    Approve <i class="fi fi-rr-angle-small-down"></i>
                </div>
                <ul class="dropdown-menu att-drop-menu">
                    <li><a class="dropdown-item">Approve</a></li>
                    <li><a class="dropdown-item">Deny</a></li>
                </ul>
            </div>
        </div>
        <div class="flex-item">
            <div class="left">
                AK
            </div>
            <div class="right">
                <div class="bold-line-sm">Dr. Aisha Khan</div>
                <div class="light-text mt-0">Senior Lecturer · Aston University</div>
            </div>
            <div class="dropdown badge-drop">
                <div class="gen-badge dropdown-toggle red" data-bs-toggle="dropdown" aria-expanded="false">
                    Approve <i class="fi fi-rr-angle-small-down"></i>
                </div>
                <ul class="dropdown-menu att-drop-menu">
                    <li><a class="dropdown-item">Approve</a></li>
                    <li><a class="dropdown-item">Deny</a></li>
                </ul>
            </div>
        </div> --}}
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
                        }, 1500); // 1.5 seconds delay
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

    });
</script>
