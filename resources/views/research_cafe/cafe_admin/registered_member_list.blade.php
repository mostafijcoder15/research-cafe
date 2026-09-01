@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
.table-card td .member_ref{
    font-size: 12px;
    font-weight: 600;
    color: var(--primary);
}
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
.table-card td .online-dot.online {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}


.table-card td .online-dot.offline {
    width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #ccc;
	box-shadow: 0 0 6px rgba(0, 0, 0, 0.2);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}
/* ── Date filters (Joining / Login) ── */
.date-filter{
    display: inline-flex;
}
.date-input{
    height: 42px;
    padding: 0 12px;
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 10px;
    background: #fff;
    color: #161c2d;
    font-size: 14px;
    outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.date-input::placeholder{
    color: var(--text-muted, #9ca3af);
}
.date-input:focus{
    border-color: var(--accent, #4f46e5);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, .15);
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
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Member Directory</div>
                                <h1>Registered Members</h1>
                                <p class="hero-sub">Browse and manage all researchers, academics, and students registered with Research Café across institutions worldwide.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalMembers }}</div>
                                        <div class="stat-label">Total Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalCountries }}</div>
                                        <div class="stat-label">Countries</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">{{ $totalUserTypes }}</div>
                                        <div class="stat-label">User Types</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">0</div>
                                        <div class="stat-label">Moderators</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="toolbar pt-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        {{-- <p class="result-count mb-0">Showing <strong>{{ $registeredMemberList->lastItem() ?? 0 }}</strong> of <strong>{{ $registeredMemberList->total() }}</strong> members</p> --}}
                        <p class="result-count mb-0"></p>

                        {{-- <form method="GET" id="filterForm"> --}}
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="date-filter">
                                    <input
                                        class="date-input flatpickr-input"
                                        type="text"
                                        name="joining_date"
                                        id="joiningDate"
                                        placeholder="Joining Date"
                                        autocomplete="off">
                                </div>
                                <div class="date-filter">
                                    <input
                                        class="date-input flatpickr-input"
                                        type="text"
                                        name="login_date"
                                        id="loginDate"
                                        placeholder="Login Date"
                                        autocomplete="off">
                                </div>
                                <div class="search-wrap">
                                    <i class="fi fi-rr-search"></i>
                                    <input
                                        class="search-input"
                                        type="text"
                                        name="search"
                                        id="searchInput"
                                        placeholder="Search members…">
                                </div>
                                <select class="sort-select" name="sort" id="sortSelecte">
                                    <option value="">Sort by: Join Date</option>
                                    <option value="name">Sort by: Name</option>
                                    <option value="role">Sort by: Role</option>
                                    <option value="university">Sort by: University</option>
                                </select>
                            </div>
                        {{-- </form> --}}
                    </div>
                </div>
                <!-- ── TOOLBAR ── -->
                <div id="memberTable"> </div>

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

        fetch_sub_content(
            '#memberTable',
            "{!! route('admin.sub-content', ['name'=>'register_member_table']) !!}"
        );

        function loadMembers(){
            let searchInput = $('#searchInput').val();
            let sortSelecte = $('#sortSelecte option:selected').val();
            let joiningDate = $('#joiningDate').val();
            let loginDate = $('#loginDate').val();

            let obj = {
                search: searchInput,
                sort: sortSelecte,
                joining_date: joiningDate,
                login_date: loginDate,
            };

            let form_data = $.param(obj);
            let url = "{{ route('admin.sub-content', ['name'=>'register_member_table']) }}?" + form_data;

            fetch_sub_content('#memberTable', url, function() {
                // restore values after content reload
                $('#searchInput').val(searchInput);
                $('#sortSelecte').val(sortSelecte);
                $('#joiningDate').val(joiningDate);
                $('#loginDate').val(loginDate);
            });
        }

        // search typing
        $('.search-input').on('input', function () {
            loadMembers();
        });

        // sort change
        $('#sortSelecte').on('change', function () {
            loadMembers();
        });

        // date filters (Flatpickr)
        $('#joiningDate').flatpickr({
            dateFormat: 'Y-m-d',
            allowInput: true,
            onChange: function() {
                loadMembers();
            }
        });

        $('#loginDate').flatpickr({
            dateFormat: 'Y-m-d',
            allowInput: true,
            onChange: function() {
                loadMembers();
            }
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

    });
 </script>
@endpush
