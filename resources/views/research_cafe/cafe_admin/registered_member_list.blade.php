@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
.table-card td .uni-country .avatar{
    width: 22px;
    height: 22px;
    border-radius: 4px;
    display: flex;
}
.table-card td .uni-country .avatar img{
    border-radius: 4px;
    top: 2px;
    position: relative;
}
.table-card td .gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.table-card td .gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.table-card td .gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.table-card td .gen-badge.role-faculty {
	background: var(--warning-soft);
    color: var(--warning);
}
.table-card td .gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.table-card td .gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
}
.table-card td .online-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="sec-eyebrow">Member Directory</div>
                        <h1>Registered <em>Members</em></h1>
                        <p class="hero-sub">Browse and manage all researchers, academics, and students registered with Research Café across institutions worldwide.</p>
                        <div class="stats-glass">
                            <div class="stat-item">
                                <span class="stat-value">{{ $registeredMemberList->total() }}</span>
                                <span class="stat-label">Total Members</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">5</span>
                                <span class="stat-label">Countries</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">6</span>
                                <span class="stat-label">User Types</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">0</span>
                                <span class="stat-label">Moderators</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- ── TOOLBAR ── -->
                <div class="toolbar pt-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <p class="result-count mb-0">Showing <strong>{{ $registeredMemberList->lastItem() ?? 0 }}</strong> of <strong>{{ $registeredMemberList->total() }}</strong> members</p>
                        {{-- <div class="d-flex align-items-center gap-2">
                            <div class="search-wrap">
                                <i class="fi fi-rr-search"></i>
                                <input class="search-input" type="text" placeholder="Search members…">
                            </div>
                            <select class="sort-select">
                                <option>Sort by: Join Date</option>
                                <option>Sort by: Name</option>
                                <option>Sort by: Role</option>
                                <option>Sort by: University</option>
                            </select>
                        </div> --}}
                        <form method="GET" id="filterForm">
                            <div class="d-flex align-items-center gap-2">
                                <div class="search-wrap">
                                    <i class="fi fi-rr-search"></i>
                                    <input
                                        class="search-input"
                                        type="text"
                                        name="search"
                                        id="searchInput"
                                        value="{{ request('search') }}"
                                        placeholder="Search members…">
                                </div>
                                <select class="sort-select" name="sort" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Sort by: Join Date</option>
                                    <option value="name" {{ request('sort')=='name'?'selected':'' }}>Sort by: Name</option>
                                    <option value="role" {{ request('sort')=='role'?'selected':'' }}>Sort by: Role</option>
                                    <option value="university" {{ request('sort')=='university'?'selected':'' }}>Sort by: University</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- ── MAIN ── -->
                <div class="pt-3">
                    <div class="sec-label">All Members</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            {{-- <table class="table mb-0">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Member</th>
                                    <th>University / Institution</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Moderator</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if(count($registeredMemberList) > 0)
                                        @foreach($registeredMemberList as $key=>$row)
                                            <tr>
                                                <td><span class="sl-num">{{ $page_sl->sl($key) }}</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        @if(cn($row,'natinality'))
                                                            <div class="avatar">
                                                                <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'country.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($row,'country.name','')}}" onerror="this.style.display='none';">
                                                            </div>
                                                        @endif
                                                        <div class="d-flex flex-column gap-1">
                                                            <span class="theme-bold">{{$row->first_name }} {{$row->last_name }}</span>
                                                            @if($row->membership_number)
                                                                <span class="gen-bdg-bold">{{$row->membership_number}}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="uni-cell">
                                                        @if($row->university)
                                                            <span class="uni-name">{{$row->university}}</span>
                                                        @endif
                                                        <div class="d-flex align-items-center gap-2 uni-country">
                                                            @if(cn($row,'instituteCountry'))
                                                                <div class="avatar">
                                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'instituteCountry.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($row,'instituteCountry.name','')}}" onerror="this.style.display='none';">
                                                                </div>
                                                            @endif
                                                            @if(cn($row,'instituteCountry.name',''))
                                                                <div class="d-flex flex-column gap-1">
                                                                    <span class="light-text">{{ cn($row,'instituteCountry.name','')}} </span>
                                                                </div>
                                                            @endif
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
                                                    @endphp
                                                    @if($row->current_level)
                                                        <div class="gen-badge {{ $classMap[$row->current_level] }}">{{ in_array($row->current_level, array_keys($levelMap)) ? $levelMap[$row->current_level] : '' }}</div>
                                                    @endif
                                                    <div class="light-text">Joined {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y')}}</div>
                                                </td>
                                                <td>
                                                    <div>{{$row->email }}</div>
                                                    @if($row->last_logged_at)
                                                        <div class="light-text"><span class="online-dot"></span>Active {{ utc_to_ltz($row->last_logged_at, 'd M Y g:i A', local_tz($adminUser))}}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="gen-badge red">No</div>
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
                            </table> --}}
                            <div id="memberTable">
                                @include('research_cafe.cafe_admin.partials.member_table')
                            </div>
                        </div>
                        <!-- PAGINATION -->
                        {{-- <div class="table-pagination d-flex align-items-center justify-content-between">
                            <span class="page-info">Showing {{ $registeredMemberList->firstItem() ?? 0 }}–{{ $registeredMemberList->lastItem() ?? 0 }} of {{ $registeredMemberList->total() }} members</span>
                            <div class="d-flex gap-1">
                                {{ $registeredMemberList->appends(request()->all())->links() }}
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="{{ route('admin.delete_reg_member') }}">
    @csrf
    @method('DELETE')
    <input type="hidden" name="delete_id" id="delete_id">
</form>

@endsection

@push('js')
 <script>
    $(function(){

        let timer;

        $('.search-input').on('keyup', function(){

            clearTimeout(timer);

            let search = $(this).val();

            timer = setTimeout(function(){

                $.ajax({
                    url: "{{ route('admin.cafe-registered-member-list') }}",
                    type: "GET",
                    data: {search: search},
                    success:function(data){

                        $('#memberTable').fadeOut(100,function(){
                            $(this).html(data).fadeIn(150);
                        });

                    }
                });

            },400);

        });

        $(document).on('click', '.delete_member', function () {
            let id = $(this).data('id');
            $('#delete_id').val(id);

            swal({
                title: "Are you sure?",
                text: "This data will be permanently deleted!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }, function (isConfirm) {
                if (isConfirm) {
                    $('#deleteForm').submit();
                }
            });
        });


        // $('.delete_member').on('click', function(e){
        //     e.preventDefault();
        //     var id = $(this).attr("data-id");
        //     var form_data={
        //         _token: "{{ csrf_token() }}",
        //         delete_id: id,
        //     }

        //     var url = "{{ route('ajax-post', ['name'=>'delete_reg_member']) }}";
        //     // var url = "{{ url('delete_reg_member_open') }}";
        //     swal({
        //         title: "Are you sure?",
        //         text: "You will not be able to recover this data!",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonClass: "btn-danger",
        //         cancelButtonClass: "btn-info",
        //         confirmButtonText: "Yes, delete!",
        //         cancelButtonText: "No, cancel!",
        //     }, function(isConfirm){
        //         if(isConfirm){
        //             $.post(url ,form_data
        //             ).done(function(res){
        //                 pop_up_msg(res.msg);
        //                 window.location.reload();
        //             }).fail(function(err){
        //                 pop_up_msg(err_msg(err), 'error');
        //             });
        //         }
        //     });
        // });
    });
 </script>
@endpush
