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
    /* gap: 8px;
    display: flex; */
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

/* ═══════════════════════════════════════
FORM FIELDS
═══════════════════════════════════════ */
textarea {
    resize: vertical;
    min-height: 80px;
    line-height: 1.6;
}

/* ═══════════════════════════════════════
RICH TEXT EDITOR
═══════════════════════════════════════ */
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

/* FONT LABELS */
.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans-serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans-serif"]::before {
    content: "sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="serif"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="serif"]::before {
    content: "serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="monospace"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="monospace"]::before {
    content: "monospace";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="arial"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="arial"]::before {
    content: "Arial, sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="roboto"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="roboto"]::before {
    content: "'Roboto', sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="times"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="times"]::before {
    content: "'Times New Roman', serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="courier"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="courier"]::before {
    content: "'Courier New', monospace";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before {
    content: "Georgia, serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="verdana"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="verdana"]::before {
    content: "Verdana, sans-serif";
}

.ql-snow .ql-picker.ql-font .ql-picker-item[data-value="tahoma"]::before,
.ql-snow .ql-picker.ql-font .ql-picker-label[data-value="tahoma"]::before {
    content: "Tahoma, sans-serif";
}

/* SIZE LABELS */
.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="10px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="10px"]::before {
    content: "10";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before {
    content: "12";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before {
    content: "14";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before {
    content: "16";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before {
    content: "18";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before {
    content: "24";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before {
    content: "32";
}

.ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before,
.ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before {
    content: "48";
}

/* Bold fix */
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

/* Size adjust for modal */
/* .ql-snow .ql-picker.ql-header {
    width: 80px;
}
.ql-toolbar.ql-snow .ql-formats {
    margin-right: 4px;
}
.ql-snow .ql-picker.ql-font {
    width: 98px;
}
.ql-snow .ql-picker.ql-size {
    width: 50px;
}
.ql-snow.ql-toolbar button, .ql-snow .ql-toolbar button {
    height: 22px;
    width: 22px;
} */

#modal_page .modal-dialog.modal-lg {
    max-width: 875px;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="msg-card">
                <div class="header">
                    <div class="d-flex gap-3 icon-with-text">
                        <div class="d-flex align-items-center justify-content-center icon">
                            <i class="fi fi-rr-messages-question"></i>
                        </div>
                        <div>
                            <span class="title">Messages with Jackline Priyanka Rozario</span>
                            <span class="light-text d-block">Private to this participant. Reply to questions, share the recording or follow up after the session — the thread stays open for 10 days after the session ends.</span>
                        </div>
                    </div>
                    <span class="gen-badge green">Open</span>
                </div>
                <div class="messages scroll_bar">
                    <div class="msg left">
                        <div class="avatar">JR</div>
                        <div class="body">
                            <div class="meta"><strong>Jackline Priyanka Rozario <span class="gen-badge ms-1">Participant</span></strong> 04 Dec 2026, 11:05 AM</div>
                            <div class="bubble">Sorry I couldn't join — I had a lab commitment. Will there be a recording?</div>
                        </div>
                    </div>
                    <div class="msg right">
                        <div class="avatar">
                            {{-- DA --}}
                            <img src="{{ asset('web/images/01.jpg') }}" alt="User">
                        </div>
                        <div class="body">
                            <div class="meta">
                                <strong>Dr. A. Rahman</strong> 1 Oct 2026, 06:00 PM
                                <span class="d-block">Consultant, Aston University, United Kingdom</span>
                            </div>
                            <div class="bubble">Happy to — start with Ridley's "The Literature Review" for structure.</div>
                        </div>
                    </div>
                </div>
                <div class="composer">
                    <textarea
                        class="form-control description"
                        name="description"
                        hidden
                    ></textarea>
                    <div class="editor" style="height:100px;"></div>
                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-rc-light close-msg">Close</button>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-box">
                                <button type="button" class="btn gen_btn_cl">Clear</button>
                                <button type="button" class="btn gen_btn">Send Response</button>
                            </div>
                        </div>
                    </div>
                    <div class="notice">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="10" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                        This conversation locks on 13 Dec 2026, 10 days after the session, and can no longer receive new messages.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    function initQuillEditors() {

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

        $('.editor').each(function () {

            if ($(this).data('quill')) return;

            var editor = this;
            var textarea = $(this).prev('.description')[0];

            var quill = new Quill(editor, {
                theme: 'snow',
                placeholder: 'Type your question...',
                modules: { toolbar: toolbarOptions }
            });

            $(this).data('quill', quill);

            quill.on('text-change', function () {
                textarea.value = quill.root.innerHTML;
            });

        });
    }

    initQuillEditors();
</script>

