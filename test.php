# Folder Structure (copy as files & folders)

```
realestate/
├─ index.php
├─ about.php
├─ properties.php
├─ property.php
├─ contact.php
├─ includes/
│  ├─ config.php
│  ├─ data.php
│  ├─ functions.php
│  ├─ header.php
│  └─ footer.php
├─ assets/
│  ├─ css/
│  │  └─ style.css
│  ├─ js/
│  │  └─ main.js
│  └─ img/
│     ├─ placeholder-1.jpg
│     ├─ placeholder-2.jpg
│     ├─ placeholder-3.jpg
│     ├─ placeholder-4.jpg
│     ├─ placeholder-5.jpg
│     └─ logo.svg
└─ storage/
   └─ contact_requests.json   (auto-created on first form submit)
```

---

### includes/config.php
```php
<?php
// Basic site config
$SITE = [
  'name' => 'Coimbatore Realty',
  'tagline' => 'Land, Homes & Investments',
  'base_url' => '' // set if hosted in subfolder
];

// Contact handling storage path
$CONTACT_STORE = __DIR__ . '/../storage/contact_requests.json';
?>
```

---

### includes/data.php
```php
<?php
// Demo data. Replace with DB later if needed.
$PROPERTIES = [
  [
    'id' => 101,
    'title' => 'Premium Residential Plot – Vadavalli',
    'price' => 1850000,
    'location' => 'Vadavalli, Coimbatore',
    'main_type' => 'Land',
    'sub_type' => 'Residential Land',
    'area_sqft' => 2400,
    'beds' => null,
    'baths' => null,
    'images' => ['assets/img/placeholder-1.jpg'],
    'short' => 'DTCP approved, 30ft road, sweet ground water.',
    'owner' => ['name' => 'Mr. Karthik', 'phone' => '+91 98765 12345', 'email' => 'owner1@example.com']
  ],
  [
    'id' => 102,
    'title' => 'Commercial Plot – Avinashi Road Frontage',
    'price' => 9500000,
    'location' => 'Near Peelamedu, Avinashi Rd',
    'main_type' => 'Land',
    'sub_type' => 'Commercial Land',
    'area_sqft' => 3000,
    'beds' => null,
    'baths' => null,
    'images' => ['assets/img/placeholder-2.jpg'],
    'short' => 'Prime frontage ideal for showroom/warehouse.',
    'owner' => ['name' => 'Ms. Priya', 'phone' => '+91 98430 55555', 'email' => 'owner2@example.com']
  ],
  [
    'id' => 103,
    'title' => 'Independent House – Saravanampatti',
    'price' => 7200000,
    'location' => 'Saravanampatti, Coimbatore',
    'main_type' => 'House',
    'sub_type' => 'Independent House',
    'area_sqft' => 1800,
    'beds' => 3,
    'baths' => 3,
    'images' => ['assets/img/placeholder-3.jpg'],
    'short' => 'Corner site, borewell, covered car park.',
    'owner' => ['name' => 'Mr. Naveen', 'phone' => '+91 90030 11122', 'email' => 'owner3@example.com']
  ],
  [
    'id' => 104,
    'title' => 'Gated Community Villa – Kalapatti',
    'price' => 12500000,
    'location' => 'Kalapatti, Coimbatore',
    'main_type' => 'House',
    'sub_type' => 'Gated Community',
    'area_sqft' => 2400,
    'beds' => 4,
    'baths' => 4,
    'images' => ['assets/img/placeholder-4.jpg'],
    'short' => 'Clubhouse, pool, 24x7 security, kids play area.',
    'owner' => ['name' => 'Mr. Sanjay', 'phone' => '+91 97900 88877', 'email' => 'owner4@example.com']
  ],
  [
    'id' => 105,
    'title' => 'Residential Villa – RS Puram',
    'price' => 18500000,
    'location' => 'RS Puram, Coimbatore',
    'main_type' => 'House',
    'sub_type' => 'Residential Villa',
    'area_sqft' => 3200,
    'beds' => 4,
    'baths' => 5,
    'images' => ['assets/img/placeholder-5.jpg'],
    'short' => 'Luxury finishes, rooftop deck, smart home.',
    'owner' => ['name' => 'Mrs. Keerthana', 'phone' => '+91 90876 33322', 'email' => 'owner5@example.com']
  ],
  [
    'id' => 106,
    'title' => 'Residential Land – Kovaipudur Foothills',
    'price' => 2100000,
    'location' => 'Kovaipudur, Coimbatore',
    'main_type' => 'Land',
    'sub_type' => 'Residential Land',
    'area_sqft' => 2400,
    'beds' => null,
    'baths' => null,
    'images' => ['assets/img/placeholder-1.jpg'],
    'short' => 'Hill view plots with green belt nearby.',
    'owner' => ['name' => 'Mr. Dinesh', 'phone' => '+91 88844 22211', 'email' => 'owner6@example.com']
  ],
];
?>
```

---

### includes/functions.php
```php
<?php
function money_inr($amount){
  return '₹' . number_format($amount, 2);
}

function activeClass($currentPage, $page){
  return $currentPage === $page ? 'active' : '';
}

function getPropertyById($id, $PROPERTIES){
  foreach($PROPERTIES as $p){ if((int)$p['id'] === (int)$id) return $p; }
  return null;
}

function filterProperties($PROPERTIES, $type=null, $sub=null){
  return array_values(array_filter($PROPERTIES, function($p) use($type,$sub){
    if($type && strcasecmp($p['main_type'],$type)!==0) return false;
    if($sub && strcasecmp($p['sub_type'],$sub)!==0) return false;
    return true;
  }));
}

function similarProperties($current, $PROPERTIES, $limit=3){
  $list = array_values(array_filter($PROPERTIES, function($p) use($current){
    return $p['id'] !== $current['id'] && (
      strcasecmp($p['main_type'],$current['main_type'])===0 ||
      strcasecmp($p['sub_type'],$current['sub_type'])===0
    );
  }));
  return array_slice($list, 0, $limit);
}
?>
```

---

### includes/header.php
```php
<?php require_once __DIR__.'/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($SITE['name']) ?> — <?= htmlspecialchars($SITE['tagline']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/img/logo.svg" alt="Logo" width="28" height="28" class="me-2">
      <span><?= htmlspecialchars($SITE['name']) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= activeClass($currentPage,'index') ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= activeClass($currentPage,'about') ?>" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link <?= activeClass($currentPage,'properties') ?>" href="properties.php">Properties</a></li>
        <li class="nav-item"><a class="nav-link <?= activeClass($currentPage,'contact') ?>" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
<div style="height:72px"></div>
```

---

### includes/footer.php
```php
<footer class="mt-5 py-4 bg-dark text-white">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
    <p class="mb-2 mb-md-0">© <?= date('Y') ?> <?= htmlspecialchars($SITE['name']) ?>. All rights reserved.</p>
    <p class="mb-0 small">Built with Bootstrap & AOS.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ once: true, duration: 700, easing: 'ease-out-quart' });
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
```

---

### assets/css/style.css
```css
:root{ --brand:#e63946; --brand-2:#ffd166; }
body{ font-family: system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; }
.navbar .nav-link{ transition: color .2s ease; }
.navbar .nav-link.active, .navbar .nav-link:hover{ color: var(--brand-2) !important; }
.hero{
  min-height: 60vh; display:flex; align-items:center; color:#fff; position:relative;
  background: linear-gradient( rgba(0,0,0,.55), rgba(0,0,0,.55)), url('../img/placeholder-3.jpg') center/cover no-repeat;
}
.hero h1{ font-weight:800; }
.card-property{ transition: transform .2s ease, box-shadow .2s ease; }
.card-property:hover{ transform: translateY(-4px); box-shadow:0 1rem 2rem rgba(0,0,0,.1); }
.badge-type{ background: var(--brand); }
.price{ font-weight:700; font-size:1.1rem; }
.btn-brand{ background:var(--brand); color:#fff; border:none; }
.btn-brand:hover{ background:#c92d39; color:#fff; }
.form-control:focus{ border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(230,57,70,.25); }
.section-title{ font-weight:800; }
```

---

### assets/js/main.js
```javascript
// Placeholder for custom JS (filters, future ajax etc.)
(function(){
  // Smooth scroll for internal links
  document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', e=>{
      const id = a.getAttribute('href');
      if(id.length>1){
        const el = document.querySelector(id);
        if(el){ e.preventDefault(); el.scrollIntoView({behavior:'smooth'}); }
      }
    });
  });
})();
```

---

### index.php
```php
<?php
$currentPage = 'index';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/data.php';
include __DIR__.'/includes/header.php';
?>

<header class="hero">
  <div class="container py-5" data-aos="fade-up">
    <h1 class="display-4">Find Your Perfect <span class="text-warning">Land</span> or <span class="text-warning">Home</span></h1>
    <p class="lead">Trusted listings across Coimbatore — residential plots, commercial land, villas & independent houses.</p>
    <a href="properties.php" class="btn btn-brand btn-lg mt-3">Browse Properties</a>
  </div>
</header>

<section class="container py-5">
  <h2 class="section-title mb-4" data-aos="fade-right">Top Picks</h2>
  <div class="row g-4">
    <?php foreach(array_slice($PROPERTIES,0,4) as $p): ?>
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="card card-property h-100">
          <img src="<?= $p['images'][0] ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
          <div class="card-body">
            <span class="badge badge-type mb-2"><?= htmlspecialchars($p['main_type']) ?> • <?= htmlspecialchars($p['sub_type']) ?></span>
            <h5 class="card-title mb-1"><?= htmlspecialchars($p['title']) ?></h5>
            <p class="text-muted small mb-2"><?= htmlspecialchars($p['location']) ?></p>
            <div class="price mb-2"><?= money_inr($p['price']) ?></div>
            <a class="btn btn-outline-dark btn-sm" href="property.php?id=<?= $p['id'] ?>">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container" data-aos="fade-up">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <img src="assets/img/placeholder-2.jpg" class="img-fluid rounded-4" alt="About">
      </div>
      <div class="col-md-6">
        <h2 class="section-title">Why Choose Us?</h2>
        <ul class="mt-3 small">
          <li>Verified titles & documentation support</li>
          <li>Local expertise across prime neighborhoods</li>
          <li>End-to-end assistance from site visit to registration</li>
        </ul>
        <a class="btn btn-brand mt-2" href="about.php">Know More</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
```

---

### about.php
```php
<?php $currentPage = 'about';
require_once __DIR__.'/includes/functions.php';
include __DIR__.'/includes/header.php'; ?>

<section class="container py-5">
  <div class="row g-4 align-items-center">
    <div class="col-lg-6" data-aos="fade-right">
      <h1 class="section-title mb-3">About <?= htmlspecialchars($SITE['name']) ?></h1>
      <p class="lead">We are a Coimbatore-based realty firm helping clients buy, sell, and invest in <strong>residential land</strong>, <strong>commercial land</strong>, <strong>independent houses</strong>, <strong>residential villas</strong>, and <strong>gated community</strong> properties.</p>
      <p>Our team focuses on transparency, accurate pricing, and hassle-free documentation.</p>
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <img src="assets/img/placeholder-4.jpg" class="img-fluid rounded-4" alt="Team">
    </div>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container" data-aos="zoom-in">
    <div class="row text-center g-4">
      <div class="col-6 col-lg-3"><h2 class="display-6">200+</h2><p class="mb-0">Happy Clients</p></div>
      <div class="col-6 col-lg-3"><h2 class="display-6">50+</h2><p class="mb-0">Projects</p></div>
      <div class="col-6 col-lg-3"><h2 class="display-6">10+</h2><p class="mb-0">Years Experience</p></div>
      <div class="col-6 col-lg-3"><h2 class="display-6">100%</h2><p class="mb-0">Transparency</p></div>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
```

---

### properties.php (Listing with filters)
```php
<?php
$currentPage = 'properties';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/data.php';
include __DIR__.'/includes/header.php';

$type = isset($_GET['type']) ? $_GET['type'] : null; // Land | House
$sub  = isset($_GET['sub']) ? $_GET['sub'] : null;   // Residential Land | Commercial Land | Independent House | Residential Villa | Gated Community
$list = filterProperties($PROPERTIES, $type, $sub);
?>

<section class="container py-5">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" data-aos="fade-up">
    <h1 class="section-title mb-0">Properties</h1>
    <form class="d-flex gap-2" method="get" action="">
      <select class="form-select" name="type">
        <option value="">All Types</option>
        <?php foreach(['Land','House'] as $t): ?>
          <option value="<?= $t ?>" <?= ($type===$t?'selected':'') ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
      <select class="form-select" name="sub">
        <option value="">All Categories</option>
        <?php $subs=['Residential Land','Commercial Land','Independent House','Residential Villa','Gated Community'];
          foreach($subs as $s): ?>
          <option value="<?= $s ?>" <?= ($sub===$s?'selected':'') ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-brand" type="submit">Filter</button>
      <a class="btn btn-outline-secondary" href="properties.php">Reset</a>
    </form>
  </div>

  <div class="row g-4">
    <?php if(!$list): ?>
      <div class="col-12"><div class="alert alert-warning">No properties found for the selected filter.</div></div>
    <?php endif; ?>

    <?php foreach($list as $p): ?>
      <div class="col-md-6 col-lg-4" data-aos="zoom-in">
        <div class="card card-property h-100">
          <img src="<?= $p['images'][0] ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
          <div class="card-body">
            <span class="badge badge-type mb-2"><?= htmlspecialchars($p['main_type']) ?> • <?= htmlspecialchars($p['sub_type']) ?></span>
            <h5 class="card-title mb-1"><?= htmlspecialchars($p['title']) ?></h5>
            <p class="text-muted small mb-2"><?= htmlspecialchars($p['location']) ?></p>
            <div class="price mb-2"><?= money_inr($p['price']) ?></div>
            <a class="btn btn-sm btn-outline-dark" href="property.php?id=<?= $p['id'] ?>">View</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
```

---

### property.php (Detail view: left image, right details, similar properties, and contact form)
```php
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

<section id="contact-owner" class="container py-5">
  <div class="row g-4">
    <div class="col-lg-6" data-aos="fade-right">
      <h2 class="section-title mb-3">Contact Owner</h2>
      <div class="p-3 border rounded-4">
        <p class="mb-1"><strong><?= htmlspecialchars($p['owner']['name']) ?></strong></p>
        <p class="mb-1">Phone: <a href="tel:<?= preg_replace('/\s+/','',$p['owner']['phone']) ?>"><?= htmlspecialchars($p['owner']['phone']) ?></a></p>
        <p class="mb-0">Email: <a href="mailto:<?= htmlspecialchars($p['owner']['email']) ?>"><?= htmlspecialchars($p['owner']['email']) ?></a></p>
      </div>
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <h2 class="section-title mb-3">Enquire about this property</h2>
      <?php if($submitted && !$error): ?>
        <div class="alert alert-success">Thanks! We have received your enquiry. We will get back to you shortly.</div>
      <?php elseif($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post" class="row g-3">
        <div class="col-12">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="col-12">
          <label class="form-label">Phone</label>
          <input type="tel" class="form-control" name="phone" required>
        </div>
        <div class="col-12">
          <label class="form-label">Message</label>
          <textarea class="form-control" name="message" rows="4" placeholder="I am interested in this property (ID: <?= $p['id'] ?>)"></textarea>
        </div>
        <div class="col-12">
          <button class="btn btn-brand" type="submit">Send Enquiry</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
```

---

### contact.php
```php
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
```

---

### includes/_bootstrap.php (Optional helper to DRY includes)
```php
<?php // If you prefer, you can include this in each page instead of requiring files individually.
require_once __DIR__.'/functions.php';
require_once __DIR__.'/data.php';
require_once __DIR__.'/config.php';
?>
```

---

## Notes
- Active menu color: handled via `$currentPage` and `.nav-link.active` CSS.
- AOS animation: added with `data-aos` attributes and initialized in footer.
- Property detail page: left image, right details; below that similar properties by type/category; last section has owner details and an enquiry form.
- Contact form writes to `storage/contact_requests.json` (create `storage/` folder with write permissions on your server).
- Swap placeholder images in `assets/img/` with your real images.
- To deploy, copy the folder to your PHP server root and visit `/realestate/`.
