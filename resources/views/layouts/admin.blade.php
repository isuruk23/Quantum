<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quantum Campus — Student Management Dashboard</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<!-- Inter Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="{{ asset('public/css/admin.css') }}" />

</head>

<body>

<!-- ============================================================
     SIDEBAR
     ============================================================ -->
<aside class="sidebar" id="sidebar">

  <!-- Brand -->
  <div class="brand">
    <div class="brand-logo"><i class="bi bi-hexagon-fill"></i></div>
    <div class="brand-text">
      <span class="brand-name">Quantum Campus</span>
      <span class="brand-sub">Student Management</span>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="sidebar-nav">

    <div class="nav-section-title">Main</div>

    <a href="#" class="nav-link active" data-label="Dashboard">
      <i class="bi bi-grid-1x2-fill"></i>
      <span class="nav-label">Dashboard</span>
    </a>

    <a class="nav-link has-sub" data-bs-toggle="collapse" href="#menuStudents" role="button" aria-expanded="true" data-label="Students">
      <i class="bi bi-people-fill"></i>
      <span class="nav-label">Students</span>
      <i class="bi bi-chevron-down sub-arrow"></i>
    </a>
    <div class="collapse show" id="menuStudents">
      <div class="submenu">
        <a href="#" class="sub-link active">All Students</a>
        <a href="#" class="sub-link">Add New Student</a>
        <a href="#" class="sub-link">Bulk Import</a>
        <a href="#" class="sub-link">ID Cards</a>
      </div>
    </div>

    <a href="#" class="nav-link" data-label="Admissions">
      <i class="bi bi-person-plus-fill"></i>
      <span class="nav-label">Admissions</span>
      <span class="side-badge">12</span>
    </a>

    <div class="nav-section-title">Academics</div>

    <a href="#" class="nav-link" data-label="Courses">
      <i class="bi bi-journal-bookmark-fill"></i>
      <span class="nav-label">Courses</span>
    </a>

    <a href="#" class="nav-link" data-label="Faculty">
      <i class="bi bi-person-badge-fill"></i>
      <span class="nav-label">Faculty</span>
    </a>

    <a href="#" class="nav-link" data-label="Attendance">
      <i class="bi bi-calendar2-check-fill"></i>
      <span class="nav-label">Attendance</span>
    </a>

    <a class="nav-link has-sub" data-bs-toggle="collapse" href="#menuExams" role="button" aria-expanded="false" data-label="Examinations">
      <i class="bi bi-clipboard2-data-fill"></i>
      <span class="nav-label">Examinations</span>
      <i class="bi bi-chevron-down sub-arrow"></i>
    </a>
    <div class="collapse" id="menuExams">
      <div class="submenu">
        <a href="#" class="sub-link">Exam Schedule</a>
        <a href="#" class="sub-link">Results</a>
        <a href="#" class="sub-link">Grade Sheet</a>
      </div>
    </div>

    <a href="#" class="nav-link" data-label="Timetable">
      <i class="bi bi-calendar3"></i>
      <span class="nav-label">Timetable</span>
    </a>

    
    <a href="{{ route('admin.certificates.index') }}" class="nav-link" data-label="Timetable">
      <i class="bi bi-award"></i>
      <span class="nav-label">Cetificate</span>
    </a>

    <div class="nav-section-title">Administration</div>

    <a href="#" class="nav-link" data-label="Fees & Payments">
      <i class="bi bi-credit-card-2-front-fill"></i>
      <span class="nav-label">Fees &amp; Payments</span>
    </a>

    <a href="#" class="nav-link" data-label="Library">
      <i class="bi bi-book-fill"></i>
      <span class="nav-label">Library</span>
    </a>

    <a href="#" class="nav-link" data-label="Transport">
      <i class="bi bi-bus-front-fill"></i>
      <span class="nav-label">Transport</span>
    </a>

    <a href="#" class="nav-link" data-label="Reports">
      <i class="bi bi-bar-chart-line-fill"></i>
      <span class="nav-label">Reports</span>
    </a>

    <a href="#" class="nav-link" data-label="Settings">
      <i class="bi bi-gear-fill"></i>
      <span class="nav-label">Settings</span>
    </a>

  </nav>

  <!-- Footer -->
  <div class="sidebar-footer">
    <a href="#" class="nav-link" data-label="Help & Support">
      <i class="bi bi-life-preserver"></i>
      <span class="nav-label">Help &amp; Support</span>
    </a>
    <a href="{{ route('logout') }}" class="nav-link" data-label="Logout" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
      <i class="bi bi-box-arrow-right"></i>
      <span class="nav-label">Logout</span>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
  </div>
</aside>

<div class="sidebar-backdrop" id="backdrop"></div>

<!-- ============================================================
     MAIN
     ============================================================ -->
<div class="main">

  <!-- ---------- TOPBAR ---------- -->
  <header class="topbar">

    <button class="icon-btn" id="sidebarToggle" aria-label="Toggle sidebar">
      <i class="bi bi-list"></i>
    </button>

    <div class="search-box">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Search students, courses, invoices…">
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">

      <button class="icon-btn d-none d-sm-grid" id="themeToggle" aria-label="Toggle theme">
        <i class="bi bi-moon-stars"></i>
      </button>

      <button class="icon-btn d-none d-md-grid" aria-label="Messages">
        <i class="bi bi-chat-dots"></i>
      </button>

      <button class="icon-btn" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        <span class="notif-dot"></span>
      </button>

      <div class="dropdown">
        <div class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
          <div class="pf-avatar">AR</div>
          <div class="pf-meta">
            <div class="pf-name">Dr. Ayesha Rahman</div>
            <div class="pf-role">Registrar</div>
          </div>
          <i class="bi bi-chevron-down" style="font-size:.65rem;color:var(--muted)"></i>
        </div>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:14px;border-color:var(--border);background:var(--surface)">
          <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>My Profile</a></li>
          <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Account Settings</a></li>
          <li><a class="dropdown-item" href="#"><i class="bi bi-shield-check me-2"></i>Privacy</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a>
                                                     <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                  </li>
        </ul>
      </div>

    </div>
  </header>

  <!-- ---------- CONTENT ---------- -->
  <main class="content">

    @yield('content')
    <div class="text-center py-4" style="color:var(--muted);font-size:.75rem">
      © 2025 Quantum Campus · Student Management System v2.4
    </div>

  </main>
</div>

<!-- ============================================================
     SCRIPTS
     ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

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

</body>
</html>