<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quantum Campus | Hospitality & Maritime Education</title>

  <!-- Bootstrap 5.3.2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Swiper 11 CSS (for course slider) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">
</head>
<body>

  <!-- ================= NAVBAR ================= -->
  <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="fas fa-cube me-2" style="color: var(--accent-gold);"></i>
        QUANTUM <span>CAMPUS</span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('courses') }}">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('facilities') }}">Facilities</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
          <li class="nav-item ms-lg-3">
            <a class="btn btn-gold" href="{{ route('verify') }}">Verify Certificate</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

    @yield('content')



  <!-- ================= FOOTER ================= -->
  <footer>
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <h5 class="navbar-brand" style="font-size: 1.3rem;">
            <i class="fas fa-cube me-2" style="color: var(--accent-gold);"></i>
            QUANTUM <span style="color: var(--accent-gold);">CAMPUS</span>
          </h5>
          <p class="small mt-3" style="max-width: 300px;">
            Specialized hospitality and maritime management education, shaping the next
            generation of global service leaders.
          </p>
          <div class="social-icons mt-3">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h5>Quick Links</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#home">Home</a></li>
            <li class="mb-2"><a href="#about">About Us</a></li>
            <li class="mb-2"><a href="#courses">Courses</a></li>
            <li class="mb-2"><a href="#facilities">Facilities</a></li>
            <li class="mb-2"><a href="#contact">Contact</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-3">
          <h5>Programs</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#courses">NVQ Programs</a></li>
            <li class="mb-2"><a href="#courses">Ship Cook Training</a></li>
            <li class="mb-2"><a href="#courses">Ship Steward Training</a></li>
          </ul>
        </div>
        <div class="col-lg-3">
          <h5>Contact Info</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color: var(--accent-gold);"></i>Kurunegala, Sri Lanka</li>
            <li class="mb-2"><i class="fas fa-phone me-2" style="color: var(--accent-gold);"></i>+94 37 220 2250</li>
            <li class="mb-2"><i class="fas fa-envelope me-2" style="color: var(--accent-gold);"></i>operations@quantuminternationalcampus.lk</li>
          </ul>
        </div>
      </div>
      <hr class="mt-4" style="border-color: rgba(255,255,255,0.1);">
      <div class="text-center small pt-2">
        © 2026 Quantum International Campus (Pvt) Ltd. All rights reserved.
      </div>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Bootstrap 5.3.2 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Swiper 11 JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  

  @yield('scripts')
  
</body>
</html>
   