@extends('research_cafe.layouts.master')
@push('title') Host Dashboard @endpush
@push('css')
<style>
.hero .hero-content .sec-eyebrow {
    color: var(--text-muted);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--text-muted);
}
.hero h1 span {
    font-weight: 400;
}
.hero .hero-sub .fi {
    font-size: .75rem;
    margin-right: 4px;
    top: 1px;
    position: relative;
}
.hero .hero-sub .bold {
    font-weight: 700;
}
/* ── Section Controls Row ── */
.section-controls {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	margin-bottom: 20px;
	flex-wrap: wrap;
}
.section-controls .tab-bar {
	display: flex;
	align-items: center;
	gap: 4px;
	background: var(--surface);
	border: 1px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 4px;
	width: fit-content;
}
.section-controls .tab-bar .tab-btn {
	padding: .48rem 1.05rem;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    color: var(--text-muted);
    cursor: pointer;
    border: none;
    background: transparent;
    font-family: var(--font);
    transition: all .18s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: .4rem;
}
.section-controls .tab-bar .tab-btn.active {
	background: #50519e;
	color: #fff;
}
.section-controls .tab-bar .tab-btn.active.event {
	background: var(--primary);
}
.section-controls .tab-bar .tab-btn.active.workshop {
    background: var(--success);
}
.section-controls .tab-bar .tab-btn.active.course {
	background: var(--accent-c);
}
.section-controls .tab-bar .tab-btn.active.archive {
	background: #4a5568;
}
.section-controls .tab-bar .tab-btn.active.draft {
	background: #7a779a;
}

.section-controls .section-filter-group {
	display: flex;
	align-items: center;
	gap: 8px;
}
.section-controls .section-filter-group .sec-filter {
	font-family: var(--font);
	font-size: 12px;
	font-weight: 600;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 5px 28px 5px 10px;
	background: var(--surface) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%237a779a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center;
	color: var(--navy);
	outline: none;
	cursor: pointer;
	appearance: none;
}

.section-controls .section-filter-group .sec-filter:focus {
	border-color: var(--primary);
}

.bc-search {
	position: relative;
}

.bc-search input {
	width: 220px;
	font-family: var(--font);
	font-size: 13px;
	border: 1.5px solid var(--border);
	border-radius: var(--radius-sm);
	padding: 6px 14px 6px 36px;
	background: var(--surface);
	color: var(--navy);
	outline: none;
	transition: border-color .15s;
}

.bc-search input:focus {
	border-color: var(--primary);
}

.bc-search input::placeholder {
	color: var(--text-muted);
}

.bc-search i {
	position: absolute;
	left: 11px;
	top: 50%;
	transform: translateY(-50%);
	color: var(--text-muted);
	font-size: 13px;
	pointer-events: none;
}

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
				<!-- ── Hero Banner ── -->
                <div class="hero mb-4">
                    <div class="hero-bg"></div>
                    <div class="hero-dots"></div>
                    <div class="hero-stripes"></div>
                    <div class="hero-blob-purple"></div>
                    <div class="hero-blob-crimson"></div>
                    <div class="px-4 hero-content">
                        <div class="row align-items-center hero-inner">
                            <div class="col">
                                <div class="sec-eyebrow">Host Dashboard</div>
                                <h1>
                                    Good afternoon
                                    <br>
                                    <span>Dr. Ahmed</span>
                                </h1>
                                <span class="hero-sub">
                                    <i class="fi fi-rr-calendar-day"></i>
                                    Upcoming sessions this month <span class="bold">3</span>
                                </span>
                                <span class="hero-sub ms-2">
                                    <i class="fi fi-rr-hourglass-start"></i>
                                    Pending payment approvals <span class="bold">2</span>
                                </span>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">14</div>
                                        <div class="stat-label">Total Sessions</div>
                                        <div class="stat-delta"> 2 this month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">3</div>
                                        <div class="stat-label">Upcoming</div>
                                        <div class="stat-delta">Next: 10 Apr</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value text-warning">£1,820</div>
                                        <div class="stat-label">Total Earnings (70%)</div>
                                        <div class="stat-delta">£245 vs last month</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value text-danger">2</div>
                                        <div class="stat-label">Pending Actions</div>
                                        <div class="stat-delta text-danger">Needs attention</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="section-controls">
                    <div class="tab-bar">
                        <button class="tab-btn active" id="tab-all" onclick="filterTab('all')">All <span class="tab-count" id="cnt-all">7</span></button>
                        <button class="tab-btn" id="tab-event" onclick="filterTab('event')">Events <span class="tab-count" id="cnt-event">3</span></button>
                        <button class="tab-btn" id="tab-course" onclick="filterTab('course')">Courses <span class="tab-count" id="cnt-course">3</span></button>
                        <button class="tab-btn" id="tab-workshop" onclick="filterTab('workshop')">Workshops <span class="tab-count" id="cnt-workshop">1</span></button>
                        <button class="tab-btn" id="tab-archive" onclick="filterTab('archive')">Archive <span class="tab-count" id="cnt-archive">6</span></button>
                        <button class="tab-btn" id="tab-draft" onclick="filterTab('draft')">Drafts <span class="tab-count" id="cnt-draft">3</span></button>
                    </div>
                    <div class="section-filter-group">
                        <div class="bc-search">
                            <i class="fi fi-rr-search"></i>
                            <input type="text" id="globalSearch" placeholder="Search sessions…" oninput="globalSearchFn(this.value)"/>
                        </div>
                        <select class="sec-filter" id="statusFilter" onchange="filterStatus(this.value)">
                            <option value="">All Statuses</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="draft">Draft</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="sec-filter" onchange="filterSort(this.value)">
                            <option value="date-asc">Date ↑</option>
                            <option value="date-desc">Date ↓</option>
                            <option value="members">Most Members</option>
                            <option value="earnings">Earnings</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    let activeTab = 'all',
        activeStatus = '',
        activeSort = 'date-asc',
        searchQ = '';

    const ARCHIVE_STATUSES = ['completed', 'cancelled'];
    const DRAFT_STATUSES = ['draft'];
    const MAIN_STATUSES = ['upcoming', 'ongoing'];

function filterTab(type) {
    activeTab = type;
    const sf = document.getElementById('statusFilter');
    if (sf) sf.value = '';
    activeStatus = '';

    document.querySelectorAll('.tab-btn').forEach(b => {
        b.className = 'tab-btn';
    });
    const activeBtn = document.getElementById('tab-' + type);
    if (activeBtn) {
        let colorClass = type === 'all' ? 'event' : type;
        activeBtn.classList.add('active', colorClass);
    }

    if (sf) sf.style.display = (type === 'archive' || type === 'draft') ? 'none' : '';
    applyFilters();
}

function filterStatus(val) {
    activeStatus = val;
    applyFilters();
}

function filterSort(val) {
    activeSort = val;
    applyFilters();
}

function globalSearchFn(val) {
    searchQ = val.toLowerCase();
    applyFilters();
}

function applyFilters() {
    const cols = document.querySelectorAll('.item-col');
    let visible = 0;
    const arr = Array.from(cols);
    const parent = document.getElementById('cardsGrid');

    arr.sort((a, b) => {
        if (activeSort === 'date-asc') return a.dataset.date.localeCompare(b.dataset.date);
        if (activeSort === 'date-desc') return b.dataset.date.localeCompare(a.dataset.date);
        if (activeSort === 'members') return parseInt(b.dataset.members) - parseInt(a.dataset.members);
        if (activeSort === 'earnings') return parseInt(b.dataset.earn) - parseInt(a.dataset.earn);
        return 0;
    });
    arr.forEach(el => parent.appendChild(el));

    cols.forEach(col => {
        const status = col.dataset.status;
        const type = col.dataset.type;
        const title = col.querySelector('.card-title')?.textContent.toLowerCase() || '';
        const searchMatch = !searchQ || title.includes(searchQ);
        let show = false;

        if (activeTab === 'archive') {
            show = ARCHIVE_STATUSES.includes(status) && searchMatch;
        } else if (activeTab === 'draft') {
            show = DRAFT_STATUSES.includes(status) && searchMatch;
        } else {
            const typeMatch = activeTab === 'all' || type === activeTab;
            const statusAllowed = MAIN_STATUSES.includes(status);
            const statusMatch = !activeStatus ? statusAllowed : status === activeStatus && statusAllowed;
            show = typeMatch && statusMatch && searchMatch;
        }

        col.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('noResults').classList.toggle('hidden', visible > 0);

    const icon = document.getElementById('noResultsIcon');
    const title = document.getElementById('noResultsTitle');
    const msg = document.getElementById('noResultsMsg');
    if (activeTab === 'archive') {
        icon.textContent = '🗄️';
        title.textContent = 'No archived sessions';
        msg.textContent = 'Completed and cancelled sessions will appear here.';
    } else if (activeTab === 'draft') {
        icon.textContent = '📝';
        title.textContent = 'No draft sessions';
        msg.textContent = 'Sessions saved as drafts will appear here.';
    } else {
        icon.textContent = '🔍';
        title.textContent = 'No sessions found';
        msg.textContent = 'Try adjusting your filters or search term.';
    }

    const banner = document.getElementById('sectionBanner');
    banner.className = 'section-banner';
    if (activeTab === 'archive') {
        banner.classList.add('archive');
        banner.innerHTML = '<i class="fi fi-rr-archive"></i> Showing completed & cancelled sessions — these are read-only records.';
    } else if (activeTab === 'draft') {
        banner.classList.add('draft');
        banner.innerHTML = '<i class="fi fi-rr-edit"></i> Showing draft sessions — publish when ready to accept registrations.';
    } else {
        banner.classList.add('hidden');
    }
}

function updateTabCounts() {
    const cols = document.querySelectorAll('.item-col');
    let all = 0,
        events = 0,
        courses = 0,
        workshops = 0,
        archive = 0,
        drafts = 0;
    cols.forEach(col => {
        const s = col.dataset.status,
            t = col.dataset.type;
        if (DRAFT_STATUSES.includes(s)) {
            drafts++;
            return;
        }
        if (ARCHIVE_STATUSES.includes(s)) {
            archive++;
            return;
        }
        all++;
        if (t === 'event') events++;
        if (t === 'course') courses++;
        if (t === 'workshop') workshops++;
    });
    document.getElementById('cnt-all').textContent = all;
    document.getElementById('cnt-event').textContent = events;
    document.getElementById('cnt-course').textContent = courses;
    document.getElementById('cnt-workshop').textContent = workshops;
    document.getElementById('cnt-archive').textContent = archive;
    document.getElementById('cnt-draft').textContent = drafts;
}

updateTabCounts();
applyFilters();

function setView(v) {
    const grid = document.getElementById('cardsGrid');
    grid.style.gridTemplateColumns = v === 'list' ? '1fr' : '';
    document.getElementById('btn-grid').className = 'bc-view-btn' + (v === 'grid' ? ' active' : '');
    document.getElementById('btn-list').className = 'bc-view-btn' + (v === 'list' ? ' active' : '');
}

function openCreateModal() {
    const m = document.getElementById('createModal');
    m.style.display = 'flex';
    m.onclick = closeCreateModal;
}

function closeCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}

function createNew(type) {
    closeCreateModal();
    showToast('Opening ' + type + ' creator…', 'success');
}

function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type === 'success' ? ' success' : '');
    t.innerHTML = (type === 'success' ? '✓ ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transition = 'opacity .3s';
        setTimeout(() => t.remove(), 320);
    }, 3000);
} 
</script>
@endpush