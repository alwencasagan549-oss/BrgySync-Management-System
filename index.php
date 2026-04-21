<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrgySync - Premium Barangay Portal</title>
    <meta name="description"
        content="Experience modern governance with BrgySync, the state-of-the-art digital portal for barangay services.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/bs/assets/css/style.css?v=3.0">
    <link rel="stylesheet" media="screen and (max-width: 768px)"
        href="/bs/assets/css/mobile.css?v=<?php echo time(); ?>">
</head>

<body class="homepage-body">
    <?php include 'includes/loader.php'; ?>
    <div class="background-overlay homepage-overlay"></div>


    <!-- Floating Particles -->
    <div class="particles" aria-hidden="true">
        <div class="particle particle-1"></div>
        <div class="particle particle-2"></div>
        <div class="particle particle-3"></div>
        <div class="particle particle-4"></div>
        <div class="particle particle-5"></div>
        <div class="particle particle-6"></div>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="hero-section d-flex align-items-center justify-content-center">
        <div class="container py-5">
            <div class="hero-card glass-card text-center mx-auto animate-fade-up animate-visible"
                style="max-width: 900px;">
                <!-- Top: Logo + Branding -->
                <div class="hero-top">
                    <div class="hero-badge">Official Community Platform</div>
                    <div class="hero-emblem">
                        <img src="/bs/assets/images/logo.png" alt="BrgySync Logo">
                    </div>
                    <div class="hero-brand-text">
                        <h3 class="fw-bold text-white mb-2">BrgySync</h3>
                        <div class="hero-divider"></div>
                        <p class="hero-subtitle mx-auto">
                            Transforming governance through efficiency, transparency, and accessible public service for
                            every citizen.
                        </p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="hero-section-divider"></div>

                <!-- Bottom: Login Buttons -->
                <div class="hero-buttons-row">
                    <a href="/bs/login/login.php" class="btn-hero btn-hero-admin" id="btn-admin-login">
                        <span class="btn-hero-icon"><i class="fa-solid fa-user-shield"></i></span>
                        <span class="btn-hero-text">
                            <span class="btn-hero-label">Barangay Official</span>
                            <span class="btn-hero-desc">Administrative Portal</span>
                        </span>
                        <i class="fa-solid fa-chevron-right btn-hero-arrow"></i>
                    </a>
                    <a href="/bs/login/login_resident.php" class="btn-hero btn-hero-resident" id="btn-resident-login">
                        <span class="btn-hero-icon"><i class="fa-solid fa-house-user"></i></span>
                        <span class="btn-hero-text">
                            <span class="btn-hero-label">Resident Login</span>
                            <span class="btn-hero-desc">Citizen Services</span>
                        </span>
                        <i class="fa-solid fa-chevron-right btn-hero-arrow"></i>
                    </a>
                </div>

                <!-- Stats Strip -->
                <div class="row g-2 mt-3">
                    <div class="col-4">
                        <div
                            style="padding:12px 6px;background:rgba(255,255,255,0.08);border-radius:14px;border:1px solid rgba(255,255,255,0.1);text-align:center;">
                            <div style="font-size:1.4rem;font-weight:900;color:white;line-height:1.1;">24/7</div>
                            <div style="font-size:0.85rem;color:rgba(255,255,255,0.6);margin-top:3px;">Online Access
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div
                            style="padding:12px 6px;background:rgba(255,255,255,0.08);border-radius:14px;border:1px solid rgba(255,255,255,0.1);text-align:center;">
                            <div style="font-size:1.4rem;font-weight:900;color:#6ee7b7;line-height:1.1;">100%</div>
                            <div style="font-size:0.85rem;color:rgba(255,255,255,0.6);margin-top:3px;">Digital</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div
                            style="padding:12px 6px;background:rgba(255,255,255,0.08);border-radius:14px;border:1px solid rgba(255,255,255,0.1);text-align:center;">
                            <div style="font-size:1.4rem;font-weight:900;color:#a5bef8;line-height:1.1;">Fast</div>
                            <div style="font-size:0.85rem;color:rgba(255,255,255,0.6);margin-top:3px;">Processing</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section id="about" class="about-section py-5">
        <div class="container pb-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-6 animate-fade-up">
                    <div class="about-content">
                        <span class="badge bg-primary rounded-pill px-3 mb-2">About Our System</span>
                        <h2 class="mb-4 fw-bold">Transforming Governance for a Better Tomorrow</h2>
                        <p class="text-secondary lead">BrgySync is an all-in-one management platform designed to
                            streamline administrative workflows and empower residents.</p>
                        <p class="text-secondary">We believe that every citizen deserves easy access to government
                            services without the hurdles of traditional paperwork. Our system ensures that request
                            processing is handled with speed, precision, and security.</p>
                    </div>
                </div>
                <div class="col-md-6 animate-fade-up delay-1">
                    <div class="glass-card p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center gap-3 info-item">
                                    <div class="info-icon bg-info-subtle text-info"><i class="fa-solid fa-rocket"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Speedy Processing</h6>
                                        <small class="text-secondary">No more long lines at the barangay hall.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center gap-3 info-item">
                                    <div class="info-icon bg-success-subtle text-success"><i
                                            class="fa-solid fa-check-to-slot"></i></div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Real-time Tracking</h6>
                                        <small class="text-secondary">Know exactly when your document is ready.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center gap-3 info-item">
                                    <div class="info-icon bg-primary-subtle text-primary"><i
                                            class="fa-solid fa-shield-halved"></i></div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Secure Storage</h6>
                                        <small class="text-secondary">Your data is protected with modern
                                            encryption.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section py-5">
        <div class="container py-5">
            <h2 class="features-heading text-center animate-fade-up">Core Services</h2>
            <p class="features-subheading text-center animate-fade-up">Everything your barangay needs, in one place.</p>
            <div class="row g-4 mt-1">
                <div class="col-md-4 col-6 animate-fade-up delay-1">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-blue">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <h4 class="feature-title">Document Requests</h4>
                        <p class="feature-desc">Request barangay clearances, certificates, and IDs online — no long
                            queues.</p>
                    </div>
                </div>
                <div class="col-md-4 col-6 animate-fade-up delay-2">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-purple">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h4 class="feature-title">Digital Processing</h4>
                        <p class="feature-desc">Officials process and upload documents with secure digital storage and
                            signatures.</p>
                    </div>
                </div>
                <div class="col-md-4 col-6 animate-fade-up delay-3">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-blue">
                            <i class="fa-solid fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Secure & Fast</h4>
                        <p class="feature-desc">Modern security with fast document delivery and real-time status
                            tracking.</p>
                    </div>
                </div>
                <div class="col-md-4 col-6 animate-fade-up delay-1">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-green">
                            <i class="fa-solid fa-gavel"></i>
                        </div>
                        <h4 class="feature-title">Blotter System</h4>
                        <p class="feature-desc">File and track dispute reports and incident blotters digitally and
                            efficiently.</p>
                    </div>
                </div>
                <div class="col-md-4 col-6 animate-fade-up delay-2">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-purple">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h4 class="feature-title">Resident Registry</h4>
                        <p class="feature-desc">Complete digital registry of all barangay residents with profile
                            management.</p>
                    </div>
                </div>
                <div class="col-md-4 col-6 animate-fade-up delay-3">
                    <div class="feature-card glass-card text-center h-100">
                        <div class="feature-icon-wrap feature-icon-blue">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h4 class="feature-title">Financial Reports</h4>
                        <p class="feature-desc">Track barangay income, expenses, and generate financial reports with
                            charts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Mission & Vision Section -->
    <section id="vision" class="vision-section py-5">
        <div class="container py-5">
            <div class="row g-4 d-flex justify-content-center">
                <!-- Our Vision Card -->
                <div class="col-md-5 animate-fade-up">
                    <div class="glass-card h-100 text-center p-5">
                        <div class="mb-4 text-primary fs-1"><i class="fa-solid fa-eye"></i></div>
                        <h3 class="fw-bold mb-3">Our Vision</h3>
                        <p class="text-secondary" style="color: rgba(255,255,255,0.85) !important;">To be a leading
                            digital barangay that provides accessible, efficient, and transparent public services to all
                            residents through innovation.</p>
                    </div>
                </div>
                <!-- Our Mission Card -->
                <div class="col-md-5 animate-fade-up delay-1">
                    <div class="glass-card h-100 text-center p-5">
                        <div class="mb-4 text-success fs-1"><i class="fa-solid fa-bullseye"></i></div>
                        <h3 class="fw-bold mb-3">Our Mission</h3>
                        <p class="text-secondary" style="color: rgba(255,255,255,0.85) !important;">Our mission is to
                            empower every resident by digitizing document transactions, improving response times, and
                            ensuring local government accountability.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq-section py-5">
        <div class="container py-5">
            <div class="text-center mb-5 animate-fade-up">
                <h2 class="fw-bold text-white mb-3">Frequently Asked Questions</h2>
                <p class="text-secondary">Quick answers to common inquiries about our digital services.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion faq-accordion animate-fade-up" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    How do I request a document online?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Simply log in to your Resident Portal, navigate to "Document Requests", select the
                                    type of document you need, and provide the purpose. You'll be notified once it's
                                    ready.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    How long does it take to process a clearance?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The processing time depends on the duty work of the official. You can track the
                                    real-time status of your request directly from your dashboard.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    Is my personal data secure?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we use industry-standard encryption to protect all resident data and official
                                    documents stored within our system.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="homepage-footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand mb-4">
                        <div class="p-2 bg-primary rounded-3 d-inline-block me-2"><i
                                class="fa-solid fa-hotel text-white small"></i></div>
                        <span>BrgySync</span>
                    </div>
                    <p class="text-secondary small mb-4" style="line-height: 1.8;">Our digital portal is dedicated to
                        providing efficient, transparent, and accessible public services for all barangay residents.</p>
                    <div class="footer-socials">
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2 ms-lg-auto">
                    <h6 class="text-white fw-bold mb-4">Quick Links</h6>
                    <a href="#hero" class="footer-link">Home</a>
                    <a href="#about" class="footer-link">About Us</a>
                    <a href="#features" class="footer-link">Services</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-4">Resources</h6>
                    <a href="/bs/login/login_resident.php" class="footer-link">Resident Portal</a>
                    <a href="/bs/login/login.php" class="footer-link">Staff Login</a>
                    <a href="#faq" class="footer-link">Privacy Policy</a>
                    <a href="#faq" class="footer-link">Terms of Service</a>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-4">Contact Info</h6>
                    <p class="text-secondary small mb-2"><i class="fa-solid fa-phone text-primary me-2"></i> +63 (02)
                        8888-9999</p>
                    <p class="text-secondary small mb-2"><i class="fa-solid fa-envelope text-primary me-2"></i>
                        admin@bgdigital.gov</p>
                    <p class="text-secondary small mb-0"><i class="fa-solid fa-map-marker-alt text-primary me-2"></i>
                        Main St., Digital City</p>
                </div>
            </div>
            <hr class="my-5 border-secondary opacity-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="text-white-50 small mb-0">&copy; 2026 BrgySync. All rights reserved.</p>
                <div class="text-center text-md-end">
                    <p class="mb-0 text-white opacity-50 small">Developed by <span class="text-primary fw-bold">Alwen T.
                            Casagan</span></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-visible');
                    }
                });
            }, observerOptions);
            document.querySelectorAll('.animate-fade-up').forEach(el => observer.observe(el));
        });
    </script>
</body>

</html>

