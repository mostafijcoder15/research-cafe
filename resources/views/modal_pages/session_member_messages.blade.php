@extends('modal_pages.base')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
.body-inner .msg-card {
    overflow: hidden;
    border-radius: var(--radius);
}
.body-inner .msg-card .header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding: 1rem;
    border-bottom: 1.5px solid var(--border);
    background: #faf2f9;
}
.body-inner .msg-card .header .icon {
    width: 66px;
    height: 44px;
    border-radius: 8px;
    background: #fff;
    font-size: 18px;
}
.body-inner .msg-card .header .title {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-muted);
}
.body-inner .msg-card .messages {
    padding: 1rem;
    background: #f7f5f59c;
    max-height: 16rem;
}
.body-inner .msg-card .messages .msg {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
}
.body-inner .msg-card .messages .msg:last-child {
    margin-bottom: 0;
}
.body-inner .msg-card .messages .msg.right {
    flex-direction: row-reverse;
}
.body-inner .msg-card .messages .msg .avatar {
    flex: none;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e8e8ee;
}
.body-inner .msg-card .messages .msg .avatar img {
    width: 100%;
    border-radius: 8px;
}
.body-inner .msg-card .messages .msg.left .avatar {
    background: #ececf8c9;
}
.body-inner .msg-card .messages .msg.right .avatar {
    background: var(--primary-soft);
}
.body-inner .msg-card .messages .msg .body {
    max-width: 775px;
}
.body-inner .msg-card .messages .msg.right .body {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}
.body-inner .msg-card .messages .msg .body .meta {
    margin-bottom: 8px;
    font-size: 12.5px;
    color: #75747e;
    font-weight: 300;
    line-height: 1.25;
}
.body-inner .msg-card .messages .msg .body .meta strong {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--navy);
    top: -1px;
    position: relative;
    display: block;
}
.body-inner .msg-card .messages .msg.right .body .meta {
    text-align: right;
}
.body-inner .msg-card .messages .msg.right .body .meta strong {
    display: inline-block;
    margin-right: 4px;
}
.body-inner .msg-card .messages .msg:not(.right) .meta strong {
    margin-left: 0;
}
.body-inner .msg-card .messages .msg .body .bubble {
    padding: 1rem;
    border-radius: var(--radius);
}
.body-inner .msg-card .messages .msg.left .bubble {
    background: #ececf8c9;
    border-top-left-radius: 0;
}
.body-inner .msg-card .messages .msg.right .bubble {
    background: var(--primary-soft);
    border-top-right-radius: 0;
}
.body-inner .msg-card .composer {
    border-top: 1.5px solid var(--border);
    padding: 1rem;
    background: #f0f0f09c;
}
.body-inner .msg-card .composer .btn-box {
    width: fit-content;
    margin-left: auto;
    margin-top: 1rem;
    display: block;
}
.body-inner .msg-card .composer .btn-rc-light {
    padding: .25rem .75rem;
    margin-top: 16px;
}
.body-inner .msg-card .composer .notice {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 14px;
    padding: 14px 18px;
    background: #edeaf5;
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 400;
}
.body-inner .msg-card .composer .notice svg {
    flex: none;
}
.body-inner .msg-card .composer .editor.is-locked {
    pointer-events: none;
    opacity: .65;
}
.body-inner .msg-card .composer .btn:disabled {
    opacity: .55;
    cursor: not-allowed;
}

textarea {
    resize: vertical;
    min-height: 80px;
    line-height: 1.6;
}

/* Fonts */
.ql-font-sans { font-family: sans-serif; }
.ql-font-serif { font-family: serif; }
.ql-font-monospace { font-family: monospace; }
.ql-font-arial { font-family: Arial, sans-serif; }
.ql-font-roboto { font-family: 'Roboto', sans-serif; }
.ql-font-times { font-family: 'Times New Roman', serif; }
.ql-font-courier { font-family: 'Courier New', monospace; }
.ql-font-georgia { font-family: Georgia, serif; }
.ql-font-verdana { font-family: Verdana, sans-serif; }
.ql-font-tahoma { font-family: Tahoma, sans-serif; }

/* Font labels */
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans-serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans-serif"]::before { content: "sans-serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before { content: "serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before { content: "monospace"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="arial"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="arial"]::before { content: "Arial, sans-serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="roboto"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="roboto"]::before { content: "'Roboto', sans-serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="times"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="times"]::before { content: "'Times New Roman', serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="courier"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="courier"]::before { content: "'Courier New', monospace"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before { content: "Georgia, serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="verdana"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="verdana"]::before { content: "Verdana, sans-serif"; }
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="tahoma"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="tahoma"]::before { content: "Tahoma, sans-serif"; }

/* Size labels */
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="10px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="10px"]::before { content: "10"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before { content: "12"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before { content: "14"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before { content: "16"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before { content: "18"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before { content: "24"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before { content: "32"; }
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before { content: "48"; }

.ql-editor strong,
.ql-editor b {
    font-weight: 700 !important;
}
.ql-editor.ql-blank:focus::before {
    content: none !important;
}
.ql-toolbar.ql-snow {
    background: #fff;
    border: none;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
.ql-snow * {
    background: #fff;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.ql-container.ql-snow {
    border: none;
}

#modal_page .modal-dialog.modal-lg {
    max-width: 875px;
}
</style>

@section('main')
@php
    $participantName = trim(($participant->first_name ?? '') . ' ' . ($participant->last_name ?? '')) ?: 'Member';
@endphp
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="msg-card"
                data-event-id="{{ $event->id }}"
                data-member-id="{{ $participant->id }}"
                data-locked="{{ $conversationLocked ? '1' : '0' }}"
                data-thread-url="{{ $threadUrl }}"
                data-send-url="{{ $sendUrl }}">
                <div class="header">
                    <div class="d-flex gap-3 icon-with-text">
                        <div class="d-flex align-items-center justify-content-center icon">
                            <i class="fi fi-rr-messages-question"></i>
                        </div>
                        <div>
                            <span class="title">Messages with {{ $participantName }}</span>
                            <span class="light-text d-block">Private to this participant. Reply to questions, share the recording or follow up after the session — the thread stays open for 10 days after the session ends.</span>
                        </div>
                    </div>
                    <span class="gen-badge {{ $conversationLocked ? 'red' : 'green' }}">{{ $conversationLocked ? 'Closed' : 'Open' }}</span>
                </div>
                <div class="messages scroll_bar">
                    <div class="light-text text-center consultant-empty">Loading conversation…</div>
                </div>
                <div class="composer">
                    <textarea
                        class="form-control description"
                        name="description"
                        hidden
                        {{ $conversationLocked ? 'disabled' : '' }}
                    ></textarea>
                    <div class="editor {{ $conversationLocked ? 'is-locked' : '' }}" style="height:100px;"></div>
                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-rc-light close-msg">Close</button>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-box">
                                <button type="button" class="btn gen_btn_cl"{{ $conversationLocked ? ' disabled' : '' }}>Clear</button>
                                <button type="button" class="btn gen_btn send-msg"{{ $conversationLocked ? ' disabled' : '' }}>Send Response</button>
                            </div>
                        </div>
                    </div>
                    <div class="notice">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                        <span class="notice-text">{{ $conversationLocked ? 'This conversation can no longer receive new messages.' : 'This conversation locked 10 days after the session and can no longer receive new messages.' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    var SESSION_MEMBER_CSRF = @json(csrf_token());

    function sessionMemberEsc(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function sessionMemberInitials(name) {
        var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return 'M';
        var first = parts[0].charAt(0);
        var last = parts.length > 1 ? parts[parts.length - 1].charAt(0) : '';
        return (first + last).toUpperCase();
    }

    function buildSessionMemberMessageHtml(m) {
        var isHost = m.sender === 'admin';
        var cls = isHost ? 'msg right' : 'msg left';
        var initials = m.initials || sessionMemberInitials(m.name);
        var avatarHtml;

        if (m.avatar_url) {
            avatarHtml = '<div class="avatar"><img src="' + sessionMemberEsc(m.avatar_url) + '" alt="' + sessionMemberEsc(m.name || 'Member') + '"></div>';
        } else {
            avatarHtml = '<div class="avatar">' + sessionMemberEsc(initials) + '</div>';
        }

        var metaHtml = isHost
            ? '<strong>' + sessionMemberEsc(m.name || 'Consultant') + '</strong> ' + sessionMemberEsc(m.time || '') +
              (m.meta ? '<span class="d-block">' + sessionMemberEsc(m.meta) + '</span>' : '')
            : '<strong>' + sessionMemberEsc(m.name || 'Member') + ' <span class="gen-badge ms-1">Member</span></strong> ' + sessionMemberEsc(m.time || '');

        return '<div class="' + cls + '">' +
            avatarHtml +
            '<div class="body">' +
                '<div class="meta">' + metaHtml + '</div>' +
                '<div class="bubble">' + (m.body || '') + '</div>' +
            '</div>' +
        '</div>';
    }

    function renderSessionMemberMessages(card, data) {
        var $messages = card.find('.messages');
        $messages.empty();

        var list = (data && data.messages) || [];

        if (!list.length) {
            $messages.append('<div class="light-text text-center consultant-empty">No messages yet.</div>');
        } else {
            list.forEach(function (m) {
                $messages.append(buildSessionMemberMessageHtml(m));
            });
        }

        if ($messages.length) {
            $messages.scrollTop($messages[0].scrollHeight);
        }
    }

    function applySessionMemberLock(card, locked) {
        card.data('locked', locked ? 1 : 0);

        card.find('.header .gen-badge').first()
            .toggleClass('green', !locked)
            .toggleClass('red', locked)
            .text(locked ? 'Closed' : 'Open');

        var quill = card.find('.editor').data('quill');
        if (quill) {
            if (locked) { quill.disable(); } else { quill.enable(); }
        }
        card.find('.editor').toggleClass('is-locked', !!locked);
        card.find('.composer textarea.description').prop('disabled', !!locked);
        card.find('.send-msg, .gen_btn_cl').prop('disabled', !!locked);
        card.find('.notice-text').text(locked
            ? 'This conversation can no longer receive new messages.'
            : 'This conversation locked 10 days after the session and can no longer receive new messages.');
    }

    function initSessionMemberQuill() {
        if (typeof Quill === 'undefined') return;

        var Font = Quill.import('formats/font');
        Font.whitelist = [
            'sans','serif','monospace','arial','roboto',
            'times','courier','georgia','verdana','tahoma'
        ];
        Quill.register(Font, true);

        var SizeStyle = Quill.import('attributors/style/size');
        SizeStyle.whitelist = [
            '10px','12px','14px','16px','18px','24px','32px','48px'
        ];
        Quill.register(SizeStyle, true);

        var toolbarOptions = [
            [{ header: [1, 2, false] }],
            [{ font: Font.whitelist }],
            [{ size: SizeStyle.whitelist }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link'],
            ['clean']
        ];

        $('.msg-card .editor').each(function () {
            if ($(this).data('quill')) return;

            var editor = this;
            var textarea = $(this).prev('.description')[0];

            var quill = new Quill(editor, {
                theme: 'snow',
                placeholder: 'Type your reply...',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });
        });
    }

    function loadSessionMemberThread(card) {
        var url = card.data('thread-url');
        if (!url) return;

        card.find('.messages').html('<div class="light-text text-center consultant-empty">Loading conversation…</div>');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function (res) {
            renderSessionMemberMessages(card, res);
            applySessionMemberLock(card, !!(res && res.locked));
        }).fail(function () {
            card.find('.messages').html('<div class="text-danger light-text text-center">Failed to load conversation. Please try again.</div>');
        });
    }

    initSessionMemberQuill();

    $(document).off('click.sessionMemberMsg', '.msg-card .close-msg').on('click.sessionMemberMsg', '.msg-card .close-msg', function () {
        $('#modal_page').modal('hide');
    });

    $(document).off('click.sessionMemberMsg', '.msg-card .gen_btn_cl').on('click.sessionMemberMsg', '.msg-card .gen_btn_cl', function () {
        var $card = $(this).closest('.msg-card');
        if ($card.data('locked')) return;

        var quill = $card.find('.editor').data('quill');
        if (quill) quill.setContents([]);
        $card.find('.description').val('');
    });

    $(document).off('click.sessionMemberMsg', '.msg-card .send-msg').on('click.sessionMemberMsg', '.msg-card .send-msg', function () {
        var $btn = $(this);
        var $card = $btn.closest('.msg-card');

        if ($card.data('locked') || $btn.data('sending')) return;

        var quill = $card.find('.editor').data('quill');
        if (!quill) return;

        var body = quill.root.innerHTML;
        var text = quill.getText().trim();

        if (!text) {
            pop_up_msg('Please type your message first.', 'error');
            return;
        }

        $btn.data('sending', 1).prop('disabled', true);

        $.ajax({
            url: $card.data('send-url'),
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': SESSION_MEMBER_CSRF,
                'X-Requested-With': 'XMLHttpRequest'
            },
            data: { body: body }
        }).done(function (res) {
            quill.setContents([]);
            $card.find('.description').val('');

            var $messages = $card.find('.messages');
            $messages.find('.consultant-empty').remove();
            $messages.append(buildSessionMemberMessageHtml(res.message || {}));
            if ($messages.length) {
                $messages.scrollTop($messages[0].scrollHeight);
            }

            pop_up_msg(res.msg || 'Message sent.');
        }).fail(function (err) {
            if (err.responseJSON && err.responseJSON.locked) {
                applySessionMemberLock($card, true);
            }
            pop_up_msg(typeof err_msg === 'function' ? err_msg(err) : 'Failed to send your message. Please try again.', 'error');
        }).always(function () {
            $btn.data('sending', 0).prop('disabled', !!$card.data('locked'));
        });
    });

    $('.msg-card').each(function () {
        var $card = $(this);
        applySessionMemberLock($card, !!$card.data('locked'));
        loadSessionMemberThread($card);
    });
</script>
