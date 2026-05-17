<?php 
include_once(dirname(__DIR__) . '/config.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AERONIX | Smart Software Solutions</title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo BASE_URL; ?>assets/images/icon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>assets/images/icon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo BASE_URL; ?>assets/images/icon/favicon-16x16.png">
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/icon/favicon.ico">
    <link rel="manifest" href="<?php echo BASE_URL; ?>assets/images/icon/site.webmanifest">

    <meta name="theme-color" content="#020617">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">

  </head>
<body>
<!-- Navbar -->
<header class="navbar">
  <div class="container nav-flex">
    <!-- Logo -->
    <div class="logo-container">
      <a href="<?php echo BASE_URL; ?>index.php" class="logo-link">
      <img src="<?php echo BASE_URL; ?>assets/images/icon/aeronix-logo.png" alt="AERONIX Logo" class="logo-img">
      <span class="logo-text">AERONIX</span>
      </a>
    </div>

    <!-- Navigation Links -->
    <nav class="nav-links">
      
      <div class="mobile-menu-header">
        <div class="close-menu" id="closeMenu">
            <i class="fa fa-times"></i>
        </div>
        <div class="mobile-logo-mid">
            <img src="<?php echo BASE_URL; ?>assets/images/icon/aeronix-logo.png" alt="Logo" style="height: 30px;">
            <span style="color: #38bdf8; font-weight: bold;">AERONIX</span>
        </div>
        <div class="mobile-search-right" id="mobileSearchBtn">
            <i class="fa fa-search"></i>
        </div>
      </div>
       
      <a href="<?php echo BASE_URL; ?>index.php">HOME</a>
        <div class="dropdown">
          <a href="#" class="dropbtn">SERVICES <i class="fa fa-chevron-down"></i></a>
          <div class="dropdown-content">
            <a href="<?php echo BASE_URL; ?>software-development.php">Software Development</a>
            <a href="<?php echo BASE_URL; ?>cloud-solutions.php">Cloud Solutions</a>
            <a href="<?php echo BASE_URL; ?>web-development.php">Web Development</a>
            <a href="<?php echo BASE_URL; ?>mobile-apps.php">Mobile Apps</a>
            <a href="<?php echo BASE_URL; ?>ai-integration.php">AI Integration</a>
            <a href="<?php echo BASE_URL; ?>cyber-security.php">Cyber Security</a>
          </div>
        </div> 

        <div class="dropdown">
          <a href="#" class="dropbtn">PAGES <i class="fa fa-caret-down"></i></a>
          <div class="dropdown-content">
            <a href="<?php echo BASE_URL; ?>about.php">About Us</a>
            <a href="<?php echo BASE_URL; ?>careers.php">Careers</a>
            <a href="<?php echo BASE_URL; ?>privacy-policy.php">Privacy Policy</a>
            <a href="<?php echo BASE_URL; ?>terms.php">Terms & Condition</a>
           <a href="<?php echo BASE_URL; ?>sister-concern.php">Sister Concern</a>
          </div>
        </div>

        <a href="<?php echo BASE_URL; ?>blog.php">BLOG</a>
        <a href="<?php echo BASE_URL; ?>faq.php">FAQ</a>
        <a href="<?php echo BASE_URL; ?>portfolio.php">PORTFOLIO</a>
        <a href="<?php echo BASE_URL; ?>contact.php">CONTACT</a>
    
      <div class="nav-right">
        <div class="nav-search">
          <a href="#" id="searchToggle"><i class="fa fa-search"></i></a>
        </div>
        <div class="nav-auth">
          <a href="<?php echo BASE_URL; ?>admin/login.php" class="btn-login">Login</a>
          <a href="<?php echo BASE_URL; ?>admin/login.php?action=signup" class="btn-signup">Sign Up</a>
        </div>
      </div>
    </nav>

    <!-- Hamburger for mobile -->
    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <div id="searchField" class="search-overlay">
    <div class="container search-flex-wrapper">
        
        <form action="<?php echo BASE_URL; ?>search.php" method="GET" class="search-wrapper">
            <div class="search-icon-left"><i class="fa fa-search"></i></div>
            <input type="text" name="query" placeholder="Search here..." id="searchInput" autocomplete="off">
             <div id="searchSuggestions" class="suggestion-box" style="display: none;"></div>
            <button type="submit" class="search-submit" id="searchSubmitBtn">
                <i class="fa fa-search"></i>
            </button>
        </form>
        <button id="closeSearch" class="search-close-btn">
            <i class="fa fa-times"></i> CLOSE
        </button>
        
    </div>
  </div>
</header>
<script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>