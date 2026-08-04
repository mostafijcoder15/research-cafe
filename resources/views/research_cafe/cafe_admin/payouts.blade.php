@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Payouts @endpush
@push('css')
<style>
    /* ============================================================
    SUMMARY CARDS
    ============================================================ */
    .summary-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .summary-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: var(--primary-soft);
        color: var(--primary);
    }
    .summary-count {
        font-size: 22px;
        font-weight: 800;
        color: #1e1b3a;
        line-height: 1;
    }
    .summary-title {
        font-size: 12px;
        font-weight: 600;
        color: #7a779a;
        margin-top: 4px;
    }
    .summary-meta {
        font-size: 11px;
        font-weight: 500;
        color: #8886aa;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .data-card .card-header .card-header-right .table-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .data-card .card-header .card-header-right .table-toolbar .t-filter-sel {
        font-size: 12px;
        font-weight: 600;
        border: none;
        border-radius: var(--radius-sm);
        padding: 8px 16px 8px 12px;
        background: var(--surface-alt);
        color: var(--navy);
        outline: none;
        cursor: pointer;
    }

    .data-card .table-card .gen-badge.event {
        background: var(--primary-soft);
        color: var(--primary);
    }
    .data-card .table-card .gen-badge.workshop {
        background: var(--success-soft);
        color: var(--success);
    }
    .data-card .table-card .gen-badge.course {
        background: var(--accent-soft);
        color: var(--accent-c);
    }
    /* checkbox */
    .data-card .table-card .pq-check {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        border: 2px solid var(--border);
        background: var(--surface);
        flex-shrink: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .12s;
        font-size: 9px;
    }
    .data-card .table-card .pq-check.checked {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .data-card .table-card .d-inline-flex .btn-rc-light-sm {
        height: fit-content;
    }
    /* BULK ACTION BAR ══════════════════════════════════════ */
    .data-card .hidden {
        display: none !important;
    }
    .data-card .bulk-bar {
        background: #ddd2db;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown .2s ease-out;
        flex-wrap: wrap;
    }
    @keyframes slideDown {
        from{
            opacity:0;
            transform:translateY(-8px);
        }
        to{
            opacity:1;
            transform:none;
        }
    }
    .data-card .bulk-bar .bulk-count {
        font-size: 12.5px;
        font-weight: 700;
        margin-right: 6px;
    }
    .data-card .bulk-bar .btn-rc-light-sm{
        margin-left: inherit;
    }
    .data-card .bulk-bar .btn-rc-light-sm .fi{
        font-size: 9px;
        margin-right: 4px;
    }
    .data-card .bulk-bar .bulk-clear {
        margin-left: auto;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        background: none;
        border: none;
    }
    .data-card .bulk-bar .bulk-clear .fi {
        font-size: 8px;
        margin-left: 4px;
    }
    .data-card .bulk-bar .bulk-clear:hover {
        color: #f57629;
    }


</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <!-- Summary Cards -->
        <div class="sec-label">
            Summary
        </div>
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-clock d-flex"></i></div>
                    <div>
                        <div class="summary-count">£8,420</div>
                        <div class="summary-title">Pending Approval</div>
                        <div class="summary-meta">Not yet in wallets</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-triangle-warning d-flex"></i></div>
                    <div>
                        <div class="summary-count">£1,240</div>
                        <div class="summary-title">Overdue Approvals</div>
                        <div class="summary-meta">2 hosts affected</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-wallet d-flex"></i></div>
                    <div>
                        <div class="summary-count">£24,830</div>
                        <div class="summary-title">Total in Wallets</div>
                        <div class="summary-meta summary-meta-up">Across 18 hosts</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-check d-flex"></i></div>
                    <div>
                        <div class="summary-count">£14,380</div>
                        <div class="summary-title">Credited (Mar)</div>
                        <div class="summary-meta summary-meta-up">23 approvals</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-card">
            <div class="card-header card-header-events">
                <div class="sec-label">Outstanding Approvals — Pending Wallet Credit</div>
                <div class="card-header-right">
                    <div class="table-toolbar">
                        <select class="t-filter-sel" onchange="filterPayouts(this.value)">
                            <option value="all">All Statuses</option>
                            <option value="overdue">Overdue</option>
                            <option value="due-today">Due Today</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="processing">Processing</option>
                        </select>
                        <select class="t-filter-sel">
                            <option value="all">All Types</option>
                            <option value="event">Events</option>
                            <option value="course">Courses</option>
                            <option value="workshop">Workshops</option>
                        </select>
                        <button class="btn-rc-trans-sm" onclick="showToast('Sorting by priority…')"><i class="fi fi-rr-sort"></i> Sort</button>
                    </div>
                </div>
            </div>
            <!-- Bulk action bar (shown when items selected) -->
            <div class="bulk-bar hidden" id="bulkBar">
                <span class="bulk-count"><span id="selectedCount">0</span> approvals selected</span>
                <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-file-invoice-dollar"></i> Credit Invoice
                </button>
                <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-pause"></i> Hold All
                </button>
                <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-download"></i> Export
                </button>
                <button class="bulk-clear" onclick="clearSelection()">Clear selection <i class="fi fi-rr-cross"></i></button>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table mb-0" id="payoutsTable">
                        <thead>
                            <tr>
                                <th class="text-center"></th>
                                <th style="width: 22%;">Host</th>
                                <th style="width: 22%;">Session</th>
                                <th class="text-center">Registered</th>
                                <th class="text-end">Credit</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-status="overdue" id="pq-1">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-1',this)" id="chk-1">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">TA</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Tanvir Ahmed</a>
                                            <span class="light-text mt-0">
                                                #HOST-0041
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    3rd Research Café Session
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge event me-2">Event</span>
                                        <div class="light-text">Completed 10 Mar 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    13
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £252</div>
                                    <div class="amount-gen-bold mb-1">£176.40</div>
                                    <div>Fee: £75.60</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge red">Overdue</div>
                                    <span class="text-danger d-block mt-1">17 days late</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="overdue" id="pq-2">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-2',this)" id="chk-2">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">LM</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Layla Mostafa</a>
                                            <span class="light-text mt-0">
                                                #HOST-0038
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Qualitative Research Methods — Cohort 3
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge course me-2">Course</span>
                                        <div class="light-text">Completed 5 Mar 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    5
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £1,540</div>
                                    <div class="amount-gen-bold mb-1">£1,078.00</div>
                                    <div>Fee: £462.00</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge red">Overdue</div>
                                    <span class="text-danger d-block mt-1">22 days late</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="due-today" id="pq-3">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-3',this)" id="chk-3">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">NA</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Nour Al-Hassan</a>
                                            <span class="light-text mt-0">
                                                #HOST-0055
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Academic CV & Cover Letter Workshop
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge workshop me-2">Workshop</span>
                                        <div class="light-text">Completed 20 Mar 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    9
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £330</div>
                                    <div class="amount-gen-bold mb-1">£231.00</div>
                                    <div>Fee: £99.00</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge orange">Due Today</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="due-today" id="pq-4">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-4',this)" id="chk-4">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">JO</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Prof. James Osei</a>
                                            <span class="light-text mt-0">
                                                #HOST-0029
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Publishing in High-Impact Journals
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge course me-2">Course</span>
                                        <div class="light-text">Completed 18 Mar 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    20
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £1,260</div>
                                    <div class="amount-gen-bold mb-1">£882.00</div>
                                    <div>Fee: £378.00</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge orange">Due Today</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="processing" id="pq-5">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-5',this)" id="chk-5">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">TA</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Dr. Tanvir Ahmed</a>
                                            <span class="light-text mt-0">
                                                #HOST-0041
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Intro to Academic Writing — Mar cohort
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge course me-2">Course</span>
                                        <div class="light-text">Completed 22 Mar 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    12
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £300</div>
                                    <div class="amount-gen-bold mb-1">£210.00</div>
                                    <div>Fee: £90.00</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge dark-blue">Processing</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="scheduled" id="pq-6">
                                <td class="text-center">
                                    <div class="pq-check" onclick="toggleSelect('pq-6',this)" id="chk-6">✓</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <span style="color: #272727">SR</span>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="javascript:void()" class="theme-bold hov_clr">Sofia Reyes</a>
                                            <span class="light-text mt-0">
                                                #HOST-0071
                                                <span class="mx-1">&bull;</span>
                                                2502-1008-02
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    Grant Writing Essentials Bootcamp
                                    <div class="d-flex mt-1">
                                        <span class="gen-badge workshop me-2">Workshop</span>
                                        <div class="light-text">Completed 8 May 2026</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    3
                                </td>
                                <td class="text-end">
                                    <div class="light-text mt-0 mb-1">Gross: £560</div>
                                    <div class="amount-gen-bold mb-1">£392.00</div>
                                    <div>Fee: £168.00</div>
                                </td>
                                <td class="text-center">
                                    <div class="gen-badge green">Scheduled</div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-rc-light-sm mt-1 me-2">Create Invoice</button>
                                        <a href="javascript:void()" class="act-btn" title="Pause">
                                            <i class="fi fi-rr-pause"></i>
                                        </a>
                                        <a href="javascript:void()" class="act-btn open_modal_page" title="View" data-url="{{ route('admin.modal-get',['name'=>'payout_approval_details'])}}" data-eye_brow="Host ID: #HOST-0029" data-title="Approval Detail — Prof. James Osei">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="pagination-bar">
                        <span class="pagination-info">
                            <span>Showing 6 of 6 pending approvals · Total to credit: <span class="bold_text">£8,420</span></span>
                        </span>

                        <div class="pagination-controls">
                            <button type="button" class="btn-rc-light">
                                <i class="fi fi-rr-wallet me-2"></i>
                                Credit All Visible Wallets
                            </button>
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
// ── TABLE FILTER ──
function filterPayouts(status) {
    const rows = document.querySelectorAll('#payoutsTable tbody tr');
    rows.forEach(row => {
        row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
    });
}

// ══ SELECTION ══
const selected = new Set();

function toggleSelect(id, el) {
    if (selected.has(id)) {
        selected.delete(id);
        el.classList.remove('checked');
        document.getElementById(id).classList.remove('selected');
    } else {
        selected.add(id);
        el.classList.add('checked');
        document.getElementById(id).classList.add('selected');
    }
    updateBulkBar();
}

function updateBulkBar() {
    const bar = document.getElementById('bulkBar');
    const cnt = document.getElementById('selectedCount');
    if (selected.size > 0) {
        bar.classList.remove('hidden');
        cnt.textContent = selected.size;
    } else {
        bar.classList.add('hidden');
    }
}

function clearSelection() {
    selected.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('selected');
        const chk = document.getElementById('chk-' + id.split('-')[1]);
        if (chk) chk.classList.remove('checked');
    });
    selected.clear();
    updateBulkBar();
}
</script>
@endpush