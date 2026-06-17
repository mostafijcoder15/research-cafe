@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Host Verification @endpush
@push('css')
<style>
.hero .stat-delta {
    color: var(--text-muted);
}
/* ── Controls ── */
.controls-bar {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
    margin-bottom: 20px;
	flex-wrap: wrap;
}
.controls-bar .tab-group {
	display: flex;
    align-items: center;
    gap: 2px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 4px;
    width: fit-content;
}
.controls-bar .tab-group .tab-btn {
	padding: .48rem .75rem;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    color: var(--text-muted);
    cursor: pointer;
    border: none;
    background: transparent;
    transition: all .18s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: .4rem;
}
.controls-bar .tab-group .tab-btn.active {
	background: #50519e;
    color: #fff;
}
.controls-bar .search-wrap {
    position: relative;
}
.controls-bar .search-wrap input {
    width: 420px;
    font-size: 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 6px 14px 6px 36px;
    background: var(--surface);
    color: var(--navy);
    outline: none;
    transition: border-color .15s;
}
.controls-bar .search-wrap input:focus {
    border-color: var(--primary);
}
.controls-bar .search-wrap input::placeholder {
    color: var(--text-muted);
}
.controls-bar .search-wrap i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-size: 13px;
    pointer-events: none;
}
.table-card td .gen-badge.role-phd-applicant {
	background: rgba(45, 43, 85, 0.09) !important;
	color: #3a3870;
}
.table-card td .gen-badge.role-phd-student {
	background: rgba(42, 158, 138, 0.10) !important;
	color: #1e7a6a;
}
.table-card td .gen-badge.role-research {
	background: rgba(212, 71, 42, 0.10) !important;
	color: var(--accent);
}
.table-card td .gen-badge.role-faculty {
	background: var(--warning-soft);
    color: var(--warning);
}
.table-card td .gen-badge.role-postdoc {
	background: rgba(48, 96, 160, 0.10) !important;
	color: #305898;
}
.table-card td .gen-badge.role-student {
	background: rgba(64, 112, 64, 0.10) !important;
	color: #3a6e3a;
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
                                <div class="sec-eyebrow">Host Management</div>
                                <h1>Host Verification</h1>
                                <p class="hero-sub">Review host registration applications from PhD candidates, academic faculty, and researchers. Verify their information and approve their accounts to let them start hosting on Research Café.</p>
                            </div>
                            <div class="col-auto">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">8</div>
                                        <div class="stat-label">Total Applications</div>
                                        <div class="stat-delta">All-time submissions</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">4</div>
                                        <div class="stat-label">Pending Review</div>
                                        <div class="stat-delta text-warning">Awaiting verification</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">2</div>
                                        <div class="stat-label">Approved Hosts</div>
                                        <div class="stat-delta text-success">Active on platform</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value stat-value-warn">2</div>
                                        <div class="stat-label">Rejected</div>
                                        <div class="stat-delta text-danger">Did not meet criteria</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <!-- CONTROLS -->
                <div class="controls-bar">
                    <div class="tab-group" id="tabGroup">
                        <button class="tab-btn active" data-status="all" onclick="setFilter('all')">All <span class="count" id="count-all">0</span></button>
                        <button class="tab-btn" data-status="pending" onclick="setFilter('pending')">Pending <span class="count" id="count-pending">0</span></button>
                        <button class="tab-btn" data-status="approved" onclick="setFilter('approved')">Approved <span class="count" id="count-approved">0</span></button>
                        <button class="tab-btn" data-status="rejected" onclick="setFilter('rejected')">Rejected <span class="count" id="count-rejected">0</span></button>
                    </div>
                    <div class="search-wrap">
                        <i class="fi fi-rr-search"></i>
                        <input class="search-input" id="searchInput" type="text" placeholder="Search by name, email, or institution…" oninput="renderTable()">
                    </div>
                </div>
                <div class="sec-label">All Hosts</div>
                <!-- TABLE -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                <th>Applicant</th>
                                <th>Role</th>
                                <th>Institution</th>
                                <th>Field</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th></th>
                                </tr>
                            </thead>
                            <tbody id="appTableBody">
                                <tr data-id="7" data-status="pending" data-search="dr. hana suzuki hana.suzuki@kyoto-u.ac.jp kyoto university">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                HS
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Dr. Hana Suzuki</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        hana.suzuki@kyoto-u.ac.jp
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-faculty">Academic Faculty</span>
                                    </td>
                                    <td class="field-text">Kyoto University</td>
                                    <td class="field-text">Linguistics & Cognitive Science</td>
                                    <td class="date-text">14 Jun 2026</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                    <td><button class="review-btn" onclick="openDetail(7)">Review →</button></td>
                                </tr>
                                <tr data-id="5" data-status="pending" data-search="dr. priya raghavan p.raghavan@nus.edu.sg national university of singapore">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                PR
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Dr. Priya Raghavan</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        p.raghavan@nus.edu.sg
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-faculty">Academic Faculty</span>
                                    </td>
                                    <td class="field-text">National University of Singapore</td>
                                    <td class="field-text">Public Health & Epidemiology</td>
                                    <td class="date-text">13 Jun 2026</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                    <td><button class="review-btn" onclick="openDetail(5)">Review →</button></td>
                                </tr>
                                <tr data-id="2" data-status="pending" data-search="rohan mehta rohan.mehta@phd.ox.ac.uk university of oxford">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                RM
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Rohan Mehta</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        rohan.mehta@phd.ox.ac.uk
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-phd-applicant">PhD Applicant</span>
                                    </td>
                                    <td class="field-text">University of Oxford</td>
                                    <td class="field-text">Quantum Information Theory</td>
                                    <td class="date-text">12 Jun 2026</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                    <td><button class="review-btn" onclick="openDetail(2)">Review →</button></td>
                                </tr>
                                <tr data-id="1" data-status="pending" data-search="dr. amara okafor amara.okafor@manchester.ac.uk university of manchester">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                AO
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Dr. Amara Okafor</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        amara.okafor@manchester.ac.uk
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-faculty">Academic Faculty</span>
                                    </td>
                                    <td class="field-text">University of Manchester</td>
                                    <td class="field-text">Computational Biology</td>
                                    <td class="date-text">10 Jun 2026</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                    <td><button class="review-btn" onclick="openDetail(1)">Review →</button></td>
                                </tr>
                                <tr data-id="6" data-status="approved" data-search="tomás almeida tomas.almeida@usp.br university of são paulo">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                TA
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Tomás Almeida</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        tomas.almeida@usp.br
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-phd-applicant">PhD Applicant</span>
                                    </td>
                                    <td class="field-text">University of São Paulo</td>
                                    <td class="field-text">Renewable Energy Systems</td>
                                    <td class="date-text">9 Jun 2026</td>
                                    <td><span class="status-pill approved">Approved</span></td>
                                    <td><button class="review-btn" onclick="openDetail(6)">Review →</button></td>
                                </tr>
                                <tr data-id="3" data-status="approved" data-search="dr. elena castillo e.castillo@unav.es university of navarra">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                EC
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Dr. Elena Castillo</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        e.castillo@unav.es
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-postdoc">Postdoctoral Researcher</span>
                                    </td>
                                    <td class="field-text">University of Navarra</td>
                                    <td class="field-text">Environmental Policy</td>
                                    <td class="date-text">8 Jun 2026</td>
                                    <td><span class="status-pill approved">Approved</span></td>
                                    <td><button class="review-btn" onclick="openDetail(3)">Review →</button></td>
                                </tr>
                                <tr data-id="8" data-status="rejected" data-search="daniel obi d.obi@research.ed.ac.uk edinburgh bioscience ltd.">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                DO
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">Daniel Obi</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        d.obi@research.ed.ac.uk
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-research">Research Professional</span>
                                    </td>
                                    <td class="field-text">Edinburgh Bioscience Ltd.</td>
                                    <td class="field-text">Synthetic Biology</td>
                                    <td class="date-text">7 Jun 2026</td>
                                    <td><span class="status-pill rejected">Rejected</span></td>
                                    <td><button class="review-btn" onclick="openDetail(8)">Review →</button></td>
                                </tr>
                                <tr data-id="4" data-status="rejected" data-search="james whitfield jwhitfield@gmail.com unaffiliated">
                                    <td>
                                        <div class="d-flex gap-3">
                                            <div class="avatar">
                                                JW
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="theme-bold">James Whitfield</span>
                                                <div class="icon-text">
                                                    <span class="item">
                                                        <i class="fi fi-rr-envelope"></i>
                                                        jwhitfield@gmail.com
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="gen-badge role-research">Research Professional</span>
                                    </td>
                                    <td class="field-text">Unaffiliated</td>
                                    <td class="field-text">History of Science</td>
                                    <td class="date-text">5 Jun 2026</td>
                                    <td><span class="status-pill rejected">Rejected</span></td>
                                    <td><button class="review-btn" onclick="openDetail(4)">Review →</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="empty-state" id="emptyState" style="display:none;">No applications match this filter.</div>
                    </div>
                </div>
                            
            </div>
        </div>
    </div>
</div>
 
@endsection

@push('js')
<script>
// ── SAMPLE DATA ──
let applications = [
    {
        id: 1,
        fullName: 'Dr. Amara Okafor',
        email: 'amara.okafor@manchester.ac.uk',
        role: 'Academic Faculty',
        institution: 'University of Manchester',
        field: 'Computational Biology',
        profileUrl: 'https://orcid.org/0000-0002-1825-0097',
        interests: ['Workshops', 'Mentorship Sessions'],
        bio: 'Senior lecturer specializing in computational genomics and machine learning applications in bioinformatics. I have run several training workshops for postgraduate students and would love to extend this to a wider research community.',
        submitted: '2026-06-10',
        status: 'pending',
        notes: ''
    },
    {
        id: 2,
        fullName: 'Rohan Mehta',
        email: 'rohan.mehta@phd.ox.ac.uk',
        role: 'PhD Candidate',
        institution: 'University of Oxford',
        field: 'Quantum Information Theory',
        profileUrl: 'https://www.linkedin.com/in/rohanmehta',
        interests: ['Webinars / Talks', 'Research Internships'],
        bio: 'Third-year PhD candidate researching error correction in quantum computing. Keen to share accessible introductions to quantum theory and mentor undergraduates interested in the field through short internships.',
        submitted: '2026-06-12',
        status: 'pending',
        notes: ''
    },
    {
        id: 3,
        fullName: 'Dr. Elena Castillo',
        email: 'e.castillo@unav.es',
        role: 'Postdoctoral Researcher',
        institution: 'University of Navarra',
        field: 'Environmental Policy',
        profileUrl: 'https://scholar.google.com/citations?user=ecastillo',
        interests: ['Courses', 'Workshops', 'Freelance Projects'],
        bio: 'Postdoc working on climate policy evaluation frameworks across the EU. I design and deliver short courses on research methods for social scientists and am available for freelance consulting on policy analysis.',
        submitted: '2026-06-08',
        status: 'approved',
        notes: 'Verified institutional email and Google Scholar profile. Strong teaching background — approved.'
    },
    {
        id: 4,
        fullName: 'James Whitfield',
        email: 'jwhitfield@gmail.com',
        role: 'Independent Researcher',
        institution: 'Unaffiliated',
        field: 'History of Science',
        profileUrl: '',
        interests: ['Webinars / Talks'],
        bio: 'Independent historian writing about the history of scientific institutions. Interested in hosting public talks on the history of academia.',
        submitted: '2026-06-05',
        status: 'rejected',
        notes: 'No verifiable institutional affiliation or academic profile link provided. Asked to resubmit with supporting credentials.'
    },
    {
        id: 5,
        fullName: 'Dr. Priya Raghavan',
        email: 'p.raghavan@nus.edu.sg',
        role: 'Academic Faculty',
        institution: 'National University of Singapore',
        field: 'Public Health & Epidemiology',
        profileUrl: 'https://orcid.org/0000-0001-5109-3700',
        interests: ['Courses', 'Mentorship Sessions', 'Research Internships'],
        bio: 'Associate professor in epidemiology with over 40 publications. I regularly supervise research interns and would like to formalize mentorship offerings for early-career researchers globally.',
        submitted: '2026-06-13',
        status: 'pending',
        notes: ''
    },
    {
        id: 6,
        fullName: 'Tomás Almeida',
        email: 'tomas.almeida@usp.br',
        role: 'PhD Candidate',
        institution: 'University of São Paulo',
        field: 'Renewable Energy Systems',
        profileUrl: 'https://www.linkedin.com/in/tomasalmeida',
        interests: ['Workshops', 'Freelance Projects'],
        bio: 'PhD candidate focused on solar grid integration. I run hands-on workshops on energy systems modelling using open-source tools and take on freelance modelling projects.',
        submitted: '2026-06-09',
        status: 'approved',
        notes: 'Profile and institutional email verified. Approved for workshop hosting.'
    },
    {
        id: 7,
        fullName: 'Dr. Hana Suzuki',
        email: 'hana.suzuki@kyoto-u.ac.jp',
        role: 'Academic Faculty',
        institution: 'Kyoto University',
        field: 'Linguistics & Cognitive Science',
        profileUrl: 'https://scholar.google.com/citations?user=hsuzuki',
        interests: ['Courses', 'Webinars / Talks'],
        bio: 'Professor of cognitive linguistics interested in offering an introductory course on psycholinguistics for graduate students worldwide, alongside occasional public talks.',
        submitted: '2026-06-14',
        status: 'pending',
        notes: ''
    },
    {
        id: 8,
        fullName: 'Daniel Obi',
        email: 'd.obi@research.ed.ac.uk',
        role: 'Industry Researcher',
        institution: 'Edinburgh Bioscience Ltd.',
        field: 'Synthetic Biology',
        profileUrl: 'https://www.linkedin.com/in/danielobi',
        interests: ['Webinars / Talks', 'Mentorship Sessions', 'Freelance Projects'],
        bio: 'R&D lead at a biotech startup with a background in academic synthetic biology research. Interested in mentoring PhDs transitioning to industry and offering freelance consulting.',
        submitted: '2026-06-07',
        status: 'rejected',
        notes: 'Industry affiliation could not be verified against company registry. Follow up requested for company verification documents.'
    }
];

let activeFilter = 'all';
let activeAppId = null;

const interestPriority = ['Workshops','Courses','Webinars / Talks','Mentorship Sessions','Research Internships','Freelance Projects'];

function initials(name) {
    return name.replace(/^(Dr\.|Prof\.)\s*/i,'').split(' ').map(p => p[0]).slice(0,2).join('').toUpperCase();
}

function formatDate(d) {
    const date = new Date(d + 'T00:00:00');
    return date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
}

function updateKpis() {
    const total = applications.length;
    const pending = applications.filter(a => a.status === 'pending').length;
    const approved = applications.filter(a => a.status === 'approved').length;
    const rejected = applications.filter(a => a.status === 'rejected').length;

    document.getElementById('kpiTotal').textContent = total;
    document.getElementById('kpiPending').textContent = pending;
    document.getElementById('kpiApproved').textContent = approved;
    document.getElementById('kpiRejected').textContent = rejected;

    document.getElementById('count-all').textContent = total;
    document.getElementById('count-pending').textContent = pending;
    document.getElementById('count-approved').textContent = approved;
    document.getElementById('count-rejected').textContent = rejected;
}

function setFilter(status) {
    activeFilter = status;
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.toggle('active', b.dataset.status === status));
    renderTable();
}

function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#appTableBody tr');
    let visibleCount = 0;

    rows.forEach(tr => {
        const statusMatch = activeFilter === 'all' || tr.dataset.status === activeFilter;
        const searchMatch = !search || tr.dataset.search.includes(search);
        const show = statusMatch && searchMatch;
        tr.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    document.getElementById('emptyState').style.display = visibleCount ? 'none' : 'block';
}

function openDetail(id) {
    const a = applications.find(x => x.id === id);
    if (!a) return;
    activeAppId = id;

    document.getElementById('detailFormView').style.display = 'block';
    document.getElementById('detailResultView').classList.remove('show');

    document.getElementById('detailAvatar').textContent = initials(a.fullName);
    document.getElementById('detailName').textContent = a.fullName;
    document.getElementById('detailMetaLine').textContent = `${a.role} · Applied ${formatDate(a.submitted)}`;
    document.getElementById('detailEmail').textContent = a.email;
    document.getElementById('detailRole').textContent = a.role;
    document.getElementById('detailInstitution').textContent = a.institution;
    document.getElementById('detailField').textContent = a.field;
    document.getElementById('detailDate').textContent = formatDate(a.submitted);

    const profileEl = document.getElementById('detailProfile');
    if (a.profileUrl) {
        profileEl.innerHTML = `<a href="${a.profileUrl}" target="_blank" rel="noopener">View Profile ↗</a>`;
    } else {
        profileEl.textContent = 'Not provided';
    }

    const interestsEl = document.getElementById('detailInterests');
    interestsEl.innerHTML = a.interests.map(i => `<span class="interest-chip">${i}</span>`).join('');

    document.getElementById('detailBio').textContent = a.bio;

    const statusPill = document.getElementById('detailStatusPill');
    statusPill.className = `status-pill ${a.status}`;
    statusPill.textContent = a.status.charAt(0).toUpperCase() + a.status.slice(1);

    document.getElementById('detailNotes').value = a.notes || '';

    document.getElementById('detailOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDetail() {
    document.getElementById('detailOverlay').classList.remove('open');
    document.body.style.overflow = '';
    activeAppId = null;
}

function decideApplication(decision) {
    const a = applications.find(x => x.id === activeAppId);
    if (!a) return;

    const notes = document.getElementById('detailNotes').value.trim();
    a.notes = notes;

    if (decision === 'moreinfo') {
        showToast(`Requested more information from ${a.fullName}`, 'success');
        closeDetail();
        return;
    }

    a.status = decision;

    // patch the matching row instead of rebuilding the tbody
    const row = document.querySelector(`#appTableBody tr[data-id="${a.id}"]`);
    if (row) {
        row.dataset.status = decision;
        const pill = row.querySelector('.status-pill');
        pill.className = `status-pill ${decision}`;
        pill.textContent = decision.charAt(0).toUpperCase() + decision.slice(1);
    }

    updateKpis();
    renderTable();

    // ...rest stays the same (result view, icon/title/text, toast)
}

function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const el = document.createElement('div');
    el.className = 'toast-msg' + (type ? ' ' + type : '');
    el.textContent = msg;
    wrap.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}

// init
updateKpis();
renderTable();
</script>
@endpush
