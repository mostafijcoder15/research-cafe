@php
    $statusLabels = [
        \App\Models\PayoutInvoice::STATUS_PAID => 'Paid',
        \App\Models\PayoutInvoice::STATUS_PENDING => 'Pending',
        \App\Models\PayoutInvoice::STATUS_OVERDUE => 'Overdue',
        \App\Models\PayoutInvoice::STATUS_DRAFT => 'Draft',
        \App\Models\PayoutInvoice::STATUS_VOID => 'Void',
    ];

    $statusBadgeClasses = [
        \App\Models\PayoutInvoice::STATUS_PAID => 'green',
        \App\Models\PayoutInvoice::STATUS_PENDING => 'orange',
        \App\Models\PayoutInvoice::STATUS_OVERDUE => 'red',
        \App\Models\PayoutInvoice::STATUS_DRAFT => 'dark-blue',
        \App\Models\PayoutInvoice::STATUS_VOID => '',
    ];
@endphp

<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0" id="invoiceListTable">
            <thead>
                <tr style="width: 100%;">
                    <th class="text-center" style="width: 4%;"></th>
                    <th class="text-center" style="width: 14%;">Ref</th>
                    <th style="width: 40%;">Host / Session</th>
                    <th class="text-center" style="width: 12%;">Date</th>
                    <th class="text-end" style="width: 10%;">Credit</th>
                    <th class="text-center" style="width: 10%;">Status</th>
                    <th class="text-center" style="width: 10%;">Actions</th>
                </tr>
            </thead>
            <tbody id="invoiceList">
                @forelse($invoiceList as $invoice)
                    @php
                        $invoiceHost = $invoice->host;
                        $invoiceHostName = $invoiceHost
                            ? trim(($invoiceHost->first_name ?? '') . ' ' . ($invoiceHost->last_name ?? ''))
                            : 'Host #' . $invoice->host_id;
                        $invoiceTitle = $invoice->event->title ?? 'Session';
                        $invoiceRefNo = $invoice->event->generate_code ?? ('Event #' . $invoice->event_id);
                        $invoiceCurrency = $invoice->currency ?: '£';
                        $invoiceDateLabel = $invoice->invoice_date ? $invoice->invoice_date->format('d M Y') : '—';
                        $invoiceStatus = $invoice->invoice_status;
                        $invoiceStatusLabel = $statusLabels[$invoiceStatus] ?? ucfirst($invoiceStatus);
                        $invoiceStatusClass = $statusBadgeClasses[$invoiceStatus] ?? '';
                    @endphp
                    <tr class="inv-row"
                        data-status="{{ $invoiceStatus }}"
                        data-id="{{ $invoice->invoice_no }}"
                        data-host="{{ $invoiceHostName }}"
                        data-session="{{ $invoiceTitle }}"
                        data-amount="{{ number_format((float) $invoice->amount, 2, '.', '') }}"
                        data-currency="{{ $invoiceCurrency }}"
                        data-date="{{ $invoiceDateLabel }}"
                        data-event-id="{{ $invoice->event_id }}"
                        data-host-id="{{ $invoice->host_id }}"
                        onclick="previewInvoice(@json($invoice->invoice_no), this)">
                        <td class="text-center">
                            <div class="pq-check" onclick="event.stopPropagation();toggleCheck(@json($invoice->invoice_no), this)" id="chk-{{ $invoice->invoice_no }}">✓</div>
                        </td>
                        <td class="text-center">
                            {{ $invoice->invoice_no }}
                        </td>
                        <td>
                            <a href="javascript:void()" class="theme-bold hov_clr">{{ $invoiceHostName }} → {{ $invoiceRefNo }}</a>
                            <div class="light-text mt-0">{{ $invoiceTitle }} · Event #{{ $invoice->event_id }} · Host #{{ $invoice->host_id }}</div>
                        </td>
                        <td class="text-center">
                            {{ $invoiceDateLabel }}
                        </td>
                        <td class="text-end">
                            <div class="amount-gen-bold">{{ $invoiceCurrency }}{{ number_format((float) $invoice->amount, 2) }}</div>
                        </td>
                        <td class="text-center">
                            <div class="gen-badge {{ $invoiceStatusClass }}">{{ $invoiceStatusLabel }}</div>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="javascript:void()" class="act-btn" title="Print" onclick="event.stopPropagation(); previewInvoice(@json($invoice->invoice_no), this.closest('tr')); openCurrentPrint();">
                                    <i class="fi fi-rr-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No invoices yet. Approve a payout, then create an invoice.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-bar">
            <span class="pagination-info">
                <span>
                    Showing
                    <strong>{{ $invoiceList->firstItem() ?? 0 }}–{{ $invoiceList->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $invoiceList->total() }}</strong> invoices
                </span>
            </span>

            <div class="pagination-controls">
                {{ $invoiceList->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- Summary payload, consumed by the parent page to refresh cards + tab counters --}}
<div id="invoiceListMeta"
     style="display:none"
     data-counts='@json($invoiceSummary['counts'])'
     data-amounts='@json($invoiceSummary['amounts'])'
     data-total-count="{{ $invoiceSummary['total_count'] }}"
     data-total-amount="{{ $invoiceSummary['total_amount'] }}"
     data-collected-amount="{{ $invoiceSummary['collected_amount'] }}"
     data-awaiting-amount="{{ $invoiceSummary['awaiting_amount'] }}"
     data-overdue-count="{{ $invoiceSummary['overdue_count'] }}"
     data-overdue-amount="{{ $invoiceSummary['overdue_amount'] }}"></div>

<script>
    $(function () {
        $('#invoiceListTableContainer').find('.page-link').on('click', function (ev) {
            ev.preventDefault();
            var href = $(this).attr('href');
            if (!href) {
                return;
            }
            if (typeof clearBulk === 'function') {
                clearBulk();
            }
            $('#invoiceListTableContainer').load(href, function () {
                if (typeof applyInvoiceListMeta === 'function') {
                    applyInvoiceListMeta();
                }
            });
        });
    });
</script>
