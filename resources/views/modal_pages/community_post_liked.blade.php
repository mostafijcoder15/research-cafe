@extends('modal_pages.base')
<style>
.list-item .item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    border-bottom: 1px solid var(--border);
    padding-bottom: 8px;
}
.list-item .item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}
.list-item .item .ava {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #50519e;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    border: 2px solid #afaad6;
}
.list-item .item .ava img {
    border-radius: 50%;
}
.list-item .item .right {
    line-height: 1.25;
}
</style>
@section('main')
<div class="body-inner">
    <div class="list-item">
        <div class="item">
            <div class="ava">
                JD
            </div>
            <div class="right">
                <div class="bold-line mb-0">John Doe</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
        <div class="item">
            <div class="ava">
                {{-- JF --}}
                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
            </div>
            <div class="right">
                <div class="bold-line mb-0">James Franklin</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
        <div class="item">
            <div class="ava">
                SR
            </div>
            <div class="right">
                <div class="bold-line mb-0">Sergio Rodrigues</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
        <div class="item">
            <div class="ava">
                JD
            </div>
            <div class="right">
                <div class="bold-line mb-0">John Doe</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
        <div class="item">
            <div class="ava">
                {{-- JF --}}
                <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
            </div>
            <div class="right">
                <div class="bold-line mb-0">James Franklin</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
        <div class="item">
            <div class="ava">
                SR
            </div>
            <div class="right">
                <div class="bold-line mb-0">Sergio Rodrigues</div>
                <div class="light-text mt-0">Lorem Ipsum</div>
            </div>
            <div class="ms-auto">
                <div class="light-text mt-0">23 Jun 2026, 5:44 AM</div>
            </div>
        </div>
    </div>
</div>
@endsection

