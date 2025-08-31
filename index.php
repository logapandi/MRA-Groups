<?php
$currentPage = 'index';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/data.php';
include __DIR__.'/includes/header.php';
?>

<header class="hero"  style="margin-top:-20px;">
  <div class="container py-5" data-aos="fade-up" >
    <h1 class="display-4">Find Your Perfect <span class="text-warning">Land</span> or <span class="text-warning">Home</span></h1>
    <p class="lead">Trusted listings across Coimbatore — residential plots, commercial land, villas & independent houses.</p>
    <a href="properties.php" class="btn  btn-lg mt-3" style="background-color:white;" >Browse Properties</a>
  </div>
</header>

<section class="about-section py-5 bg-light">
  <div class="container">
    <div class="row align-items-center g-4">
      <!-- Left Image -->
      <div class="col-lg-6" data-aos="fade-right">
        <img src="https://plus.unsplash.com/premium_photo-1661604355750-2074610af15d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8bGFuZCUyMGZvciUyMHNhbGV8ZW58MHx8MHx8fDA%3D" class="img-fluid rounded-4 shadow" alt="About Our Company">
      </div>

      <!-- Right Content -->
      <div class="col-lg-6" data-aos="fade-left">
        <h2 class="section-title mb-3 fw-bold text-dark">About <span style="color:#e63946;">Coimbatore Realty</span></h2>
        <p class="lead text-muted mb-3">
          We help you find the perfect <strong>Residential Plots</strong>, <strong>Commercial Lands</strong>,
          <strong>Independent Houses</strong>, and <strong>Luxury Villas</strong> in and around Coimbatore.
        </p>
        <p class="mb-3 text-black ">
          With <strong>10+ years of experience</strong>, we bring transparency and trust to every deal.
          Our team ensures verified properties, accurate pricing, and complete assistance from
          <em>site visit</em> to <em>registration</em>.
        </p>
        <ul class="list-unstyled text-muted mb-4">
          <li>✔ 100% Verified Listings</li>
          <li>✔ End-to-End Assistance</li>
          <li>✔ Legal & Documentation Support</li>
        </ul>
        <a href="contact.php" class="btn btn-brand px-4 py-2">Contact Us</a>
      </div>
    </div>
  </div>
</section>


<section class="container py-5">
  <h2 class="section-title mb-4 text-center" data-aos="fade-up" style="font-size:2.5rem; font-weight:700; color:#001f3f;">
    🔥 Top Property Picks
  </h2>
  <div class="row g-4 justify-content-center">
    <?php foreach(array_slice($PROPERTIES,0,4) as $p): ?>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card card-property h-100 shadow-lg border-0 rounded-4 overflow-hidden" 
             style="transition: all 0.3s ease; background: #fff;">
          
          <!-- Image with Hover Zoom -->
          <div class="property-img" style="overflow:hidden;">
            <img src="<?= $p['images'][0] ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>" 
                 style="transition: transform 0.5s ease;">
          </div>
          
          <div class="card-body text-center p-3">
            <!-- Badge -->
            <span class="badge bg-warning text-dark mb-2 px-3 py-2" style="font-size:0.85rem; border-radius:20px;">
              <?= htmlspecialchars($p['main_type']) ?> • <?= htmlspecialchars($p['sub_type']) ?>
            </span>
            
            <!-- Title -->
            <h5 class="card-title mb-1" style="font-weight:600; color:#001f3f;">
              <?= htmlspecialchars($p['title']) ?>
            </h5>
            
            <!-- Location -->
            <p class="text-muted small mb-2">
              <i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($p['location']) ?>
            </p>
            
            <!-- Price -->
            <div class="price mb-3" style="font-size:1.1rem; font-weight:700; color:#28a745;">
              <?= money_inr($p['price']) ?>
            </div>
            
            <!-- Button -->
            <a class="btn btn-dark btn-sm px-4 py-2" href="property.php?id=<?= $p['id'] ?>" 
               style="border-radius:25px; font-size:0.9rem; transition:background 0.3s;">
              View Details
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
  <a href="properties.php" class="btn btn-quote">More Properties</a>
</div>
</section>



<!-- Real Estate Guidance Section -->
<section class="guidance-section text-white text-center py-5" style="
  background: url('assets/img/carousel-2.jpg') center/cover fixed no-repeat;
  position: relative;">
  
  <!-- Overlay -->
  <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.6); z-index: 1;"></div>
  
  <div class="container position-relative" style="z-index: 2;">
    <!-- Heading -->
    <h2 class="display-5 fw-bold mb-4" data-aos="fade-up">🏡 Land & Residential Property Guidance</h2>
    <p class="lead mb-5" style="max-width: 800px; margin: 0 auto;" data-aos="fade-up" data-aos-delay="200">
      Make the right investment for your future! ✅ Our experts guide you through every step of buying land and homes.
    </p>
    
   
    
    <!-- Guidance Cards -->
    <div class="row g-4 mt-4">
      <!-- Land Purchase Guidance -->
      <div class="col-md-6" data-aos="fade-right">
        <div class="card bg-light text-dark shadow-lg h-100 p-4">
          <h4 class="fw-bold mb-3">🌍 Land Purchase Guidance</h4>
          <ul class="list-unstyled text-start">
            <li>✅ Verify land ownership & documents 📜</li>
            <li>✅ Check zoning & approvals 🏢</li>
            <li>✅ Ensure access roads & utilities 🚧</li>
            <li>✅ Review market value & location trends 📈</li>
          </ul>
        </div>
      </div>
      
      <!-- Residential Property Guidance -->
      <div class="col-md-6" data-aos="fade-left">
        <div class="card bg-light text-dark shadow-lg h-100 p-4">
          <h4 class="fw-bold mb-3">🏠 Residential Property Guidance</h4>
          <ul class="list-unstyled text-start">
            <li>✅ Choose prime location & amenities 🏙️</li>
            <li>✅ Check building approval & safety 🛡️</li>
            <li>✅ Calculate home loan eligibility 💰</li>
            <li>✅ Inspect construction quality 🔍</li>
          </ul>
        </div>
      </div>
    </div>
    
     <!-- Call-to-Action -->
    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
  <a href="contact.php" class="btn btn-quote">📞 Get a Free Quote</a>
</div>
</section>




<section class="why-choose-us py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold text-dark">Why <span style="color:#e63946;">Choose Us?</span></h2>
      <p class="text-muted">Your trusted partner for finding the perfect property.</p>
    </div>
    
    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="card border-0 shadow text-center h-100">
          <img src="assets/img/trusted.png" class="card-img-top rounded-top" alt="Trusted Service">
          <div class="card-body">
            <h5 class="card-title fw-bold">Trusted Service</h5>
            <p class="text-muted">Over 10 years delivering transparent and reliable real estate solutions.</p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="card border-0 shadow text-center h-100">
          <img src="assets/img/leagal.webp" class="card-img-top rounded-top" alt="Legal Support">
          <div class="card-body">
            <h5 class="card-title fw-bold">Legal Support</h5>
            <p class="text-muted">Complete legal verification and documentation for a hassle-free experience.</p>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="card border-0 shadow text-center h-100">
          <img src="assets/img/luxury.webp" class="card-img-top rounded-top" alt="Wide Property Options">
          <div class="card-body">
            <h5 class="card-title fw-bold">Wide Property Options</h5>
            <p class="text-muted">From residential plots to commercial lands and luxury villas.</p>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
        <div class="card border-0 shadow text-center h-100">
          <img src="assets/img/24x7.webp" class="card-img-top rounded-top" alt="24/7 Support">
          <div class="card-body">
            <h5 class="card-title fw-bold">24/7 Customer Support</h5>
            <p class="text-muted">Dedicated team available anytime to assist with your property needs.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="construction-section py-5" style="background:#f9f9f9;">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold">🏗️ Build Your Dream Home</h2>
      <p class="lead text-muted">Affordable construction with premium design and top-notch quality</p>
    </div>
    
    <div class="row g-4">
      <!-- Affordable Construction -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="construction-card text-center p-4 shadow-lg rounded h-100 bg-white">
          <img src="assets/img/affordable.webp" alt="Affordable House" class="img-fluid mb-3 rounded" style="height:200px; object-fit:cover;">
          <h4 class="fw-bold mb-2">Affordable Homes</h4>
          <p>We build quality homes at low prices without compromising on durability and design.</p>
          <ul class="list-unstyled text-start mt-3">
            <li>✅ Budget-friendly materials</li>
            <li>✅ Strong foundation & structure</li>
            <li>✅ Simple yet elegant designs</li>
          </ul>
        </div>
      </div>

      <!-- Premium Look Designs -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="construction-card text-center p-4 shadow-lg rounded h-100 bg-white">
          <img src="assets/img/premium.webp" alt="Premium House" class="img-fluid mb-3 rounded" style="height:200px; object-fit:cover;">
          <h4 class="fw-bold mb-2">Premium Looks</h4>
          <p>Experience luxury with modern designs, high-quality interiors, and stylish architecture.</p>
          <ul class="list-unstyled text-start mt-3">
            <li>✅ High-end finishes</li>
            <li>✅ Modular kitchen & interiors</li>
            <li>✅ Energy-efficient solutions</li>
          </ul>
        </div>
      </div>

      <!-- Custom Build -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="construction-card text-center p-4 shadow-lg rounded h-100 bg-white">
          <img src="assets/img/custom-build.webp" alt="Custom House" class="img-fluid mb-3 rounded" style="height:200px; object-fit:cover;">
          <h4 class="fw-bold mb-2">Custom Builds</h4>
          <p>We design and build homes that match your unique style and requirements.</p>
          <ul class="list-unstyled text-start mt-3">
            <li>✅ Personalized layouts</li>
            <li>✅ Flexible budgets</li>
            <li>✅ Smart home features</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Call-to-Action -->
    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
  <a href="contact.php" class="btn btn-quote">📞 Get a Free Quote</a>
</div>

</section>


<section class="guidance-section text-center text-white py-5" style="background: url('assets/img/land-bg.webp') center/cover fixed;">
  <div class="overlay"></div>
  <div class="container position-relative">
    <h2 class="display-5 fw-bold mb-4" data-aos="fade-up">🛤 Land Purchase Guidance in Tamil Nadu</h2>
    <p class="lead mb-5" data-aos="fade-up" data-aos-delay="100">
      Make your dream property purchase hassle-free with expert guidance for Tamil Nadu buyers.
    </p>

    <div class="row g-4">
      <!-- Step 1 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card guidance-card h-100">
          <div class="card-body">
            <div class="icon mb-3">📜</div>
            <h5 class="card-title fw-bold">Check Patta & Chitta</h5>
            <p class="card-text">Verify land ownership documents like Patta, Chitta & EC before purchase.</p>
          </div>
        </div>
      </div>
      <!-- Step 2 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="card guidance-card h-100">
          <div class="card-body">
            <div class="icon mb-3">📏</div>
            <h5 class="card-title fw-bold">Measure the Land</h5>
            <p class="card-text">Use an approved surveyor to confirm boundaries & dimensions.</p>
          </div>
        </div>
      </div>
      <!-- Step 3 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="card guidance-card h-100">
          <div class="card-body">
            <div class="icon mb-3">🏗</div>
            <h5 class="card-title fw-bold">DTCP / CMDA Approval</h5>
            <p class="card-text">Ensure plots have DTCP or CMDA approval for safe investment.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="500">
      <a href="contact.php" class="btn btn-quote">📞 Get Free Consultation</a>
    </div>
  </div>
</section>


<?php include __DIR__.'/includes/footer.php'; ?>