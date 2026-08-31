<style>
    .host-notes-tip {
        color: var(--primary, #50519e);
        cursor: help;
        font-size: 14px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
    }
    .host-agreement-warn {
        color: var(--warning, #d97706);
        cursor: help;
        font-size: 14px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
    }
    .tooltip-popup.wrap {
        white-space: pre-wrap;
        max-width: 280px;
        line-height: 1.4;
        text-align: left;
    }
</style>
<!-- ── MAIN ── -->
<div class="sec-label">All Hosts</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 25%;">Applicant</th>
                    <th>Role</th>
                    <th>Institution</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @if($registeredHostMember->count() > 0)
                    @foreach($registeredHostMember as $key=>$row)
                        @php
                            $user = $row->user; 
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex gap-3 name-section">
                                    @php
                                        $hasPhoto = !empty($user->profile_photo);
                                    @endphp
                                    @if($hasPhoto)
                                        <span class="avatar">
                                            <img
                                                src="{{ tmp_aws_media($user->profile_photo) }}"
                                                class=""
                                                alt="Profile" width="100%">
                                        </span>
                                    @else
                                        <span class="avatar">
                                            {{
                                                strtoupper(
                                                    substr($user->first_name ?? '', 0, 1) .
                                                    substr($user->last_name ?? '', 0, 1)
                                                )
                                            }}
                                        </span>
                                    @endif

                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.cafe-member-profile', $user->id) }}">
                                            <span class="theme-bold"> 
                                                {{$user->first_name }} {{$user->last_name }} 
                                            </span>
                                        </a>
                                        <div class="icon-text">
                                            <span class="item">
                                                @if($row->host_code)
                                                    {{$row->host_code}}
                                                @endif
                                                @if($row->host_code && cn($user,'presentLocation.name',''))
                                                    <span class="mx-1">&bull;</span>
                                                    {{ cn($user,'presentLocation.name','')}}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $levelMap = [
                                        1 => 'Student',
                                        2 => 'PhD Applicant',
                                        3 => 'PhD Student',
                                        4 => 'Postdoctoral Researcher',
                                        5 => 'Academic Faculty',
                                        6 => 'Research Professional',
                                    ];

                                    $classMap = [
                                        1 => 'role-student',
                                        2 => 'role-phd-applicant',
                                        3 => 'role-phd-student',
                                        4 => 'role-postdoc',
                                        5 => 'role-faculty',
                                        6 => 'role-research',
                                    ];

                                    // $roles = [];

                                    // if ($row->has_moderator_portal_access) {
                                    //     $roles[] = 'Moderator';
                                    // }

                                    // if ($row->has_ambassador_portal_access) {
                                    //     $roles[] = 'Ambassador';
                                    // }

                                    // if ($row->has_host_portal_access) {
                                    //     $roles[] = 'Host';
                                    // }

                                    //  // Default Host
                                    // if (empty($roles)) {
                                    //     $roles[] = 'Consultant';
                                    // }


                                @endphp
                                {{-- @if(count($roles))
                                    <div class="mb-1">{{ implode(', ', $roles) }}</div>
                                @endif --}}
                                <div class="mb-1">{{ $user->designation }}</div>

                                @if($user->current_level)
                                    <span class="gen-badge role {{ $classMap[$user->current_level] }}">{{ in_array($user->current_level, array_keys($levelMap)) ? $levelMap[$user->current_level] : '' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 uni-country">
                                    @if(cn($user,'instituteCountry'))
                                        <div class="avatar">
                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($user,'instituteCountry.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($user,'instituteCountry.name','')}}" onerror="this.style.display='none';">
                                        </div>
                                    @endif
                                    <div class="d-flex flex-column">
                                        @if($user->university)
                                            <span class="uni-name">{{$user->university}}</span>
                                        @endif
                                        @if($row->field_of_research)
                                            <span class="light-text d-block mt-1">{{$row->field_of_research}}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($row->host_submitted_at)
                                    {{ date('d M Y, g:i A', strtotime($row->host_submitted_at)) }}
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    @if($row->status == 0)
                                        <span class="gen-badge orange">Pending</span>
                                    @elseif($row->status == 1)
                                        <span class="gen-badge green">Approved</span>
                                    @elseif($row->status == 2)
                                        <span class="gen-badge red">Rejected</span>
                                    @endif
                                    @if(!empty(trim($row->host_notes ?? '')))
                                        <i class="fi fi-rr-info host-notes-tip"
                                           data-tooltip="{{ $row->host_notes }}"
                                           data-tooltip-wrap></i>
                                    @endif
                                    @if(empty($row->consultant_signed_at))
                                        <i class="fi fi-rr-triangle-warning host-agreement-warn"
                                           data-tooltip="Agreement Not Signed"></i>
                                    @endif
                                </div>
                                @if($row->status == 1)
                                    @php
                                        $isHostActive = ((int) ($user->host_dashboard_access ?? 0) === 2);
                                    @endphp
                                    <div class="mt-1">
                                        <select
                                            class="host-access-select {{ $isHostActive ? 'is-active' : 'is-suspended' }}"
                                            data-user-id="{{ $user->id }}">
                                            <option value="1" {{ $isHostActive ? 'selected' : '' }}>Active</option>
                                            <option value="2" {{ !$isHostActive ? 'selected' : '' }}>Suspended</option>
                                        </select>
                                    </div> 
                                @endif
                            </td>
                            <td> 
                                <button class="act-btn danger delete_host_member" data-id="{{$row->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                <button class="btn-rc-light-sm open_modal_page review-btn" data-url="{{ route('admin.modal-get',['name'=>'host_management','id'=>$row->id])}}" data-title="HOST APPLICATION">Review →</button>
                            </td>
                        </tr>
                    @endforeach
                @else
                 <tr>
                    <td colspan="6" class="text-danger text-center">No data found.</td>
                 </tr>
                @endif
                
            </tbody>
        </table>
        <div class="empty-state" id="emptyState" style="display:none;">No applications match this filter.</div>
    </div>
</div>


<script>

    $(function(){
        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#hostMemberTable').load($(this).attr('href'));
        });

        $('.delete_host_member').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            swal({
                title: "Are you sure?",
                text: "This data will be permanently deleted!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(isConfirm){
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_host_member']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        $('.host-access-select').each(function(){
            $(this).data('prev', $(this).val());
        });

        $('.host-access-select').on('change', function(){
            var $select = $(this);
            var userId = $select.data('user-id'); 
            var prev = String($select.data('prev'));
            var status = String($select.val());

            if (!userId || status === prev) {
                return;
            }

            var isActive = status === '1';
            var form_data = {
                _token: "{{ csrf_token() }}",
                id: userId,
                status: status,
            };

            swal({
                title: "Are you sure?",
                text: isActive
                    ? "This will restore the host's dashboard access."
                    : "This will suspend the host and block dashboard access.",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: isActive ? "btn-success" : "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: isActive ? "Yes, activate!" : "Yes, suspend!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(!isConfirm){
                    $select.val(prev);
                    return;
                }

                $.post("{{ route('admin.ajax-post', ['name'=>'host_dashboard_settings']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);
                    $select.data('prev', status);
                    window.location.reload();
                })
                .fail(function(err){
                    $select.val(prev);
                    pop_up_msg(err_msg(err), 'error');
                });
            });
        });
    });

</script>
