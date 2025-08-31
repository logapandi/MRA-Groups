<?php $currentPage = 'contact';
require_once __DIR__.'/includes/functions.php';
include __DIR__.'/includes/header.php'; ?>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-6" data-aos="fade-right">
      <h1 class="section-title mb-3">Get in Touch</h1>
      <p class="lead">Have a question about buying or selling? Reach out to our team.</p>
      <ul class="list-unstyled small">
        <li><strong>Phone:</strong> +91 98765 00000</li>
        <li><strong>Email:</strong> info@example.com</li>
        <li><strong>Address:</strong> Coimbatore, Tamil Nadu</li>
      </ul>
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <div class="ratio ratio-4x3 border rounded-4">
        <iframe src="https://maps.google.com/maps?q=Coimbatore&t=&z=11&ie=UTF8&iwloc=&output=embed" allowfullscreen loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>