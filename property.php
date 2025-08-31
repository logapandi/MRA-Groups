<?php
$currentPage = 'properties';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/data.php';
require_once __DIR__.'/includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = getPropertyById($id, $PROPERTIES);

// Handle contact form submit
$submitted = false; $error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if(!$name || !$phone){
    $error = 'Please provide your name and phone number.';
  } else {
    $payload = [
      'ts' => date('c'), 'property_id' => $id, 'name' => $name, 'phone' => $phone, 'message' => $message
    ];
    if(!is_dir(dirname($CONTACT_STORE))) @mkdir(dirname($CONTACT_STORE), 0777, true);
    $existing = [];
    if(file_exists($CONTACT_STORE)){
      $existing = json_decode(file_get_contents($CONTACT_STORE), true) ?: [];
    }
    $existing[] = $payload;
    file_put_contents($CONTACT_STORE, json_encode($existing, JSON_PRETTY_PRINT));
    $submitted = true;
  }
}

include __DIR__.'/includes/header.php';
?>

<?php if(!$p): ?>
  <div class="container py-5"><div class="alert alert-danger">Property not found. <a href="properties.php" class="alert-link">Back to listings</a>.</div></div>
  <?php include __DIR__.'/includes/footer.php'; exit; ?>
<?php endif; ?>

<section class="container py-5">
  <div class="row g-4 align-items-start">
    <div class="col-lg-6" data-aos="fade-right">
      <img src="<?= $p['images'][0] ?>" class="img-fluid rounded-4 w-100" alt="<?= htmlspecialchars($p['title']) ?>">
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <h1 class="section-title mb-2"><?= htmlspecialchars($p['title']) ?></h1>
      <p class="text-muted mb-2"><?= htmlspecialchars($p['location']) ?></p>
      <div class="mb-3 price"><?= money_inr($p['price']) ?></div>
      <p class="mb-3">Category: <span class="badge bg-secondary"><?= htmlspecialchars($p['main_type']) ?></span> <span class="badge bg-dark"><?= htmlspecialchars($p['sub_type']) ?></span></p>
      <p><?= htmlspecialchars($p['short']) ?></p>
      <ul class="small list-unstyled mb-4">
        <li><strong>Area:</strong> <?= (int)$p['area_sqft'] ?> sqft</li>
        <?php if($p['beds']): ?><li><strong>Beds:</strong> <?= (int)$p['beds'] ?></li><?php endif; ?>
        <?php if($p['baths']): ?><li><strong>Baths:</strong> <?= (int)$p['baths'] ?></li><?php endif; ?>
      </ul>
      <a href="#contact-owner" class="btn btn-brand">Contact Owner</a>
    </div>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container" data-aos="zoom-in">
    <h2 class="section-title mb-4">Similar Properties</h2>
    <div class="row g-4">
      <?php foreach(similarProperties($p,$PROPERTIES,3) as $sp): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card card-property h-100">
            <img src="<?= $sp['images'][0] ?>" class="card-img-top" alt="<?= htmlspecialchars($sp['title']) ?>">
            <div class="card-body">
              <span class="badge badge-type mb-2"><?= htmlspecialchars($sp['main_type']) ?> • <?= htmlspecialchars($sp['sub_type']) ?></span>
              <h5 class="card-title mb-1"><?= htmlspecialchars($sp['title']) ?></h5>
              <p class="text-muted small mb-2"><?= htmlspecialchars($sp['location']) ?></p>
              <div class="price mb-2"><?= money_inr($sp['price']) ?></div>
              <a class="btn btn-sm btn-outline-dark" href="property.php?id=<?= $sp['id'] ?>">View</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="contact-owner" class="container py-5" style="background: #f8f9fa; border-radius: 20px;">
  <div class="row g-4 align-items-start">
    
    <!-- Contact Owner Info -->
    <div class="col-lg-6" data-aos="fade-right">
      <h2 class="section-title mb-4 text-primary">Contact Owner</h2>
      <div class="p-4 bg-white rounded-4 shadow-sm border border-light">
        <p class="mb-1 fw-bold fs-5"><?= htmlspecialchars($p['owner']['name']) ?></p>
        <p class="mb-1"><i class="bi bi-telephone-fill me-2 text-warning"></i>
          <a href="tel:<?= preg_replace('/\s+/','',$p['owner']['phone']) ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($p['owner']['phone']) ?></a>
        </p>
        <p class="mb-0"><i class="bi bi-envelope-fill me-2 text-warning"></i>
          <a href="mailto:<?= htmlspecialchars($p['owner']['email']) ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($p['owner']['email']) ?></a>
        </p>
      </div>
    </div>

    <!-- Enquiry Form -->
    <div class="col-lg-6" data-aos="fade-left">
      <h2 class="section-title mb-4 text-primary">Enquire About This Property</h2>
      
      <?php if($submitted && !$error): ?>
        <div class="alert alert-success shadow-sm rounded-3">Thanks! We have received your enquiry. We will get back to you shortly.</div>
      <?php elseif($error): ?>
        <div class="alert alert-danger shadow-sm rounded-3"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      
      <form method="post" class="row g-3 bg-white p-4 rounded-4 shadow-sm border border-light">
        <div class="col-12">
          <label class="form-label fw-semibold">Your Name</label>
          <input type="text" class="form-control rounded-pill shadow-sm" name="name" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Phone</label>
          <input type="tel" class="form-control rounded-pill shadow-sm" name="phone" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Message</label>
          <textarea class="form-control rounded-3 shadow-sm" name="message" rows="4" placeholder="I am interested in this property (ID: <?= $p['id'] ?>)"></textarea>
        </div>
        <div class="col-12 text-center">
          <button class="btn btn-gradient px-5 py-2 fw-bold" type="submit">
            Send Enquiry <i class="bi bi-arrow-right ms-2"></i>
          </button>
        </div>
      </form>
    </div>

  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>