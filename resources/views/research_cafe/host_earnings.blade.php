@extends('research_cafe.layouts.master')
@push('title') Host Earnings @endpush
@push('css')
<style>
.hero .hero-content .sec-eyebrow {
    color: var(--text-muted);
}
.hero .hero-content .sec-eyebrow::before {
    background: var(--text-muted);
}
.hero .hero-sub .bold {
    font-weight: 700;
}
.hero .hero-stats {
    flex-flow: wrap;
}
.hero .stat-card {
    min-width: 155px;
}
/* ── EARNINGS BREAKDOWN CARD ── */
.earn-breakdown {
	background: linear-gradient(135deg, #1e1b3a 0%, #2d2a52 60%, #3a3070 100%);
	position: relative;
	overflow: hidden;
}
.earn-breakdown::before {
	content: '';
	position: absolute;
	right: -40px;
	top: -40px;
	width: 300px;
	height: 300px;
	border-radius: 50%;
	background: radial-gradient(circle, rgba(183, 134, 11, .2) 0%, transparent 65%);
	filter: blur(40px);
	pointer-events: none;
}
.earn-breakdown::after {
	content: '';
	position: absolute;
	left: 30%;
	bottom: -60px;
	width: 200px;
	height: 160px;
	border-radius: 50%;
	background: radial-gradient(circle, rgba(46, 158, 97, .15) 0%, transparent 65%);
	filter: blur(30px);
	pointer-events: none;
}
.earn-breakdown .eb-inner {
	position: relative;
	z-index: 1;
}
.earn-breakdown .eb-inner .eb-top {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	margin-bottom: 24px;
	flex-wrap: wrap;
	gap: 16px;
}
.earn-breakdown .eb-inner .eb-top .eb-label {
	font-size: 10px;
	font-weight: 800;
	letter-spacing: 1.5px;
	text-transform: uppercase;
	color: rgba(255, 255, 255, .5);
	margin-bottom: 6px;
}
.earn-breakdown .eb-inner .eb-top .eb-gross {
	font-size: 42px;
	font-weight: 800;
	color: #fff;
	line-height: 1;
	letter-spacing: -1px;
}
.earn-breakdown .eb-inner .eb-top .eb-gross sup {
	font-size: 22px;
	font-weight: 700;
	vertical-align: super;
	letter-spacing: 0;
}
.earn-breakdown .eb-inner .eb-top .eb-period-note {
	font-size: 12px;
	font-weight: 500;
	color: rgba(255, 255, 255, .5);
	margin-top: 6px;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: flex-end;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .eb-split-label {
	font-size: 11px;
	font-weight: 600;
	color: rgba(255, 255, 255, .5);
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .eb-split-ratio {
	font-size: 28px;
	font-weight: 800;
	color: #f0c040;
	line-height: 1;
}
.earn-breakdown .eb-inner .eb-top .eb-split-right .eb-split-sub {
	font-size: 10px;
	color: rgba(255, 255, 255, .4);
}
.earn-breakdown .eb-inner .eb-split-row {
	display: flex;
	gap: 16px;
	flex-wrap: wrap;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell {
	flex: 1;
	min-width: 120px;
	padding: 14px 16px;
	border-radius: 10px;
	background: rgba(255, 255, 255, .07);
	border: 1px solid rgba(255, 255, 255, .1);
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-label {
	font-size: 9px;
	font-weight: 800;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: rgba(255, 255, 255, .45);
	margin-bottom: 4px;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val {
	font-size: 20px;
	font-weight: 800;
	line-height: 1;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.gold {
	color: #f0c040;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.red {
	color: #f87171;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.green {
	color: #6ee7a0;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-val.amber {
	color: #fbbf24;
}
.earn-breakdown .eb-inner .eb-split-row .eb-split-cell .eb-split-cell-sub {
	font-size: 10px;
	font-weight: 500;
	color: rgba(255, 255, 255, .4);
	margin-top: 3px;
}
.earn-breakdown .eb-inner .eb-progress-wrap {
	margin-top: 20px;
}
.earn-breakdown .eb-inner .eb-progress-wrap .eb-progress-label {
	display: flex;
	justify-content: space-between;
	font-size: 10px;
	font-weight: 700;
	color: rgba(255, 255, 255, .45);
	margin-bottom: 6px;
}
.earn-breakdown .eb-inner .eb-progress-wrap .eb-progress-bar {
	height: 6px;
	background: rgba(255, 255, 255, .12);
	border-radius: 20px;
	overflow: hidden;
}
.earn-breakdown .eb-inner .eb-progress-wrap .eb-progress-bar .eb-progress-fill {
	height: 100%;
	background: linear-gradient(90deg, #f0c040, #b7860b);
	border-radius: 20px;
	transition: width .8s ease;
}
.earn-breakdown .eb-inner .eb-info-row {
	display: flex;
	gap: 12px;
	margin-top: 14px;
	flex-wrap: wrap;
}
.earn-breakdown .eb-inner .eb-info-row .eb-info-pill {
	font-size: 10.5px;
	font-weight: 600;
	padding: 4px 10px;
	border-radius: 20px;
	background: rgba(255, 255, 255, .08);
	color: rgba(255, 255, 255, .6);
	display: inline-flex;
	align-items: center;
	gap: 5px;
}
.earn-breakdown .eb-inner .eb-info-row .eb-info-pill .fi {
	font-size: 10px;
    margin-top: 4px;
    margin-right: 6px;
}
.earn-breakdown .eb-inner .eb-info-row .eb-info-pill .fi.green {
	color: #6ee7a0;
}
.earn-breakdown .eb-inner .eb-info-row .eb-info-pill .fi.amber {
	color: #fbbf24;
}

/* ── SEC LABEL ACTIONS ── */
.sec-label {
	position: relative;
}
.sec-label .sec-label-actions {
	margin-left: auto;
	display: flex;
	gap: 8px;
	align-items: center;
    position: absolute;
    right: 0;
    background: #fff;
}
/* ── CHART PANEL ── */
.chart-wrap {
	position: relative;
	height: 240px;
}
.sec-label .sec-label-actions .chart-legend {
	display: flex;
	gap: 14px;
	align-items: center;
	flex-wrap: wrap;
}
.sec-label .sec-label-actions .chart-legend .legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
}
.sec-label .sec-label-actions .chart-legend .legend-dot {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	flex-shrink: 0;
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot--gold {
	background: var(--host-gold);
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot--green {
	background: var(--success);
}
.sec-label .sec-label-actions .chart-legend .legend-dot.legend-dot--red {
	background: var(--accent);
	border-radius: 2px;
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
                                <div class="sec-eyebrow">Earnings Overview</div>
                                <h1>Your Financial Summary</h1>
                                <p class="hero-sub">You've earned <span class="bold">£1,820</span> net this year across <span class="bold">14 sessions</span>. <span class="bold">£238</span> is pending admin approval and will be credited to your <a href="javascript:void()" class="hero-sub-link">Wallet</a> once approved.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="hero-stats">
                                    <div class="stat-card">
                                        <div class="stat-value">£2,600</div>
                                        <div class="stat-label">Gross Earnings</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">£1,820</div>
                                        <div class="stat-label">Your Net (70%)</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">£780</div>
                                        <div class="stat-label">Platform Fees (30%)</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">£1,248</div>
                                        <div class="stat-label">Wallet Balance</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">67</div>
                                        <div class="stat-label">Paying Members</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">£185</div>
                                        <div class="stat-label">Avg. per Session</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-rule"></div>
                </div>
                <div class="row g-4 align-items-start">
                    <div class="col-lg-8 col-xl-9">
                        <!-- ── DARK BREAKDOWN CARD ── -->
                        <div class="rc-card earn-breakdown mb-4">
                            <div class="eb-inner">
                                <div class="eb-top">
                                    <div>
                                        <div class="eb-label">Total Gross — Jan to Mar 2026</div>
                                        <div class="eb-gross"><sup>£</sup>2,600</div>
                                        <div class="eb-period-note">Across 14 sessions · 67 members</div>
                                    </div>
                                    <div class="eb-split-right">
                                        <div class="eb-split-label">Platform split</div>
                                        <div class="eb-split-ratio">70 / 30</div>
                                        <div class="eb-split-sub">Host / Platform</div>
                                    </div>
                                </div>
                                <div class="eb-split-row">
                                    <div class="eb-split-cell">
                                        <div class="eb-split-cell-label">Your Share</div>
                                        <div class="eb-split-cell-val green">£1,820</div>
                                        <div class="eb-split-cell-sub">70% of gross</div>
                                    </div>
                                    <div class="eb-split-cell">
                                        <div class="eb-split-cell-label">Platform Fee</div>
                                        <div class="eb-split-cell-val red">£780</div>
                                        <div class="eb-split-cell-sub">30% of gross</div>
                                    </div>
                                    <div class="eb-split-cell">
                                        <div class="eb-split-cell-label">In Your Wallet</div>
                                        <div class="eb-split-cell-val gold">£1,248</div>
                                        <div class="eb-split-cell-sub">Available to withdraw</div>
                                    </div>
                                    <div class="eb-split-cell">
                                        <div class="eb-split-cell-label">Pending Approval</div>
                                        <div class="eb-split-cell-val amber">£238</div>
                                        <div class="eb-split-cell-sub">Admin review needed</div>
                                    </div>
                                </div>
                                <div class="eb-progress-wrap">
                                    <div class="eb-progress-label">
                                        <span>Paid out: £1,582</span>
                                        <span>Remaining: £238</span>
                                    </div>
                                    <div class="eb-progress-bar">
                                        <div class="eb-progress-fill" style="width:0;"></div>
                                    </div>
                                </div>
                                <div class="eb-info-row">
                                    <span class="eb-info-pill"><i class="fi fi-rr-calendar"></i> Last credited: 19 Feb 2026</span>
                                    <span class="eb-info-pill"><i class="fi fi-rr-wallet green"></i> Wallet balance: £1,248.40</span>
                                    <span class="eb-info-pill"><i class="fi fi-rr-clock amber"></i> Pending approval: £238.00</span>
                                </div>
                            </div>
                        </div>
                        <!-- ── EARNINGS CHART ── -->
                        <div class="rc-card mb-4">
                            <div class="sec-label">
                                Monthly Earnings Trend
                                <div class="sec-label-actions">
                                    <div class="chart-legend">
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot--gold"></div>
                                            Gross
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot--green"></div>
                                            Your Share
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-dot legend-dot--red"></div>
                                            Platform Fee
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-wrap">
                                <canvas id="earningsChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xl-3">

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