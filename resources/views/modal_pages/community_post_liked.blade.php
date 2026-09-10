@extends('modal_pages.base')
@section('main')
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
    overflow: hidden;
}
.list-item .item .ava img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}
.list-item .item .right {
    line-height: 1.25;
}
</style>
<div class="body-inner">
    <div class="list-item">
        @forelse(($likes ?? collect()) as $like)
            @php
                if ($like->member) {
                    $name = $like->member->full_name;
                    $initials = $like->member->initials;
                    $photo = $like->member->profile_photo ?? null;
                    $role = 'Member';
                } elseif ($like->admin) {
                    $name = $like->admin->name ?? 'Admin';
                    $initials = strtoupper(substr(preg_replace('/\s+/', '', $name), 0, 2)) ?: 'AD';
                    $photo = null;
                    $role = 'Admin';
                } else {
                    $name = 'Unknown';
                    $initials = 'NA';
                    $photo = null;
                    $role = '';
                }
            @endphp
            <div class="item">
                <div class="ava">
                    @if($photo)
                        <img src="{{ tmp_aws_media($photo) }}" class="img-fluid" alt="User">
                    @else
                        {{ $initials }}
                    @endif
                </div>
                <div class="right">
                    <div class="bold-line mb-0">{{ $name }}</div>
                    <div class="light-text mt-0">{{ $role }}</div>
                </div>
                <div class="ms-auto">
                    <div class="light-text mt-0">{{ optional($like->created_at)->format('d M Y, g:i A') }}</div>
                </div>
            </div>
        @empty
            <p class="light-text text-danger mb-0">No likes yet.</p>
        @endforelse
    </div>
</div>
@endsection
