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
        <a href="{{ route('admin.students.index') }}" class="sub-link active">All Students</a>        
        <a href="{{ route('admin.students.bulk-import') }}" class="sub-link">Bulk Import</a>
        <a href="#" class="sub-link">ID Cards</a>
      </div>
    </div>

    <a href="#" class="nav-link" data-label="Admissions">
      <i class="bi bi-person-plus-fill"></i>
      <span class="nav-label">Admissions</span>
      <span class="side-badge">12</span>
    </a>

    <div class="nav-section-title">Academics</div>

    <a href="{{ route('admin.courses.index') }}" class="nav-link" data-label="Courses">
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



  @yield('scripts')

</body>
</html>