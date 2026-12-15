
@extends('layouts.web')

  @section('content')
<!-- ================= PAGE HERO ================= -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">About Us</li>
        </ol>
      </nav>
      <h1>About Quantum Campus</h1>
      <p class="lead">
        Shaping the next generation of hospitality and maritime professionals through
        industry-aligned education, hands-on training, and internationally recognized
        certifications.
      </p>
    </div>
  </section>

  <!-- ================= WHO WE ARE ================= -->
  <section class="section-padding" id="who-we-are">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 reveal">
          <img src="https://placehold.co/640x460/1a365d/d4af37?text=Quantum+Campus"
               alt="Quantum Campus" class="img-fluid about-img">
        </div>
        <div class="col-lg-6 reveal">
          <div class="divider divider-left"></div>
          <h2 class="section-title">Who We Are</h2>
          <p class="text-muted mb-3">
            Quantum International Campus (Pvt) Ltd is a specialized educational
            institution based in Kurunegala, Sri Lanka, dedicated to developing
            skilled professionals for the hospitality and maritime industries.
          </p>
          <p class="text-muted mb-4">
            Our curriculum spans vocational and professional programs — Cookery,
            Bakery, Housekeeping, F&amp;B Management, and MLC-compliant Ship Cook and
            Ship Steward training — all designed to bridge the gap between classroom
            learning and real-world employment.
          </p>
          <p class="text-muted mb-0">
            We believe that quality education should be practical, accessible, and
            directly connected to industry needs. That's why every program we offer
            is built around hands-on training, experienced instructors, and
            certifications employers actually trust.
          </p>
        </div>
      </div>

      <!-- Quick stats -->
      <div class="row g-3 mt-5">
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <div class="num">10+</div>
            <div class="lbl">Years of Excellence</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <div class="num">500+</div>
            <div class="lbl">Successful Graduates</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <div class="num">6+</div>
            <div class="lbl">Career-Focused Programs</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <div class="num">100%</div>
            <div class="lbl">Industry-Ready Training</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MISSION / VISION / VALUES ================= -->
  <section class="section-padding" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">What Drives Us</h2>
        <p class="section-subtitle">
          Our mission, vision, and core values guide everything we do — from curriculum
          design to career support.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-md-4 reveal">
          <div class="mvv-card">
            <div class="mvv-icon"><i class="fas fa-bullseye"></i></div>
            <h5>Our Mission</h5>
            <p>
              To provide accessible, industry-aligned education that equips students
              with the practical skills, certifications, and confidence needed to
              thrive in hospitality and maritime careers.
            </p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="mvv-card">
            <div class="mvv-icon"><i class="fas fa-eye"></i></div>
            <h5>Our Vision</h5>
            <p>
              To be Sri Lanka's most trusted institute for hospitality and maritime
              training — recognized globally for the quality of our graduates and
              the impact they make in the industry.
            </p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="mvv-card">
            <div class="mvv-icon"><i class="fas fa-heart"></i></div>
            <h5>Our Values</h5>
            <p>
              Excellence, integrity, inclusivity, and continuous learning. We treat
              every student as a future professional and every program as a
              commitment to their success.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= OUR JOURNEY ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Our Journey</h2>
        <p class="section-subtitle">
          A decade of growth, driven by a single focus — the success of our students.
        </p>
      </div>

      <div class="timeline">
        <div class="tl-item reveal">
          <span class="tl-dot"></span>
          <div class="tl-year">2014</div>
          <div class="tl-title">Founded in Kurunegala</div>
          <p class="tl-text">Quantum Campus opens its doors with a small team and a big vision: to bring world-class hospitality training to Sri Lanka's North Western Province.</p>
        </div>
        <div class="tl-item reveal">
          <span class="tl-dot"></span>
          <div class="tl-year">2016</div>
          <div class="tl-title">NVQ Accreditation</div>
          <p class="tl-text">Our cookery and bakery programs receive national NVQ certification, opening doors for graduates across Sri Lanka.</p>
        </div>
        <div class="tl-item reveal">
          <span class="tl-dot"></span>
          <div class="tl-year">2018</div>
          <div class="tl-title">Maritime Training Launched</div>
          <p class="tl-text">We introduce MLC-compliant Ship Cook and Ship Steward programs, expanding into the international maritime sector.</p>
        </div>
        <div class="tl-item reveal">
          <span class="tl-dot"></span>
          <div class="tl-year">2021</div>
          <div class="tl-title">Facility Expansion</div>
          <p class="tl-text">A new state-of-the-art training wing opens, featuring a professional restaurant, industry-standard galley, and smart classrooms.</p>
        </div>
        <div class="tl-item reveal">
          <span class="tl-dot"></span>
          <div class="tl-year">2024</div>
          <div class="tl-title">500+ Graduates Milestone</div>
          <p class="tl-text">We celebrate over 500 successful graduates now working across Sri Lanka, the Middle East, Europe, and international cruise lines.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= WHY CHOOSE ================= -->
  <section class="why-choose section-padding" id="why-us">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Why Choose Quantum Campus?</h2>
        <p class="section-subtitle">
          More than a training institute — we build careers. Here's what sets
          our programs and people apart.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">01</span>
            <div class="why-icon"><i class="fas fa-user-tie"></i></div>
            <h5>Industry-Experienced Instructors</h5>
            <p>Learn directly from hospitality and maritime professionals with years of real-world experience on ships, in hotels, and in commercial kitchens.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">02</span>
            <div class="why-icon"><i class="fas fa-hands"></i></div>
            <h5>Hands-On Practical Training</h5>
            <p>Over 70% of your time is spent in real kitchens, galleys, and service labs — not just classrooms. You graduate job-ready, not just certified.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">03</span>
            <div class="why-icon"><i class="fas fa-certificate"></i></div>
            <h5>Internationally Recognized Certifications</h5>
            <p>Our NVQ and MLC-compliant qualifications are accepted by employers across Sri Lanka, the Middle East, Europe, and international cruise lines.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">04</span>
            <div class="why-icon"><i class="fas fa-building"></i></div>
            <h5>State-of-the-Art Facilities</h5>
            <p>Smart classrooms, a professional restaurant, an industry-standard galley, and dedicated labs simulate the exact environments you'll work in.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">05</span>
            <div class="why-icon"><i class="fas fa-briefcase"></i></div>
            <h5>Career Support &amp; Job Placement</h5>
            <p>From CV workshops to interview prep and employer referrals, our career services team supports you well beyond graduation day.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="why-card">
            <span class="why-number">06</span>
            <div class="why-icon"><i class="fas fa-users"></i></div>
            <h5>Small Class Sizes</h5>
            <p>Personalized attention with limited student numbers per batch means more one-on-one time with instructors and faster skill development.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ACCREDITATIONS ================= -->
  <section class="section-padding" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Accreditations &amp; Affiliations</h2>
        <p class="section-subtitle">
          Our certifications are recognized locally and internationally, giving our
          graduates a competitive edge in the global job market.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-6 col-md-3 reveal">
          <div class="accred-card">
            <i class="fas fa-award"></i>
            <h6>NVQ Certified</h6>
            <small>National Vocational Qualification</small>
          </div>
        </div>
        <div class="col-6 col-md-3 reveal">
          <div class="accred-card">
            <i class="fas fa-ship"></i>
            <h6>MLC Compliant</h6>
            <small>Maritime Labour Convention</small>
          </div>
        </div>
        <div class="col-6 col-md-3 reveal">
          <div class="accred-card">
            <i class="fas fa-check-double"></i>
            <h6>TVEC Recognized</h6>
            <small>Tertiary &amp; Vocational Education</small>
          </div>
        </div>
        <div class="col-6 col-md-3 reveal">
          <div class="accred-card">
            <i class="fas fa-globe"></i>
            <h6>Global Standards</h6>
            <small>Internationally Accepted</small>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= LEADERSHIP TEAM ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Our Leadership</h2>
        <p class="section-subtitle">
          A team of educators and industry veterans committed to your success.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="team-card">
            <img src="https://placehold.co/400x400/1a365d/d4af37?text=CEO"
                 alt="Chief Executive Officer" class="team-photo">
            <div class="team-info">
              <h6>Mr. [Name]</h6>
              <div class="role">Chief Executive Officer</div>
              <p>20+ years in hospitality management and vocational education.</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="team-card">
            <img src="https://placehold.co/400x400/1a365d/d4af37?text=Academic"
                 alt="Academic Director" class="team-photo">
            <div class="team-info">
              <h6>Ms. [Name]</h6>
              <div class="role">Academic Director</div>
              <p>Specialist in curriculum development and NVQ accreditation.</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="team-card">
            <img src="https://placehold.co/400x400/1a365d/d4af37?text=Maritime"
                 alt="Maritime Training Lead" class="team-photo">
            <div class="team-info">
              <h6>Capt. [Name]</h6>
              <div class="role">Maritime Training Lead</div>
              <p>Former ship officer with extensive international maritime experience.</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="team-card">
            <img src="https://placehold.co/400x400/1a365d/d4af37?text=Culinary"
                 alt="Culinary Head" class="team-photo">
            <div class="team-info">
              <h6>Chef [Name]</h6>
              <div class="role">Head of Culinary Arts</div>
              <p>Award-winning chef with experience in hotel and cruise kitchens.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
    @endsection

    @section('scripts')
    <script>
    /* ---------- Navbar scroll state ---------- */
    const navbar = document.getElementById('mainNav');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
      backToTop.classList.toggle('show', window.scrollY > 400);
    });

    /* ---------- Back to top ---------- */
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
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