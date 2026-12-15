
@extends('layouts.web')

  @section('content')
<!-- ================= PAGE HERO ================= -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Courses</li>
        </ol>
      </nav>
      <h1>Our Courses</h1>
      <p class="lead">
        Nationally recognized NVQ programs and internationally aligned MLC maritime
        training — each designed to launch you into a professional career.
      </p>
    </div>
  </section>

  <!-- ================= COURSES LIST ================= -->
  <section class="section-padding" id="courses">
    <div class="container">
      <div class="text-center mb-4 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Explore Our Programs</h2>
        <p class="section-subtitle">
          Filter by category to find the right program for your career goals.
          All courses include hands-on training and industry-recognized certification.
        </p>
      </div>

      <!-- Filter Tabs -->
      <div class="filter-tabs reveal">
        <button class="filter-btn active" data-filter="all">
          All Courses <span class="count-badge">6</span>
        </button>
        <button class="filter-btn" data-filter="nvq">
          NVQ Programs <span class="count-badge">4</span>
        </button>
        <button class="filter-btn" data-filter="mlc">
          MLC Maritime <span class="count-badge">2</span>
        </button>
      </div>

      <!-- Course Cards Grid -->
      <div class="row g-4" id="courseGrid">

        <!-- ===== 1. NVQ Cookery ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="nvq">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-utensils"></i></div>
              <span class="banner-badge">NVQ Certified</span>
            </div>
            <div class="course-body">
              <h5>NVQ Cookery</h5>
              <p class="course-desc">
                Master professional cooking techniques, menu planning, and kitchen
                management with a nationally recognized NVQ qualification.
              </p>
              <div class="course-meta">
                <span class="meta-chip"><i class="fas fa-layer-group"></i>Levels 3 &amp; 4</span>
                <span class="meta-chip"><i class="fas fa-clock"></i>6–18 Months</span>
              </div>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

        <!-- ===== 2. NVQ Bakery ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="nvq">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-bread-slice"></i></div>
              <span class="banner-badge">NVQ Certified</span>
            </div>
            <div class="course-body">
              <h5>NVQ Bakery</h5>
              <p class="course-desc">
                Learn artisan baking, pastry techniques, and commercial bakery
                operations for a successful career in hospitality.
              </p>
              <div class="course-meta">
                <span class="meta-chip"><i class="fas fa-layer-group"></i>Levels 3 &amp; 4</span>
                <span class="meta-chip"><i class="fas fa-clock"></i>6–18 Months</span>
              </div>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

        <!-- ===== 3. NVQ Housekeeping ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="nvq">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-broom"></i></div>
              <span class="banner-badge">NVQ Certified</span>
            </div>
            <div class="course-body">
              <h5>NVQ Housekeeping</h5>
              <p class="course-desc">
                Develop expertise in hotel and ship housekeeping operations, quality
                standards, and exceptional guest service delivery.
              </p>
              <div class="course-meta">
                <span class="meta-chip"><i class="fas fa-layer-group"></i>Levels 3 &amp; 4</span>
                <span class="meta-chip"><i class="fas fa-clock"></i>3–12 Months</span>
              </div>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

        <!-- ===== 4. NVQ F&B Management ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="nvq">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-wine-glass-alt"></i></div>
              <span class="banner-badge">NVQ Certified</span>
            </div>
            <div class="course-body">
              <h5>NVQ F&amp;B Management</h5>
              <p class="course-desc">
                Gain skills in food and beverage service, menu planning, inventory
                control, and restaurant operations management.
              </p>
              <div class="course-meta">
                <span class="meta-chip"><i class="fas fa-layer-group"></i>Levels 3 &amp; 4</span>
                <span class="meta-chip"><i class="fas fa-clock"></i>6–12 Months</span>
              </div>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

        <!-- ===== 5. MLC Ship Cook ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="mlc">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-ship"></i></div>
              <span class="banner-badge mlc">MLC Compliant</span>
            </div>
            <div class="course-body">
              <h5>Ship Cook Training</h5>
              <p class="course-desc">
                Hands-on training designed to equip you with the skills and confidence
                needed for international maritime kitchens.
              </p>
              <ul class="duration-list">
                <li>
                  <span><i class="fas fa-clock"></i>Short Course</span>
                  <span class="duration-time">48 Hrs (8 Days)</span>
                </li>
                <li>
                  <span><i class="fas fa-clock"></i>Standard Course</span>
                  <span class="duration-time">180 Hrs (30 Days)</span>
                </li>
                <li>
                  <span><i class="fas fa-clock"></i>Full Course + OJT</span>
                  <span class="duration-time">726 Hrs (3 Months)</span>
                </li>
              </ul>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

        <!-- ===== 6. MLC Ship Steward ===== -->
        <div class="col-md-6 col-lg-4 course-col reveal" data-category="mlc">
          <div class="course-item">
            <div class="course-banner"
                 style="background-image: url('https://images.unsplash.com/photo-1559599746-8823b38544c6?auto=format&fit=crop&w=800&q=80');">
              <div class="banner-icon"><i class="fas fa-concierge-bell"></i></div>
              <span class="banner-badge mlc">MLC Compliant</span>
            </div>
            <div class="course-body">
              <h5>Ship Steward Training</h5>
              <p class="course-desc">
                Develop the skills, knowledge, and confidence to deliver exceptional
                service in global maritime environments.
              </p>
              <ul class="duration-list">
                <li>
                  <span><i class="fas fa-clock"></i>Short Course</span>
                  <span class="duration-time">42 Hrs (7 Days)</span>
                </li>
                <li>
                  <span><i class="fas fa-clock"></i>Standard Course</span>
                  <span class="duration-time">120 Hrs (20 Days)</span>
                </li>
                <li>
                  <span><i class="fas fa-clock"></i>Full Course</span>
                  <span class="duration-time">328 Hrs (3 Months)</span>
                </li>
              </ul>
            </div>
            <div class="course-footer">
              <a href="#contact" class="link-arrow">Details <i class="fas fa-arrow-right ms-1"></i></a>
              <a href="#contact" class="btn-apply-sm">Apply</a>
            </div>
          </div>
        </div>

      </div>

      <!-- Empty state (shown only if no results) -->
      <div class="text-center py-5 d-none" id="emptyState">
        <i class="fas fa-search fa-3x mb-3" style="color: #cbd5e0;"></i>
        <h5 class="text-muted">No courses found in this category.</h5>
      </div>
    </div>
  </section>

  <!-- ================= HOW IT WORKS ================= -->
  <section class="section-padding" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">How Enrollment Works</h2>
        <p class="section-subtitle">
          A simple four-step process from your first inquiry to your first day of class.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="step-card">
            <div class="step-number">1</div>
            <h6>Choose a Course</h6>
            <p>Browse our programs and select the one that matches your career goals.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="step-card">
            <div class="step-number">2</div>
            <h6>Submit Application</h6>
            <p>Fill out the online form or visit our campus to register in person.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="step-card">
            <div class="step-number">3</div>
            <h6>Meet Your Advisor</h6>
            <p>We'll confirm your eligibility, schedule, and payment plan with you.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="step-card">
            <div class="step-number">4</div>
            <h6>Start Learning</h6>
            <p>Begin your training with orientation, instructors, and hands-on sessions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="section-padding" id="faq">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">
          Answers to the questions we hear most often from prospective students.
        </p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="accordion" id="faqAccordion">

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  What is the difference between NVQ and MLC programs?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  NVQ programs are nationally recognized vocational qualifications
                  spanning hospitality careers across hotels, restaurants, and resorts.
                  MLC programs comply with the Maritime Labour Convention and are
                  specifically designed for working aboard international ships and
                  cruise lines.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                  Do I need prior experience to enroll?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  No prior experience is required for entry-level programs. However,
                  advanced levels (NVQ Level 4, full MLC courses) may have specific
                  prerequisites. Our admissions team will guide you through the
                  appropriate entry point based on your background.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                  Are the certifications internationally recognized?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. NVQ qualifications are recognized across Sri Lanka and
                  increasingly abroad, while our MLC-compliant maritime programs meet
                  international standards required by employers in the Middle East,
                  Europe, and major cruise lines.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                  What is OJT and is it included?
                </button>
              </h2>
              <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  OJT (On-the-Job Training) is a supervised practical placement in a
                  real workplace environment. It is included in our full-length
                  programs, including the 726-hour Ship Cook course, giving you
                  hands-on experience before you graduate.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                  Do you offer payment plans?
                </button>
              </h2>
              <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. We offer flexible installment options for most programs. Contact
                  our admissions office at +94 37 220 2250 or operations@quantumcampus.lk
                  for current fees and available payment plans.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
    @endsection

    @section('scripts')
   <script>
    /* ---------- Navbar / Back-to-top ---------- */
    const navbar = document.getElementById('mainNav');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
      backToTop.classList.toggle('show', window.scrollY > 400);
    });

    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ---------- Course Filtering ---------- */
    const filterButtons = document.querySelectorAll('.filter-btn');
    const courseCols = document.querySelectorAll('.course-col');
    const emptyState = document.getElementById('emptyState');

    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');

        // Update active state
        filterButtons.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');

        // Filter cards
        let visibleCount = 0;
        courseCols.forEach((col) => {
          const category = col.getAttribute('data-category');
          const match = filter === 'all' || category === filter;

          if (match) {
            col.classList.remove('hidden');
            col.classList.add('visible');
            visibleCount++;
          } else {
            col.classList.add('hidden');
          }
        });

        // Toggle empty state
        emptyState.classList.toggle('d-none', visibleCount > 0);
      });
    });

    /* ---------- Reveal on scroll ---------- */
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
  </script>
  @endsection