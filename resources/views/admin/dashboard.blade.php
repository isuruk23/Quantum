
@extends('layouts.admin')

  @section('content')
<!-- Page head -->
    <div class="page-head">
      <div>
        <div class="breadcrumb-mini">
          <a href="#">Home</a>
          <i class="bi bi-chevron-right"></i>
          <a href="#">Dashboard</a>
          <i class="bi bi-chevron-right"></i>
          <span class="current">Overview</span>
        </div>
        <h1 class="page-title">Dashboard Overview</h1>
        <p class="page-sub">Welcome back, Ayesha 👋 Here's what's happening at Quantum Campus today.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn-ghost">
          <i class="bi bi-download"></i> Export
        </button>
        <button class="btn-brand">
          <i class="bi bi-plus-lg"></i> Add Student
        </button>
      </div>
    </div>

    <!-- ============ STAT CARDS ============ -->
    <div class="row g-3 g-lg-4 mb-1">

      <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div class="stat-icon" style="--c1:#6366f1;--c2:#8b5cf6">
                <i class="bi bi-people-fill"></i>
              </div>
              <span class="trend up"><i class="bi bi-arrow-up-short"></i>12.5%</span>
            </div>
            <div class="stat-value">2,847</div>
            <p class="stat-label">Total Students</p>
            <div class="progress-mini"><span style="width:78%;--c1:#6366f1;--c2:#8b5cf6"></span></div>
          </div>
        </div>
      </div>

      <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div class="stat-icon" style="--c1:#06b6d4;--c2:#0ea5e9">
                <i class="bi bi-journal-bookmark-fill"></i>
              </div>
              <span class="trend up"><i class="bi bi-arrow-up-short"></i>4.2%</span>
            </div>
            <div class="stat-value">148</div>
            <p class="stat-label">Active Courses</p>
            <div class="progress-mini"><span style="width:64%;--c1:#06b6d4;--c2:#0ea5e9"></span></div>
          </div>
        </div>
      </div>

      <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div class="stat-icon" style="--c1:#f59e0b;--c2:#f97316">
                <i class="bi bi-person-badge-fill"></i>
              </div>
              <span class="trend down"><i class="bi bi-arrow-down-short"></i>1.8%</span>
            </div>
            <div class="stat-value">96</div>
            <p class="stat-label">Faculty Members</p>
            <div class="progress-mini"><span style="width:52%;--c1:#f59e0b;--c2:#f97316"></span></div>
          </div>
        </div>
      </div>

      <div class="col-6 col-xl-3">
        <div class="card stat-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div class="stat-icon" style="--c1:#10b981;--c2:#14b8a6">
                <i class="bi bi-cash-coin"></i>
              </div>
              <span class="trend up"><i class="bi bi-arrow-up-short"></i>8.9%</span>
            </div>
            <div class="stat-value">$84.6k</div>
            <p class="stat-label">Fees Collected (MTD)</p>
            <div class="progress-mini"><span style="width:86%;--c1:#10b981;--c2:#14b8a6"></span></div>
          </div>
        </div>
      </div>

    </div>

    <!-- ============ ROW: CHART + DOUGHNUT ============ -->
    <div class="row g-3 g-lg-4 mt-1">

      <!-- Enrollment trend -->
      <div class="col-12 col-xl-8">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Enrollment Trend</h2>
              <p class="panel-sub">Applications vs. confirmed enrollments · last 8 months</p>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span class="legend-item"><span class="legend-dot" style="background:#6366f1"></span>Applications</span>
              <span class="legend-item"><span class="legend-dot" style="background:#22d3ee"></span>Enrolled</span>
            </div>
          </div>
          <div class="panel-body">
            <div class="chart-box h-300">
              <canvas id="enrollmentChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance doughnut -->
      <div class="col-12 col-xl-4">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Attendance Overview</h2>
              <p class="panel-sub">Today · all departments</p>
            </div>
            <span class="chip active">Live</span>
          </div>
          <div class="panel-body">
            <div class="doughnut-wrap">
              <canvas id="attendanceChart"></canvas>
              <div class="doughnut-center">
                <div class="dc-value">92.4%</div>
                <div class="dc-label">Present</div>
              </div>
            </div>

            <div class="d-flex justify-content-between mt-3 pt-3" style="border-top:1px solid var(--border)">
              <div class="text-center flex-fill">
                <div class="fw-bold" style="font-size:.95rem">2,631</div>
                <div class="legend-item"><span class="legend-dot" style="background:#10b981"></span>Present</div>
              </div>
              <div class="text-center flex-fill">
                <div class="fw-bold" style="font-size:.95rem">128</div>
                <div class="legend-item"><span class="legend-dot" style="background:#f59e0b"></span>Late</div>
              </div>
              <div class="text-center flex-fill">
                <div class="fw-bold" style="font-size:.95rem">88</div>
                <div class="legend-item"><span class="legend-dot" style="background:#f43f5e"></span>Absent</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- ============ ROW: TABLE + ACTIVITY ============ -->
    <div class="row g-3 g-lg-4 mt-1">

      <!-- Recent students -->
      <div class="col-12 col-xl-8">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Recent Enrollments</h2>
              <p class="panel-sub">Latest students added to the system</p>
            </div>
            <a href="#" class="btn-ghost" style="padding:7px 14px;font-size:.78rem">
              View all <i class="bi bi-arrow-right"></i>
            </a>
          </div>
          <div class="panel-body pt-2 px-0 pb-1">
            <div class="table-responsive">
              <table class="table table-clean align-middle">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Program</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="avatar" style="background:linear-gradient(135deg,#6366f1,#8b5cf6)">SK</div>
                        <div>
                          <div class="stu-name">Sadia Karim</div>
                          <div class="stu-id">QC-2024-0182</div>
                        </div>
                      </div>
                    </td>
                    <td>Computer Science</td>
                    <td>1st Year</td>
                    <td><span class="chip active">Active</span></td>
                    <td class="text-end">
                      <button class="row-action"><i class="bi bi-three-dots"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="avatar" style="background:linear-gradient(135deg,#0ea5e9,#22d3ee)">MH</div>
                        <div>
                          <div class="stu-name">Mahin Hasan</div>
                          <div class="stu-id">QC-2024-0181</div>
                        </div>
                      </div>
                    </td>
                    <td>Electrical Eng.</td>
                    <td>2nd Year</td>
                    <td><span class="chip pending">Pending</span></td>
                    <td class="text-end">
                      <button class="row-action"><i class="bi bi-three-dots"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="avatar" style="background:linear-gradient(135deg,#f59e0b,#f97316)">NA</div>
                        <div>
                          <div class="stu-name">Nusrat Ara</div>
                          <div class="stu-id">QC-2024-0180</div>
                        </div>
                      </div>
                    </td>
                    <td>Business Admin</td>
                    <td>3rd Year</td>
                    <td><span class="chip active">Active</span></td>
                    <td class="text-end">
                      <button class="row-action"><i class="bi bi-three-dots"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="avatar" style="background:linear-gradient(135deg,#10b981,#14b8a6)">RT</div>
                        <div>
                          <div class="stu-name">Rafid Tanvir</div>
                          <div class="stu-id">QC-2024-0179</div>
                        </div>
                      </div>
                    </td>
                    <td>Mathematics</td>
                    <td>1st Year</td>
                    <td><span class="chip graduated">Graduated</span></td>
                    <td class="text-end">
                      <button class="row-action"><i class="bi bi-three-dots"></i></button>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <div class="avatar" style="background:linear-gradient(135deg,#f43f5e,#fb7185)">IS</div>
                        <div>
                          <div class="stu-name">Ishrat Sultana</div>
                          <div class="stu-id">QC-2024-0178</div>
                        </div>
                      </div>
                    </td>
                    <td>Architecture</td>
                    <td>2nd Year</td>
                    <td><span class="chip inactive">Inactive</span></td>
                    <td class="text-end">
                      <button class="row-action"><i class="bi bi-three-dots"></i></button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Activity timeline -->
      <div class="col-12 col-xl-4">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Recent Activity</h2>
              <p class="panel-sub">System &amp; user events</p>
            </div>
            <button class="row-action"><i class="bi bi-arrow-clockwise"></i></button>
          </div>
          <div class="panel-body">
            <ul class="timeline">
              <li>
                <div class="tl-dot" style="background:#6366f1"><i class="bi bi-person-plus-fill"></i></div>
                <p class="tl-title"><span>Sadia Karim</span> was enrolled in Computer Science</p>
                <div class="tl-time"><i class="bi bi-clock"></i> 12 minutes ago</div>
              </li>
              <li>
                <div class="tl-dot" style="background:#10b981"><i class="bi bi-check-lg"></i></div>
                <p class="tl-title">Semester fee payment confirmed for <span>QC-2024-0142</span></p>
                <div class="tl-time"><i class="bi bi-clock"></i> 48 minutes ago</div>
              </li>
              <li>
                <div class="tl-dot" style="background:#f59e0b"><i class="bi bi-exclamation-lg"></i></div>
                <p class="tl-title">Low attendance alert for <span>Business Admin</span> · 3rd Year</p>
                <div class="tl-time"><i class="bi bi-clock"></i> 2 hours ago</div>
              </li>
              <li>
                <div class="tl-dot" style="background:#0ea5e9"><i class="bi bi-journal-plus"></i></div>
                <p class="tl-title">New course <span>Quantum Computing 101</span> published</p>
                <div class="tl-time"><i class="bi bi-clock"></i> 5 hours ago</div>
              </li>
              <li>
                <div class="tl-dot" style="background:#8b5cf6"><i class="bi bi-clipboard-data"></i></div>
                <p class="tl-title">Mid-term results uploaded for <span>Mathematics</span></p>
                <div class="tl-time"><i class="bi bi-clock"></i> Yesterday, 6:20 PM</div>
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <!-- ============ ROW: BAR CHART + TOP PERFORMERS ============ -->
    <div class="row g-3 g-lg-4 mt-1">

      <!-- Department distribution -->
      <div class="col-12 col-xl-7">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Students by Department</h2>
              <p class="panel-sub">Distribution across academic faculties</p>
            </div>
            <button class="row-action"><i class="bi bi-three-dots"></i></button>
          </div>
          <div class="panel-body">
            <div class="chart-box h-260">
              <canvas id="departmentChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Top performers -->
      <div class="col-12 col-xl-5">
        <div class="card h-100">
          <div class="panel-head">
            <div>
              <h2 class="panel-title">Top Performers</h2>
              <p class="panel-sub">Highest GPA this semester</p>
            </div>
            <span class="chip graduated">Merit</span>
          </div>
          <div class="panel-body">
            <div class="mini-item">
              <div class="rank-badge gold">1</div>
              <div class="avatar" style="background:linear-gradient(135deg,#6366f1,#8b5cf6)">SK</div>
              <div class="flex-grow-1">
                <p class="mini-title">Sadia Karim</p>
                <p class="mini-sub">Computer Science · 1st Year</p>
              </div>
              <span class="score-pill">3.98</span>
            </div>
            <div class="mini-item">
              <div class="rank-badge silver">2</div>
              <div class="avatar" style="background:linear-gradient(135deg,#0ea5e9,#22d3ee)">MH</div>
              <div class="flex-grow-1">
                <p class="mini-title">Mahin Hasan</p>
                <p class="mini-sub">Electrical Eng. · 2nd Year</p>
              </div>
              <span class="score-pill">3.92</span>
            </div>
            <div class="mini-item">
              <div class="rank-badge bronze">3</div>
              <div class="avatar" style="background:linear-gradient(135deg,#f59e0b,#f97316)">NA</div>
              <div class="flex-grow-1">
                <p class="mini-title">Nusrat Ara</p>
                <p class="mini-sub">Business Admin · 3rd Year</p>
              </div>
              <span class="score-pill">3.88</span>
            </div>
            <div class="mini-item">
              <div class="rank-badge">4</div>
              <div class="avatar" style="background:linear-gradient(135deg,#10b981,#14b8a6)">RT</div>
              <div class="flex-grow-1">
                <p class="mini-title">Rafid Tanvir</p>
                <p class="mini-sub">Mathematics · 1st Year</p>
              </div>
              <span class="score-pill">3.85</span>
            </div>
            <div class="mini-item">
              <div class="rank-badge">5</div>
              <div class="avatar" style="background:linear-gradient(135deg,#f43f5e,#fb7185)">IS</div>
              <div class="flex-grow-1">
                <p class="mini-title">Ishrat Sultana</p>
                <p class="mini-sub">Architecture · 2nd Year</p>
              </div>
              <span class="score-pill">3.81</span>
            </div>
          </div>
        </div>
      </div>

    </div>
    @endsection

@section('script')

    <script>
/* ============================================================
   1. SIDEBAR TOGGLE (collapse on desktop / off-canvas on mobile)
   ============================================================ */
const body       = document.body;
const toggleBtn  = document.getElementById('sidebarToggle');
const backdrop   = document.getElementById('backdrop');

const isMobile = () => window.innerWidth < 992;

toggleBtn.addEventListener('click', () => {
  if (isMobile()) {
    body.classList.toggle('sidebar-open');
  } else {
    body.classList.toggle('collapsed');
  }
});

backdrop.addEventListener('click', () => body.classList.remove('sidebar-open'));

/* Close drawer on mobile when a real nav link is clicked */
document.querySelectorAll('.sidebar .nav-link, .sidebar .sub-link').forEach(link => {
  link.addEventListener('click', () => {
    if (isMobile() && !link.hasAttribute('data-bs-toggle')) {
      body.classList.remove('sidebar-open');
    }
  });
});

/* Reset mobile drawer when resizing to desktop */
let resizeTimer;
window.addEventListener('resize', () => {
  clearTimeout(resizeTimer);
  resizeTimer = setTimeout(() => {
    if (!isMobile()) body.classList.remove('sidebar-open');
  }, 120);
});

/* ============================================================
   2. THEME TOGGLE (persisted)
   ============================================================ */
const themeBtn = document.getElementById('themeToggle');

function applyTheme(theme) {
  body.classList.toggle('dark', theme === 'dark');
  themeBtn.innerHTML = theme === 'dark'
    ? '<i class="bi bi-sun"></i>'
    : '<i class="bi bi-moon-stars"></i>';
  localStorage.setItem('qc-theme', theme);
  buildCharts();          // rebuild charts with theme-aware colors
}

themeBtn.addEventListener('click', () => {
  applyTheme(body.classList.contains('dark') ? 'light' : 'dark');
});

/* ============================================================
   3. CHART.JS — theme-aware charts
   ============================================================ */
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
Chart.defaults.font.size = 11;

let chartInstances = {};

function buildCharts() {
  const dark  = body.classList.contains('dark');
  const grid  = dark ? 'rgba(255,255,255,.07)' : 'rgba(15,23,42,.07)';
  const tick  = dark ? '#8b9ab1' : '#64748b';
  const tipBg = dark ? '#0f1726' : '#0f172a';

  const tooltipStyle = {
    backgroundColor: tipBg,
    titleColor: '#fff',
    bodyColor: dark ? '#c8d3e4' : '#cbd5e1',
    borderColor: dark ? '#1b2740' : 'transparent',
    borderWidth: 1,
    padding: 12,
    cornerRadius: 10,
    titleFont: { size: 12, weight: '600' },
    bodyFont: { size: 11 },
    displayColors: true,
    boxPadding: 4,
    usePointStyle: true,
  };

  /* -------- Destroy previous instances -------- */
  Object.values(chartInstances).forEach(c => c && c.destroy());
  chartInstances = {};

  /* ==========================================
     3.1 Enrollment Trend — gradient area
     ========================================== */
  const eCanvas = document.getElementById('enrollmentChart');
  const eCtx = eCanvas.getContext('2d');

  const gradA = eCtx.createLinearGradient(0, 0, 0, 300);
  gradA.addColorStop(0, 'rgba(99,102,241,.34)');
  gradA.addColorStop(1, 'rgba(99,102,241,0)');

  const gradB = eCtx.createLinearGradient(0, 0, 0, 300);
  gradB.addColorStop(0, 'rgba(34,211,238,.26)');
  gradB.addColorStop(1, 'rgba(34,211,238,0)');

  chartInstances.enrollment = new Chart(eCtx, {
    type: 'line',
    data: {
      labels: ['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
      datasets: [
        {
          label: 'Applications',
          data: [320, 410, 385, 520, 610, 560, 690, 745],
          borderColor: '#6366f1',
          backgroundColor: gradA,
          borderWidth: 2.6,
          fill: true,
          tension: 0.42,
          pointRadius: 0,
          pointHoverRadius: 6,
          pointHoverBackgroundColor: '#6366f1',
          pointHoverBorderColor: '#fff',
          pointHoverBorderWidth: 3,
        },
        {
          label: 'Enrolled',
          data: [210, 285, 250, 360, 430, 395, 500, 548],
          borderColor: '#22d3ee',
          backgroundColor: gradB,
          borderWidth: 2.6,
          fill: true,
          tension: 0.42,
          pointRadius: 0,
          pointHoverRadius: 6,
          pointHoverBackgroundColor: '#22d3ee',
          pointHoverBorderColor: '#fff',
          pointHoverBorderWidth: 3,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: tooltipStyle,
      },
      scales: {
        x: {
          grid: { display: false },
          border: { display: false },
          ticks: { color: tick, font: { size: 11, weight: '500' } }
        },
        y: {
          beginAtZero: true,
          grid: { color: grid, drawTicks: false },
          border: { display: false },
          ticks: {
            color: tick,
            padding: 10,
            stepSize: 200,
            font: { size: 11, weight: '500' }
          }
        }
      }
    }
  });

  /* ==========================================
     3.2 Attendance — doughnut
     ========================================== */
  const aCtx = document.getElementById('attendanceChart').getContext('2d');

  chartInstances.attendance = new Chart(aCtx, {
    type: 'doughnut',
    data: {
      labels: ['Present', 'Late', 'Absent'],
      datasets: [{
        data: [2631, 128, 88],
        backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
        hoverBackgroundColor: ['#059669', '#d97706', '#e11d48'],
        borderWidth: 0,
        hoverOffset: 6,
        spacing: 3,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '76%',
      rotation: -90,
      plugins: {
        legend: { display: false },
        tooltip: {
          ...tooltipStyle,
          callbacks: {
            label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString()}`
          }
        }
      }
    }
  });

  /* ==========================================
     3.3 Students by Department — rounded bar
     ========================================== */
  const dCtx = document.getElementById('departmentChart').getContext('2d');

  chartInstances.department = new Chart(dCtx, {
    type: 'bar',
    data: {
      labels: ['Computer Sci.', 'Business', 'Engineering', 'Mathematics', 'Architecture', 'Arts'],
      datasets: [{
        label: 'Students',
        data: [742, 618, 534, 386, 312, 255],
        backgroundColor: [
          'rgba(99,102,241,.85)',
          'rgba(139,92,246,.85)',
          'rgba(14,165,233,.85)',
          'rgba(34,211,238,.85)',
          'rgba(16,185,129,.85)',
          'rgba(245,158,11,.85)',
        ],
        hoverBackgroundColor: [
          '#6366f1', '#8b5cf6', '#0ea5e9', '#22d3ee', '#10b981', '#f59e0b'
        ],
        borderRadius: 8,
        borderSkipped: false,
        barThickness: 26,
        maxBarThickness: 34,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          ...tooltipStyle,
          callbacks: {
            label: (ctx) => ` ${ctx.parsed.y} students`
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          border: { display: false },
          ticks: {
            color: tick,
            font: { size: 10.5, weight: '500' },
            maxRotation: 0,
            autoSkip: false,
          }
        },
        y: {
          beginAtZero: true,
          grid: { color: grid, drawTicks: false },
          border: { display: false },
          ticks: {
            color: tick,
            padding: 10,
            font: { size: 11, weight: '500' }
          }
        }
      }
    }
  });
}

/* ============================================================
   4. INIT
   ============================================================ */
(function init() {
  const saved = localStorage.getItem('qc-theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const theme = saved || (prefersDark ? 'dark' : 'light');

  body.classList.toggle('dark', theme === 'dark');
  themeBtn.innerHTML = theme === 'dark'
    ? '<i class="bi bi-sun"></i>'
    : '<i class="bi bi-moon-stars"></i>';

  buildCharts();
})();
</script>

   @endsection