<?php $currentPage = 'about';
require_once __DIR__.'/includes/functions.php';
include __DIR__.'/includes/header.php'; ?>

<!-- ✅ About Us Section with Background Image -->
<section class="about-section text-white d-flex align-items-center" style="background: url('assets/img/about-us.png') center/cover no-repeat; min-height: 80vh; position: relative;">
  <div class="overlay" style="background: rgba(0,0,0,0.6); position: absolute; width:100%; height:100%; top:0; left:0;"></div>
  <div class="container text-center position-relative" data-aos="fade-up">
    <h1 class="display-4 fw-bold mb-3">About <?= htmlspecialchars($SITE['name']) ?></h1>
    <p class="lead mb-4">Your trusted partner for buying, selling & investing in land and premium homes.</p>
    <a href="contact.php" class="btn btn-warning btn-lg px-4">Get in Touch</a>
  </div>
</section>

<!-- ✅ About Company Details -->
<section class="container py-5">
  <div class="row g-4 align-items-center">
    <div class="col-lg-6" data-aos="fade-right">
      <h2 class="section-title mb-3">Who We Are</h2>
      <p class="lead">We are a Coimbatore-based realty firm specializing in <strong>residential land</strong>, <strong>villas</strong>, <strong>gated community plots</strong>, and <strong>luxury homes</strong>.</p>
      <p>Our mission is to provide 100% transparent property transactions, hassle-free documentation, and premium customer experience.</p>
    </div>
    <div class="col-lg-6 text-center" data-aos="fade-left">
      <img src="assets/img/logo.png" class="img-fluid rounded-4 shadow-lg" alt="About Us">
    </div>
  </div>
</section>

<!-- ✅ Company Highlights with Hover Effects -->
<section class="company-highlights py-5 text-white">
  <div class="container" data-aos="zoom-in">
    <div class="row text-center g-4">
      <div class="col-6 col-lg-3 highlight-box">
        <h2 class="display-6 fw-bold">200+</h2>
        <p class="mb-0">Happy Clients</p>
      </div>
      <div class="col-6 col-lg-3 highlight-box">
        <h2 class="display-6 fw-bold">50+</h2>
        <p class="mb-0">Projects Completed</p>
      </div>
      <div class="col-6 col-lg-3 highlight-box">
        <h2 class="display-6 fw-bold">20+</h2>
        <p class="mb-0">Years Experience</p>
      </div>
      <div class="col-6 col-lg-3 highlight-box">
        <h2 class="display-6 fw-bold">100%</h2>
        <p class="mb-0">Transparency</p>
      </div>
    </div>
  </div>
</section>


<!-- ✅ Completed Projects Section (Madurai) -->
<!-- ✅ Completed Projects - Madurai -->
<section class="container py-5 text-center" data-aos="fade-up" style="background: #f9f9f9;">
  <h2 class="section-title mb-4 text-primary">Completed Projects - Madurai</h2>
  <p class="lead" style="color:#333;">We have successfully completed premium residential and commercial projects in Madurai, offering modern designs, clear documentation, and high appreciation value.</p>
</section>

<!-- ✅ Clients' Reviews -->
<section class="reviews-section py-5" style="background: linear-gradient(135deg, #fff6e6, #ffe8b3);">
  <div class="container">
    <h2 class="section-title text-center mb-4 text-dark">What Our Clients Say</h2>
    <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">
        <div class="carousel-item active">
          <p class="lead text-dark">"Excellent service and trustworthy team. Bought my first land with ease!"</p>
          <h6 class="text-muted">- Suresh, Coimbatore</h6>
        </div>
        <div class="carousel-item">
          <p class="lead text-dark">"They guided me throughout the process. Very transparent and professional."</p>
          <h6 class="text-muted">- Priya, Madurai</h6>
        </div>
        <div class="carousel-item">
          <p class="lead text-dark">"Best real estate company for gated community plots and premium homes."</p>
          <h6 class="text-muted">- Rajesh, Chennai</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Mission & Vision -->
<section class="container py-5">
  <div class="row text-center g-4">
    <div class="col-md-6" data-aos="fade-right">
      <div class="p-4 rounded shadow-sm" style="background:#e8f5ff; border-left: 6px solid #007bff;">
        <h3 class="mb-3 text-primary">Our Mission</h3>
        <p style="color:#333;">To make property buying and selling simple, transparent, and trustworthy for everyone.</p>
      </div>
    </div>
    <div class="col-md-6" data-aos="fade-left">
      <div class="p-4 rounded shadow-sm" style="background:#fff4e8; border-left: 6px solid #ff6600;">
        <h3 class="mb-3 text-warning">Our Vision</h3>
        <p style="color:#333;">To become Tamil Nadu's most reliable real estate brand offering premium experiences.</p>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Our Story -->
<section class="py-5" style="background: linear-gradient(135deg, #001029, #003d77); color: #fff;">
  <div class="container text-center" data-aos="fade-up">
    <h2 class="mb-3 text-warning">Our Story</h2>
    <p class="lead" style="color:#f1f1f1;">Started in Coimbatore, we have grown into a trusted name in real estate across Tamil Nadu, known for ethical practices and client satisfaction.</p>
  </div>
</section>


<?php include __DIR__.'/includes/footer.php'; ?>