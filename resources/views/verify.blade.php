
@extends('layouts.web')

  @section('content')
<!-- ================= PAGE HERO ================= -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Verify Certificate</li>
        </ol>
      </nav>
      <h1>Certificate Verification</h1>
      <p class="lead">
        Verify the authenticity of certificates issued by
        <strong>Quantum Campus – Hotel School for Marine Persons</strong>.
        Enter a Certificate ID, verify multiple at once, or scan the QR code
        printed on the certificate.
      </p>
      <div class="hero-chips">
        <span class="hero-chip"><i class="fas fa-bolt"></i>Instant Results</span>
        <span class="hero-chip"><i class="fas fa-qrcode"></i>QR Enabled</span>
        <span class="hero-chip"><i class="fas fa-shield-alt"></i>Official Registry</span>
      </div>
    </div>
  </section>

  <!-- ================= VERIFY TOOL ================= -->
  <section class="section-padding" id="verify">
    <div class="container">
      <div class="text-center mb-4 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Verify Certificate Authenticity</h2>
        <p class="section-subtitle mb-0">
          Choose your preferred verification method below. You can verify multiple
          certificates at once by entering one ID per line, or scan the QR code from
          your certificate to automatically verify it.
        </p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="verify-shell reveal">

            <!-- Method tabs -->
            <ul class="nav nav-pills method-tabs" id="methodTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link method-tab active" id="tab-single" data-bs-toggle="pill"
                        data-bs-target="#pane-single" type="button" role="tab"
                        aria-controls="pane-single" aria-selected="true">
                  <i class="fas fa-keyboard me-2"></i>Enter ID
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link method-tab" id="tab-bulk" data-bs-toggle="pill"
                        data-bs-target="#pane-bulk" type="button" role="tab"
                        aria-controls="pane-bulk" aria-selected="false">
                  <i class="fas fa-list-ol me-2"></i>Bulk Verify
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link method-tab" id="tab-qr" data-bs-toggle="pill"
                        data-bs-target="#pane-qr" type="button" role="tab"
                        aria-controls="pane-qr" aria-selected="false">
                  <i class="fas fa-qrcode me-2"></i>Scan QR Code
                </button>
              </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content mt-4" id="methodTabsContent">

              <!-- ===== Single ID ===== -->
              <div class="tab-pane fade show active" id="pane-single" role="tabpanel" aria-labelledby="tab-single">
                <div class="mx-auto" style="max-width: 620px;">
                  <label for="certId" class="form-label fw-semibold small">Certificate ID</label>
                  <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="fas fa-certificate"></i></span>
                    <input type="text" class="form-control" id="certId"
                           placeholder="e.g. QC-2023-12345" autocomplete="off"
                           aria-describedby="certIdHelp">
                    <button class="btn btn-verify" type="button" id="btnVerifySingle">
                      <i class="fas fa-shield-alt me-2"></i>Verify
                    </button>
                  </div>
                  <div class="form-text" id="certIdHelp">
                    Find your unique Certificate ID at the bottom of your certificate document.
                  </div>
                </div>
              </div>

              <!-- ===== Bulk ===== -->
              <div class="tab-pane fade" id="pane-bulk" role="tabpanel" aria-labelledby="tab-bulk">
                <div class="mx-auto" style="max-width: 700px;">
                  <label for="certBulk" class="form-label fw-semibold small">
                    Certificate IDs — one per line
                  </label>
                  <textarea class="form-control" id="certBulk" rows="5" spellcheck="false"
                            placeholder="QC-2023-12345&#10;QC-2024-00871&#10;QC-2024-01204"></textarea>
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <div class="form-text m-0">
                      Up to 50 IDs per batch. Each line is verified individually.
                    </div>
                    <button class="btn btn-verify" type="button" id="btnVerifyBulk">
                      <i class="fas fa-layer-group me-2"></i>Verify All
                    </button>
                  </div>
                </div>
              </div>

              <!-- ===== QR Scan ===== -->
              <div class="tab-pane fade" id="pane-qr" role="tabpanel" aria-labelledby="tab-qr">
                <div class="qr-panel mx-auto" style="max-width: 640px;">
                  <div id="qrReader"></div>
                  <div class="qr-actions">
                    <button class="btn btn-verify" type="button" id="btnStartScan">
                      <i class="fas fa-camera me-2"></i>Start Camera Scan
                    </button>
                    <button class="btn btn-outline-verify d-none" type="button" id="btnStopScan">
                      <i class="fas fa-stop me-2"></i>Stop Scan
                    </button>
                    <label class="btn btn-outline-verify mb-0">
                      <i class="fas fa-image me-2"></i>Upload QR Image
                      <input type="file" id="qrFile" accept="image/*" hidden>
                    </label>
                  </div>
                  <p class="form-text mt-3 mb-0">
                    Scan the QR code printed at the bottom of your certificate.
                    <span id="qrStatus" class="fw-semibold" style="color: var(--primary-blue);"></span>
                  </p>
                </div>
              </div>

            </div>

            <!-- Results -->
            <div id="resultsWrap" class="mt-4 pt-2 d-none">
              <div class="results-head">
                <h5><i class="fas fa-clipboard-check me-2" style="color: var(--accent-gold);"></i>Verification Results</h5>
                <span class="results-summary" id="resultsSummary"></span>
              </div>
              <div id="resultsList"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= HOW TO VERIFY ================= -->
  <section class="section-padding" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">How to Verify Your Certificate</h2>
        <p class="section-subtitle">
          Three simple steps from certificate to confirmation.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-md-4 reveal">
          <div class="step-card">
            <div class="step-number">1</div>
            <h6>Locate Your Certificate ID</h6>
            <p>Find the unique Certificate ID at the bottom of your certificate document, next to the QR code.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="step-card">
            <div class="step-number">2</div>
            <h6>Choose a Verification Method</h6>
            <p>Use manual entry, the text area for multiple IDs, or scan the QR code with your phone camera.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="step-card">
            <div class="step-number">3</div>
            <h6>Get Instant Verification</h6>
            <p>Receive immediate confirmation of your certificate's authenticity, straight from the official registry.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CERTIFICATE EXAMPLE ================= -->
  <section class="section-padding" id="example">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Certificate Example</h2>
        <p class="section-subtitle">
          Here's an example of where to find your Certificate ID and QR code on
          official Quantum Campus certificates.
        </p>
      </div>

      <div class="row align-items-center g-5">
        <!-- Certificate mockup -->
        <div class="col-lg-7 reveal">
          <div class="cert-mock" aria-label="Sample certificate showing the location of the Certificate ID and QR code">
            <div class="cert-inner">
              <div class="cert-header">
                <i class="fas fa-cube"></i>
                <div>
                  <div class="cert-school">QUANTUM CAMPUS</div>
                  <div class="cert-sub">Hotel School for Marine Persons</div>
                </div>
              </div>

              <div class="cert-title">Certificate of Completion</div>
              <div class="cert-rule"><span></span><i class="fas fa-anchor"></i><span></span></div>

              <p class="cert-text">This is to certify that</p>
              <div class="cert-name">STUDENT NAME</div>
              <p class="cert-text">has successfully completed the</p>
              <div class="cert-program">Marine Hospitality Program</div>
              <p class="cert-date">on 15 March 2024</p>

              <div class="cert-sign">
                <div class="sign-line">
                  Authorized Signature
                  <strong>Director</strong>
                </div>
                <div class="cert-seal"><i class="fas fa-award"></i></div>
              </div>

              <div class="cert-bottom">
                <div class="callout">
                  <span class="callout-num">1</span>
                  <div class="cert-label">Certificate ID</div>
                  <div class="cert-id">QC-2023-12345</div>
                </div>
                <div class="callout cert-qr-box">
                  <span class="callout-num">2</span>
                  <div id="qrMock" class="qr-mock" aria-hidden="true"></div>
                  <div class="cert-label">Scan to verify</div>
                </div>
              </div>

              <div class="cert-verify-line">
                Verify at: <strong>www.quantumcampus.lk/verify-certificate</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- Legend -->
        <div class="col-lg-5 reveal">
          <div class="divider-left divider"></div>
          <h3 style="color: var(--primary-blue); font-weight: 700; margin-bottom: 1.25rem;">
            Where to find your details
          </h3>

          <div class="legend-item">
            <div class="legend-num">1</div>
            <div>
              <h6>Certificate ID</h6>
              <p>
                Printed at the bottom of your certificate in the format
                <code>QC-YYYY-#####</code>. Enter it exactly as shown — including
                the dashes.
              </p>
            </div>
          </div>

          <div class="legend-item">
            <div class="legend-num">2</div>
            <div>
              <h6>QR Code</h6>
              <p>
                Every certificate carries a QR code next to the ID. Scanning it with
                your phone opens this page and verifies the certificate automatically
                — no typing required.
              </p>
            </div>
          </div>

          <div class="legend-item">
            <div class="legend-num">3</div>
            <div>
              <h6>Verify at URL</h6>
              <p>
                The certificate footer also shows the official verification address,
                so you can always confirm you're on the right page.
              </p>
            </div>
          </div>

          <a href="#verify" class="btn btn-verify mt-2">
            <i class="fas fa-arrow-up me-2"></i>Try It Now
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="section-padding" id="faq" style="background: var(--gray-bg);">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">
          Quick answers about certificate verification at Quantum Campus.
        </p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="accordion" id="faqAccordion">

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  Where do I find my Certificate ID?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Your Certificate ID is printed at the bottom of your certificate,
                  next to the QR code. It follows the format
                  <code>QC-YYYY-#####</code> — for example, <code>QC-2023-12345</code>.
                  Enter it exactly as printed, including the dashes.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                  Can I verify more than one certificate at once?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. Switch to the <strong>Bulk Verify</strong> tab and enter one
                  Certificate ID per line. Each ID is checked individually and you'll
                  receive a separate result card for every certificate, along with a
                  summary count at the top.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                  My certificate doesn't show as valid — what should I do?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  First, check that the ID is entered exactly as printed — the most
                  common issue is a missing dash or an extra space. If the ID is
                  correct and the record still isn't found, contact our verification
                  support team via WhatsApp or email with a clear photo or scan of
                  your certificate, and we'll investigate.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                  Does the QR code work on every certificate?
                </button>
              </h2>
              <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. Every official Quantum Campus certificate includes a QR code
                  at the bottom. Scanning it opens this page with your Certificate ID
                  pre-filled and verifies the certificate automatically. If you can't
                  scan it, you can always enter the ID manually.
                </div>
              </div>
            </div>

            <div class="accordion-item reveal">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                  Is the online result an official verification?
                </button>
              </h2>
              <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes. Results are generated directly from the official Quantum Campus
                  certificate registry. A successful verification is a
                  computer-generated record and does not require a physical signature.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SUPPORT ================= -->
  <section class="support-section section-padding" id="support">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <div class="divider"></div>
        <h2 class="section-title">Need Further Assistance?</h2>
        <p class="section-subtitle">
          Contact our verification support team for help with certificate
          authentication.
        </p>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4 reveal">
          <a href="https://wa.me/94707662000?text=Hello%20Quantum%20Campus%2C%20I%20need%20help%20verifying%20a%20certificate."
             target="_blank" rel="noopener" class="support-card">
            <i class="fab fa-whatsapp"></i>
            <h6>WhatsApp</h6>
            <p>070 766 2000<br>Fastest response</p>
          </a>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <a href="mailto:operations@quantumcampus.lk?subject=Certificate%20Verification%20Support"
             class="support-card">
            <i class="fas fa-envelope"></i>
            <h6>Email</h6>
            <p>operations@quantumcampus.lk</p>
          </a>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <a href="tel:+94372202250" class="support-card">
            <i class="fas fa-phone-alt"></i>
            <h6>Call Us</h6>
            <p>+94 37 220 2250<br>Mon–Sat, 9am–5pm</p>
          </a>
        </div>
      </div>

      <div class="text-center mt-5 reveal">
        <a href="https://wa.me/94707662000?text=Hello%20Quantum%20Campus%2C%20I%20need%20help%20verifying%20a%20certificate."
           target="_blank" rel="noopener" class="btn-whatsapp">
          <i class="fab fa-whatsapp fa-lg"></i>Chat with Verification Support
        </a>
      </div>
    </div>
  </section>
    @endsection

    @section('scripts')
   <script>
    /* =========================================================
       1. Navbar / Back-to-top / Reveal
       ========================================================= */
    const navbar = document.getElementById('mainNav');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
      backToTop.classList.toggle('show', window.scrollY > 400);
    });

    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

    
/* =========================================================
   CERTIFICATE ID VERIFICATION - DATABASE API
   ========================================================= */

const certIdInput = document.getElementById('certId');
const btnVerifySingle = document.getElementById('btnVerifySingle');

const resultsWrap = document.getElementById('resultsWrap');
const resultsList = document.getElementById('resultsList');
const resultsSummary = document.getElementById('resultsSummary');


/* Escape HTML */
function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}


/* Loading button */
function setLoading(isLoading) {

    btnVerifySingle.disabled = isLoading;

    btnVerifySingle.innerHTML = isLoading
        ? `<span class="spinner-border spinner-border-sm me-2"></span>Verifying...`
        : `<i class="fas fa-shield-alt me-2"></i>Verify`;
}


/* Verify certificate using Laravel JSON API */
async function verifyCertificate(rawId) {

    const id = String(rawId || '').trim();

    if (!id) {
        certIdInput.focus();
        return;
    }

    resultsWrap.classList.add('d-none');
    resultsList.innerHTML = '';

    setLoading(true);

    try {

        const response = await fetch(
            `{{ url('/verify-certificate') }}/${encodeURIComponent(id)}`,
            {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        );

        const result = await response.json();

        renderResults(result);

    } catch (error) {

        resultsWrap.classList.remove('d-none');

        resultsSummary.innerHTML =
            '<span class="badge-invalid">ERROR</span>';

        resultsList.innerHTML = `
            <div class="result-card invalid">
                <div class="result-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div class="flex-grow-1">
                    <div class="result-title">Verification Failed</div>
                    <div class="result-sub">
                        Unable to connect to the verification server.
                        Please try again.
                    </div>
                </div>
            </div>
        `;

        console.error(error);

    } finally {

        setLoading(false);

    }
}


/* Display verification result */
function renderResults(result) {

    resultsList.innerHTML = '';

    resultsWrap.classList.remove('d-none');

    if (!result.valid) {

        resultsSummary.innerHTML =
            '<span class="badge-invalid">NOT FOUND</span>';

        resultsList.innerHTML = `
            <div class="result-card invalid">

                <div class="result-icon">
                    <i class="fas fa-times"></i>
                </div>

                <div class="flex-grow-1">

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">

                        <div>
                            <div class="result-title">No Record Found</div>

                            <div class="result-sub">
                                We could not find a certificate matching
                                <code>${escapeHtml(result.id)}</code>.
                            </div>
                        </div>

                        <span class="badge-invalid">NOT FOUND</span>

                    </div>

                    <p class="result-note">
                        <i class="fas fa-info-circle me-1"></i>
                        ${escapeHtml(result.message)}
                        Please check the Certificate ID and try again.
                    </p>

                </div>

            </div>
        `;

        return;
    }

    const data = result.data;

    resultsSummary.innerHTML =
        '<span class="badge-verified">VALID</span>';

    resultsList.innerHTML = `
        <div class="result-card valid">

            <div class="result-icon">
                <i class="fas fa-check"></i>
            </div>

            <div class="flex-grow-1">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">

                    <div>
                        <div class="result-title">Certificate Verified</div>

                        <div class="result-sub">
                            This certificate record was found in the
                            official Quantum Campus registry.
                        </div>
                    </div>

                    <span class="badge-verified">VALID</span>

                </div>

                <div class="result-grid">

                    <div>
                        <span class="rl">Certificate ID</span>
                        <span class="rv">
                            <code>${escapeHtml(data.certificate_no)}</code>
                        </span>
                    </div>

                    <div>
                        <span class="rl">Student Name</span>
                        <span class="rv">
                            ${escapeHtml(data.name)}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Programme</span>
                        <span class="rv">
                            ${escapeHtml(data.program)}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Date Issued</span>
                        <span class="rv">
                            ${escapeHtml(data.issued || '-')}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Completion Date</span>
                        <span class="rv">
                            ${escapeHtml(data.completion_date || '-')}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Grade</span>
                        <span class="rv">
                            ${escapeHtml(data.grade || '-')}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Final Marks</span>
                        <span class="rv">
                            ${escapeHtml(data.final_marks ?? '-')}
                        </span>
                    </div>

                    <div>
                        <span class="rl">Issued By</span>
                        <span class="rv">
                            ${escapeHtml(data.issued_by || '-')}
                        </span>
                    </div>

                </div>

                <p class="result-note">
                    <i class="fas fa-info-circle me-1"></i>
                    This is a computer-generated verification
                    and does not require a signature.
                </p>

            </div>

        </div>
    `;

    if (window.innerWidth < 992) {
        resultsWrap.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}


/* Verify button click */
btnVerifySingle.addEventListener('click', function() {
    verifyCertificate(certIdInput.value);
});


/* Press Enter to verify */
certIdInput.addEventListener('keydown', function(e) {

    if (e.key === 'Enter') {
        e.preventDefault();
        verifyCertificate(certIdInput.value);
    }

});


/* Automatically verify if certificate_no is in URL */
const urlParams = new URLSearchParams(window.location.search);
const certificateNo = urlParams.get('certificate_no');

if (certificateNo) {
    certIdInput.value = certificateNo;
    verifyCertificate(certificateNo);
}

  </script>
  @endsection