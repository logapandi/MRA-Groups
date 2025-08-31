<?php
$currentPage = 'properties';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/data.php';
include __DIR__.'/includes/header.php';



$type = isset($_GET['type']) ? $_GET['type'] : null; // Land | House
$sub  = isset($_GET['sub']) ? $_GET['sub'] : null;   // Residential Land | Commercial Land | Independent House | Residential Villa | Gated Community
$list = filterProperties($PROPERTIES, $type, $sub);
?>

<!-- ✅ Properties Section -->
<section class="properties-section text-white d-flex align-items-center" 
         style="background: url('assets/img/Gemini_Generated_Image_909jfp909jfp909j.png') center/cover no-repeat; min-height: 400px; position: relative;">
  
  <!-- Overlay -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6);"></div>
  
  <!-- Content -->
  <div class="container text-center position-relative" data-aos="fade-up">
    <h2 class="display-4 fw-bold mb-3" style="color:#FFD700;">Our Premium Properties</h2>
    <p class="lead mb-4" style="max-width: 700px; margin: 0 auto;">
      Explore our wide range of **residential plots, luxury homes, and commercial spaces** across Tamil Nadu.
      Designed for **modern living with high appreciation value**.
    </p>
    <a href="contact.php" class="btn btn-lg" 
       style="background:#FFD700; color:#000; font-weight:600; padding:12px 35px; border-radius:50px;">
       View All Properties
    </a>
  </div>
</section>

<section class="container-fluid py-5" style="background: linear-gradient(135deg, #f8f9fa, #eef2f7);">
  <div class="container">
    <!-- Header + Filter -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" data-aos="fade-up">
      <h1 class="section-title mb-0 fw-bold text-dark">Our Premium Properties</h1>
      <form class="d-flex flex-wrap gap-2" method="get" action="">
        <select class="form-select shadow-sm rounded-pill px-3" name="type">
          <option value="">All Types</option>
          <?php foreach(['Land','House'] as $t): ?>
            <option value="<?= $t ?>" <?= ($type===$t?'selected':'') ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
        <select class="form-select shadow-sm rounded-pill px-3" name="sub">
          <option value="">All Categories</option>
          <?php $subs=['Residential Land','Commercial Land','Independent House','Residential Villa','Gated Community'];
            foreach($subs as $s): ?>
            <option value="<?= $s ?>" <?= ($sub===$s?'selected':'') ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-brand rounded-pill px-4" type="submit">Filter</button>
        <a class="btn btn-outline-secondary rounded-pill px-4" href="properties.php">Reset</a>
      </form>
    </div>

    <!-- Properties Grid -->
    <div class="row g-4">
      <?php if(!$list): ?>
        <div class="col-12">
          <div class="alert alert-warning text-center shadow-sm rounded-3">No properties found for the selected filter.</div>
        </div>
      <?php endif; ?>

      <?php foreach($list as $p): ?>
        <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="card shadow-lg border-0 rounded-4 overflow-hidden h-100 position-relative property-card" style="transition: all 0.3s ease;">
            
            <!-- Floating Badge -->
            <div class="position-absolute top-0 end-0 m-3">
              <span class="badge bg-warning text-dark shadow-sm px-3 py-2 rounded-pill">
                <?= htmlspecialchars($p['main_type']) ?> • <?= htmlspecialchars($p['sub_type']) ?>
              </span>
            </div>

            <!-- Image -->
            <div class="overflow-hidden" style="height: 220px;">
              <img src="<?= $p['images'][0] ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($p['title']) ?>" style="transition: transform 0.4s;">
            </div>

            <!-- Body -->
            <div class="card-body text-center">
              <h5 class="fw-bold mb-2 text-primary"><?= htmlspecialchars($p['title']) ?></h5>
              <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill me-1"></i><?= htmlspecialchars($p['location']) ?></p>
              <div class="price fw-bold text-success fs-5 mb-3"><?= money_inr($p['price']) ?></div>
              <a class="btn btn-gradient px-4 py-2 rounded-pill" href="property.php?id=<?= $p['id'] ?>">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>