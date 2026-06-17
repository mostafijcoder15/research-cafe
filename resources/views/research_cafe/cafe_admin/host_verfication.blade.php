@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Host Verification @endpush
@push('css')
<style>
    .hero .stat-delta {
        color: var(--text-muted);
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
    const tbody = document.getElementById('appTableBody');
    const search = document.getElementById('searchInput').value.toLowerCase().trim();

    let rows = applications.filter(a => {
        const statusMatch = activeFilter === 'all' || a.status === activeFilter;
        const searchMatch = !search ||
        a.fullName.toLowerCase().includes(search) ||
        a.email.toLowerCase().includes(search) ||
        a.institution.toLowerCase().includes(search);
        return statusMatch && searchMatch;
    });

    // Sort: pending first, then by date desc
    rows = rows.slice().sort((a, b) => {
        if (a.status === 'pending' && b.status !== 'pending') return -1;
        if (b.status === 'pending' && a.status !== 'pending') return 1;
        return b.submitted.localeCompare(a.submitted);
    });

    tbody.innerHTML = '';
    document.getElementById('emptyState').style.display = rows.length ? 'none' : 'block';

    rows.forEach(a => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
        <td>
            <div class="applicant-cell">
            <div class="applicant-avatar">${initials(a.fullName)}</div>
            <div>
                <div class="applicant-name">${a.fullName}</div>
                <div class="applicant-email">${a.email}</div>
            </div>
            </div>
        </td>
        <td><span class="role-pill">${a.role}</span></td>
        <td class="field-text">${a.institution}</td>
        <td class="field-text">${a.field}</td>
        <td class="date-text">${formatDate(a.submitted)}</td>
        <td><span class="status-pill ${a.status}">${a.status.charAt(0).toUpperCase() + a.status.slice(1)}</span></td>
        <td><button class="review-btn" onclick="openDetail(${a.id})">Review →</button></td>
        `;
        tbody.appendChild(tr);
    });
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
    updateKpis();
    renderTable();

    document.getElementById('detailFormView').style.display = 'none';
    const resultView = document.getElementById('detailResultView');
    resultView.classList.add('show');

    const icon = document.getElementById('resultIcon');
    const title = document.getElementById('resultTitle');
    const text = document.getElementById('resultText');

    if (decision === 'approved') {
        icon.className = 'detail-result-icon approve';
        icon.textContent = '✓';
        title.textContent = 'Host Approved';
        text.textContent = `${a.fullName} has been approved as a host. They will receive an email confirming their account is now active and can begin listing sessions.`;
        showToast(`${a.fullName} approved as a host`, 'success');
    } else {
        icon.className = 'detail-result-icon reject';
        icon.textContent = '✕';
        title.textContent = 'Application Rejected';
        text.textContent = `${a.fullName}'s host application has been rejected. They will be notified by email, along with any notes you've added.`;
        showToast(`${a.fullName}'s application rejected`, 'danger');
    }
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
