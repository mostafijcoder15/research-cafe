<style>
    #membersTableContainer .table-card,
    #membersTableContainer .table-responsive {
        overflow: visible !important;
    }
    #membersTableContainer .table-card tbody tr,
    #membersTableContainer .table-card td {
        overflow: visible;
    }
    #membersTableContainer .att-drop {
        position: relative;
        display: inline-block;
        text-align: left;
    }
    #membersTableContainer .att-drop .att-sel {
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 0;
        appearance: none;
    }
    #membersTableContainer .att-drop .att-drop-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%);
        z-index: 1080;
        min-width: 9.5rem;
        padding: 6px;
        margin: 0;
        list-style: none;
        border: 1px solid var(--border, #e5e5ef);
        border-radius: var(--radius-sm, 8px);
        box-shadow: 0 10px 28px rgba(30, 27, 58, 0.14);
        background: #fff;
    }
    #membersTableContainer .att-drop.open .att-drop-menu {
        display: block;
    }
    #membersTableContainer .att-drop .att-drop-menu li a {
        display: block;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--navy, #1e1b3a);
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
    }
    #membersTableContainer .att-drop .att-drop-menu li a:hover {
        background: #eaeaf9;
        color: var(--navy, #1e1b3a);
    }
    #membersTableContainer tr.row-withdrawn .member-name,
    #membersTableContainer tr.row-withdrawn .gen-badge.user-type,
    #membersTableContainer tr.row-withdrawn td .gen-badge:not(.att-sel) {
        color: #8b8b9a !important;
        background: #f1f1f4 !important;
    }
    #membersTableContainer tr.row-withdrawn .member-name {
        background: transparent !important;
    }
    #membersTableContainer .table-card .avatar,
    #membersTable .avatar {
        position: relative;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        line-height: 1;
        border: 0;
        background: var(--primary-soft, #eaeaf9);
    }
    #membersTableContainer .table-card .avatar img,
    #membersTable .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border: 0;
        border-radius: 0;
    }
    #membersTableContainer tr.row-withdrawn .avatar::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(156, 156, 166, 0.42);
        border-radius: inherit;
        pointer-events: none;
    }
    #membersTableContainer tr.row-withdrawn .att-sel.is-locked {
        background: #f3f4f6 !important;
        color: #6b7280 !important;
        cursor: default;
        pointer-events: none;
    }
    #membersTableContainer .withdrawn-time {
        display: block;
        margin-top: 4px;
        font-size: 11px;
        line-height: 1.3;
        color: #8b8b9a;
        cursor: help;
    }

    .msg-box .msg-btn {
        font-size: .725rem;
        font-weight: 500;
        color: #372580;
        border: 1px solid #c8c8f0;
        border-radius: 6px;
        padding: 3px 9px;
        cursor: pointer;
        font-family: "Inter", sans-serif;
        letter-spacing: .2px;
        width: fit-content;
        margin: 0 auto;
        gap: 6px;
        display: inline-flex;
    }
    .msg-box .msg-btn .fi{
        font-size: 10px;
        margin-top: 2px;
    }
    .msg-box .msg-btn .dot{
        background: #d97706;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 2.5px;
    }
    .msg-box .msg-btn.msg-btn-unread {
        border-color: #1e7a6a;
    }
    .msg-box .msg-text {
        font-weight: 300;
        font-size: .75rem;
        color: #8886aa;
        display: block;
        margin-top: 6px;
    }
    .msg-box.replied .msg-text {
        color: #1e7a6a;
    }
    .msg-box.awaiting .msg-text {
        color: #d97706;
    }
</style>
@php
    $levelMap = [
        1 => 'Student',
        2 => 'PhD Applicant',
        3 => 'PhD Student',
        4 => 'Postdoctoral Researcher',
        5 => 'Academic Faculty',
        6 => 'Research Professional',
    ];
    $classMap = [
        1 => 'role-student',
        2 => 'role-phd-applicant',
        3 => 'role-phd-student',
        4 => 'role-postdoc',
        5 => 'role-faculty',
        6 => 'role-research',
    ];
@endphp
<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0" id="membersTable">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Member</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Payment</th>
                    <th class="text-center">Attendance</th>
                    <th class="text-center">Registered</th>
                    <th class="text-center">Messages</th>
                    <th class="text-center">Save</th>
                </tr>
            </thead>
            <tbody id="membersBody">
                @php $hasRows = false; @endphp
                @foreach($sessionMembers as $key => $reservation)
                    @php
                        $member = $reservation->member;
                    @endphp
                    @if($member)
                        @php
                            $hasRows = true;
                            $typeLabel = $levelMap[$member->current_level] ?? '';
                            $typeClass = $classMap[$member->current_level] ?? '';

                            if ($reservation->payment_status === 'waived') {
                                $paymentKey = 'waived';
                                $paymentLabel = 'Waived';
                                $paymentClass = 'dark-blue';
                            } elseif ($reservation->payment_status === 'paid') {
                                $paymentKey = 'paid';
                                $paymentLabel = 'Paid';
                                $paymentClass = 'green';
                            } elseif ($reservation->payment_status === 'free') {
                                $paymentKey = 'free';
                                $paymentLabel = 'Free';
                                $paymentClass = 'orange';
                            } else {
                                $paymentKey = 'pending';
                                $paymentLabel = 'Pending';
                                $paymentClass = 'orange';
                            }

                            $flagIso = strtolower(cn($member, 'presentLocation.iso_3166_2', ''));
                            $sl = $sessionMembers->firstItem() ? ($sessionMembers->firstItem() + $key) : ($key + 1);
                            $attStatus = in_array($reservation->attendance_status, ['attended', 'absent', 'pending', 'withdrawn', 'refund'], true)
                                ? $reservation->attendance_status
                                : 'pending';
                            $attLabels = [
                                'attended' => 'Attended',
                                'absent' => 'Absent',
                                'pending' => 'Pending',
                                'withdrawn' => 'Withdrawn',
                                'refund' => 'Refund',
                            ];
                            $refundReason = $attStatus === 'refund' ? trim((string) ($reservation->refund_reason ?? '')) : '';
                            $isWithdrawn = ($reservation->attendance_status ?? '') === 'withdrawn'
                                || ($reservation->status ?? '') === 'cancelled';

                            // Same visibility rules as the member booking-list "Contact your Consultant" button:
                            // paid session, session ended (end date + time), and attended when host is a member.
                            $canMessageParticipant = ($event->admission_type ?? '') !== 'free'
                                && $reservation->payment_status === 'paid'
                                && event_session_has_ended($event)
                                && (($event->host_type ?? '') !== 'member' || $reservation->attendance_status === 'attended');

                            $convStat = $conversationStats[$member->id] ?? ['count' => 0, 'unread' => 0];
                            $withdrawnAtLabel = '';
                            if ($isWithdrawn) {
                                $withdrawnAt = $reservation->cancelled_at ?: $reservation->updated_at;
                                if ($withdrawnAt) {
                                    $viewerTz = local_tz(\Auth::guard('researchcafe')->user());
                                    $withdrawnAtLabel = \Carbon\Carbon::parse($withdrawnAt)
                                        ->timezone($viewerTz)
                                        ->format('d M Y, h:i A');
                                }
                            }
                        @endphp
                        <tr class="{{ ($isWithdrawn || $attStatus === 'refund') ? 'row-withdrawn' : '' }}" data-withdrawn="{{ $isWithdrawn ? '1' : '0' }}" data-refund="{{ $attStatus === 'refund' ? '1' : '0' }}" data-payment="{{ $paymentKey }}" data-type="{{ $typeLabel }}" data-id="{{ $reservation->id }}" data-refund-reason="{{ $refundReason }}">
                            <td><span class="sl-num">{{ str_pad($sl, 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="d-flex gap-3">
                                    @if($flagIso)
                                        <div class="avatar">
                                            <img src="{{ asset('assets/img/flags/4x3/' . $flagIso . '.svg') }}" class="img-fluid" alt="Profile">
                                        </div>
                                    @else
                                        <div class="avatar">
                                            <span>
                                                {{
                                                    strtoupper(
                                                        substr($member->first_name ?? '', 0, 1) .
                                                        substr($member->last_name ?? '', 0, 1)
                                                    )
                                                }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="d-flex flex-column gap-1">
                                        <span class="bold-line-sm member-name">{{ $member->first_name }} {{ $member->last_name }}</span>
                                        @if(!empty($member->membership_number) || !empty($reservation->ref_no))
                                            <span class="light-text mt-0">
                                                @if(!empty($member->membership_number))
                                                    {{ $member->membership_number }}
                                                @endif
                                                @if(!empty($member->membership_number) && !empty($reservation->ref_no))
                                                    <span class="mx-1">&bull;</span>
                                                @endif
                                                @if(!empty($reservation->ref_no))
                                                    Ref: {{ $reservation->ref_no }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($typeLabel)
                                    <span class="gen-badge user-type {{ $typeClass }}">{{ $typeLabel }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="gen-badge {{ $paymentClass }}">{{ $paymentLabel }}</span>
                                @if($paymentLabel == 'Paid')
                                    @php
                                        $payAmount = $reservation->paid_amount ?? $reservation->total_amount ?? optional($event ?? null)->admission_amount ?? 0;
                                        $payCurrency = getCurrencySymbol($reservation->currency ?? optional($event ?? null)->admission_currency ?? '');
                                        $formattedPayAmount = fmod((float) $payAmount, 1) == 0
                                            ? number_format((float) $payAmount, 0)
                                            : number_format((float) $payAmount, 2);
                                    @endphp
                                    @if((float) $payAmount > 0)
                                        <div class="light-text">{{ trim($payCurrency . ' ' . $formattedPayAmount) }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                @if($attStatus === 'refund')
                                    <span class="gen-badge att-sel att-withdrawn is-locked" data-val="refund">Refund</span>
                                    @if($refundReason !== '')
                                        <span class="refund-reason-note light-text">{{ $refundReason }}</span>
                                    @endif
                                @elseif($isWithdrawn)
                                    <span class="gen-badge att-sel att-withdrawn is-locked" data-val="withdrawn">Withdrawn</span>
                                @else
                                    <div class="att-drop">
                                        <button type="button"
                                            class="gen-badge att-sel att-{{ $attStatus }}"
                                            data-val="{{ $attStatus }}"
                                            onclick="toggleAttMenu(this)">
                                            {{ $attLabels[$attStatus] }} <i class="fi fi-rr-angle-small-down"></i>
                                        </button>
                                        <ul class="att-drop-menu">
                                            <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                            <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                            <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                            <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'withdrawn')">Withdrawn</a></li>
                                        </ul>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="light-text tooltips" data-bs-toggle="tooltip" data-bs-placement="top" title="Registration time">
                                    {{ !empty($reservation->created_at) ? \Carbon\Carbon::parse($reservation->created_at)->format('d M Y') : '' }}
                                </span>
                                @if($isWithdrawn && $withdrawnAtLabel !== '')
                                    <span class="withdrawn-time tooltips" data-bs-toggle="tooltip" data-bs-placement="top" title="Withdrawn time.">{{ $withdrawnAtLabel }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($canMessageParticipant)
                                    <div class="msg-box {{ $convStat['unread'] > 0 ? 'awaiting' : ($convStat['count'] > 0 ? 'replied' : '') }}">
                                        <div class="msg-btn open_modal_page{{ $convStat['unread'] > 0 ? ' msg-btn-unread' : '' }}"
                                            data-url="{{ route('modal-get', ['name' => 'session_member_messages', 'event_id' => $reservation->event_id, 'member_id' => $reservation->member_id]) }}"
                                            data-eye_brow=""
                                            data-title="{{ $event->title }}">
                                            <i class="fi fi-rr-comment-dots"></i>
                                            <span>&bull;</span>
                                            {{ $convStat['count'] }}
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                @unless($isWithdrawn || $attStatus === 'refund')
                                    <button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)" data-id="{{ $reservation->id }}">Save</button>
                                @endunless
                            </td>
                        </tr>
                    @endif
                @endforeach
                @unless($hasRows)
                    <tr>
                        <td colspan="7" class="text-center text-danger">No members registered for this session.</td>
                    </tr>
                @endunless
            </tbody>
        </table>
        <div class="pagination-bar">
            <span class="pagination-info">
                @if($sessionMembers->count())
                    <span id="visibleCount">{{ $sessionMembers->total() }}</span> members shown &nbsp;·&nbsp;
                @else
                    <span id="visibleCount">0</span> members shown &nbsp;·&nbsp;
                @endif
                <span id="attendedCount" class="table-footer-attended text-success">0 attended</span>
            </span>

            <div class="pagination-controls">
                {{ $sessionMembers->appends(request()->all())->links() }}
            </div>
        </div>
    </div>
</div>
<script>
    if (typeof updateAttendedCount === 'function') updateAttendedCount();
    if (typeof updateBannerStats === 'function') {
        updateBannerStats({{ (int) ($paidCount ?? 0) }}, {{ (int) ($waivedCount ?? 0) }});
    }
    if (window.bootstrap && bootstrap.Tooltip) {
        document.querySelectorAll('#membersTableContainer .tooltips').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }
</script>
