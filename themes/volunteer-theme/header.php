<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<div class="top-nav">
  <div class="top-nav-container">
    <ul class="top-nav-links">
      <li><a href="#">Taglit Birthright Israel</a></li>
      <li><a href="#" class="active">Birthright Israel Volunteer</a></li>
      <li><a href="#">Birthright Israel Onward</a></li>
      <li><a href="#">Birthright Israel Excel</a></li>
      <li><a href="#">Birthright Israel Beyond</a></li>
    </ul>

    <div class="top-nav-lang">
      <img src="<?php echo get_template_directory_uri(); ?>/images/usa-logo.png" alt="USA Flag">
    </div>
  </div>
</div>

<header class="main-header">
  <div class="header-container">

    <div class="header-left">
      <img src="<?php echo get_template_directory_uri(); ?>/images/volunteer-logo.png" alt="Volunteer Logo">
    </div>

    <nav class="header-nav">
      <ul class="header-menu">
        <li><a href="#">Volunteer FAQ</a></li>
        <li><a href="#">Login</a></li>
      </ul>
    </nav>

    <div class="header-mobile-icons">
      <a href="#" class="login-btn">LOGIN</a>
      <div class="mobile-menu-toggle" id="menuToggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>

  </div>

</header>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('menuToggle');
    const menu = document.getElementById('mobileMenu');
    toggle.addEventListener('click', function() {
      menu.classList.toggle('active');
    });
  });
</script>
