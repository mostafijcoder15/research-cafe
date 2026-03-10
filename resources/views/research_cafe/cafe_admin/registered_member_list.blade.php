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
                                <span class="stat-value">6</span>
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
                        <p class="result-count mb-0">Showing <strong>6</strong> of <strong>6</strong> members</p>
                        <div class="d-flex align-items-center gap-2">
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
                        </div>
                    </div>
                </div>
                <!-- ── MAIN ── -->
                <div class="pt-3">
                    <div class="sec-label">All Members</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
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
                                <!-- 1 -->
                                <tr>
                                    <td><span class="sl-num">01</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Mostafijur Rahman</span>
                                                <span class="gen-bdg-bold">2502-1008-02</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">—</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar"> 
                                                    <img src="{{ asset('assets/img/flags/4x3/tr.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Turkey</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-applicant">PhD Applicant</div>
                                        <div class="light-text">Joined 01 Mar 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <div class="light-text"><span class="online-dot"></span>Active 30 Dec 2024 1:11 AM</div>
                                    </td>
                                    <td>
                                        <div class="gen-badge red">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 2 -->
                                <tr>
                                    <td><span class="sl-num">02</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Researcher Account</span>
                                                <span class="gen-bdg-bold">26 06 00 06</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo Institute</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/om.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Oman</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-research"><span class="role-dot"></span>Research Professional</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 25 Feb 2026, 6:16 PM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge red">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 3 -->
                                <tr>
                                    <td><span class="sl-num">03</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Teacher Account</span>
                                                <span class="gen-bdg-bold">26 05 00 05</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/kw.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Kuwait</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-faculty"><span class="role-dot"></span>Academic Faculty</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 11:40 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge red">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 4 -->
                                <tr>
                                    <td><span class="sl-num">04</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/pk.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Post Doc Account</span>
                                                <span class="gen-bdg-bold">26 04 00 04</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/ng.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Nigeria</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-postdoc"><span class="role-dot"></span>Postdoctoral Researcher</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 23 Feb 2026, 12:54 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Yes</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 5 -->
                                <tr>
                                    <td><span class="sl-num">05</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo PhD Student</span>
                                                <span class="gen-bdg-bold">26 03 00 03</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">United Kingdom</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-phd-student"><span class="role-dot"></span>PhD Student</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 1:38 PM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge red">No</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- 6 -->
                                <tr>
                                    <td><span class="sl-num">06</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="theme-bold">Demo Student Account</span>
                                                <span class="gen-bdg-bold">26 01 00 01</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="uni-cell">
                                            <span class="uni-name">Demo University</span>
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar">
                                                    <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">Bangladesh</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="gen-badge role-student"><span class="role-dot"></span>Student</div>
                                        <div class="light-text">Joined 23 Feb 2026</div>
                                    </td>
                                    <td>
                                        <div>example@gmail.com</div>
                                        <span class="light-text">Last seen 23 Feb 2026, 9:22 AM</span>
                                    </td>
                                    <td>
                                        <div class="gen-badge green">Yes</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.cafe-member-profile', 22) }}" class="act-btn" title="View Profile">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- PAGINATION -->
                        <div class="table-pagination d-flex align-items-center justify-content-between">
                            <span class="page-info">Showing 1–6 of 6 members</span>
                            <div class="d-flex gap-1">
                                <button class="page-btn"><i class="fi fi-rr-angle-left"></i></button>
                                <button class="page-btn active">1</button>
                                <button class="page-btn"><i class="fi fi-rr-angle-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection 

@push('js')
 <script>
    $(function(){ 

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