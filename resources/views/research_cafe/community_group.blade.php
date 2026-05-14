@extends('research_cafe.layouts.master')
@push('title') Community Group @endpush
@push('css')
<style>
.hero{
    padding-bottom: 0;
}
.hero h1 img{
    width: 36px;
    border-radius: 4px;
    margin-right: 6px;
}
.gen-badge.country {
    background: var(--primary-soft);
    color: var(--primary);
}
/* ════════════════════════════════════════════
   COMMUNITY TABS
════════════════════════════════════════════ */
.comm-tabs {
	display: flex;
	align-items: center;
	gap: 2px;
	margin-top: 30px;
	position: relative;
	z-index: 2;
	border-top: 1px solid rgba(91, 91, 214, 0.12);
	max-width: 1200px;
	margin-left: auto;
	margin-right: auto;
}
.comm-tabs .ctab {
	padding: 14px 18px;
	font-size: 13px;
	font-weight: 700;
	color: var(--text-muted);
	cursor: pointer;
	border-bottom: 3px solid transparent;
	border-top: none;
	border-left: none;
	border-right: none;
	background: none;
	transition: all .15s;
	display: flex;
	align-items: center;
	gap: 7px;
	white-space: nowrap;
}
.comm-tabs .ctab:hover {
	color: #50519e;
	background: rgb(91 91 214 / 8%);
}
.comm-tabs .ctab.act {
	color: #50519e;
    border-bottom-color: #50519e;
    background: rgb(91 91 214 / 8%);
}
.comm-tabs .ctab .ctab-badge {
	background: var(--primary-soft);
	color: #50519e;
	font-size: 10px;
	font-weight: 800;
	padding: 2px 7px;
	border-radius: 4px;
	line-height: 1.4;
}
.comm-tabs .ctab.act .ctab-badge {
	background: #50519e;
	color: #fff;
}
/* ════════════════════════════════════════════
   UTILITY
════════════════════════════════════════════ */
.hidden {
	display: none !important;
}
.page-tab-content {
	display: none;
}
.page-tab-content.active {
	display: block;
}
/* ════════════════════════════════════════════
   WELCOME BANNER
════════════════════════════════════════════ */
.welcome-banner {
	background: linear-gradient(135deg, var(--primary-soft), #f0eeff);
	border: 1.5px solid rgba(91, 91, 214, 0.18);
	border-radius: var(--radius);
	padding: 16px 20px;
	margin-bottom: 20px;
	display: flex;
	align-items: center;
	gap: 14px;
}
.welcome-banner .welcome-icon {
	font-size: 20px;
    flex-shrink: 0;
    color: darkorange;
}
.welcome-banner .welcome-text-sub {
	font-size: 13px;
}
.welcome-banner .welcome-close {
	margin-left: auto;
	background: none;
	border: none;
	font-size: 18px;
	color: var(--text-muted);
	cursor: pointer;
	padding: 2px;
	flex-shrink: 0;
}
/* ════════════════════════════════════════════
   COMMON
════════════════════════════════════════════ */
/* stat rows */
.stat-list .stat-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}
.stat-list .stat-row:last-child {
    border-bottom: none;
}
.stat-list .stat-row .fi {
    font-size: 13px;
    width: 18px;
    flex-shrink: 0;
    color: #75747eb8;
    top: 2px;
    position: relative;
}
.stat-list .stat-row .stat-label {
    color: var(--text-muted);
    font-weight: 500;
}
.stat-list .stat-row .stat-val {
    color: var(--navy);
    font-weight: 700;
    margin-left: auto;
}
/* flex item */
.flex-item-list .flex-item {
    display: flex;
    align-items: center;
    gap: 11px;
    transition: background 0.15s;
    border-bottom: 1px solid var(--border);
    padding-bottom: 10px;
    margin-bottom: 10px;
}
.flex-item-list .flex-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
}
.flex-item-list .flex-item .left {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft);
    line-height: 32px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
}
.flex-item-list .flex-item .left .fi {
    font-size: 14px;
    color: var(--primary);
}
.flex-item-list .flex-item  .right {
    flex: 1;
    min-width: 0;
}
/* ════════════════════════════════════════════
   RIGHT SIDE
════════════════════════════════════════════ */
.right-side .about-text {
    font-size: 13px;
    line-height: 1.65;
    margin: .75rem 0;
}
/* Events */
.event-list .event-item {
	display: flex;
	gap: 10px;
	padding: 9px 0;
	border-bottom: 1px solid var(--border);
}
.event-list .event-item:last-child {
	border-bottom: none;
}
.event-list .event-item .date {
	width: 38px;
	text-align: center;
	background: var(--accent-soft);
	border-radius: 6px;
	padding: 5px 4px;
	flex-shrink: 0;
	border: 1px solid rgba(192, 57, 43, 0.1);
}
.event-list .event-item .date .month {
	font-size: 8px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .8px;
	color: var(--accent);
}
.event-list .event-item .date .day {
	font-size: 16px;
	font-weight: 800;
	color: var(--accent);
	line-height: 1;
}
.event-list .event-item .info {
	flex: 1;
	min-width: 0;
}
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-9">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb rounded p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('my-community') }}">Communities</a></li>
                        <li class="breadcrumb-item active" aria-current="page">United Kingdom</li>
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                
            </div>
            <div class="col-md-12">
                <!-- ── HERO ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Country Community · United Kingdom</div>
                                <h1>
                                    <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" alt="">
                                    United Kingdom Community
                                </h1>
                                <p class="hero-sub">A national hub for UK-based researchers, academics & students — connecting minds, sharing knowledge and growing together across disciplines.</p>
                                
                                <div class="hero-badges">
                                    <span class="gen-badge country">
                                        <i class="fi fi-rr-globe fi-sm"></i>
                                        Country
                                    </span>
                                    <span class="gen-badge green ms-1">✓ Verified</span>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">1,247</div>
                                        <div class="stat-label">Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">34</div>
                                        <div class="stat-label">Events Held</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">182</div>
                                        <div class="stat-label">Posts</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">5</div>
                                        <div class="stat-label">Upcoming</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                    <!-- Tabs -->
                    <div class="comm-tabs">
                        <button class="ctab act" onclick="switchTab('feed',this)">
                            <i class="fi fi-rr-home"></i> 
                            Feed 
                            <span class="ctab-badge">12</span>
                        </button>
                        <button class="ctab" onclick="switchTab('events',this)">
                            <i class="fi fi-rr-calendar"></i> 
                            Events 
                            <span class="ctab-badge">5</span>
                        </button>
                        <button class="ctab" onclick="switchTab('members',this)">
                            <i class="fi fi-rr-users"></i> 
                            Members
                        </button>
                        <button class="ctab" onclick="switchTab('about',this)">
                            <i class="fi fi-rr-info"></i> 
                            About
                        </button>
                    </div>
                </div>
            </div>
            <!-- ── LEFT / FEED COLUMN ── -->
            <div class="col-lg-8">
                <!-- ════ FEED TAB ════ -->
                <div id="tab-feed" class="page-tab-content active">
                    <!-- Welcome banner -->
                    <div class="welcome-banner" id="welcomeBanner">
                        <div class="welcome-icon">
                            <i class="fi fi-rr-hand-wave"></i>
                        </div>
                        <div>
                            <div class="bold-line-sm">Welcome to the UK Community, Sara!</div>
                            <div class="welcome-text-sub">Stay updated with posts from your advisors and ambassadors, and RSVP to upcoming events.</div>
                        </div>
                        <button class="welcome-close" onclick="document.getElementById('welcomeBanner').remove()">×</button>
                    </div>
                </div>
                <!-- /tab-feed -->
                <!-- ════ EVENTS TAB ════ -->
                <div id="tab-events" class="page-tab-content">
                    Tab 2
                </div>
                <!-- /tab-events -->
                <!-- ════ MEMBERS TAB ════ -->
                <div id="tab-members" class="page-tab-content">
                    Tab 3
                </div>
                <!-- /tab-members -->
                <!-- ════ ABOUT TAB ════ -->
                <div id="tab-about" class="page-tab-content">
                    Tab 4
                </div>
                <!-- /tab-about -->
            </div>
            <!-- /left column -->
            <!-- ── SIDEBAR ── -->
            <div class="col-lg-4 right-side">
                <!-- About -->
                <div class="rc-card mb-4">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-info"></i>
                        </div>
                        <span class="card-title-rc">About</span>
                    </div>
                    <p class="about-text">A national hub for UK-based researchers, academics &amp; students to connect, collaborate and grow.</p>
                    <div class="stat-list">
                        <div class="stat-row">
                            <i class="fi fi-rr-users"></i>
                            <span class="stat-label">Members</span>
                            <span class="stat-val">1,247</span>
                        </div>
                        <div class="stat-row">
                            <i class="fi fi-rr-globe"></i>
                            <span class="stat-label">Type</span>
                            <span class="stat-val">Country</span>
                        </div>
                        <div class="stat-row">
                            <i class="fi fi-rr-lock"></i>
                            <span class="stat-label">Join Policy</span>
                            <span class="stat-val">Request to Join</span>
                        </div>
                        <div class="stat-row">
                            <i class="fi fi-rr-calendar"></i>
                            <span class="stat-label">Events</span>
                            <span class="stat-val">34 hosted</span>
                        </div>
                    </div>
                </div>
                <!-- Upcoming Events -->
                <div class="rc-card mb-4">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-calendar"></i>
                        </div>
                        <span class="card-title-rc">Upcoming Events</span>
                    </div>
                    <div class="event-list mt-2">
                        <div class="event-item">
                            <div class="date">
                                <div class="month">May</div>
                                <div class="day">17</div>
                            </div>
                            <div class="info">
                                <div class="bold-line-sm">Research Methods Workshop</div>
                                <div class="light-text">14:00 BST · Online</div>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="date">
                                <div class="month">Jun</div>
                                <div class="day">3</div>
                            </div>
                            <div class="info">
                                <div class="bold-line-sm">UK Community Networking Night</div>
                                <div class="light-text">18:00 BST · London</div>
                            </div>
                        </div>
                        <div class="event-item">
                            <div class="date">
                                <div class="month">Jun</div>
                                <div class="day">18</div>
                            </div>
                            <div class="info">
                                <div class="bold-line-sm">AI in Research: Ethics &amp; Tools</div>
                                <div class="light-text">13:00 BST · Hybrid</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Leadership -->
                <div class="rc-card mb-4">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-star"></i>
                        </div>
                        <span class="card-title-rc">Leadership</span>
                    </div>
                    <div class="flex-item-list mt-2">
                        <div class="flex-item">
                            <div class="left">
                                RM
                            </div>
                            <div class="right">
                                <div class="bold-line-sm">Dr. Rachel Moore</div>
                                <div class="light-text mt-0">Advisor · Birmingham</div>
                            </div>
                            <span class="gen-badge">Advisor</span>
                        </div>
                        <div class="flex-item">
                            <div class="left">
                                JM
                            </div>
                            <div class="right">
                                <div class="bold-line-sm">Prof. James Miller</div>
                                <div class="light-text mt-0">Advisor · Oxford</div>
                            </div>
                            <span class="gen-badge">Advisor</span>
                        </div>
                        <div class="flex-item">
                            <div class="left">
                                SR
                            </div>
                            <div class="right">
                                <div class="bold-line-sm">Sara Reynolds</div>
                                <div class="light-text mt-0">Ambassador</div>
                            </div>
                            <span class="gen-badge">Ambassador</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /sidebar -->
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    /* ── TAB SWITCHING ── */
    function switchTab(tab, btn) {
        document.querySelectorAll('.page-tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.ctab').forEach(el => el.classList.remove('act'));
        document.getElementById('tab-' + tab).classList.add('active');
        if (btn) {
            btn.classList.add('act');
        } else {
            document.querySelectorAll('.ctab').forEach(b => {
                if (b.getAttribute('onclick') && b.getAttribute('onclick').includes("'" + tab + "'")) b.classList.add('act');
            });
        }
    }

    /* ── COMPOSE ── */
    function openCompose() {
        document.getElementById('composeExpanded').classList.add('open');
        document.getElementById('composeBox').classList.add('focused');
    }

    function setComposeType(type, btn) {
        document.querySelectorAll('.ctype-tab').forEach(b => b.classList.remove('act'));
        btn.classList.add('act');
    }

    function submitPost() {
        const text = document.getElementById('composeText').value.trim();
        if (!text) return;
        showToast('Post published to UK Community!');
        document.getElementById('composeText').value = '';
        document.getElementById('composeExpanded').classList.remove('open');
        document.getElementById('composeBox').classList.remove('focused');
    }

    /* ── LIKE ── */
    function toggleLike(btn) {
        btn.classList.toggle('liked');
        const html = btn.innerHTML;
        const num = parseInt(html.replace(/<[^>]*>/g, '').trim());
        const liked = btn.classList.contains('liked');
        const icon = liked ? '<i class="fi fi-sr-heart"></i>' : '<i class="fi fi-rr-heart"></i>';
        btn.innerHTML = icon + ' ' + (liked ? num + 1 : num - 1);
    }

    /* ── JOIN ── */
    function toggleJoin() {
        const btn = document.getElementById('joinBtn');
        const isJoined = btn.classList.contains('btn-joined');
        if (isJoined) {
            btn.className = 'btn-join';
            btn.innerHTML = '<i class="fi fi-rr-plus"></i> Join Community';
            showToast('You have left the community.');
        } else {
            btn.className = 'btn-joined';
            btn.innerHTML = '<i class="fi fi-sr-check-circle"></i> Joined';
            showToast('You joined the UK Community!');
        }
    }

    /* ── RSVP ── */
    function toggleRsvp(btn) {
        const isGoing = btn.classList.contains('going');
        if (isGoing) {
            btn.className = 'btn-rsvp';
            btn.innerHTML = '<i class="fi fi-rr-check"></i> RSVP';
            showToast('RSVP cancelled.');
        } else {
            btn.className = 'btn-rsvp going';
            btn.innerHTML = '<i class="fi fi-sr-check-circle"></i> Going';
            showToast("You're going! Event added to your calendar.");
        }
    }

    /* ── COMMENTS ── */
    function toggleComments(id) {
        const el = document.getElementById(id);
        if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    /* ── EVENT MODAL ── */
    function openEventModal() {
        document.getElementById('eventModal').classList.remove('hidden');
        document.getElementById('composeExpanded').classList.remove('open');
    }

    function closeEventModal() {
        document.getElementById('eventModal').classList.add('hidden');
    }

    function closeModalOutside(e) {
        if (e.target === document.getElementById('eventModal')) closeEventModal();
    }

    function submitEvent() {
        showToast('Event created and published!');
        closeEventModal();
    }

    /* ── FEED FILTER ── */
    function filterFeed(type, btn) {
        document.querySelectorAll('.feed-filter .ff-btn').forEach(b => b.classList.remove('act'));
        btn.classList.add('act');
        const cards = document.querySelectorAll('#tab-feed [data-type]');
        cards.forEach(c => {
            c.style.display = (type === 'all' || c.dataset.type === type) ? '' : 'none';
        });
    }

    /* ── TOAST ── */
    function showToast(msg) {
        const toast = document.getElementById('toast');
        document.getElementById('toastMsg').textContent = msg;
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => {
            toast.style.transform = 'translateY(80px)';
            toast.style.opacity = '0';
        }, 3000);
    } 
</script>
@endpush