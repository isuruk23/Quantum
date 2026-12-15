
@extends('layouts.web')

  @section('content')

  <!-- ================= HERO ================= -->
  <section class="hero" id="home">

    <!-- Background image carousel (behind text) -->
    <div id="heroBg" class="carousel slide carousel-fade hero-carousel"
         data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="hero-slide"
               style="background-image: url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1920&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide"
               style="background-image: url('https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=1920&q=80');"></div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide"
               style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1920&q=80');"></div>
        </div>
      </div>
      <!-- Thin bar indicators -->
      <div class="carousel-indicators hero-indicators">
        <button type="button" data-bs-target="#heroBg" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroBg" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroBg" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
    </div>

    <!-- Dark gradient overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero content (above the images) -->
    <div class="container position-relative">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <h1>
            Specialized <span class="highlight">Hospitality</span> &<br>
            <span class="highlight">Maritime</span> Management Education
          </h1>
          <p>
            Integrating global industry expertise with world-class hospitality standards
            to develop the next generation of service leaders.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
            <a href="#courses" class="btn btn-primary-custom btn-lg">
              <i class="fas fa-graduation-cap me-2"></i>Explore Our Courses
            </a>
            <a href="#contact" class="btn btn-outline-custom btn-lg">
              <i class="fas fa-phone me-2"></i>Contact Us
            </a>
          </div>

          <!-- Hero Stats -->
          <div class="hero-stats">
            <div class="stat-item">
              <div class="stat-number">10+</div>
              <div class="stat-label">Years of Excellence</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">500+</div>
              <div class="stat-label">Successful Graduates</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">100%</div>
              <div class="stat-label">Industry-Ready Training</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ABOUT ================= -->
  <section class="section-padding" id="about">
    <div class="container">
      <div class="text-center mb-5">
        <div class="divider"></div>
        <h2 class="section-title">About Quantum Campus</h2>
        <p class="section-subtitle">
          A leading educational institution in Sri Lanka, committed to nurturing skilled
          professionals across hospitality, maritime, and service-oriented disciplines.
        </p>
      </div>
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <img src="https://placehold.co/600x400/1a365d/d4af37?text=Quantum+Campus"
               alt="Quantum Campus" class="img-fluid about-img">
        </div>
        <div class="col-lg-6">
          <h3 class="mb-4" style="color: var(--primary-blue); font-weight: 700;">
            Practical Skills. Industry-Aligned Knowledge. Professional Confidence.
          </h3>
          <p class="text-muted mb-4">
            Our curriculum offers a wide range of vocational and professional programs,
            including Cookery, Bakery, Housekeeping, F&amp;B Management, and
            Maritime-related training, reflecting our dedication to a dynamic and
            comprehensive learning environment.
          </p>
          <div class="about-feature">
            <i class="fas fa-check-circle"></i>
            <div>
              <h6 class="mb-1">Industry-Experienced Instructors</h6>
              <p class="text-muted mb-0 small">Learn from professionals with real-world hospitality and maritime experience.</p>
            </div>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle"></i>
            <div>
              <h6 class="mb-1">Hands-On Training</h6>
              <p class="text-muted mb-0 small">State-of-the-art facilities simulating real-world environments.</p>
            </div>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle"></i>
            <div>
              <h6 class="mb-1">Internationally Recognized</h6>
              <p class="text-muted mb-0 small">NVQ and MLC certifications respected by employers worldwide.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= COURSES (SLIDER) ================= -->
  <section class="section-padding" id="courses" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5">
        <div class="divider"></div>
        <h2 class="section-title">Our Courses</h2>
        <p class="section-subtitle">
          Choose from nationally recognized NVQ programs or internationally aligned MLC
          maritime training designed to launch your career.
        </p>
      </div>

      <!-- Swiper Course Slider -->
      <div class="swiper coursesSwiper">
        <div class="swiper-wrapper">

          <!-- Slide 1: NVQ Cookery -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-utensils"></i></div>
              <span class="badge badge-duration mb-2">NVQ Certified</span>
              <h5 class="card-title">NVQ Cookery</h5>
              <p class="card-text">
                Master professional cooking techniques and kitchen management with a
                nationally recognized NVQ qualification.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Slide 2: NVQ Bakery -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-bread-slice"></i></div>
              <span class="badge badge-duration mb-2">NVQ Certified</span>
              <h5 class="card-title">NVQ Bakery</h5>
              <p class="card-text">
                Learn artisan baking, pastry techniques, and commercial bakery
                operations for a successful hospitality career.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Slide 3: NVQ Housekeeping -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-broom"></i></div>
              <span class="badge badge-duration mb-2">NVQ Certified</span>
              <h5 class="card-title">NVQ Housekeeping</h5>
              <p class="card-text">
                Develop expertise in hotel and ship housekeeping operations, quality
                standards, and exceptional guest service.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Slide 4: NVQ F&B Management -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-wine-glass-alt"></i></div>
              <span class="badge badge-duration mb-2">NVQ Certified</span>
              <h5 class="card-title">NVQ F&amp;B Management</h5>
              <p class="card-text">
                Gain skills in food and beverage service, menu planning, and restaurant
                operations management.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Slide 5: Ship Cook -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-ship"></i></div>
              <span class="badge badge-duration mb-2">MLC Compliant</span>
              <h5 class="card-title">Ship Cook Training</h5>
              <p class="card-text">
                Hands-on training for international maritime kitchens. Available in
                48 Hrs, 180 Hrs, and 726 Hrs programs.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Slide 6: Ship Steward -->
          <div class="swiper-slide">
            <div class="course-card card p-4">
              <div class="card-icon"><i class="fas fa-concierge-bell"></i></div>
              <span class="badge badge-duration mb-2">MLC Compliant</span>
              <h5 class="card-title">Ship Steward Training</h5>
              <p class="card-text">
                Deliver exceptional service in global maritime environments. Available
                in 42 Hrs, 120 Hrs, and 328 Hrs programs.
              </p>
              <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="#contact" class="link-arrow">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

        </div>

        <!-- Slider controls -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
      </div>
    </div>
  </section>

  <!-- ================= FACILITIES ================= -->
  <section class="section-padding" id="facilities">
    <div class="container">
      <div class="text-center mb-5">
        <div class="divider"></div>
        <h2 class="section-title">World-Class Facilities</h2>
        <p class="section-subtitle">
          Train in environments that mirror the industry, from smart classrooms to
          professional-grade kitchens and service labs.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
          <div class="facility-card">
            <div class="facility-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <h5>Smart Classrooms</h5>
            <p>Modern technology combined with professional educational experience for effective learning.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="facility-card">
            <div class="facility-icon"><i class="fas fa-utensils"></i></div>
            <h5>Restaurant</h5>
            <p>Experience professional restaurant operations in a high-standard facility.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="facility-card">
            <div class="facility-icon"><i class="fas fa-fire-burner"></i></div>
            <h5>Galley</h5>
            <p>Industry-standard equipment for mastering culinary skills for hotels and cruise ships.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="facility-card">
            <div class="facility-icon"><i class="fas fa-flask"></i></div>
            <h5>Professional Labs</h5>
            <p>State-of-the-art training facilities simulating real-world hospitality and maritime environments.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- ================= WHY CHOOSE ================= -->
	<section class="why-choose section-padding" id="why-us">
	  <div class="container">
		<div class="text-center mb-5">
		  <div class="divider"></div>
		  <h2 class="section-title">Why Choose Quantum Campus?</h2>
		  <p class="section-subtitle">
			More than a training institute — we build careers. Here's what sets
			our programs and people apart.
		  </p>
		</div>

		<div class="row g-4">
		  <div class="col-md-6 col-lg-4">
			<div class="why-card">
			  <span class="why-number">01</span>
			  <div class="why-icon"><i class="fas fa-user-tie"></i></div>
			  <h5>Industry-Experienced Instructors</h5>
			  <p>Learn directly from hospitality and maritime professionals with years of real-world experience on ships, in hotels, and in commercial kitchens.</p>
			</div>
		  </div>

		  <div class="col-md-6 col-lg-4">
			<div class="why-card">
			  <span class="why-number">02</span>
			  <div class="why-icon"><i class="fas fa-hands"></i></div>
			  <h5>Hands-On Practical Training</h5>
			  <p>Over 70% of your time is spent in real kitchens, galleys, and service labs — not just classrooms. You graduate job-ready, not just certified.</p>
			</div>
		  </div>

		  <div class="col-md-6 col-lg-4">
			<div class="why-card">
			  <span class="why-number">03</span>
			  <div class="why-icon"><i class="fas fa-certificate"></i></div>
			  <h5>Internationally Recognized Certifications</h5>
			  <p>Our NVQ and MLC-compliant qualifications are accepted by employers across Sri Lanka, the Middle East, Europe, and international cruise lines.</p>
			</div>
		  </div>

		  <div class="col-md-6 col-lg-4">
			<div class="why-card">
			  <span class="why-number">04</span>
			  <div class="why-icon"><i class="fas fa-building"></i></div>
			  <h5>State-of-the-Art Facilities</h5>
			  <p>Smart classrooms, a professional restaurant, an industry-standard galley, and dedicated labs simulate the exact environments you'll work in.</p>
			</div>
		  </div>

		  <div class="col-md-6 col-lg-4">
			<div class="why-card">
			  <span class="why-number">05</span>
			  <div class="why-icon"><i class="fas fa-briefcase"></i></div>
			  <h5>Career Support & Job Placement</h5>
			  <p>From CV workshops to interview prep and employer referrals, our career services team supports you well beyond graduation day.</p>
			</div>
		  </div>

		  <div class="col-md-6 col-lg-4">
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

  <!-- ================= CTA ================= -->
  <section class="cta-section">
    <div class="container text-center position-relative">
      <h2 class="fw-bold mb-3" style="font-size: 2rem;">Ready to Launch Your Career?</h2>
      <p class="mb-4 opacity-75" style="max-width: 600px; margin: 0 auto;">
        Join Quantum Campus and gain the skills, certifications, and confidence
        employers are looking for.
      </p>
      <a href="#contact" class="btn btn-gold btn-lg px-5">
        <i class="fas fa-paper-plane me-2"></i>Apply Now
      </a>
    </div>
  </section>

  <!-- ================= CONTACT ================= -->
  <section class="section-padding" id="contact">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5">
          <div class="divider" style="margin: 0 0 1.5rem;"></div>
          <h2 class="section-title">Get in Touch</h2>
          <p class="text-muted mb-4">
            Have questions about our programs or admissions? Reach out to our team.
          </p>
          <ul class="list-unstyled">
            <li class="mb-3 d-flex">
              <i class="fas fa-map-marker-alt mt-1 me-3" style="color: var(--accent-gold);"></i>
              <div>
                <h6 class="mb-0">Address</h6>
                <p class="text-muted mb-0 small">
                  No. 89, Bauddhaloka Mawatha,<br>Kurunegala, Sri Lanka
                </p>
              </div>
            </li>
            <li class="mb-3 d-flex">
              <i class="fas fa-phone-alt mt-1 me-3" style="color: var(--accent-gold);"></i>
              <div>
                <h6 class="mb-0">Phone</h6>
                <p class="text-muted mb-0 small">
                  +94 37 220 2250<br>070 766 2000
                </p>
              </div>
            </li>
            <li class="mb-3 d-flex">
              <i class="fas fa-envelope mt-1 me-3" style="color: var(--accent-gold);"></i>
              <div>
                <h6 class="mb-0">Email</h6>
                <p class="text-muted mb-0 small">operations@quantumcampus.lk</p>
              </div>
            </li>
          </ul>
        </div>
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="mb-4" style="color: var(--primary-blue);">Send Us a Message</h5>
            <form>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Full Name</label>
                  <input type="text" class="form-control" placeholder="Your name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Email Address</label>
                  <input type="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Interested Course</label>
                  <select class="form-select">
                    <option selected disabled>Select a program</option>
                    <option>NVQ Cookery</option>
                    <option>NVQ Bakery</option>
                    <option>NVQ Housekeeping</option>
                    <option>NVQ F&amp;B Management</option>
                    <option>Ship Cook Training (MLC)</option>
                    <option>Ship Steward Training (MLC)</option>
                    <option>Other / General Inquiry</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Message</label>
                  <textarea class="form-control" rows="4" placeholder="Tell us how we can help..."></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-gold w-100 py-2">
                    <i class="fas fa-paper-plane me-2"></i>Send Message
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
    @endsection

  @section('scripts')
    <script>
    /* ---------- Course Slider ---------- */
    new Swiper('.coursesSwiper', {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      grabCursor: true,
      pagination: {
        el: '.coursesSwiper .swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.coursesSwiper .swiper-button-next',
        prevEl: '.coursesSwiper .swiper-button-prev',
      },
      breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 24 },
        992: { slidesPerView: 3, spaceBetween: 30 },
      },
    });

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

    /* ---------- Smooth scroll for nav links ---------- */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  </script>
   @endsection