<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-info"></i>
        </div>
        <span class="card-title-rc">About This Community</span>
    </div>
    <p class="about-description mt-3">
        {{ $community->short_description }}
    </p>
    <div class="stat-list">
        <div class="stat-row">
            <i class="fi fi-rr-marker"></i>
            <span class="stat-label">Location</span>
            <span class="stat-val">{{ optional($community->country)->name ?? '' }}m</span>
        </div>
        {{-- <div class="stat-row">
            <i class="fi fi-rr-clock"></i>
            <span class="stat-label">Timezone</span>
            <span class="stat-val">Europe/London (GMT+0)</span>
        </div> --}}
        <div class="stat-row">
            <i class="fi fi-rr-eye"></i>
            <span class="stat-label">Visibility</span>
            <span class="stat-val">{{ $community->visibility == 'public' ? 'Open to all members' : 'Restricted to specific members' }}</span>
        </div>
        <div class="stat-row">
            <i class="fi fi-rr-route"></i>
            <span class="stat-label">Founded</span>
            <span class="stat-val">{{ \Carbon\Carbon::parse($community->created_at)->format('M Y') }}</span>
        </div>
    </div>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-rules"></i>
        </div>
        <span class="card-title-rc">Community Guidelines</span>
    </div>
    <div class="mt-3">
        <div class="guideline-item">
            <div class="guideline-icon"><i class="fi fi-rr-handshake"></i></div>
            <div class="guideline-text"><span class="bold-line-sm">Be respectful</span> — Engage with kindness and professionalism. Debate ideas, not people.</div>
        </div>
        <div class="guideline-item">
            <div class="guideline-icon"><i class="fi fi-rr-location-crosshairs"></i></div>
            <div class="guideline-text"><span class="bold-line-sm">Stay on topic</span> — Keep posts relevant to research, academia and the community's interests.</div>
        </div>
        <div class="guideline-item">
            <div class="guideline-icon"><i class="fi fi-rr-check-circle"></i></div>
            <div class="guideline-text"><span class="bold-line-sm">Credit your sources</span> — When sharing research or resources, attribute properly.</div>
        </div>
        <div class="guideline-item">
            <div class="guideline-icon"><i class="fi fi-rr-shield"></i></div>
            <div class="guideline-text"><span class="bold-line-sm">No spam or self-promotion</span> — Commercial promotion is not permitted without admin approval.</div>
        </div>
    </div>
</div>