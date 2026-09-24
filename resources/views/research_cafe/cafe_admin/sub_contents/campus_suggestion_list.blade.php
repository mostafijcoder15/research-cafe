@php
    $programmeLabels = [
        'bachelor' => 'Bachelor',
        'masters' => 'Masters',
        'mphil' => 'MPhil',
        'phd' => 'PhD',
    ];
@endphp
<style>
    .community-request-table .col-actions {
        width: 1%;
        min-width: 248px;
        white-space: nowrap;
        vertical-align: middle;
        text-align: right;
    }
    .community-request-table thead th.col-actions {
        text-align: right;
    }
    .community-request-actions {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: nowrap;
        gap: 6px;
    }
    .community-request-actions .btn-rc-light-sm,
    .community-request-actions .act-btn {
        flex-shrink: 0;
        white-space: nowrap;
    }
    .community-request-actions .review-btn {
        position: static;
        top: auto;
        margin-left: 0;
    }
    .community-request-actions .btn-reject-list {
        border-color: rgba(192, 57, 43, 0.4);
        color: #a32d2d;
        font-weight: 600;
    }
    .community-request-actions .btn-reject-list:hover {
        background: rgba(192, 57, 43, 0.08);
        color: #8b251f;
    }
    .rejection-remarks-tip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: rgba(192, 57, 43, 0.1);
        color: #a32d2d;
        cursor: pointer;
        vertical-align: middle;
        transition: background 0.15s ease;
    }
    .rejection-remarks-tip:hover,
    .rejection-remarks-tip.is-active {
        background: rgba(192, 57, 43, 0.18);
        color: #8b251f;
    }
    .rejection-remarks-tip .fi {
        font-size: 14px;
        line-height: 1;
    }
    .status-rejection-cell {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .tooltip-popup.rejection-remarks-popup {
        white-space: pre-wrap;
        max-width: 320px;
        line-height: 1.45;
        text-align: left;
        pointer-events: auto;
    }
    .tooltip-popup.rejection-remarks-popup .popup-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        opacity: 0.85;
        margin-bottom: 6px;
    }
    .community-request-table .col-submitted {
        width: 118px;
        min-width: 118px;
        vertical-align: middle;
    }
    .community-request-submitted {
        line-height: 1.35;
    }
    .community-request-submitted .submitted-date,
    .community-request-submitted .submitted-time {
        display: block;
        white-space: nowrap;
    }
    .community-request-submitted .submitted-time {
        font-size: 12px;
        margin-top: 2px;
    }
</style>
<div class="sec-label">All Community Requests</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0 community-request-table">
            <thead>
                <tr>
                    <th style="width: 22%;">Member</th>
                    <th style="width: 20%;">University</th>
                    <th style="width: 10%;">Country</th>
                    <th>Programmes</th>
                    <th class="col-submitted">Submitted</th>
                    <th style="width: 16%;">Status</th>
                    <th class="col-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @if($campusSuggestions->count() > 0)
                    @foreach($campusSuggestions as $row)
                        @php
                            $member = $row->member;
                            $programmes = collect($row->programmes ?? [])->map(function ($p) use ($programmeLabels) {
                                return $programmeLabels[$p] ?? ucfirst((string) $p);
                            })->implode(', ');
                            $reviewUrl = route('admin.modal-get', ['name' => 'campus_suggestion_review', 'id' => $row->id]);
                            $rejectUrl = route('admin.modal-get', ['name' => 'campus_suggestion_review', 'id' => $row->id, 'focus' => 'rejection']);
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    @if($member)
                                        <a href="{{ route('admin.cafe-member-profile', $member->id) }}">
                                            <span class="theme-bold">{{ $row->member_name ?: $member->full_name }}</span>
                                        </a>
                                    @else
                                        <span class="theme-bold">{{ $row->member_name ?: '—' }}</span>
                                    @endif
                                    <span class="light-text">{{ $row->member_email ?: optional($member)->email }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="uni-name">{{ $row->university_name ?: '—' }}</span>
                                @if($row->interested_students)
                                    <span class="light-text d-block mt-1">{{ (int) $row->interested_students }} interested students</span>
                                @endif
                            </td>
                            <td>{{ $row->country_name ?: '—' }}</td>
                            <td>
                                <span class="light-text">{{ $programmes !== '' ? $programmes : '—' }}</span>
                            </td>
                            <td class="col-submitted">
                                @if($row->created_at)
                                    <div class="community-request-submitted">
                                        <span class="submitted-date">{{ $row->created_at->format('d M Y') }}</span>
                                        <span class="submitted-time light-text">{{ $row->created_at->format('g:i A') }}</span>
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if((int) $row->status === \App\Models\CampusSuggestion::STATUS_PENDING)
                                    <span class="gen-badge orange">Pending review</span>
                                @elseif((int) $row->status === \App\Models\CampusSuggestion::STATUS_APPROVED)
                                    <span class="gen-badge green">Approved</span>
                                @else
                                    <div class="status-rejection-cell">
                                        <span class="gen-badge red">Rejection</span>
                                        @if(filled($row->rejection_remarks))
                                            <button type="button"
                                                class="rejection-remarks-tip"
                                                data-remarks-id="rejection-remarks-{{ $row->id }}"
                                                aria-label="View rejection reason"
                                                title="View rejection reason">
                                                <i class="fi fi-rr-comment-alt"></i>
                                            </button>
                                            <span id="rejection-remarks-{{ $row->id }}" class="d-none rejection-remarks-source">{{ $row->rejection_remarks }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="col-actions">
                                <div class="community-request-actions">
                                    <button type="button"
                                        class="act-btn danger delete_campus_suggestion"
                                        data-id="{{ $row->id }}"
                                        title="Delete request">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                    @if((int) $row->status === \App\Models\CampusSuggestion::STATUS_PENDING)
                                        <button type="button"
                                            class="btn-rc-light-sm btn-reject-list open_modal_page"
                                            data-url="{{ $rejectUrl }}"
                                            data-title="COMMUNITY REQUEST — REJECTION">
                                            Reject
                                        </button>
                                        <button type="button"
                                            class="btn-rc-light-sm open_modal_page review-btn"
                                            data-url="{{ $reviewUrl }}"
                                            data-title="COMMUNITY REQUEST">
                                            Review →
                                        </button>
                                    @else
                                        <button type="button"
                                            class="btn-rc-light-sm open_modal_page review-btn"
                                            data-url="{{ $reviewUrl }}"
                                            data-title="COMMUNITY REQUEST">
                                            View details →
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-danger text-center">No data found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($campusSuggestions->hasPages())
        <div class="d-flex justify-content-center py-3">
            {{ $campusSuggestions->links() }}
        </div>
    @endif
</div>

<script>
    $(function(){
        var $rejectionRemarksPopup = null;
        var $activeRejectionTipBtn = null;

        function closeRejectionRemarksPopup() {
            if ($rejectionRemarksPopup) {
                $rejectionRemarksPopup.remove();
                $rejectionRemarksPopup = null;
            }
            if ($activeRejectionTipBtn) {
                $activeRejectionTipBtn.removeClass('is-active');
                $activeRejectionTipBtn = null;
            }
        }

        function positionRejectionRemarksPopup($popup, targetEl) {
            requestAnimationFrame(function () {
                var rect = targetEl.getBoundingClientRect();
                $popup.addClass('bottom');
                $popup.css({
                    top: (rect.bottom + 8) + 'px',
                    left: Math.max(8, rect.left + (rect.width / 2) - ($popup.outerWidth() / 2)) + 'px'
                });
                $popup.addClass('show');
            });
        }

        $(document).on('click', '.rejection-remarks-tip', function (ev) {
            ev.preventDefault();
            ev.stopPropagation();

            var $btn = $(this);
            if ($activeRejectionTipBtn && $activeRejectionTipBtn.is($btn)) {
                closeRejectionRemarksPopup();
                return;
            }

            closeRejectionRemarksPopup();

            var sourceId = $btn.data('remarks-id');
            var $source = $('#' + sourceId);
            var remarks = $.trim($source.text());
            if (!remarks) {
                return;
            }

            $rejectionRemarksPopup = $('<div class="tooltip-popup rejection-remarks-popup bottom"></div>');
            $rejectionRemarksPopup.append($('<span class="popup-label"></span>').text('Rejection reason'));
            $rejectionRemarksPopup.append(document.createTextNode(remarks));
            $('body').append($rejectionRemarksPopup);

            $activeRejectionTipBtn = $btn.addClass('is-active');
            positionRejectionRemarksPopup($rejectionRemarksPopup, $btn.get(0));
        });

        $(document).on('click', function () {
            closeRejectionRemarksPopup();
        });

        $(document).on('click', '.rejection-remarks-popup', function (ev) {
            ev.stopPropagation();
        });

        $(window).on('scroll resize', closeRejectionRemarksPopup);

        $('.page-link').on('click', function(ev) {
            ev.preventDefault();
            closeRejectionRemarksPopup();
            $('#campusSuggestionTable').load($(this).attr('href'));
        });

        $(document).on('click', '.delete_campus_suggestion', function (ev) {
            ev.preventDefault();
            ev.stopPropagation();

            var id = $(this).data('id');
            var form_data = {
                _token: "{{ csrf_token() }}",
                delete_id: id,
            };

            swal({
                title: "Are you sure?",
                text: "This community request will be permanently deleted.",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
            }, function (isConfirm) {
                if (!isConfirm) {
                    return;
                }
                $.post("{{ route('admin.ajax-post', ['name' => 'delete_campus_suggestion']) }}", form_data)
                    .done(function (res) {
                        pop_up_msg(res.msg);
                        window.location.reload();
                    })
                    .fail(function (err) {
                        pop_up_msg(err_msg(err), 'error');
                    });
            });
        });
    });
</script>
