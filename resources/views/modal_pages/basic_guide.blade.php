@extends('modal_pages.base')
<style>
.body-inner .rc-card p {
    font-size: .85rem;
}
.body-inner .table-card {
    border-radius: 0;
}
.body-inner .rc-card .msg-box {
    display: flex;
    gap: 12px;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin: 16px 0 0;
    font-size: 13px;
    color: #3c3960;
    line-height: 1.6;
    background: var(--surface-alt);
}
.body-inner .rc-card .msg-box .icon {
    flex-shrink: 0;
    margin-top: 2px;
    font-size: 14px;
}
.body-inner .rc-card .msg-box strong {
    font-weight: 700;
}
</style>
@section('main')
<div class="body-inner">
    <div class="row">
        <div class="col-md-12">
            <div class="rc-card">
                <div class="rc-card-body p-0">
                    <div class="sec-label">Basic Information</div>
                    <p>This is where you set the headline details that appear on the workshop or course card and its page.</p>
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 32%;">Field</th>
                                        <th class="text-start">What to enter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Title <span class="gen-badge red ms-2">Required</span></td>
                                        <td>A clear, descriptive title. This is the first thing attendees see.</td>
                                    </tr>
                                    <tr>
                                        <td>Summary <span class="gen-badge red ms-2">Required</span></td>
                                        <td>A short overview of what attendees can expect. Limited to 150 words — a live word counter shows your progress.</td>
                                    </tr>
                                    <tr>
                                        <td>Banner</td>
                                        <td>Upload a banner image (PNG or JPG). Recommended size is 1200×630px.</td>
                                    </tr>
                                    <tr>
                                        <td>Description <span class="gen-badge red ms-2">Required</span></td>
                                        <td>The full description — agenda, goals, and format. Use the rich text toolbar for headings and formatting.</td>
                                    </tr>
                                    <tr>
                                        <td>Tags</td>
                                        <td>Add keywords (e.g. AI, Leadership, Design). Press Enter after each tag.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="msg-box">
                            <i class="fi fi-rr-info icon"></i>
                            <div><strong>Note:</strong> Fields marked Required must be completed before you can continue to Step 2.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
