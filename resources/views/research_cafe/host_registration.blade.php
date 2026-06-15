@extends('research_cafe.layouts.master')
@push('title') Host Registration @endpush
@push('css')
<style>
.hero .hero-content .sec-eyebrow {
    color: var(--text-muted);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--text-muted);
}
.hero .hero-content .hero-sub {
    max-width: 650px;
}
.hero .hero-content .right-box{
    background: #fff;
    padding: 1rem;
    border-radius: 20px;
    width: 16rem;
}
.hero .hero-content .right-box .d-flex{
    gap: 8px;
    flex-flow: wrap;
}
.hero .hero-content .gen-badge.role-phd-applicant {
    background: rgba(45, 43, 85, 0.09) !important;
    color: #3a3870;
}
.hero .hero-content .gen-badge.role-faculty {
    background: var(--warning-soft);
    color: var(--warning);
}
.hero .hero-content .gen-badge.role-research {
    background: rgba(212, 71, 42, 0.10) !important;
    color: var(--accent);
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
                                <div class="sec-eyebrow">Become a Consultant</div>
                                <h1>Share your expertise Earn on your terms</h1>
                                <p class="hero-sub">Join Research Café as a consultant and offer workshops, short courses, and one-to-one sessions to our global community of future researchers, doctoral candidates and early stage of academics . Earn from your sessions — registration is completely free.</p>
                            </div>
                            <div class="col-auto">
                                <div class="right-box">
                                    <div class="gen-badge green">
                                        <i class="fi fi-rr-free me-2"></i>
                                        Free to Register
                                    </div>
                                    <div class="d-flex mt-4">
                                        <span class="gen-badge user-type role-phd-applicant">PhD Applicant</span>
                                        <span class="gen-badge role-faculty">Academic Faculty</span>
                                        <span class="gen-badge role-research">Research Professional</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="row g-4 align-items-start">
                    <div class="col-12 col-lg-8">
                        <div class="rc-card">
                            <div id="hostFormView">
                                <div class="sec-label mb-1">Registration Form</div>
                                <span class="light-text">Tell us a bit about yourself and what you'd like to host. Our team usually reviews applications within 2–3 business days.</span>
                                <div class="row g-3 mt-2">
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="form-label">Full Name <span class="req">*</span></label>
                                        <input class="form-control" type="text" name="fullName" placeholder="e.g. Dr. Amara Okafor" required>
                                    </div>
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="form-label">Email Address <span class="req">*</span></label>
                                        <input class="form-control" type="email" name="email" placeholder="you@university.edu" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// ── PERIOD TOGGLE ──
function setPeriod(period, btn) {
    document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    showToast('Loading ' + btn.textContent + ' data…');
}

// ── TABLE FILTER ──
function filterTable(type) {
    const rows = document.querySelectorAll('#earningsTable tbody tr');
    rows.forEach(row => {
        row.style.display = (type === 'all' || row.dataset.type === type) ? '' : 'none';
    });
}

// ── TOAST ──
function showToast(msg, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = 'toast-msg' + (type === 'success' ? ' success' : '');
    t.innerHTML = (type === 'success' ? '✓ ' : 'ℹ ') + msg;
    wrap.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),320); }, 3000);
}

// ── EARNINGS BAR CHART ──
const ctx = document.getElementById('earningsChart').getContext('2d');
const earningsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'],
        datasets: [
        {
            label: 'Gross',
            data: [320, 410, 580, 460, 580, 700],
            backgroundColor: 'rgba(183,134,11,0.18)',
            borderColor: '#b7860b',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        },
        {
            label: 'Your Share',
            data: [224, 287, 406, 322, 406, 490],
            backgroundColor: 'rgba(46,158,97,0.18)',
            borderColor: '#2e9e61',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        },
        {
            label: 'Platform Fee',
            data: [96, 123, 174, 138, 174, 210],
            backgroundColor: 'rgba(192,57,43,0.12)',
            borderColor: '#c0392b',
            borderWidth: 1.5,
            borderRadius: 6,
            borderSkipped: false,
        }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1e1b3a',
            titleFont: { family: "'Assistant', sans-serif", size: 12, weight: '700' },
            bodyFont:  { family: "'Assistant', sans-serif", size: 12 },
            padding: 10,
            cornerRadius: 8,
            callbacks: {
            label: ctx => ' ' + ctx.dataset.label + ': £' + ctx.parsed.y
            }
        }
        },
        scales: {
        x: {
            grid: { display: false },
            ticks: { font: { family: "'Assistant', sans-serif", size: 11, weight: '600' }, color: '#7a779a' }
        },
        y: {
            grid: { color: 'rgba(224,220,242,0.6)', drawBorder: false },
            ticks: {
            font: { family: "'Assistant', sans-serif", size: 11 }, color: '#7a779a',
            callback: v => '£' + v
            }
        }
        }
    }
});

// ── DONUT CHART ──
const dctx = document.getElementById('donutChart').getContext('2d');
new Chart(dctx, {
    type: 'doughnut',
    data: {
        labels: ['Events', 'Courses', 'Workshops'],
        datasets: [{
        data: [756, 1260, 584],
        backgroundColor: ['#5b5bd6', '#e8521a', '#059669'],
        borderColor: '#ffffff',
        borderWidth: 3,
        hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1e1b3a',
            titleFont: { family: "'Assistant', sans-serif", size: 12, weight: '700' },
            bodyFont:  { family: "'Assistant', sans-serif", size: 12 },
            padding: 10,
            cornerRadius: 8,
            callbacks: { label: ctx => ' £' + ctx.parsed + ' (' + Math.round(ctx.parsed / 2600 * 100) + '%)' }
        }
        }
    }
});

// ── ANIMATE PROGRESS BAR ON LOAD ──
window.addEventListener('load', () => {
    const fill = document.querySelector('.eb-progress-fill');
    if (fill) { fill.style.width = '0'; setTimeout(() => { fill.style.width = '86.9%'; }, 300); }
});
</script>
@endpush