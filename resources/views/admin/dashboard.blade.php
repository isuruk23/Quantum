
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