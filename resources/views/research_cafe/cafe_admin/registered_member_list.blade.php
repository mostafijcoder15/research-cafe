@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
/* ── HERO ── */
.hero {
	position: relative;
	z-index: 1;
	overflow: hidden;
	padding: 2rem 2.5rem;
	border-bottom: 1px solid rgba(45, 43, 85, 0.09);
    border-radius: 0 0 calc(1.25rem - 1px) calc(1.25rem - 1px);
    margin-top: -25px;
}
.hero .hero-bg {
	position: absolute;
	inset: 0;
	background: linear-gradient(135deg, rgba(210, 207, 235, 0.85) 0%, rgba(244, 243, 248, 0.75) 100%);
}
.hero .hero-pattern {
	position: absolute;
	top: -40px;
	right: -40px;
	width: 340px;
	height: 340px;
	border-radius: 50%;
	border: 1px solid rgba(45, 43, 85, 0.10);
	box-shadow: 0 0 0 60px rgba(45, 43, 85, 0.03), 0 0 0 120px rgba(45, 43, 85, 0.015);
}
.hero .hero-content {
	position: relative;
	z-index: 1;
	max-width: 1300px;
	margin: 0 auto;
}
.hero .section-label {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	font-family: 'DM Mono', monospace;
	font-size: 11px;
	letter-spacing: 0.12em;
	text-transform: uppercase;
	color: #d4472a;
	margin-bottom: 1rem;
}
.hero .section-label::before {
	content: '';
	display: block;
	width: 20px;
	height: 1px;
	background: #d4472a;
}
.hero h1 {
	font-size: 2.6rem;
	font-weight: 700;
	line-height: 1.15;
	color: #50519e;
	margin-bottom: 0.75rem;
	letter-spacing: -0.02em;
}
.hero h1 em {
	font-style: italic;
	color: #d4472a;
}
.hero .hero-sub {
	font-size: 15px;
	color: #3d3b68;
	max-width: 500px;
	line-height: 1.6;
	font-weight: 300;
	margin-bottom: 2rem;
}
.hero .stats-bar {
	display: flex;
	gap: 2.5rem;
	align-items: center;
	flex-wrap: wrap;
}
.hero .stat {
	display: flex;
	flex-direction: column;
	gap: 2px;
}
.hero .stat-num {
	font-size: 1.8rem;
	font-weight: 600;
	color: #d4472a;
	line-height: 1;
}
.hero .stat-label {
	font-size: 11px;
	color: #8886aa;
	text-transform: uppercase;
	letter-spacing: 0.08em;
	font-weight: 500;
}
.hero .stat-divider {
	width: 1px;
	height: 36px;
	background: rgba(45, 43, 85, 0.09);
}

/* ── TOOLBAR ── */
.rc-toolbar {
	position: relative;
	z-index: 1;
	padding: 1.5rem 0;
}
.rc-toolbar .search-wrap {
	position: relative;
}
.rc-toolbar .search-wrap i {
	position: absolute;
	left: 12px;
	top: 50%;
	transform: translateY(-50%);
	font-size: 13px;
	color: #8886aa;
	pointer-events: none;
}
.rc-toolbar .search-input {
	background: #fff;
	border: 1px solid rgba(45, 43, 85, 0.12);
	border-radius: 8px;
	padding: 8px 14px 8px 36px;
	font-size: 13px;
	font-family: 'Assistant', sans-serif;
	color: #50519e;
	width: 220px;
	outline: none;
	transition: all 0.2s;
}
.rc-toolbar .search-input::placeholder {
	color: #8886aa;
}
.rc-toolbar .search-input:focus {
	border-color: rgba(212, 71, 42, 0.35);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(212, 71, 42, 0.08);
}
.rc-toolbar .sort-select {
	background: #fff;
	border: 1px solid rgba(45, 43, 85, 0.10);
	border-radius: 7px;
	padding: 8px 12px;
	font-size: 12px;
	font-family: 'Assistant', sans-serif;
	color: #3d3b68;
	outline: none;
	cursor: pointer;
}
.rc-toolbar .result-info {
	font-size: 13px;
	color: #8886aa;
	margin: 0;
}
.rc-toolbar .result-info strong {
	color: #3d3b68;
	font-weight: 500;
}

/* ── TABLE ── */
.table-container {
	background: #fff;
	border: 1px solid rgba(45, 43, 85, 0.12);
	border-radius: 16px;
	overflow: hidden;
}
.table-container .table-responsive{
    overflow-x: unset;
}
.table-container .rc-table {
	width: 100%;
	border-collapse: collapse;
}
.table-container .rc-table thead {
	background: linear-gradient(135deg, rgba(45, 43, 85, 0.13) 0%, rgba(45, 43, 85, 0.08) 100%);
	border-bottom: 2px solid rgba(45, 43, 85, 0.09);
}
.table-container .rc-table th {
	padding: 16px 20px;
	text-align: left;
	font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
	text-transform: uppercase;
	color: #8886aa;
	white-space: nowrap;
	text-shadow: 0 1px 0 rgba(255, 255, 255, 0.6);
    background: #f8f8fa;
}
.table-container .rc-table th:first-child {
	padding-left: 24px;
	width: 52px;
}
.table-container .rc-table th:last-child {
	text-align: center;
}
.table-container .rc-table tbody tr {
	border-bottom: 1px solid rgba(45, 43, 85, 0.09);
	transition: background 0.2s;
	animation: fadeIn 0.4s ease both;
}
.table-container .rc-table tbody tr:last-child {
	border-bottom: none;
}

@keyframes fadeIn {
	from {
		opacity: 0;
		transform: translateY(8px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}


.table-container .rc-table td {
	padding: 18px 20px;
	vertical-align: middle;
    font-size: 13px;
    font-weight: 400;
}
.table-container .rc-table td:first-child {
	padding-left: 24px;
}
.table-container .rc-table .sl-num {
	font-size: 12px;
	color: #8886aa;
	font-weight: 400;
}
.table-container .rc-table .avatar {
	width: 42px;
	height: 42px;
	border-radius: 12px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-family: 'Assistant', sans-serif;
	font-size: 16px;
	font-weight: 700;
	color: white;
	position: relative;
	flex-shrink: 0;
	overflow: hidden;
}
.table-container .rc-table .avatar img{
    border-radius: 6px;
}
.table-container .rc-table .theme-bold {
	font-size: 14px;
	font-weight: 600;
	color: #50519e;
	letter-spacing: -0.01em;
}
.table-container .rc-table .uni-country .avatar{
    width: 22px;
    height: 22px;
    border-radius: 4px;
    display: flex;
}
.table-container .rc-table .uni-country .avatar img{
    border-radius: 4px;
    top: 2px;
    position: relative;
}
.table-container .rc-table .gen-bdg-bold {
	font-size: 12px;
	font-weight: 700;
	color: #2d2b55;
	background: rgba(45, 43, 85, 0.07);
	border-radius: 5px;
	padding: 3px 10px;
	letter-spacing: 0.06em;
	display: inline-block;
	width: fit-content;
	white-space: nowrap;
}
.table-container .rc-table .light-text{
    font-size: 12.5px;
    color: #8886aa;
    margin-top: 4px;
}
.table-container .rc-table .gen-badge {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 3px 10px;
	border-radius: 4px;
	font-size: 12px;
	font-weight: 400;
	white-space: nowrap;
    background: #e5e4f2;
}
.gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.gen-badge.role-faculty {
	background: rgba(212, 71, 42, 0.09) !important;
	color: #c03020;
}
.gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
}
.table-container .rc-table .online-dot {
	width: 6px;
	height: 6px;
	border-radius: 50%;
	background: #2a9e8a;
	box-shadow: 0 0 6px rgba(42, 158, 138, 0.5);
	display: inline-block;
	flex-shrink: 0;
    margin-right: 6px;
}
.table-container .rc-table .gen-badge.yes {
	background: rgba(42, 158, 138, 0.10);
	border-color: rgba(42, 158, 138, 0.25);
	color: #1e7a6a;
}
.table-container .rc-table .gen-badge.no {
    background: rgba(212, 71, 42, 0.09);
    border-color: rgba(212, 71, 42, 0.25);
    color: #d4472a;
}
.table-container .rc-table .act-btn {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	border: 1px solid transparent;
	background: none;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: all 0.2s;
	color: #8886aa;
	font-size: 14px;
}
.table-container .rc-table .act-btn:hover {
	background: rgba(45, 43, 85, 0.06);
	border-color: rgba(45, 43, 85, 0.09);
	color: #3d3b68;
}
.table-container .rc-table .act-btn.danger:hover {
	background: rgba(192, 64, 64, 0.08);
	border-color: rgba(192, 64, 64, 0.2);
	color: #d4472a;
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
                    <div class="hero-pattern"></div>
                    <div class="hero-content">
                        <div class="section-label">Member Directory</div>
                        <h1>Registered <em>Members</em></h1>
                        <p class="hero-sub">Browse and manage all researchers, academics, and students registered with Research Café across institutions worldwide.</p>
                        <div class="stats-bar">
                            <div class="stat"><span class="stat-num">6</span><span class="stat-label">Total Members</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">5</span><span class="stat-label">Countries</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">6</span><span class="stat-label">User Types</span></div>
                            <div class="stat-divider"></div>
                            <div class="stat"><span class="stat-num">0</span><span class="stat-label">Moderators</span></div>
                        </div>
                    </div>
                </div>
                <!-- ── TOOLBAR ── -->
                <div class="rc-toolbar">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <p class="result-info">Showing <strong>6</strong> of <strong>6</strong> members</p>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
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
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="rc-table">
                            <thead>
                                <tr>
                                <th>#</th>
                                <th>Member</th>
                                <th>University</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Moderator</th>
                                <th style="text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- 1 -->
                                @if(count($registeredMemberList) > 0)
                                    @foreach($registeredMemberList as $key=>$row)
                                        <tr>
                                            <td><span class="sl-num">{{ $page_sl->sl($key) }}</span></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar">
                                                        {{-- <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt=""> --}}
                                                        @if(cn($row,'natinality'))
                                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'country.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($row,'country.name','')}}" onerror="this.style.display='none';">
                                                        @endif
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="theme-bold">{{$row->first_name }} {{$row->last_name }}</span>
                                                        @if($row->membership_number)
                                                            <span class="gen-bdg-bold">{{$row->membership_number}}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    @if($row->university)
                                                        <span>{{$row->university}}</span>
                                                    @endif
                                                    <div class="d-flex align-items-center gap-2 uni-country">
                                                        @if(cn($row,'instituteCountry'))
                                                            <div class="avatar"> 
                                                                <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'instituteCountry.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{cn($row,'instituteCountry.name','')}}" onerror="this.style.display='none';"> 
                                                                {{-- <img src="{{ asset('assets/img/flags/4x3/tr.svg') }}" class="img-fluid" alt=""> --}}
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
                                                @endphp 
                                                
                                                <div class="gen-badge role-phd-applicant">{{ in_array($row->current_level, array_keys($levelMap)) ? $levelMap[$row->current_level] : '' }}</div>
                                                <div class="light-text">Joined {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y')}}</div>
                                            </td>
                                            <td>
                                                <div>{{$row->email }}</div>
                                                @if($row->last_logged_at)
                                                    <div class="light-text"><span class="online-dot"></span>Active {{utc_to_ltz($row->last_logged_at, 'd M Y g:i A', local_tz($adminUser))}}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="gen-badge no">No</div>
                                            </td>
                                            <td style="text-align:center;">
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <a href="{{ route('admin.cafe-member-profile', $row->id) }}">
                                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                                    </a>
                                                    <button class="act-btn danger delete_member" data-id="{{$row->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                <!-- 2 -->
                                {{-- <tr>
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
                                    <div class="d-flex flex-column gap-1">
                                        <span>Demo Institute</span>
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
                                    <div class="gen-badge role-research">Research Professional</div>
                                    <div class="light-text">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div>racitol306@alibto.com</div>
                                    <div class="light-text">Last seen 25 Feb 2026, 6:16 PM</div>
                                </td>
                                <td>
                                    <div class="gen-badge no">No</div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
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
                                    <div class="d-flex flex-column gap-1">
                                        <span>Demo University</span>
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
                                    <div class="gen-badge role-faculty">Academic Faculty</div>
                                    <div class="light-text">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div>bohiyoj522@alibto.com</div>
                                    <div class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 11:40 AM</div>
                                </td>
                                <td>
                                    <div class="gen-badge no">No</div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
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
                                    <div class="d-flex flex-column gap-1">
                                        <span>Demo University</span>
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
                                    <div class="gen-badge role-postdoc">Postdoctoral Researcher</div>
                                    <div class="light-text">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div>fesotop336@alibto.com</div>
                                    <div class="light-text">Last seen 23 Feb 2026, 12:54 AM</div>
                                </td>
                                <td>
                                    <div class="gen-badge yes">Yes</div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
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
                                    <div class="d-flex flex-column gap-1">
                                        <span>Demo University</span>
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
                                    <div class="gen-badge role-phd-student">PhD Student</div>
                                    <div class="light-text">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div>remohah888@alibto.com</div>
                                    <div class="light-text"><span class="online-dot"></span>Active 03 Mar 2026, 1:38 PM</div>
                                </td>
                                <td>
                                    <div class="gen-badge yes">Yes</div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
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
                                    <div class="d-flex flex-column gap-1">
                                        <span>Demo University</span>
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
                                    <div class="gen-badge role-student">Student</div>
                                    <div class="light-text">Joined 23 Feb 2026</div>
                                </td>
                                <td>
                                    <div>bejedo7666@alibto.com</div>
                                    <div class="light-text">Last seen 28 Feb 2026, 11:38 PM</div>
                                </td>
                                <td>
                                    <div class="gen-badge no">No</div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button class="act-btn" title="View Profile"><i class="fi fi-rr-eye"></i></button>
                                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                                </tr> --}}
                            </tbody>
                        </table>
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