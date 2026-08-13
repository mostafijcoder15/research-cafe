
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
                                        <img
                                            src="{{ tmp_aws_media($user->profile_photo) }}"
                                            class=""
                                            alt="Profile" width="40px" height="40px">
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
                                                @if($row->host_code && cn($user,'country.name',''))
                                                    <span class="mx-1">&bull;</span>
                                                    {{ cn($user,'country.name','')}}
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
                                @if($row->status == 0)
                                    <span class="gen-badge orange">Pending</span>
                                @elseif($row->status == 1)
                                    <span class="gen-badge green">Approved</span>
                                @elseif($row->status == 2)
                                    <span class="gen-badge red">Rejected</span>
                                @endif 
                                 
                                <div class="mt-1">
                                    <select
                                        class="host-access-select"
                                        data-id="{{$row->id}}">
                                        <option value="2">Active</option>
                                        <option value="0">Suspended</option>
                                    </select>
                                </div> 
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
                {{-- <tr data-id="5" data-status="pending" data-search="dr. priya raghavan p.raghavan@nus.edu.sg national university of singapore">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                PR
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Dr. Priya Raghavan</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-faculty">Academic Faculty</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">National University of Singapore </span>
                                <span class="light-text d-block mt-1">Public Health & Epidemiology</span>
                            </div>
                        </div>
                    </td>
                    <td>13 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge orange">Pending</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(5)">Review →</button></td>
                </tr>
                <tr data-id="2" data-status="pending" data-search="rohan mehta rohan.mehta@phd.ox.ac.uk university of oxford">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                RM
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Rohan Mehta</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-phd-applicant">PhD Applicant</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">University of Oxford </span>
                                <span class="light-text d-block mt-1">Quantum Information Theory</span>
                            </div>
                        </div>
                    </td>
                    <td>12 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge orange">Pending</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(2)">Review →</button></td>
                </tr>
                <tr data-id="1" data-status="pending" data-search="dr. amara okafor amara.okafor@manchester.ac.uk university of manchester">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                AO
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Dr. Amara Okafor</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-faculty">Academic Faculty</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">University of Manchester </span>
                                <span class="light-text d-block mt-1">Computational Biology</span>
                            </div>
                        </div>
                    </td>
                    <td>10 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge orange">Pending</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(1)">Review →</button></td>
                </tr>
                <tr data-id="6" data-status="approved" data-search="tomás almeida tomas.almeida@usp.br university of são paulo">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                TA
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Tomás Almeida</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-phd-applicant">PhD Applicant</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">University of São Paulo </span>
                                <span class="light-text d-block mt-1">Renewable Energy Systems</span>
                            </div>
                        </div>
                    </td>
                    <td>9 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge green">Approved</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(6)">Review →</button></td>
                </tr>
                <tr data-id="3" data-status="approved" data-search="dr. elena castillo e.castillo@unav.es university of navarra">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                EC
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Dr. Elena Castillo</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-postdoc">Postdoctoral Researcher</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">University of Navarra </span>
                                <span class="light-text d-block mt-1">Environmental Policy</span>
                            </div>
                        </div>
                    </td>
                    <td>8 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge green">Approved</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(3)">Review →</button></td>
                </tr>
                <tr data-id="8" data-status="rejected" data-search="daniel obi d.obi@research.ed.ac.uk edinburgh bioscience ltd.">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                DO
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">Daniel Obi</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-research">Research Professional</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">Edinburgh Bioscience Ltd </span>
                                <span class="light-text d-block mt-1">Synthetic Biology</span>
                            </div>
                        </div>
                    </td>
                    <td>7 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge red">Rejected</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(8)">Review →</button></td>
                </tr>
                <tr data-id="4" data-status="rejected" data-search="james whitfield jwhitfield@gmail.com unaffiliated">
                    <td>
                        <div class="d-flex gap-3">
                            <div class="avatar">
                                JW
                            </div>
                            <div class="d-flex flex-column">
                                <span class="theme-bold">James Whitfield</span>
                                <div class="icon-text">
                                    <span class="item">
                                        2502-1008-02
                                        <span class="mx-1">&bull;</span>
                                        Azerbaijan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="mb-1">Consultant</div>
                        <span class="gen-badge role role-research">Research Professional</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 uni-country mt-2">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/at.svg') }}" class="img-fluid" alt="Flag" data-tooltip="Austria" onerror="this.style.display='none';">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="">Unaffiliated </span>
                                <span class="light-text d-block mt-1">History of Science</span>
                            </div>
                        </div>
                    </td>
                    <td>5 Jun 2026, 1:11 AM</td>
                    <td><span class="gen-badge red">Rejected</span></td>
                    <td><button class="btn-rc-light-sm" onclick="openDetail(4)">Review →</button></td>
                </tr> --}}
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

            var isActive = status === '2';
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
                })
                .fail(function(err){
                    $select.val(prev);
                    pop_up_msg(err_msg(err), 'error');
                });
            });
        });
    });

</script>
