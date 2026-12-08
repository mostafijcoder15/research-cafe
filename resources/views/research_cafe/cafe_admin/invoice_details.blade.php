@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Invoice {{ $invoice->invoice_no ?? 'Details' }} @endpush
@push('css')
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    /* ── Invoice sheet ── */
    .invoice-page {
        /* max-width: 820px;
        margin: 0 auto 40px; */
        background: #ffffff;
        border-radius: 14px;
        padding: 44px 48px;
        box-shadow: 0 8px 30px rgba(30, 27, 58, .08);
    }

    /* Header */
    .inv-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 32px;
    }
    .inv-logo { display: flex; align-items: center; gap: 12px; }
    .inv-logo-mark {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--primary-soft);
        color: #1e1b3a;
        font-size: 16px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .inv-brand { font-size: 20px; font-weight: 700; color: var(--navy); line-height: 1.2; }
    .inv-brand-sub {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #8886aa;
    }
    .inv-meta { text-align: right; }
    .inv-title {
        font-size: 28px;
        font-weight: 700;
        color: #1e1b3a;
        letter-spacing: -.3px;
        line-height: 1;
    }
    .inv-ref {
        font-size: 13px;
        color: #8886aa;
        margin-top: 6px;
        font-weight: 500;
        letter-spacing: 1px;
    }
    .status-pill {
        display: inline-block;
        margin-top: 10px;
        padding: 3px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        background: #e5e4f2;
    }
    .status-pill.paid    { background: rgba(42,158,138,.10); color: #1e7a6a; }
    .status-pill.pending { background: rgba(217,119,6,.10);  color: #d97706; }
    .status-pill.overdue { background: rgba(212,71,42,.09);  color: #d4472a; }
    .paid-note { font-size: 11px; font-weight: 600; color: #1e7a6a; margin-top: 6px; }

    /* Parties */
    .inv-parties {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    .party-block {
        background: #f6f5fb;
        border-radius: 8px;
        padding: 14px 16px;
    }
    .party-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .party-label.primary { color: var(--primary); }
    .party-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text);
     }
    .party-detail {
        font-size: 12px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-top: 2px;
     }

    /* Items table */
    .items-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    .items-table th {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: var(--navy);
        padding: 12px 12px;
        text-align: left;
        background: #f6f5f7;
        border-bottom: 2px solid #e6e4f0;
    }
    .items-table td {
        padding: 12px;
        font-size: 13px;
        color: #212529;
        border-bottom: 1px solid #e6e4f0;
        vertical-align: top;
    }
    .items-table tbody tr:last-child td { border-bottom: none; }
    .items-table .center { text-align: center; }
    .items-table .right  { text-align: right; }
    .item-name {
        font-weight: 700;
        color: #585757;
        font-size: .85rem;
     }
    .item-desc {
        font-size: 12.5px;
        color: #8886aa;
     }
    .mono {
        font-size: 12.5px;
        font-weight: 700;
        color: #585757;
     }
    .text-danger { color: #c0392b !important; }
    .text-success { color: #1e7a6a !important; }

    /* Session chip next to the page title */
    .invoice-session-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: var(--primary);
        background: var(--primary-soft);
        border-radius: 999px;
        padding: 3px 10px;
        margin-left: 6px;
        text-decoration: none;
        vertical-align: middle;
    }
    .invoice-session-link:hover { color: var(--primary-light); }

    /* Totals */
    .inv-totals { margin-left: auto; width: 280px; margin-bottom: 28px; }
    .total-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        padding: 6px 0;
        border-bottom: 1px solid #e6e4f0;
    }
    .total-row .lbl {
        color: var(--text-muted);
     }
    .total-row .val {
        font-size: 12.5px;
        font-weight: 700;
        color: #585757;
     }
    .total-final {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding-top: 12px;
        margin-top: 6px;
        border-top: 2px solid #1e1b3a;
    }
    .total-final .lbl {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text);
     }
    .total-final .val {
        color: #08a766;
        font-size: 13.5px;
        font-weight: 700;
     }

    /* Footer */
    .inv-footer {
        border-top: 1px solid #e6e4f0;
        padding-top: 16px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .footer-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .footer-text {
        font-size: 12px;
        color: var(--text-muted);
     }
    .footer-text strong {
        color: #585757;
        font-weight: 700;
     }

    .inv-thanks {
        margin-top: 28px;
        text-align: center;
        font-size: 11px;
        color: var(--text-muted);
    }

    /* ── Responsive ── */
    @media (max-width: 640px) {
        .invoice-page { padding: 24px 18px; }
        .inv-meta { text-align: left; }
        .inv-parties, .inv-footer { grid-template-columns: 1fr; }
        .inv-totals { width: 100%; }
        .items-table { font-size: 12px; }
    }

    /* ── Print / Save as PDF ── */
    @page { size: A4; margin: 14mm; }

    @media print {
        html, body {
            background: #fff !important;
            height: auto !important;
            min-height: 0 !important;
        }
        body > *:not(section.section) {
            display: none !important;
        }
        section.section {
            padding: 0 !important;
            margin: 0 !important;
            background: #fff !important;
            min-height: auto !important;
        }
        section.section .container,
        section.section .row,
        section.section [class*="col-"] {
            padding: 0 !important;
            margin: 0 !important;
            max-width: none !important;
            width: 100% !important;
        }
        .sec-label {
            display: none !important;
        }
        .invoice-session-link {
            display: none !important;
        }
        .invoice-page {
            max-width: none;
            margin: 0;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $currency = $totals['currency'] ?: '£';
    $money = fn ($value) => $currency.number_format((float) $value, 2);

    $sessionTitle = $invoiceEvent->title ?? ('Session #'.$invoice->event_id);
    $sessionRef = $invoiceEvent->generate_code ?? '';

    $hostName = $invoiceHost
        ? trim(($invoiceHost->first_name ?? '').' '.($invoiceHost->last_name ?? ''))
        : ('Host #'.$invoice->host_id);
    $hostInitials = collect(preg_split('/\s+/', $hostName, -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    $hostCode = $hostManagement->host_code ?? null;
    $hostEmail = $invoiceHost->email ?? '';
    $hostOrg = collect([$invoiceHost?->university, $invoiceHost?->instituteCountry?->name])
        ->filter()
        ->implode(', ');

    $issueDate = $invoice->invoice_date ? $invoice->invoice_date->format('d M Y') : '—';
    $paymentDate = $invoice->payment_date ? $invoice->payment_date->format('d M Y') : null;
    $isPaid = $approvalStatus === \App\Models\PayoutInvoice::APPROVAL_PAID;

    $attendees = (int) ($totals['registrations'] ?? 0);
    $attendedCount = (int) ($totals['attended'] ?? 0);
    // Label comes from the controller; this fallback reuses the same helpers the
    // payouts table uses so the wording cannot drift.
    $sessionTypeLabel = trim((string) ($totals['session_type_label'] ?? ''));
    if ($sessionTypeLabel === '') {
        $sessionType = normalize_event_session_type($totals['session_type'] ?? null);
        $sessionTypeLabel = $sessionType
            ? event_session_type_label($sessionType)
            : ucwords(str_replace('_', ' ', (string) ($totals['create_type'] ?? '')));
    }
    $gross = (float) $totals['gross'];
    $platformFee = (float) $totals['platform_fee'];
    $netPayout = (float) $totals['net'];
    $platformFeePercent = rtrim(rtrim(number_format((float) $totals['platform_fee_percent'], 2, '.', ''), '0'), '.');
    $eventId = $invoice->event_id;
@endphp
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="sec-label">
            <div class="row">
                <div class="col-md-8">
                    Invoice Details — {{ $invoice->invoice_no }}
                    @if($invoiceEvent)
                        <a href="{{ route('admin-cafe-manage-session-details', $invoiceEvent->id) }}" class="invoice-session-link">
                            <i class="fi fi-rr-calendar"></i> {{ $sessionRef ?: ('Session #'.$invoiceEvent->id) }}
                        </a>
                    @endif
                </div>
                <div class="col-md-4 text-end pe-0">
                    <a href="{{ route('admin-cafe-invoices', $eventId) }}" class="btn btn-rc-light">← Back to invoices</a>
                    <a href="javascript:void()" type="button" class="btn btn-rc-light ms-2" onclick="window.print()">Print / Download PDF</a>
                </div>
            </div>
        </div>

        <!-- Invoice -->
        <main class="invoice-page">

            <!-- Header -->
            <div class="inv-header">
                <div class="inv-logo">
                    <div class="inv-logo-mark">{{ $hostInitials ?: 'RC' }}</div>
                    <div>
                        <div class="inv-brand">{{ $hostName }}</div>
                        <div class="inv-brand-sub">{{ $hostCode ? $hostCode.' · ' : '' }}Session Host</div>
                    </div>
                </div>
                <div class="inv-meta">
                    <div class="inv-title">Invoice</div>
                    <div class="inv-ref">{{ $invoice->invoice_no }}</div>
                    <span class="status-pill {{ $approvalStatus }}">{{ $approvalStatus }}</span>
                    @if($isPaid && $paymentDate)
                        <div class="paid-note">Paid on {{ $paymentDate }}</div>
                    @endif
                </div>
            </div>

            <!-- Parties -->
            <div class="inv-parties">
                <div class="party-block">
                    <div class="party-label">Issued By (Host)</div>
                    <div class="party-name">{{ $hostName }}</div>
                    <div class="party-detail">
                        @if($hostCode){{ $hostCode }} <br>@endif
                        @if($hostEmail){{ $hostEmail }} <br>@endif
                        @if($hostOrg){{ $hostOrg }} <br>@endif
                        Issue Date: {{ $issueDate }} <br>
                        @if($isPaid)
                            Payment Date: <span class="text-success">{{ $paymentDate ?: '—' }}</span>
                        @else
                            Payment Status: <span class="text-danger">Awaiting payout</span>
                        @endif
                    </div>
                </div>
                <div class="party-block">
                    <div class="party-label primary">Billed To (Platform)</div>
                    <div class="party-name">Research Admission</div>
                    <div class="party-detail">
                        CAS Academy Ltd. <br>
                        91 Gell Street, Sheffield S3 7QT <br>
                        United Kingdom.
                    </div>
                </div>
            </div>

            <!-- Line items -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="center">Qty</th>
                        <th class="right">Rate</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- <tr>
                        <td>
                            <div class="item-name">Session hosting services</div>
                            <div class="item-desc">
                                {{ $sessionTitle }}
                                @if($sessionRef) · {{ $sessionRef }} @endif
                                · {{ $attendees }} {{ \Illuminate\Support\Str::plural('attendee', $attendees) }}
                            </div>
                        </td>
                        <td class="center">1</td>
                        <td class="right">{{ $money($gross) }}</td>
                        <td class="right"><span class="mono">{{ $money($gross) }}</span></td>
                    </tr> --}}
                    @if($platformFee > 0)
                        <tr>
                            <td>
                                <div class="item-name">{{ $sessionTitle }}</div>
                                <div class="item-desc">
                                    {{ collect([
                                        $sessionTypeLabel,
                                        $sessionRef,
                                        $attendees.' '.\Illuminate\Support\Str::plural('registration', $attendees),
                                        $attendedCount.' attended',
                                    ])->filter()->implode(' · ') }}
                                </div>
                            </td>
                            <td class="center">1</td>
                            <td class="right"> {{ $money($netPayout) }}</td>
                            <td class="right"><span class="mono"> {{ $money($netPayout) }}</span></td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Totals -->
            <div class="inv-totals">
                <div class="total-row">
                    <span class="lbl">Gross session revenue</span>
                    <span class="val">{{ $money($netPayout) }}</span>
                </div>
                {{-- <div class="total-row">
                    <span class="lbl">Platform fee ({{ $platformFeePercent }}%)</span>
                    <span class="val">− {{ $money($platformFee) }}</span>
                </div> --}}
                <div class="total-final">
                    <span class="lbl">Net Payout Due</span>
                    <span class="val">{{ $money($netPayout) }}</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="inv-footer">
                <div>
                    <div class="footer-label">Pay To (Host Bank Details)</div>
                    <div class="footer-text">
                        @if($invoiceHost?->phone)
                            Contact for payout confirmation: <strong>{{ $invoiceHost->phone }}</strong><br>
                        @endif
                        Payout bank details are not stored on the host profile yet — confirm the
                        receiving account with {{ $hostName }} before transferring.<br>
                        Reference: <strong>{{ $invoice->invoice_no }}</strong>
                    </div>
                </div>
            </div>

            <div class="inv-thanks">Generated by Research Café · finance@researchcafe.io</div>
        </main>
    </div>
</div>
@endsection

@push('js')
<script>

</script>
@endpush
