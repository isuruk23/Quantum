
@extends('layouts.web')

  @section('content')
<!-- ================= PAGE HERO ================= -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Contact</li>
        </ol>
      </nav>
      <h1>Get in Touch</h1>
      <p class="lead">
        Have a question about our programs, admissions, or campus tours?
        Our team is here to help — reach us by phone, email, WhatsApp, or
        the form below.
      </p>
    </div>
  </section>

  <!-- ================= CONTACT INFO CARDS ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Ways to Reach Us</h2>
        <p class="section-subtitle">
          Pick whichever channel suits you best. We typically respond within one
          business day.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-sm-6 col-lg-3 reveal">
          <a href="https://maps.google.com/?q=No.+89,+Bauddhaloka+Mawatha,+Kurunegala,+Sri+Lanka"
             target="_blank" rel="noopener" class="info-card">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <h5>Visit Us</h5>
            <p>
              No. 89, Bauddhaloka Mawatha,<br>
              <strong>Kurunegala</strong>, Sri Lanka
            </p>
            <span class="info-tag">Open in Google Maps</span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 reveal">
          <a href="tel:+94372202250" class="info-card">
            <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
            <h5>Call Us</h5>
            <p>
              +94 37 220 2250<br>
              <strong>070 766 2000</strong>
            </p>
            <span class="info-tag">Mon–Sat · 9am–5pm</span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 reveal">
          <a href="mailto:operations@quantumcampus.lk" class="info-card">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <h5>Email Us</h5>
            <p>
              <strong>operations@quantumcampus.lk</strong><br>
              admissions@quantumcampus.lk
            </p>
            <span class="info-tag">Replies within 24 hrs</span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 reveal">
          <a href="https://wa.me/94707662000?text=Hello%20Quantum%20Campus%2C%20I'd%20like%20to%20know%20more%20about%20your%20courses."
             target="_blank" rel="noopener" class="info-card">
            <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
            <h5>WhatsApp</h5>
            <p>
              <strong>070 766 2000</strong><br>
              Fastest way to reach us
            </p>
            <span class="info-tag">Chat Now</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT FORM + MAP ================= -->
  <section class="section-padding" style="background: var(--gray-bg);" id="contact-form">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Send Us a Message</h2>
        <p class="section-subtitle">
          Fill out the form and our admissions team will get back to you as soon
          as possible.
        </p>
      </div>

      <div class="row g-4 align-items-stretch">
        <!-- Form -->
        <div class="col-lg-7 reveal">
          <div class="form-card h-100">
            <h3>How Can We Help?</h3>
            <p class="form-intro">
              All fields marked with <span style="color: var(--accent-gold); font-weight: 700;">*</span> are required.
            </p>

            <!-- Success message (shown after submit) -->
            <div id="formSuccess" class="form-success d-none" role="status" aria-live="polite">
              <div class="fs-icon"><i class="fas fa-check"></i></div>
              <div>
                <h6>Message sent successfully!</h6>
                <p>Thank you for reaching out — our team will respond within one business day.</p>
              </div>
            </div>

            <form id="contactForm" class="needs-validation" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="fullName">
                    Full Name <span class="req">*</span>
                  </label>
                  <div class="input-icon-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" id="fullName"
                           placeholder="Your full name" required
                           minlength="2" autocomplete="name">
                  </div>
                  <div class="invalid-feedback">Please enter your full name.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="email">
                    Email Address <span class="req">*</span>
                  </label>
                  <div class="input-icon-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" id="email"
                           placeholder="you@example.com" required autocomplete="email">
                  </div>
                  <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="phone">
                    Phone Number
                  </label>
                  <div class="input-icon-wrap">
                    <i class="fas fa-phone"></i>
                    <input type="tel" class="form-control" id="phone"
                           placeholder="+94 70 766 2000" autocomplete="tel">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="subject">
                    Interested In <span class="req">*</span>
                  </label>
                  <select class="form-select" id="subject" required>
                    <option value="" selected disabled>Select a topic</option>
                    <option value="nvq-cookery">NVQ Cookery</option>
                    <option value="nvq-bakery">NVQ Bakery</option>
                    <option value="nvq-housekeeping">NVQ Housekeeping</option>
                    <option value="nvq-fnb">NVQ F&amp;B Management</option>
                    <option value="ship-cook">Ship Cook Training (MLC)</option>
                    <option value="ship-steward">Ship Steward Training (MLC)</option>
                    <option value="campus-tour">Book a Campus Tour</option>
                    <option value="general">General Inquiry</option>
                  </select>
                  <div class="invalid-feedback">Please choose a topic.</div>
                </div>

                <div class="col-12">
                  <label class="form-label" for="message">
                    Message <span class="req">*</span>
                  </label>
                  <textarea class="form-control" id="message" rows="5" required
                            placeholder="Tell us how we can help..."
                            minlength="10"></textarea>
                  <div class="invalid-feedback">Please write a message (at least 10 characters).</div>
                </div>

                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="consent" required>
                    <label class="form-check-label small text-muted" for="consent">
                      I agree to be contacted about my inquiry.
                      <span class="req">*</span>
                    </label>
                    <div class="invalid-feedback">Please confirm you agree to be contacted.</div>
                  </div>
                </div>

                <div class="col-12 pt-2">
                  <button type="submit" class="btn-send w-100 py-2" id="btnSend">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Message</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Map -->
        <div class="col-lg-5 reveal">
          <div class="map-wrap">
            <div class="map-badge">
              <i class="fas fa-map-marked-alt"></i>
              <div>
                <strong>Quantum Campus</strong>
                <span>No. 89, Bauddhaloka Mawatha, Kurunegala</span>
              </div>
            </div>
            <iframe
              src="https://www.google.com/maps?q=Kurunegala,%20Sri%20Lanka&output=embed"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Quantum Campus Location Map">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= DEPARTMENTS ================= -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Contact the Right Team</h2>
        <p class="section-subtitle">
          Reach out to the department that best matches your question for the
          quickest response.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="dept-card">
            <div class="dept-icon"><i class="fas fa-user-graduate"></i></div>
            <h6>Admissions</h6>
            <p>Course details, eligibility, fees, and enrollment support.</p>
            <a href="mailto:admissions@quantumcampus.lk">
              admissions@quantumcampus.lk <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="dept-card">
            <div class="dept-icon"><i class="fas fa-certificate"></i></div>
            <h6>Certificate Verification</h6>
            <p>Help with verifying or replacing issued certificates.</p>
            <a href="verify-certificate.html">
              Verify a Certificate <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="dept-card">
            <div class="dept-icon"><i class="fas fa-briefcase"></i></div>
            <h6>Career Services</h6>
            <p>Job placement support, CV help, and industry referrals.</p>
            <a href="mailto:careers@quantumcampus.lk">
              careers@quantumcampus.lk <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="dept-card">
            <div class="dept-icon"><i class="fas fa-handshake"></i></div>
            <h6>Partnerships</h6>
            <p>Corporate training, employer partnerships, and collaborations.</p>
            <a href="mailto:operations@quantumcampus.lk">
              operations@quantumcampus.lk <i class="fas fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= WHATSAPP / QUICK CTA ================= -->
  <section class="cta-section">
    <div class="container text-center position-relative">
      <h2 class="fw-bold mb-3" style="font-size: 2rem;">Prefer to Chat?</h2>
      <p class="mb-4 opacity-75" style="max-width: 600px; margin: 0 auto;">
        Message us on WhatsApp for the fastest response — we're typically online
        during business hours.
      </p>
      <a href="https://wa.me/94707662000?text=Hello%20Quantum%20Campus%2C%20I'd%20like%20to%20know%20more%20about%20your%20courses."
         target="_blank" rel="noopener" class="btn-whatsapp btn-lg">
        <i class="fab fa-whatsapp fa-lg"></i> Chat on WhatsApp
      </a>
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

    /* ---------- Contact form validation + submit ---------- */
    const form = document.getElementById('contactForm');
    const btnSend = document.getElementById('btnSend');
    const formSuccess = document.getElementById('formSuccess');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      e.stopPropagation();

      // Bootstrap validation
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        const firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      form.classList.add('was-validated');

      // Loading state
      btnSend.disabled = true;
      btnSend.innerHTML =
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>' +
        '<span class="ms-2">Sending...</span>';

      // ⚠ Replace with a real request, e.g.:
      // const res = await fetch('/api/contact', {
      //   method: 'POST',
      //   headers: { 'Content-Type': 'application/json' },
      //   body: JSON.stringify({
      //     name:    document.getElementById('fullName').value.trim(),
      //     email:   document.getElementById('email').value.trim(),
      //     phone:   document.getElementById('phone').value.trim(),
      //     subject: document.getElementById('subject').value,
      //     message: document.getElementById('message').value.trim()
      //   })
      // });

      // Demo: simulate network delay
      await new Promise((r) => setTimeout(r, 900));

      // Show success message
      formSuccess.classList.remove('d-none');
      form.reset();
      form.classList.remove('was-validated');

      // Restore button
      btnSend.disabled = false;
      btnSend.innerHTML = '<i class="fas fa-paper-plane"></i><span>Send Message</span>';

      // Scroll success message into view
      formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });

      // Auto-hide after 8 seconds (optional)
      setTimeout(() => formSuccess.classList.add('d-none'), 8000);
    });
  </script>
  @endsection