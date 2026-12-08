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
    .data-card .table-card .gen-badge.espresso {
        background: #d1e8ff;
        color: #0377e9;
    }
    .data-card .table-card .gen-badge.double-shot {
        background: #fff1cf;
        color: #8d6400;
    }
    .data-card .table-card .gen-badge.cafe-talk {
        background: #e0e4e4;
        color: #006a6a;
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
    /* Invoice column */
    .data-card .table-card .payout-invoice-link {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        background: var(--primary-soft);
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: color .15s ease, background-color .15s ease;
    }
    .data-card .table-card .payout-invoice-link:hover {
        color: var(--primary-light);
        background: rgba(91, 91, 214, .16);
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
                        <div class="summary-count">£0</div>
                        <div class="summary-title">Pending Approval</div>
                        <div class="summary-meta">Not yet in wallets</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-triangle-warning d-flex"></i></div>
                    <div>
                        <div class="summary-count">£0</div>
                        <div class="summary-title">Overdue Approvals</div>
                        <div class="summary-meta">2 hosts affected</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-wallet d-flex"></i></div>
                    <div>
                        <div class="summary-count">£0</div>
                        <div class="summary-title">Total in Wallets</div>
                        <div class="summary-meta summary-meta-up">Across 18 hosts</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fi fi-rr-check d-flex"></i></div>
                    <div>
                        <div class="summary-count">£0</div>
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
                        <select class="t-filter-sel payout-status-filter" id="payoutStatusFilter">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="upcoming">Upcoming</option>
                        </select>
                        <select class="t-filter-sel payout-type-filter" id="payoutTypeFilter">
                            <option value="all">All Types</option>
                            <option value="event">Events</option>
                            <option value="course">Courses</option>
                            <option value="workshop">Workshops</option>
                        </select>
                        <button type="button" class="btn-rc-trans-sm" id="payoutSortBtn"><i class="fi fi-rr-sort"></i> Sort</button>
                    </div>
                </div>
            </div>
            <!-- Bulk action bar (shown when items selected) -->
            <div class="bulk-bar hidden" id="bulkBar">
                <span class="bulk-count"><span id="selectedCount">0</span> approvals selected</span>
                <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-file-invoice-dollar"></i> Credit Invoice
                </button>
                {{-- <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-pause"></i> Hold All
                </button> --}}
                <button class="btn-rc-light-sm">
                    <i class="fi fi-rr-download"></i> Export
                </button>
                <button class="bulk-clear" onclick="clearSelection()">Clear selection <i class="fi fi-rr-cross"></i></button>
            </div>

            <div id="payoutsApprovalTable"></div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(function () {
    let currentStatusValue = 'all';
    let currentTypeValue = 'all';
    let currentSortValue = 'end_date_desc';

    function loadPayouts() {
        const obj = {
            status_value: currentStatusValue,
            type_value: currentTypeValue,
            sort_value: currentSortValue,
        };
        const url = "{{ route('admin.sub-content', ['name' => 'payouts_approval_table']) }}?" + $.param(obj);
        clearSelection();
        fetch_sub_content('#payoutsApprovalTable', url);
    }

    loadPayouts();

    $('#payoutStatusFilter').on('change', function () {
        currentStatusValue = $(this).val() || 'all';
        loadPayouts();
    });

    $('#payoutTypeFilter').on('change', function () {
        currentTypeValue = $(this).val() || 'all';
        loadPayouts();
    });

    $('#payoutSortBtn').on('click', function () {
        currentSortValue = currentSortValue === 'end_date_desc' ? 'start_date_asc' : 'end_date_desc';
        loadPayouts();
    });
});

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

function escapePayoutText(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
}

// Invoice document lives at /admin/invoice-details/{payout_invoices.id}
const PAYOUT_INVOICE_DETAILS_BASE = @json(url('admin/invoice-details'));

function payoutInvoiceDetailsUrl(invoiceId) {
    const id = parseInt(invoiceId, 10);
    if (!id) {
        return '';
    }
    return PAYOUT_INVOICE_DETAILS_BASE + '/' + id;
}

function payoutInvoiceContentHtml(status, invoiceNo, invoiceUrl) {
    if (invoiceNo && status === 'approved') {
        if (!invoiceUrl) {
            return '<span class="payout-invoice-link" title="' + escapePayoutText(invoiceNo) + '"><i class="fi fi-rr-file-invoice"></i></span>';
        }
        return '<a href="' + escapePayoutText(invoiceUrl) + '" class="payout-invoice-link" title="Open invoice ' + escapePayoutText(invoiceNo) + '">'
            + '<i class="fi fi-rr-file-invoice"></i></a>';
    }
    if (status === 'approved') {
        return '<button type="button" class="btn-rc-light-sm mt-1 me-2 create-payout-invoice">Create Invoice</button>';
    }
    return '<span class="light-text">—</span>';
}

$(document).on('focus', '.payout-approval-status', function () {
    $(this).data('previous', $(this).val());
});

$(document).on('change', '.payout-approval-status', function () {
    const select = $(this);
    const row = select.closest('tr');
    const action = row.find('.payout-invoice-action');
    const previous = select.data('previous') || 'pending';
    const status = select.val();

    $.post("{{ route('admin.ajax-post', ['name' => 'update_payout_approval_status']) }}", {
        _token: "{{ csrf_token() }}",
        event_id: select.data('event-id'),
        approval_status: status
    }).done(function (res) {
        const invoiceNo = res.invoice_no || action.data('invoice-no') || '';
        const invoiceId = res.invoice_id || action.data('invoice-id') || '';
        action.data('status', res.approval_status);
        action.attr('data-status', res.approval_status);
        action.data('invoice-no', invoiceNo);
        action.html(payoutInvoiceContentHtml(res.approval_status, invoiceNo, payoutInvoiceDetailsUrl(invoiceId)));
        select.data('previous', res.approval_status);
        pop_up_msg(res.msg);
    }).fail(function (err) {
        select.val(previous);
        pop_up_msg(err_msg(err), 'error');
    });
});

$(document).on('click', '.create-payout-invoice', function () {
    const button = $(this);
    const action = button.closest('.payout-invoice-action');
    const eventId = action.data('event-id');

    // Create the invoice directly from the approved session. The server derives
    // the invoice date and amount from the same payout data shown in the table.
    button.prop('disabled', true).text('Creating...');

    $.post("{{ route('admin.ajax-post', ['name' => 'create_payout_invoice']) }}", {
        _token: "{{ csrf_token() }}",
        event_id: eventId
    }).done(function (res) {
        action.data('invoice-no', res.invoice_no);
        action.attr('data-invoice-no', res.invoice_no);
        const newInvoiceId = res.invoice_id || '';
        action.data('invoice-id', newInvoiceId);
        action.attr('data-invoice-id', newInvoiceId);
        const newInvoiceUrl = payoutInvoiceDetailsUrl(newInvoiceId);
        action.data('invoice-url', newInvoiceUrl);
        action.attr('data-invoice-url', newInvoiceUrl);
        const payoutStatus = res.payout_invoice_status || 'approved';
        action.data('status', payoutStatus);
        action.html(payoutInvoiceContentHtml(payoutStatus, res.invoice_no, newInvoiceUrl));
        pop_up_msg(res.msg);
    }).fail(function (err) {
        button.prop('disabled', false).text('Create Invoice');
        pop_up_msg(err_msg(err), 'error');
    });
});
</script>
@endpush
