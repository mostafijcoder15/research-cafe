<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0" id="payoutsTable">
            <thead>
                <tr>
                    <th class="text-center"></th>
                    <th style="width: 22%;">Host</th>
                    <th style="width: 22%;">Session</th>
                    <th class="text-center">Registered</th>
                    <th class="text-end">Amount</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Invoice</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payoutSessions as $event)
                    @php
                        $host = $event->hostMember;
                        $hostName = $host ? trim(($host->first_name ?? '') . ' ' . ($host->last_name ?? '')) : '—';
                        $initials = $host ? strtoupper(substr($host->first_name ?? '', 0, 1) . substr($host->last_name ?? '', 0, 1)) : '—';
                        $profilePhotoUrl = ($host && !empty($host->profile_photo))
                            ? tmp_aws_media($host->profile_photo)
                            : null;
                        $hasPhoto = !empty($profilePhotoUrl);
                        $hostCode = $event->payout_host_code;
                        $membershipNumber = $host->membership_number ?? null;
                        $currency = $event->admission_currency ?: '£';
                        $sessionType = normalize_event_session_type($event->session_type ?? null);
                        $sessionTypeMeta = [
                            \App\Models\Event::SESSION_TYPE_ESPRESSO => [
                                'label' => 'Espresso Session',
                                'class' => 'espresso',
                            ],
                            \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT => [
                                'label' => 'Double Shot',
                                'class' => 'double-shot',
                            ],
                            \App\Models\Event::SESSION_TYPE_CAFE_TALK => [
                                'label' => 'Café Talk',
                                'class' => 'cafe-talk',
                            ],
                        ];

                        if ($sessionType && isset($sessionTypeMeta[$sessionType])) {
                            $typeLabel = $sessionTypeMeta[$sessionType]['label'];
                            $typeClass = $sessionTypeMeta[$sessionType]['class'];
                        } else {
                            $typeLabel = [
                                'event' => 'Event',
                                'course' => 'Course',
                                'workshop' => 'Workshop',
                            ][$event->create_type] ?? ucfirst((string) $event->create_type);
                            $typeClass = $event->create_type ?: 'event';
                        }
                        $startDate = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
                        $endDate = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : null;
                        $now = now();

                        if ($endDate && $endDate->lt($now)) {
                            $payoutStatus = 'completed';
                            $payoutStatusLabel = 'Completed';
                            $payoutStatusClass = 'green';
                        } elseif ($startDate && $startDate->gt($now)) {
                            $payoutStatus = 'upcoming';
                            $payoutStatusLabel = 'Upcoming';
                            $payoutStatusClass = 'dark-blue';
                        } else {
                            $payoutStatus = 'pending';
                            $payoutStatusLabel = 'Pending';
                            $payoutStatusClass = 'orange';
                        }

                        $rowId = 'pq-' . $event->id;
                        $chkId = 'chk-' . $event->id;
                        $payoutInvoice = ($payoutInvoices ?? collect())->get($event->id);
                        // Only events.payout_invoice_status decides the button / message.
                        $approvalStatus = $event->payout_invoice_status ?: \App\Models\Event::PAYOUT_STATUS_PENDING;
                        if (! in_array($approvalStatus, \App\Models\Event::payoutStatuses(), true)) {
                            $approvalStatus = \App\Models\Event::PAYOUT_STATUS_PENDING;
                        }
                        $invoiceNo = $payoutInvoice->invoice_no ?? '';
                        // Invoice document lives at /admin/invoice-details/{payout_invoices.id}
                        $eventId = $event->id ?? null;
                        $invoicesUrl = $eventId ? route('admin-cafe-invoices', $eventId) : '';
                    @endphp
                    <tr data-status="{{ $payoutStatus }}" id="{{ $rowId }}">
                        <td class="text-center">
                            <div class="pq-check" onclick="toggleSelect('{{ $rowId }}',this)" id="{{ $chkId }}">✓</div>
                        </td>
                        <td>
                            <div class="d-flex gap-3">
                                <div class="avatar">
                                    @if($hasPhoto)
                                        <img src="{{ $profilePhotoUrl }}" class="img-fluid" alt="{{ $hostName }}">
                                    @else
                                        <span style="color: #272727">{{ $initials }}</span>
                                    @endif
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    @if($host)
                                        <a href="{{ route('admin.cafe-member-profile', $host->id) }}" class="theme-bold hov_clr">{{ $hostName }}</a>
                                    @else
                                        <span class="theme-bold">{{ $hostName }}</span>
                                    @endif
                                    <span class="light-text mt-0">
                                        @if($hostCode)
                                            {{ $hostCode }}
                                        @endif
                                        @if($hostCode && $membershipNumber)
                                            <span class="mx-1">&bull;</span>
                                        @endif
                                        @if($membershipNumber)
                                            {{ $membershipNumber }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $event->title }}
                            <div class="d-flex mt-1">
                                <span class="gen-badge {{ $typeClass }} me-2">{{ $typeLabel }}</span>
                                @if($endDate)
                                    <div class="light-text">
                                        {{ $payoutStatus === 'completed' ? 'Completed' : ($payoutStatus === 'upcoming' ? 'Starts' : 'Ends') }}
                                        {{ $payoutStatus === 'upcoming' && $startDate ? $startDate->format('d M Y') : $endDate->format('d M Y') }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            {{ (int) ($event->event_reg_members_count ?? 0) }}
                        </td>
                        <td class="text-end">
                            <div class="light-text mt-0 mb-1">Gross: {{ $currency }} {{ number_format((float) $event->payout_gross, 2) }}</div>
                            <div class="amount-gen-bold mb-1">{{ $currency }} {{ number_format((float) $event->payout_host_credit, 2) }}</div>
                            <div>Fee: {{ $currency }} {{ number_format((float) $event->payout_fee, 2) }}</div>
                        </td>
                        <td class="text-center">
                            <select class="form-control payout-approval-status" data-event-id="{{ $event->id }}">
                                <option value="pending" @selected($approvalStatus === 'pending')>Pending</option>
                                <option value="hold" @selected($approvalStatus === 'hold')>Hold</option>
                                <option value="approved" @selected($approvalStatus === 'approved')>Approved</option>
                            </select>
                        </td>
                        <td class="text-center payout-invoice-cell">
                            <div class="payout-invoice-action"
                                 data-event-id="{{ $event->id }}"
                                 data-host-id="{{ $event->host_member_id }}"
                                 data-event-title="{{ $event->title }}"
                                 data-host-name="{{ $hostName }}"
                                 data-amount="{{ number_format((float) $event->payout_host_credit, 2, '.', '') }}"
                                 data-currency="{{ $currency }}"
                                 data-status="{{ $approvalStatus }}"
                                 data-invoice-no="{{ $invoiceNo }}"
                                 data-invoice-id="{{ $eventId }}"
                                 data-invoice-url="{{ $invoicesUrl }}">
                                @if($eventId && $approvalStatus === 'approved')
                                    <a href="{{ $invoicesUrl }}"
                                       class="payout-invoice-link"
                                       title="View Invoice">
                                        <i class="fi fi-rr-file-invoice"></i>
                                    </a>
                                @elseif($approvalStatus === 'approved')
                                    <button type="button" class="btn-rc-light-sm mt-1 me-2 create-payout-invoice">
                                        Create Invoice
                                    </button>
                                @else
                                    <span class="light-text">—</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center justify-content-center">
                                <a href="javascript:void()"
                                   class="act-btn open_modal_page"
                                   title="View"
                                   data-url="{{ route('admin.modal-get', ['name' => 'payout_approval_details', 'id' => $event->id]) }}"
                                   data-eye_brow="Host ID: {{ $hostCode ?: ('#' . ($host->id ?? '')) }}"
                                   data-title="Approval Detail — {{ $hostName }}">
                                    <i class="fi fi-rr-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">No paid host sessions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-bar">
            <span class="pagination-info">
                <span>
                    Showing {{ $payoutSessions->count() }} of {{ $payoutSessions->count() }} paid host sessions
                    · Total to credit:
                    <span class="bold_text">£{{ number_format((float) ($payoutTotalCredit ?? 0), 2) }}</span>
                </span>
            </span>

            <!-- <div class="pagination-controls">
                <button type="button" class="btn-rc-light">
                    <i class="fi fi-rr-wallet me-2"></i>
                    Credit All Visible Wallets
                </button>
            </div> -->
        </div>
    </div>
</div>
