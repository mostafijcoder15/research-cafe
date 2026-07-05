@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Event Regeistered Members @endpush
@push('css')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<style>
    .hero h1 img{
        width: 36px;
        border-radius: 4px;
        margin-right: 6px;
    }
    .gen-badge.country {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .gen-badge.campus {
        background: var(--accent-soft);
        color: var(--accent);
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

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/manage-event') }}">Manage Events</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Event Registered Members</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">

            </div>
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Event Registered Members</div>
                                <h1>
                                    What is Lorem Ipsum?
                                </h1>
                                <p class="hero-sub">
                                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged.
                                </p>
                            </div>
                            <div class="col-auto">
                                
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="sec-label">Registered Members</div>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>University / Institution</th>
                                        <th>User Type</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="sl-num">1</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <span style="color: #272727;">
                                                        HC
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Hello Cafe</span>
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Aston University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">United Kingdom </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-student">Student</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>helc@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot offline"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">2</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Test Cafe Account</span>
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Sydney University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/au.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">Australia </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-postdoc">Postdoctoral Researcher</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>tca@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot online"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="sl-num">3</span></td>
                                        <td>
                                            <div class="d-flex gap-3">
                                                <div class="avatar">
                                                    <span style="color: #272727;">
                                                        AR
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="theme-bold">Md Abdur Rahman</span>
                                                    <span class="light-text mt-0">
                                                        2502-1008-02
                                                        <span class="mx-1">&bull;</span>
                                                        Bangladesh 
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="uni-cell">
                                                <span class="uni-name">Montreal University</span>
                                                <div class="d-flex align-items-center gap-2 uni-country">
                                                    <div class="avatar">
                                                        <img src="{{ asset('/assets/img/flags/4x3/ca.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                                                    </div>
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="light-text">Canada </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge role-faculty">Academic Faculty</div>
                                            <div class="light-text">Joined 20 Jan 2025</div>
                                        </td>
                                        <td>
                                            <div>arahman@gmail.com</div>
                                            <div class="light-text">
                                                <span class="online-dot offline"></span>
                                                 30 Dec 2024 1:11 AM
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gen-badge green">
                                                Host
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="hjavascript:void()" class="act-btn" title="View Profile">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <button class="act-btn danger delete_member" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="pagination-bar">
                                <span class="pagination-info">Showing <strong>1–3</strong> of <strong>3</strong> members</span>
                                <div class="pagination-controls">
                                    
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

@endpush
