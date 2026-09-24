@extends('modal_pages.base')
@php
    $suggestion = $campusSuggestion;
    $member = $suggestion->member;
    $programmeLabels = [
        'bachelor' => 'Bachelor',
        'masters' => 'Masters',
        'mphil' => 'MPhil',
        'phd' => 'PhD',
    ];
    $programmes = collect($suggestion->programmes ?? [])->map(function ($p) use ($programmeLabels) {
        return $programmeLabels[$p] ?? ucfirst((string) $p);
    })->implode(', ');
    $isPending = (int) $suggestion->status === \App\Models\CampusSuggestion::STATUS_PENDING;
    $openRejectionPanel = !empty($openRejectionPanel);
@endphp
<style>
    .community-request-rejection-panel {
        background: rgba(192, 57, 43, 0.06);
        border: 1px solid rgba(192, 57, 43, 0.22);
        border-radius: var(--radius-sm);
        padding: 14px 16px;
        margin-top: 4px;
    }
    .community-request-rejection-panel .panel-title {
        font-size: 13px;
        font-weight: 700;
        color: #a32d2d;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .community-request-rejection-panel .panel-cancel-link {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        background: none;
        border: 0;
        padding: 0;
        cursor: pointer;
        text-decoration: underline;
        white-space: nowrap;
    }
    .community-request-rejection-panel .panel-cancel-link:hover {
        color: var(--text-primary, #333);
    }
    .community-request-rejection-panel .panel-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .community-request-decision-hint {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }
    .btn-reject-outline {
        border-color: rgba(192, 57, 43, 0.45) !important;
        color: #a32d2d !important;
    }
    .btn-reject-outline:hover {
        background: rgba(192, 57, 43, 0.08) !important;
    }
    .btn-confirm-rejection {
        background: #c0392b !important;
        border-color: #c0392b !important;
    }
</style>
@section('main')
<form class="campus_suggestion_review_form" action="{{ route('admin.ajax-post', ['name' => 'campus_suggestion_review']) }}" method="POST">
{{ csrf_field() }}
<input type="hidden" name="id" value="{{ $suggestion->id }}">
<input type="hidden" id="campus_suggestion_status" name="status" value="">
<div class="body-inner">
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="text-label">Member</div>
            <div class="text-value">{{ $suggestion->member_name ?: optional($member)->full_name ?: '—' }}</div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="text-label">Email</div>
            <div class="text-value">{{ $suggestion->member_email ?: optional($member)->email ?: '—' }}</div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="text-label">University</div>
            <div class="text-value">{{ $suggestion->university_name ?: '—' }}</div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="text-label">Country (present location)</div>
            <div class="text-value">{{ $suggestion->country_name ?: '—' }}</div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="text-label">Programmes offered</div>
            <div class="text-value">{{ $programmes !== '' ? $programmes : '—' }}</div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="text-label">Recommended faculty (Advisor)</div>
            <div class="text-value">
                @if($suggestion->faculty_name || $suggestion->faculty_designation || $suggestion->faculty_email)
                    {{ $suggestion->faculty_name ?: '—' }}
                    @if($suggestion->faculty_designation)
                        <span class="light-text"> · {{ $suggestion->faculty_designation }}</span>
                    @endif
                    @if($suggestion->faculty_email)
                        <br><span class="light-text">{{ $suggestion->faculty_email }}</span>
                    @endif
                @else
                    —
                @endif
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="text-label">Interested students</div>
            <div class="text-value">{{ $suggestion->interested_students !== null ? (int) $suggestion->interested_students : '—' }}</div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="text-label">Submitted</div>
            <div class="text-value">{{ $suggestion->created_at ? $suggestion->created_at->format('d M Y, g:i A') : '—' }}</div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="text-label">Additional notes</div>
            <div class="text-value">{!! nl2br(e($suggestion->additional_notes ?: '—')) !!}</div>
        </div>

        @if($isPending)
            <div class="col-md-12">
                <div class="community-request-decision-hint">
                    Approve to accept this request, or reject with remarks that the member will see on their community page.
                </div>
                <div class="community-request-rejection-panel" id="rejectionRemarksWrap" @if(!$openRejectionPanel) style="display:none;" @endif>
                    <div class="panel-title">
                        <span><i class="fi fi-rr-comment-alt"></i> Rejection remarks</span>
                        <button type="button" class="panel-cancel-link" id="campus_suggestion_panel_cancel">Close</button>
                    </div>
                    <div class="panel-sub">Required. This reason is shown to the member as: <em>Declined — Reason: …</em></div>
                    <textarea class="form-control" name="rejection_remarks" id="rejection_remarks" rows="4" placeholder="Explain why this community request cannot be approved at this time…"></textarea>
                </div>
            </div>
        @endif

        @if(!$isPending)
            <div class="col-md-12 mt-2">
                @if((int) $suggestion->status === \App\Models\CampusSuggestion::STATUS_APPROVED)
                    <span class="gen-badge green">Approved</span>
                @else
                    <span class="gen-badge red">Rejection</span>
                @endif
                @if($suggestion->reviewed_at)
                    <span class="light-text ms-2">Reviewed {{ $suggestion->reviewed_at->format('d M Y, g:i A') }}</span>
                @endif
                @if((int) $suggestion->status === \App\Models\CampusSuggestion::STATUS_DENIED && filled($suggestion->rejection_remarks))
                    <div class="community-request-rejection-panel mt-2 mb-0">
                        <div class="panel-title">Rejection reason</div>
                        <div class="text-value mt-1 mb-0">{!! nl2br(e($suggestion->rejection_remarks)) !!}</div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@if($isPending)
<div class="modal-footer-rc">
    <div class="modal-footer-actions">
        <button type="button" class="btn-rc-light btn-reject-outline" id="campus_suggestion_reject_btn" @if($openRejectionPanel) style="display:none;" @endif>
            <i class="fi fi-rr-cross"></i> Reject request
        </button>
        <button type="button" class="btn-rc-light @if(!$openRejectionPanel) d-none @endif" id="campus_suggestion_cancel_reject_btn">
            <i class="fi fi-rr-arrow-left"></i> Back to review
        </button>
    </div>
    <button type="button" class="btn-modal-rc review_decision_btn" id="campus_suggestion_approve_btn" data-status="1" @if($openRejectionPanel) style="display:none;" @endif>
        <i class="fi fi-rr-check"></i> Approve request
    </button>
    <button type="button" class="btn-modal-rc btn-confirm-rejection @if(!$openRejectionPanel) d-none @endif" id="campus_suggestion_confirm_reject_btn">
        <i class="fi fi-rr-cross"></i> Confirm rejection
    </button>
</div>
@endif
</form>
@endsection

<script>
    $(function(){
        var $remarksWrap = $('#rejectionRemarksWrap');
        var $rejectBtn = $('#campus_suggestion_reject_btn');
        var $cancelRejectBtn = $('#campus_suggestion_cancel_reject_btn');
        var $confirmRejectBtn = $('#campus_suggestion_confirm_reject_btn');
        var $approveBtn = $('#campus_suggestion_approve_btn');
        var openRejectionPanel = @json($openRejectionPanel);

        function submitCommunityRequestReview(self) {
            ajax_form(self, function(){
                window.location.reload();
            });
        }

        function showRejectionPanel() {
            $remarksWrap.slideDown(150);
            $rejectBtn.hide();
            $approveBtn.hide();
            $cancelRejectBtn.removeClass('d-none').show();
            $confirmRejectBtn.removeClass('d-none').show();
            $('#rejection_remarks').focus();
        }

        function hideRejectionPanel() {
            $remarksWrap.slideUp(150);
            $confirmRejectBtn.addClass('d-none').hide();
            $cancelRejectBtn.addClass('d-none').hide();
            $rejectBtn.show();
            $approveBtn.show();
        }

        $rejectBtn.on('click', showRejectionPanel);
        $cancelRejectBtn.on('click', hideRejectionPanel);
        $('#campus_suggestion_panel_cancel').on('click', hideRejectionPanel);

        if (openRejectionPanel) {
            showRejectionPanel();
        }

        $confirmRejectBtn.on('click', function () {
            var remarks = $.trim($('#rejection_remarks').val());
            if (!remarks) {
                pop_up_msg('Please add rejection remarks before confirming.', 'error');
                $('#rejection_remarks').focus();
                return;
            }
            $('#campus_suggestion_status').val('2');
            submitCommunityRequestReview($('.campus_suggestion_review_form'));
        });

        $approveBtn.on('click', function () {
            $('#campus_suggestion_status').val('1');
            $('#rejection_remarks').val('');
            submitCommunityRequestReview($('.campus_suggestion_review_form'));
        });

        $('.campus_suggestion_review_form').on('submit', function(event){
            event.preventDefault();
        });
    });
</script>
