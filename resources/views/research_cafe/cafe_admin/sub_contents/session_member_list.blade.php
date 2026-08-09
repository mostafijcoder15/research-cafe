<style>
    #membersTableContainer .table-card,
    #membersTableContainer .table-responsive {
        overflow: visible !important;
    }
    #membersTableContainer .table-card tbody tr,
    #membersTableContainer .table-card td {
        overflow: visible;
    }
    #membersTable .host-fee{
        margin: 0 auto;
        width: fit-content;
    }
    #membersTable .host-fee input{
        width: 3.5rem;
        font-size: 11px;
        padding: 3px 8px;
    }
    #membersTable .save-row-btn{
        top: -3px;
        position: relative;
        margin-left: 6px;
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
                    <th style="width: 22%;">Member</th>
                    <th>Institution</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Payment</th>
                    <th class="text-center">Host Fee</th>
                    <th class="text-center">Attendance</th>
                    <th class="text-center">Registered</th>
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

                            if ($reservation->inline_payment === 'waived') {
                                $paymentKey = 'waived';
                                $paymentLabel = 'Waived';
                                $paymentClass = 'dark-blue';
                            } elseif ($reservation->payment_status === 'paid' || $reservation->inline_payment === 'paid') {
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
                            $attStatus = in_array($reservation->attendance_status, ['confirmed', 'attended', 'absent', 'pending'], true)
                                ? $reservation->attendance_status
                                : 'confirmed';
                            $attLabels = [
                                'confirmed' => 'Confirmed',
                                'attended' => 'Attended',
                                'absent' => 'Absent',
                                'pending' => 'Pending',
                            ];
                        @endphp
                        <tr data-payment="{{ $paymentKey }}" data-type="{{ $typeLabel }}" data-id="{{ $reservation->id }}">
                            <td><span class="sl-num">{{ str_pad($sl, 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="d-flex gap-3">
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
                                    {{-- @if($flagIso)
                                        <div class="avatar">
                                            <img src="{{ asset('assets/img/flags/4x3/' . $flagIso . '.svg') }}" class="img-fluid" alt="Profile">
                                        </div>
                                    @endif --}}
                                    <div class="d-flex flex-column gap-1">
                                        <span class="theme-bold">{{ $member->first_name }} {{ $member->last_name }}</span>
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
                            <td>
                                {{ $member->university ?? '' }}
                                @if(!empty($member->designation))
                                    <div class="light-text">{{ $member->designation }}</div>
                                @endif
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
                                <div class="d-flex gap-2 host-fee">
                                    <input
                                        type="text"
                                        class="form-control host-fee-input"
                                        name="host_fee"
                                        placeholder="Amount"
                                        value="{{ $reservation->host_fee !== null && $reservation->host_fee !== '' ? (fmod((float) $reservation->host_fee, 1) == 0 ? number_format((float) $reservation->host_fee, 0, '.', '') : number_format((float) $reservation->host_fee, 2, '.', '')) : '' }}"
                                    >
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="att-drop">
                                    <button type="button"
                                        class="gen-badge att-sel att-{{ $attStatus }}"
                                        data-val="{{ $attStatus }}"
                                        onclick="toggleAttMenu(this)">
                                        {{ $attLabels[$attStatus] }} <i class="fi fi-rr-angle-small-down"></i>
                                    </button>
                                    <ul class="att-drop-menu">
                                        <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'confirmed')">Confirmed</a></li>
                                        <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'attended')">Attended</a></li>
                                        <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'absent')">Absent</a></li>
                                        <li><a href="javascript:void(0)" onclick="setAttStatus(this, 'pending')">Pending</a></li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="light-text">
                                    @if(!empty($reservation->created_at))
                                        {{ \Carbon\Carbon::parse($reservation->created_at)->format('d M Y') }}
                                        <br>
                                        {{ \Carbon\Carbon::parse($reservation->created_at)->format('g:i A') }}
                                    @endif
                                </span>
                            </td>
                            <td class="text-center">
                                <button
                                    type="button"
                                    class="act-btn danger delete_session_member"
                                    data-id="{{ $reservation->id }}"
                                    title="Remove Member"
                                >
                                    <i class="fi fi-rr-trash"></i>
                                </button>
                                <button class="btn-rc-light-sm save-row-btn" onclick="saveRow(this)" data-id="{{ $reservation->id }}">Save</button>
                            </td>
                        </tr>
                    @endif
                @endforeach
                @unless($hasRows)
                    <tr>
                        <td colspan="9" class="text-center text-danger">No members registered for this session.</td>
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
                <span id="attendedCount" class="table-footer-attended bold_text text-success">0 attended</span>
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
        updateBannerStats(
            {{ (int) ($paidCount ?? 0) }},
            {{ (int) ($waivedCount ?? 0) }},
            {{ (float) ($hostFeeTotal ?? 0) }}
        );
    }
</script>
