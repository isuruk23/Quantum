
@extends('layouts.web')

  @section('content')
<!-- ================= PAGE HERO ================= -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Facilities</li>
        </ol>
      </nav>
      <h1>Our Facilities</h1>
      <p class="lead">
        Train in environments that mirror the real industry — from smart classrooms
        and professional kitchens to a full-service restaurant and maritime-ready
        galleys.
      </p>
    </div>
  </section>

  <!-- ================= OVERVIEW ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Built for Real-World Training</h2>
        <p class="section-subtitle">
          Every square metre of our campus is designed to prepare you for the
          environments you'll work in — hotel kitchens, restaurant floors, and
          ship galleys.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <i class="fas fa-door-open"></i>
            <div class="num">12+</div>
            <div class="lbl">Training Spaces</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <i class="fas fa-utensils"></i>
            <div class="num">4</div>
            <div class="lbl">Professional Kitchens</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <i class="fas fa-chalkboard-teacher"></i>
            <div class="num">6</div>
            <div class="lbl">Smart Classrooms</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="stat-box">
            <i class="fas fa-users"></i>
            <div class="num">100%</div>
            <div class="lbl">Industry-Standard Equipment</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FACILITY SHOWCASE ================= -->
  <section class="section-padding" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Explore Our Campus</h2>
        <p class="section-subtitle">
          Take a closer look at the four core training environments that make
          Quantum Campus unique.
        </p>
      </div>

      <div class="facility-showcase">

        <!-- ===== 1. Smart Classrooms ===== -->
        <div class="row align-items-center g-5 reveal">
          <div class="col-lg-6">
            <div class="showcase-media">
              <span class="showcase-tag">Theory &amp; Digital Learning</span>
              <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1000&q=80"
                   alt="Smart Classroom">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="showcase-content">
              <div class="showcase-icon"><i class="fas fa-chalkboard-teacher"></i></div>
              <h3>Smart Classrooms</h3>
              <p>
                Modern, technology-equipped classrooms designed for interactive
                learning. Each room combines a professional educational experience
                with digital tools that make theory engaging and memorable.
              </p>
              <ul class="feature-list">
                <li><i class="fas fa-check"></i><span><strong>Interactive displays</strong> — smart boards, projectors, and audio systems in every room.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Comfortable seating</strong> — small batch sizes with ergonomic furniture.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Climate controlled</strong> — air-conditioned rooms for focused learning.</span></li>
                <li><i class="fas fa-check"></i><span><strong>High-speed Wi-Fi</strong> — campus-wide connectivity for research and materials.</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- ===== 2. Professional Restaurant ===== -->
        <div class="row align-items-center g-5 reveal row-reverse-desktop">
          <div class="col-lg-6">
            <div class="showcase-media">
              <span class="showcase-tag">F&amp;B Service Training</span>
              <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=80"
                   alt="Professional Restaurant">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="showcase-content">
              <div class="showcase-icon"><i class="fas fa-utensils"></i></div>
              <h3>Professional Restaurant</h3>
              <p>
                A fully functional restaurant environment where students practice
                real service scenarios — from table setting and order taking to
                plating, serving, and guest interaction.
              </p>
              <ul class="feature-list">
                <li><i class="fas fa-check"></i><span><strong>Full dining setup</strong> — multiple table configurations for different service styles.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Real service practice</strong> — order taking, table service, upselling, and bill handling.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Bar &amp; beverage station</strong> — training in beverage service and mocktail preparation.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Front-of-house logistics</strong> — reservations, seating charts, and service flow.</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- ===== 3. Industry-Standard Galley ===== -->
        <div class="row align-items-center g-5 reveal">
          <div class="col-lg-6">
            <div class="showcase-media">
              <span class="showcase-tag">Culinary &amp; Maritime</span>
              <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=80"
                   alt="Professional Galley">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="showcase-content">
              <div class="showcase-icon"><i class="fas fa-fire-burner"></i></div>
              <h3>Industry-Standard Galley</h3>
              <p>
                Our commercial-grade galley replicates the exact conditions you'll
                face on a cruise ship or in a hotel kitchen — with real equipment,
                real workflows, and real expectations.
              </p>
              <ul class="feature-list">
                <li><i class="fas fa-check"></i><span><strong>Commercial equipment</strong> — range hoods, deck ovens, steamers, and walk-in refrigeration.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Ship-galley layout</strong> — compact, high-efficiency setup for maritime training.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Safety protocols</strong> — HACCP-aligned hygiene and food safety training.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Knife &amp; prep stations</strong> — dedicated stations for each student in every batch.</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- ===== 4. Professional Labs ===== -->
        <div class="row align-items-center g-5 reveal row-reverse-desktop">
          <div class="col-lg-6">
            <div class="showcase-media">
              <span class="showcase-tag">Specialized Training</span>
              <img src="https://images.unsplash.com/photo-1581093588401-fbb62a02f120?auto=format&fit=crop&w=1000&q=80"
                   alt="Professional Lab">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="showcase-content">
              <div class="showcase-icon"><i class="fas fa-flask"></i></div>
              <h3>Professional Labs</h3>
              <p>
                Dedicated labs for housekeeping simulations, bakery prep, and
                specialty training — each space designed to support focused,
                hands-on practice in a controlled environment.
              </p>
              <ul class="feature-list">
                <li><i class="fas fa-check"></i><span><strong>Housekeeping simulation</strong> — mock guest rooms for bed-making, cleaning, and inspection.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Bakery &amp; pastry lab</strong> — dedicated space for dough work, proofing, and decoration.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Service demo stations</strong> — for demonstrations and small-group practice.</span></li>
                <li><i class="fas fa-check"></i><span><strong>Equipment library</strong> — access to tools and kit for every course module.</span></li>
              </ul>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= GALLERY ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Campus Gallery</h2>
        <p class="section-subtitle">
          A snapshot of life at Quantum Campus — the spaces, equipment, and
          environments our students train in every day. Click any image to view
          it full-screen.
        </p>
      </div>

      <div class="gallery-grid reveal">
        <div class="gallery-item tall">
          <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80" alt="Commercial Kitchen">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Commercial Galley</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80" alt="Classroom">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Smart Classroom</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80" alt="Restaurant">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Professional Restaurant</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80" alt="Bakery">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Bakery Lab</div>
        </div>
        <div class="gallery-item tall">
          <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80" alt="Housekeeping">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Housekeeping Simulation</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1559599746-8823b38544c6?auto=format&fit=crop&w=800&q=80" alt="Service Training">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Service Training</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=800&q=80" alt="Maritime Training">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Maritime Training</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1581093588401-fbb62a02f120?auto=format&fit=crop&w=800&q=80" alt="Lab">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Professional Lab</div>
        </div>
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80" alt="Plating">
          <div class="zoom-icon"><i class="fas fa-expand"></i></div>
          <div class="gallery-caption">Plating &amp; Presentation</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= STANDARDS & SAFETY ================= -->
  <section class="standards-section section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Standards &amp; Safety</h2>
        <p class="section-subtitle">
          Every facility on campus is maintained to the highest standards of safety,
          hygiene, and operational excellence.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="standard-card">
            <div class="std-icon"><i class="fas fa-shield-alt"></i></div>
            <h5>Safety First</h5>
            <p>Fire safety equipment, first-aid stations, and emergency protocols in every training space.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="standard-card">
            <div class="std-icon"><i class="fas fa-broom"></i></div>
            <h5>Hygiene Standards</h5>
            <p>HACCP-aligned cleaning schedules and food-handling protocols across all kitchens and labs.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="standard-card">
            <div class="std-icon"><i class="fas fa-tools"></i></div>
            <h5>Well-Maintained Equipment</h5>
            <p>Regular servicing and calibration of all training equipment to industry-standard specifications.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3 reveal">
          <div class="standard-card">
            <div class="std-icon"><i class="fas fa-user-shield"></i></div>
            <h5>Supervised Training</h5>
            <p>Every practical session is led by experienced instructors to ensure safe, correct technique.</p>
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

    /* ---------- Gallery Lightbox ---------- */
    const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));
    const lightboxEl  = document.getElementById('galleryLightbox');
    const lbImage     = document.getElementById('lbImage');
    const lbCaption   = document.getElementById('lbCaption');
    const lbCounter   = document.getElementById('lbCounter');
    const lbModal     = new bootstrap.Modal(lightboxEl);
    let currentIndex  = 0;

    function showImage(index) {
      // Wrap around ends
      if (index < 0) index = galleryItems.length - 1;
      if (index >= galleryItems.length) index = 0;
      currentIndex = index;

      const item    = galleryItems[currentIndex];
      const img     = item.querySelector('img');
      const caption = item.querySelector('.gallery-caption');

      // Upgrade Unsplash URLs from w=800 to w=1600 for a crisper zoomed view
      lbImage.src = img.src.replace(/w=800/, 'w=1600');
      lbImage.alt = img.alt;

      lbCaption.textContent = caption ? caption.textContent : img.alt;
      lbCounter.textContent = `${currentIndex + 1} / ${galleryItems.length}`;
    }

    /* Make each gallery item accessible + clickable */
    galleryItems.forEach((item, index) => {
      const label = item.querySelector('.gallery-caption')?.textContent || 'image';
      item.setAttribute('role', 'button');
      item.setAttribute('tabindex', '0');
      item.setAttribute('aria-label', `View larger: ${label}`);

      const open = () => {
        showImage(index);
        lbModal.show();
      };

      item.addEventListener('click', open);
      item.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          open();
        }
      });
    });

    /* Prev / Next controls */
    document.getElementById('lbPrev').addEventListener('click', (e) => {
      e.stopPropagation();
      showImage(currentIndex - 1);
    });
    document.getElementById('lbNext').addEventListener('click', (e) => {
      e.stopPropagation();
      showImage(currentIndex + 1);
    });

    /* Backdrop tint while open */
    lightboxEl.addEventListener('shown.bs.modal', () => document.body.classList.add('lightbox-open'));
    lightboxEl.addEventListener('hidden.bs.modal', () => document.body.classList.remove('lightbox-open'));

    /* Keyboard navigation (Esc handled by Bootstrap automatically) */
    document.addEventListener('keydown', (e) => {
      if (!lightboxEl.classList.contains('show')) return;
      if (e.key === 'ArrowLeft')  showImage(currentIndex - 1);
      if (e.key === 'ArrowRight') showImage(currentIndex + 1);
    });

    /* Touch swipe for mobile */
    let touchStartX = 0;
    lbImage.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    lbImage.addEventListener('touchend', (e) => {
      const diff = e.changedTouches[0].screenX - touchStartX;
      if (Math.abs(diff) > 50) {
        showImage(diff > 0 ? currentIndex - 1 : currentIndex + 1);
      }
    }, { passive: true });
  </script>
  @endsection