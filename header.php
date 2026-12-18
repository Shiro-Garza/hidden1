<?php
// header.php  (shared top of every page)
//
// Before including this file a page may set:   $page_title = 'Clubs | Detachment 842';
// If it doesn't, the default title below is used. Every page should set its own.

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

$page_title = $page_title ?? 'UT San Antonio Detachment 842';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Orbitron font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <!-- Stylesheets (Relative paths) -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Javascript -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>

<body>
<a class="skip-link" href="#main">Skip to main content</a>

<!-- ================= NAV BAR ================= -->
<nav class="navbar navbar-expand-lg sticky-top" aria-label="Main navigation">
    <div class="container-fluid">
      <a class="navbar-brand" href="/">
        <img src="assets/images/detlogo.png" class="header-logo" alt="Detachment 842 logo">
      </a>
      <a class="nav-title-sm d-lg-none" href="/">DETACHMENT 842</a>
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbar"
        aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse collapse" id="navbar">
        <a class="nav-title me-auto d-none d-lg-block" href="/">UT SAN ANTONIO DETACHMENT 842</a>
        <ul class="navbar-nav mb-2 mb-lg-0">
          <li class="nav-item"> <a class="nav-link" href="/">Home</a> </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Opportunities</a>
            <ul class="dropdown-menu dropdown-menu-lg-end">
              <li><a class="dropdown-item" href="volunteer.php">Volunteer</a></li>
              <li><a class="dropdown-item" href="odts.php">Officer Development Training (ODTs)</a></li>
              <li><a class="dropdown-item" href="clubs.php">Clubs</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Resources</a>
            <ul class="dropdown-menu dropdown-menu-lg-end">
              <li><a class="dropdown-item" href="materials.php">Materials</a></li>
              <li><a class="dropdown-item" href="dc_videos.php">D&amp;C Videos</a></li>
              <li><a class="dropdown-item" href="poc_afscs.php">POC AFSCs</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">POC Access</a>
            <ul class="dropdown-menu dropdown-menu-lg-end">
              <li><a class="dropdown-item" href="poc_login.php?target=pdt.php">PDT Continuity</a></li>
              <li><a class="dropdown-item" href="poc_login.php?target=pocjob.php">POC Job Continuity</a></li>
              <li><a class="dropdown-item" href="poc_login.php?target=poc_resources.php">POC Resources</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
</nav>

<main id="main">
