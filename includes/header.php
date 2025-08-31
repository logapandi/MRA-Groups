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

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  
</head>
<body>
  
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top py-4 shadow-sm" style="background-color:#001029;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/img/colored-logo.png" alt="Logo" width="150" height="150" class="me-2" style="margin-top:-150px; position:relative; top:70px">
    </a>

    <!-- Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Menu -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto  align-items-lg-center" >
  <li class="nav-item  " style="padding-left:20px; font-family:roboto; font-weight:bolder; " ><a class="nav-link <?= activeClass($currentPage,'index') ?>" href="index.php" style="font-size:18px; color:#fff;">Home</a></li>
  <li class="nav-item" style="padding-left:20px;font-family:roboto; font-weight:bolder; "><a class="nav-link <?= activeClass($currentPage,'about') ?>" href="about.php" style="font-size:18px; color:#fff;">About</a></li>
  <li class="nav-item" style="padding-left:20px;font-family:roboto; font-weight:bolder; "><a class="nav-link <?= activeClass($currentPage,'properties') ?>" href="properties.php" style="font-size:18px; color:#fff;">Properties</a></li>
  <li class="nav-item" style="padding-left:20px;font-family:roboto; font-weight:bolder; "><a class="nav-link <?= activeClass($currentPage,'contact') ?>" href="contact.php" style="font-size:18px; color:#fff;">Contact</a></li>
</ul>


      <!-- Search Box -->
      <form class="d-flex ms-lg-3 my-2 my-lg-0" role="search">
        <div class="input-group">
          <input class="form-control form-control-sm" type="search" placeholder="Search..." aria-label="Search">
          <button class="btn btn-outline-light btn-sm" type="submit">
            <i class="bi bi-search"></i> <!-- Bootstrap Icons -->
          </button>
        </div>
      </form>

      <!-- Get Quote Button -->
      <button class="btn btn-warning text-white btn-sm ms-lg-3" data-bs-toggle="modal" data-bs-target="#quoteModal">
        Get Quote
      </button>
    </div>
  </div>
</nav>

<!-- Quote Modal -->
<div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="quoteModalLabel">Get a Quote</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="phone" placeholder="Enter your phone" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="3" placeholder="Your message..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div style="height:72px"></div>
