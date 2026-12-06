@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Invoice Details @endpush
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

    /* Dates */
    .inv-dates { display: flex; gap: 10px; margin-bottom: 24px; }
    .date-chip {
        flex: 1;
        background: #f6f5fb;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .date-chip-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .date-chip-val { 
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
     }
    .date-chip-val.danger { color: #d4472a; }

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
        .inv-header, .inv-dates { flex-direction: column; }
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
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="sec-label">
            <div class="row">
                <div class="col-md-8">
                    Invoice Details
                </div>
                <div class="col-md-4 text-end pe-0">
                    <a href="javascript:history.back()" class="btn btn-rc-light">← Back to invoices</a>
                    <a href="javascript:void()" type="button" class="btn btn-rc-light ms-2" onclick="window.print()">Print / Download PDF</a>
                </div>
            </div>
        </div>

        <!-- Invoice -->
        <main class="invoice-page">

            <!-- Header -->
            <div class="inv-header">
                <div class="inv-logo">
                    <div class="inv-logo-mark">LM</div>
                    <div>
                        <div class="inv-brand">Dr. Layla Mostafa</div>
                        <div class="inv-brand-sub">#HOST-0038 · Session Host</div>
                    </div>
                </div>
                <div class="inv-meta">
                    <div class="inv-title">Invoice</div>
                    <div class="inv-ref">INV-2026-031</div>
                    <span class="status-pill overdue">overdue</span>
                    <!-- For paid invoices: <div class="paid-note">Paid on 12 Mar 2026</div> -->
                </div>
            </div>

            <!-- Parties -->
            <div class="inv-parties">
                <div class="party-block">
                    <div class="party-label">Issued By (Host)</div>
                    <div class="party-name">Dr. Layla Mostafa</div>
                    <div class="party-detail">
                        #HOST-0038<br>
                        l.mostafa@researchu.ac.uk<br>
                        Research University, London, UK
                    </div>
                </div>
                <div class="party-block">
                    <div class="party-label primary">Billed To (Platform)</div>
                    <div class="party-name">Research Café Ltd</div>
                    <div class="party-detail">
                        Company No. 12345678<br>
                        finance@researchcafe.io<br>
                        42 Knowledge Row, London EC1A 1BB<br>
                        VAT: GB 123 456 789
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="inv-dates">
                <div class="date-chip">
                    <div class="date-chip-label">Issue Date</div>
                    <div class="date-chip-val">5 Mar 2026</div>
                </div>
                <div class="date-chip">
                    <div class="date-chip-label">Due Date</div>
                    <div class="date-chip-val text-danger">19 Mar 2026</div>
                </div>
                <div class="date-chip">
                    <div class="date-chip-label">Session</div>
                    <div class="date-chip-val">Qualitative Research Methods — Cohort 3</div>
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
                    <tr>
                        <td>
                            <div class="item-name">Session hosting services</div>
                            <div class="item-desc">Qualitative Research Methods — Cohort 3 · 20 attendees</div>
                        </td>
                        <td class="center">1</td>
                        <td class="right">£1,540.00</td>
                        <td class="right"><span class="mono">£1,540.00</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="item-name text-danger">Platform fee deduction (30%)</div>
                            <div class="item-desc">Agreed commission retained by Research Café Ltd</div>
                        </td>
                        <td class="center">1</td>
                        <td class="right text-danger">−30%</td>
                        <td class="right"><span class="mono text-danger">− £462.00</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- Totals -->
            <div class="inv-totals">
                <div class="total-row">
                    <span class="lbl">Gross session revenue</span>
                    <span class="val">£1,540.00</span>
                </div>
                <div class="total-row">
                    <span class="lbl">Platform fee (30%)</span>
                    <span class="val">− £462.00</span>
                </div>
                <div class="total-final">
                    <span class="lbl">Net Payout Due</span>
                    <span class="val">£1,078.00</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="inv-footer">
                <div>
                    <div class="footer-label">Notes</div>
                    <div class="footer-text">
                        This invoice is overdue. Please process the net payout of £1,078.00 to the host's
                        registered bank account immediately. Reference this invoice number on all transfers.
                    </div>
                </div>
                <div>
                    <div class="footer-label">Pay To (Host Bank Details)</div>
                    <div class="footer-text">
                        <strong>HSBC Business</strong><br>
                        Sort Code: <strong>40-12-34</strong><br>
                        Account: <strong>98076521</strong><br>
                        Reference: <strong>INV-2026-031</strong>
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
