    <div class="pt-3">
        <div class="sec-label">All Members</div>
        <div class="table-card">
            <div class="table-responsive register-members-table-wrap">
                <table class="table mb-0 register-members-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="col-member">Member</th>
                            <th>University / Institution</th>
                            <th>User Type</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Permissions</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($registeredMemberList) > 0)
                            @foreach($registeredMemberList as $key=>$row)
                                <tr>
                                    <td><span class="sl-num">{{ $page_sl->sl($key) }}</span></td>
                                    <td class="col-member">
                                        @php
                                            $profilePhotoUrl = !empty($row->profile_photo)
                                                ? tmp_aws_media($row->profile_photo, '')
                                                : null;
                                            $hasPhoto = !empty($profilePhotoUrl);
                                            $hasName = trim(($row->first_name ?? '') . ' ' . ($row->last_name ?? '')) !== '';
                                            $showMemberBlock = $hasPhoto
                                                || $hasName
                                                || !empty($row->membership_number)
                                                || cn($row, 'country.name', '') !== ''
                                                || (int) $row->account_status === 2;
                                        @endphp
                                        @if($showMemberBlock)
                                        <div class="d-flex gap-3">
                                            @if($hasPhoto)
                                            <div class="avatar">
                                                <img
                                                    src="{{ $profilePhotoUrl }}"
                                                    class="img-fluid"
                                                    alt="Profile">
                                            </div>
                                            @endif
                                            <div class="d-flex flex-column gap-1">
                                                @if($hasName)
                                                <a href="{{ route('admin.cafe-member-profile', $row->id) }}" class="theme-bold" style="color: inherit; text-decoration: none;">
                                                    {{$row->first_name }} {{$row->last_name }}
                                                </a>
                                                @endif
                                                <span class="light-text mt-0">
                                                    @if($row->membership_number)
                                                        {{$row->membership_number}}
                                                    @endif
                                                    @if($row->membership_number && cn($row,'country.name',''))
                                                        <span class="mx-1">&bull;</span>
                                                        {{ cn($row,'country.name','')}}
                                                    @endif  
                                                </span>
                                                @if($row->account_status == 2)
                                                    <div>
                                                        <span class="gen-badge red">Suspended</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $hasUniversity = trim((string) ($row->university ?? '')) !== '';
                                            $instituteCountryIso = strtolower(trim((string) cn($row, 'instituteCountry.iso_3166_2', '')));
                                            $instituteCountryName = trim((string) cn($row, 'instituteCountry.name', ''));
                                            $hasInstituteFlag = $instituteCountryIso !== '';
                                            $hasInstituteCountryName = $instituteCountryName !== '';
                                            $showUniBlock = $hasUniversity || $hasInstituteFlag || $hasInstituteCountryName;
                                        @endphp
                                        @if($showUniBlock)
                                        <div class="uni-cell">
                                            @if($hasUniversity)
                                                <span class="uni-name">{{ $row->university }}</span>
                                            @endif
                                            @if($hasInstituteFlag || $hasInstituteCountryName)
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                @if($hasInstituteFlag)
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3').'/'.$instituteCountryIso.'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{ $instituteCountryName }}" onerror="this.style.display='none';">
                                                    </div>
                                                @endif
                                                @if($hasInstituteCountryName)
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">{{ $instituteCountryName }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                        @endif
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
                                        @endphp
                                        @if($row->current_level)
                                            <div class="gen-badge {{ $classMap[$row->current_level] }}">{{ in_array($row->current_level, array_keys($levelMap)) ? $levelMap[$row->current_level] : '' }}</div>
                                        @endif
                                        <div class="light-text">Joined {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y')}}</div>
                                    </td>
                                    <td>
                                        <div>{{$row->email }}</div>
                                        @php
                                            $isActive = false;

                                            if ($row->last_logged_at) {
                                                $lastActive = \Carbon\Carbon::parse($row->last_logged_at);
                                                $isActive = $lastActive->diffInMinutes(now()) <= 20;
                                            }
                                        @endphp
                                        {{-- @if($row->last_logged_at)
                                            <div class="light-text"><span class="online-dot"></span>Active {{ utc_to_ltz($row->last_logged_at, 'd M Y g:i A', local_tz($adminUser))}}</div>
                                        @endif --}}

                                        @if($row->last_logged_at)
                                            <div class="light-text">
                                                <span class="online-dot {{ $isActive ? 'online' : 'offline' }}"></span>
                                                {{ utc_to_ltz($row->last_logged_at, 'd M Y g:i A', local_tz($adminUser)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- @php
                                            $dashboardAccess = [
                                                '1' => ['color' => 'green', 'label' => 'Host'],
                                                // '0' => ['color' => 'red', 'label' => 'No'],
                                            ];

                                            $hostDashboardAccess = $dashboardAccess[$row->host_dashboard_access] ?? null; 
                                        @endphp --}}
                                        @if($row->host_dashboard_access == 2)
                                            <div class="gen-badge green">
                                            Host
                                            </div>
                                        @endif
                                        
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex flex-column gap-1 align-items-center">
                                            @if($row->hasCommunityAmbassadorAccess())
                                                <span class="gen-badge red">Ambassador</span>
                                            @endif
                                            @if($row->hasCommunityAdvisorAccess())
                                                <span class="gen-badge dark-blue">Advisor</span>
                                            @endif
                                            @if((int) ($row->has_community_secretary_access ?? 0) === 1)
                                                <span class="gen-badge country">Secretary</span>
                                            @endif
                                            @if(!$row->hasCommunityAmbassadorAccess() && !$row->hasCommunityAdvisorAccess() && (int) ($row->has_community_secretary_access ?? 0) !== 1)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', $row->id) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger delete_member" data-id="{{$row->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination-bar">
                    <span class="pagination-info">Showing <strong>{{ $registeredMemberList->firstItem() ?? 0 }}–{{ $registeredMemberList->lastItem() ?? 0 }}</strong> of <strong>{{ $registeredMemberList->total() }}</strong> members</span>
                    <div class="pagination-controls">
                        {{ $registeredMemberList->appends(request()->all())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>

        $(function(){
            $('.page-link').on('click',function(ev) {
                ev.preventDefault();
                $('#memberTable').load($(this).attr('href'));
            });
        });

    </script>
