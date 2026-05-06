@extends('modal_pages.base')
<style>
.manage-community-view .btn-close {
    background: none;
    position: absolute;
    right: 1rem;
}
.manage-community-view .top-flex{
    display: flex;
    gap: .75rem;
    border-bottom: 1px solid var(--border);
    padding-bottom: .75rem;
    margin-bottom: .75rem;
}
.manage-community-view .top-flex .left{
    width: 3rem;
}
.manage-community-view .top-flex .left img{
    width: 3rem;
    border-radius: .375rem;
    margin-top: 0.25rem;
}
.manage-community-view .top-flex .right{
    width: calc(100% - 3rem);
}
.manage-community-view .top-flex .right .gen-badge .active-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
    background: var(--success);
    margin-right: 6px;
}
.manage-community-view .top-flex .right .bold_text {
    color: #8886aa;
    margin-top: .15rem;
}
.manage-community-view .overview .gray-box {
    text-align: center;
}
.manage-community-view .overview .gray-box .bold-line {
    color: var(--primary);
}
.manage-community-view .comm-people-list .gray-box {
	margin-bottom: 0.75rem;
}
.manage-community-view .comm-people-list .gray-box:last-child {
	margin-bottom: 0;
}
.manage-community-view .gray-box .comm-people {
	display: flex;
	align-items: center;
	gap: 12px;
}
.manage-community-view .gray-box .comm-people .name-text {
	width: 42px;
	height: 42px;
	border-radius: 10px;
	background: #fff;
	color: var(--primary);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 13px;
	font-weight: 800;
	flex-shrink: 0;
    border: 1.5px solid var(--border);
}
.manage-community-view .gray-box .comm-people .designation{
    text-transform: uppercase;
    font-size: .65rem;
    font-weight: 600;
    color: #6b6989;
}
.manage-community-view .gray-box .comm-people .designation .fi{
    top: .1rem;
    position: relative;
    margin-right: .15rem;
}
.manage-community-view .focus-area{
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}
.manage-community-view .delete-btn{
    background: #fff;
    color: #e43f52;
    border-color: #e43f5294;
}
.manage-community-view .delete-btn:hover {
    background: #e43f52;
    color: #fff;
}
.manage-community-view .delete-btn .fi {
    font-size: 11px;
    top: 1px;
    position: relative;
}
</style>
@section('main')
<div class="row">
    <div class="col-md-12 manage-community-view">
        <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="uil uil-times fs-4"></i>
        </button>

        <div class="top-flex">
            <div class="left">
                <img src="{{ asset('/assets/img/flags/4x3/bd.svg') }}" alt="Flag" data-tooltip="Bangladesh" alt="">
            </div>
            <div class="right">
                <div class="bold-line mb-0">UK Community</div>
                <div class="icon-text mt-0 mb-2">
                    <span class="item">
                        <i class="fi fi-rr-marker"></i>
                        United Kingdom, Europe
                    </span>
                </div>
                <div class="d-flex">
                    <span class="gen-badge green">
                        <span class="active-dot"></span>
                        Active
                    </span>
                    <span class="gen-badge country ms-2">
                        <i class="fi fi-rr-globe fi-sm"></i>
                        Country
                    </span>
                    <span class="bold_text ms-2">Est. 2021</span>
                </div>
            </div>
        </div>

        <div class="sec-label">Overview</div>
        <div class="row g-2 overview">
            <div class="col-md-4">
                <div class="gray-box">
                    <div class="bold-line mb-0">150</div>
                    <div class="text-label">Members</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gray-box">
                    <div class="bold-line mb-0">12</div>
                    <div class="text-label">Events</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gray-box">
                    <div class="bold-line mb-0">Request</div>
                    <div class="text-label">Join Policy</div>
                </div>
            </div>
        </div>

        <div class="sec-label mt-3">Community People</div>
        <div class="comm-people-list">
            <div class="gray-box">
                <div class="comm-people">
                    <div class="name-text">
                        RM 
                    </div>
                    <div>
                        <span class="light-text designation">
                            <i class="fi fi-rr-shield fi-sm"></i>
                            Advisor
                        </span>
                        <div class="bold-line-sm">Dr. Rachel Moore</div>
                        <span class="light-text">Univ. of Birmingham</span>
                    </div>
                </div>
            </div>
            <div class="gray-box">
                <div class="comm-people">
                    <div class="name-text">
                        JS 
                    </div>
                    <div>
                        <span class="light-text designation">
                            Secretary
                        </span>
                        <div class="bold-line-sm">Dr. James Sullivan</div>
                        <span class="light-text">Univ. of Edinburgh</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="sec-label mt-3">Focus Areas</div>
        <div class="focus-area">
            <span class="gen-badge">Research Methods</span>
            <span class="gen-badge">Academic Writing</span>
            <span class="gen-badge">Open Science</span>
        </div>
        <div class="sec-label mt-3">Quick Actions</div>
        <div class="d-flex">
            <button class="btn-rc-trans-sm">
                <i class="fi fi-rr-pause"></i> Pause Community
            </button>
            <button class="btn-rc-trans-sm ms-2">
                <i class="fi fi-rr-pencil"></i> Edit
            </button>
        </div>
        <button type="button" class="btn gen_btn delete-btn mt-4">
            <i class="fi fi-rr-trash fi-sm"></i>
            Delete Community
        </button>
    </div>
</div>
@endsection

<script>
    $(function(){
        $('.offcanvas-header').hide();
    })
</script>
