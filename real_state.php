<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Real Estate Services - Aditya Reality & Investment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">

  <style>
    /* Performance Optimization */
    * {
      scroll-behavior: smooth;
      transform: translate3d(0, 0, 0);
      will-change: auto;
    }
    
    /* Disable animations on low-end devices */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01s !important;
        transition-duration: 0.01s !important;
      }
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: white;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }
    
    /* Minimal background animation - only on desktop */
    @media (min-width: 769px) {
      body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
          radial-gradient(circle at 25% 75%, rgba(255,255,255,0.08) 0%, transparent 50%),
          radial-gradient(circle at 75% 25%, rgba(255,255,255,0.08) 0%, transparent 50%);
        animation: backgroundFloat 30s ease-in-out infinite;
        z-index: -2;
      }
    }
    
    @keyframes backgroundFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-25px); }
    }
    
    /* Loading Animation */
    .page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.4s ease-in-out;
    }
    
    .loader-content {
      text-align: center;
      color: white;
    }
    
    .spinner {
      width: 40px;
      height: 40px;
      border: 3px solid rgba(255,255,255,0.3);
      border-top: 3px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 15px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Header Animations */
    header {
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }
    
    header.scrolled {
      background: rgba(34, 34, 34, 0.95) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    
    .navbar-nav a {
      position: relative;
      transition: all 0.3s ease;
      text-decoration: none !important;
      color: white !important;
      padding: 8px 15px !important;
      border-radius: 25px;
      margin: 0 5px;
    }
    
    .navbar-nav a:hover {
      background: linear-gradient(45deg, #667eea, #764ba2);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .navbar-brand {
      transition: all 0.3s ease;
    }
    
    .navbar-brand:hover {
      transform: scale(1.05);
      text-shadow: 0 0 20px rgba(255,255,255,0.5);
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 40vh;
      position: relative;
    }
    
    .hero h1, .hero p {
      color: #fff !important;
    }
    
    .hero h1 {
      animation: fadeInUp 0.8s ease-in-out 0.2s both;
    }
    
    .hero p {
      animation: fadeInUp 0.8s ease-in-out 0.4s both;
    }
    
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Progress Bar */
    .progress-bar-scroll {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      z-index: 9998;
      transition: width 0.2s ease-in-out;
    }

    /* Content Sections */
    .content-section {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      margin: 30px 0;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border: 1px solid rgba(255,255,255,0.3);
      animation: fadeInScale 0.6s ease-in-out both;
    }
    
    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.95) translateY(20px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Section Headers */
    .section-header {
      background: linear-gradient(45deg, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      position: relative;
      margin-bottom: 25px;
      text-align: center;
    }
    
    .section-header::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      border-radius: 2px;
      animation: underlineExpand 0.8s ease-in-out 0.3s both;
    }
    
    @keyframes underlineExpand {
      from { width: 0; }
      to { width: 60px; }
    }

    /* Partner Section */
    .partner-container {
      background: rgba(255,255,255,0.98);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 30px 20px 40px rgba(0,0,0,0.1);
      text-align: center;
      animation: slideInLeft 0.8s ease-in-out both;
    }
    
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .partner-logo {
      transition: all 0.4s ease-in-out;
      filter: grayscale(50%);
      opacity: 0.8;
      border-radius: 15px;
      padding: 15px;
      background: rgba(255,255,255,0.9);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      cursor: pointer;
    }
    
    .partner-logo:hover {
      transform: scale(1.1) rotateY(5deg);
      filter: grayscale(0%);
      opacity: 1;
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    /* Project Gallery */
    .projects-container {
      background: rgba(255,255,255,0.98);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
      animation: slideInRight 0.8s ease-in-out both;
    }
    
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .project-card {
      position: relative;
      overflow: hidden;
      border-radius: 15px;
      transition: all 0.4s ease-in-out;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      animation: projectFadeIn 0.6s ease-in-out both;
      cursor: pointer;
    }
    
    .project-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    /* Staggered project animations */
    .project-card:nth-child(1) { animation-delay: 0.1s; }
    .project-card:nth-child(2) { animation-delay: 0.2s; }
    .project-card:nth-child(3) { animation-delay: 0.3s; }
    
    @keyframes projectFadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .project-card img {
      transition: all 0.4s ease-in-out;
      display: block;
      width: 100%;
      height: auto;
    }
    
    .project-card:hover img {
      transform: scale(1.05);
    }

    /* Project overlay effect */
    .project-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      opacity: 0;
      transition: opacity 0.4s ease-in-out;
      z-index: 1;
    }
    
    .project-card:hover::before {
      opacity: 1;
      transition: transform 0.4s ease-in-out;
    }

    /* Project info overlay */
    .project-info {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 20px;
      background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
      color: white;
      transform: translateY(100%);
      transition: transform 0.4s ease-in-out;
      z-index: 2;
    }
    
    .project-card:hover .project-info {
      transform: translateY(0);
    }

    /* Call to Action Section */
    .cta-section {
      background: linear-gradient(135deg, rgba(0,0,0,0.9), rgba(0,0,0,0.7)) !important;
      position: relative;
      animation: fadeInScale 0.8s ease-in-out 0.5s both;
    }
    
    .cta-section h2 {
      animation: fadeIn 0.8s ease-in-out 0.2s both;
    }
    
    .cta-section p {
      animation: fadeIn 0.8s ease-in-out 0.4s both;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    .cta-section .btn {
      background: linear-gradient(45deg, #ff6b6b, #ee5a24);
      border: none;
      transition: all 0.4s ease-in-out;
      border-radius: 25px;
      padding: 12px 30px;
      animation: buttonBounceIn 0.8s ease-in-out 0.6s both;
      cursor: pointer;
    }
    
    .cta-section .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(255, 107, 107, 0.4);
    }
    
    @keyframes buttonBounceIn {
      0% { opacity: 0; transform: scale(0.8); }
      100% { opacity: 1; transform: scale(1); }
    }

    /* Footer Enhancement */
    footer {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
      position: relative;
      animation: fadeInUp 0.8s ease-in-out both;
    }
    
    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
      animation: gradientShift 3s ease-in-out infinite;
    }
    


    footer h4, footer h3 {
      font-weight: 600;
      margin-bottom: 15px;
    }
    
    footer p, footer a {
      font-size: 0.9rem;
      transition: all 0.4s ease-in-out;
    }
    
    footer a:hover {
      color: #667eea !important;
      transform: translateX(3px);
    }

    /* Floating Stats */
    .floating-stats {
      position: fixed;
      bottom: 30px;
      right: 20px;
      z-index: 1000;
    }
    
    .stat-bubble {
      background: rgba(255,255,255,0.9);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      transition: all 0.4s ease-in-out;
      font-size: 18px;
      cursor: default;
    }
    
    .stat-bubble:hover {
      transform: scale(1.05);
      background: rgba(102, 126, 234, 0.9);
      color: white;
    }

    /* Scroll Animations */
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease-in-out;
    }
    
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Mobile Optimization */
    @media (max-width: 768px) {
      body::before,
      .floating-stats {
        display: none !important;
      }
      
      .hero {
        padding: 2rem 1rem;
        text-align: center;
      }
      
      .content-section,
      .partner-container,
      .projects-container {
        margin: 20px 10px;
        padding: 20px;
      }
      
      .navbar-nav {
        text-align: center;
        gap: 0.5rem;
      }
      
      .navbar-nav .nav-item a {
        display: block;
        padding: 0.5rem 0;
      }
      
      footer .col-md-3, footer .col-md-4, footer .col-md-2 {
        text-align: center;
      }
      
      footer .row > div {
        margin-bottom: 20px;
      }
      
      * {
        animation-duration: 0.4s !important;
        transition-duration: 0.4s !important;
      }
    }
  </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-content">
    <div class="spinner"></div>
    <h5>Loading Real Estate Services</h5>
  </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar-scroll" id="progressBar"></div>

<!-- Floating Stats -->
<div class="floating-stats">
  <div class="stat-bubble" title="Real Estate Partner">🏢</div>
  <div class="stat-bubble" title="Projects">🏗️</div>
  <div class="stat-bubble" title="Properties">🏘️</div>
</div>

<!-- Header -->
<header class="shadow-sm" id="navbar">
  <div class="container-sm">
    <nav class="navbar navbar-expand-lg navbar-dark">
      <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
      <a class="navbar-brand fw-bold fs-5 text-white" href="index.php">Aditya Reality & Investment</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-2">
          <li class="nav-item"><a href="index.php">Home</a></li>
          <li class="nav-item"><a href="index.php#about">About</a></li>
          <li class="nav-item"><a href="index.php#myservice">Services</a></li>
          <li class="nav-item"><a href="contact.php">Contact</a></li>
          <li class="nav-item"><a href="login.php">Login</a></li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<!-- Hero -->
<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-5">
  <div class="container">
    <h1 class="display-5 fw-bold">Property Consulting & Solutions</h1>
    <p class="lead">Unlocking better property opportunities for you.</p>
  </div>
</section>

<!-- Partners -->
<div class="container my-5">
  <div class="partner-container fade-in">
    <h3 class="section-header">Our Real Estate Partner</h3>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <img src="image/jd.png" class="img-fluid d-block mx-auto partner-logo" style="max-height:100px;" alt="Builder Partner">
      </div>
    </div>
  </div>
</div>

<!-- Projects -->
<div class="container my-5">
  <div class="projects-container fade-in">
    <h3 class="section-header">Our Real Estate Projects</h3>
    <div class="row g-4">
      <div class="col-12 col-md-6">
        <div class="project-card">
          <img src="image/balaji_upvan.png" class="img-fluid rounded shadow-sm w-100" alt="Balaji Upvan">
          <div class="project-info">
            <h5>Balaji Upvan</h5>
            <p>Premium residential development with modern amenities</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="project-card">
          <img src="image/dream_city.png" class="img-fluid rounded shadow-sm w-100" alt="Dream City">
          <div class="project-info">
            <h5>Dream City</h5>
            <p>Integrated township with world-class facilities</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<hr class="my-5">

<!-- Call to Action -->
<section class="cta-section text-center py-5 text-white fade-in">
  <div class="container">
    <h2 class="fw-bold">Start Your Investment Journey Today</h2>
    <p class="mb-4">Join hundreds of clients who trust us with their financial planning and wealth management.</p>
    <a href="add_client.php" class="btn btn-light btn-lg">Become a Client</a>
  </div>
</section>

<!-- Footer -->
<footer class="text-white py-5 fade-in">
  <div class="container">
    <div class="row g-4">
      <!-- Company Info -->
      <div class="col-12 col-md-3">
        <h3>Aditya Reality & Investment</h3>
        <p>Your trusted partner in Investment and real estate planning.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-6 col-md-2">
        <h4>Quick Links</h4>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
          <li><a href="index.php#about" class="text-white text-decoration-none">About</a></li>
          <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-12 col-md-4">
        <h4>Contact Us</h4>
        <p>📍 244, Second Floor  _________________ Rajputpara main road, Rajkot , Gujarat - 360001</p>
        <p>📞 <a href="tel:+91X8X8253511" class="text-white">+91 X8X8253511</a></p>
        <p>✉️ <a href="mailto:rajeshdavexxxx@gmail.com" class="text-white">rajeshdavexxxx@gmail.com</a></p>
      </div>

      <!-- Social Media -->
      <div class="col-6 col-md-3">
        <h4>Follow Us</h4>
        <a href="#" class="d-block text-white text-decoration-none mb-2">Facebook</a>
        <a href="#" class="d-block text-white text-decoration-none mb-2">Instagram</a>
        <a href="#" class="d-block text-white text-decoration-none">LinkedIn</a>
      </div>
    </div>

    <hr class="border-light my-4">

    <div class="text-center">
      <p>© <?php echo date("Y"); ?> Aditya Reality & Investment. All Rights Reserved. | Designed & Developed by Mohit Solanki</p>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Performance optimized JavaScript
let ticking = false;

// Page Loading Animation
window.addEventListener('load', function() {
  setTimeout(function() {
    document.getElementById('pageLoader').style.opacity = '0';
    setTimeout(function() {
      document.getElementById('pageLoader').style.display = 'none';
    }, 400);
  }, 800);
});

// Throttled scroll handler
function updateOnScroll() {
  // Progress bar
  const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
  document.getElementById('progressBar').style.width = scrolled + '%';
  
  // Header effect
  const header = document.getElementById('navbar');
  if (window.scrollY > 50) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
  
  // Scroll animations
  handleScrollAnimations();
  
  ticking = false;
}

window.addEventListener('scroll', function() {
  if (!ticking) {
    requestAnimationFrame(updateOnScroll);
    ticking = true;
  }
});

// Optimized scroll animations
function isElementInViewport(el) {
  const rect = el.getBoundingClientRect();
  return rect.top < window.innerHeight && rect.bottom > 0;
}

function handleScrollAnimations() {
  const elements = document.querySelectorAll('.fade-in:not(.visible)');
  elements.forEach(function(el) {
    if (isElementInViewport(el)) {
      el.classList.add('visible');
    }
  });
}

// Enhanced interactions
document.addEventListener('DOMContentLoaded', function() {
  // Partner logo interaction
  const partnerLogo = document.querySelector('.partner-logo');
  if (partnerLogo) {
    partnerLogo.addEventListener('mouseenter', function() {
      this.style.transform = 'scale(1.1) rotateY(5deg)';
      this.style.filter = 'grayscale(0%)';
    });
    
    partnerLogo.addEventListener('mouseleave', function() {
      this.style.transform = 'scale(1) rotateY(0deg)';
      this.style.filter = 'grayscale(50%)';
    });
  }
  
  // Project cards interaction
  const projectCards = document.querySelectorAll('.project-card');
  projectCards.forEach(function(card) {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });
  
  // CTA Button enhancement
  const ctaButton = document.querySelector('.cta-section .btn');
  if (ctaButton) {
    ctaButton.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-2px)';
    });
    
    ctaButton.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
    });
  }
  
  // Floating stats interaction
  const statBubbles = document.querySelectorAll('.stat-bubble');
  statBubbles.forEach(function(bubble) {
    bubble.addEventListener('mouseenter', function() {
      this.style.transform = 'scale(1.05)';
    });
    
    bubble.addEventListener('mouseleave', function() {
      this.style.transform = 'scale(1)';
    });
  });
});

// Initialize on page load
window.addEventListener('load', function() {
  handleScrollAnimations();
});

// Smooth scrolling for navigation
document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// Keyboard navigation for accessibility
document.addEventListener('keydown', function(e) {
  if (e.key === 'Tab') {
    document.body.classList.add('keyboard-navigation');
  }
});

document.addEventListener('mousedown', function() {
  document.body.classList.remove('keyboard-navigation');
});

// Performance monitoring - disable heavy effects on slow devices
const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
if (connection) {
  if (connection.effectiveType === 'slow-2g' || connection.effectiveType === '2g') {
    document.documentElement.style.setProperty('--animation-duration', '0.1s');
    const background = document.querySelector('body::before');
    if (background) background.style.display = 'none';
  }
}
</script>

<style>
/* Keyboard navigation focus styles */
.keyboard-navigation *:focus {
  outline: 2px solid #667eea;
  outline-offset: 2px;
}

/* Additional responsive enhancements */
@media (max-width: 576px) {
  .hero h1 {
    font-size: 1.8rem;
  }
  
  .section-header {
    font-size: 1.5rem;
  }
  
  .project-info h5 {
    font-size: 1rem;
  }
  
  .project-info p {
    font-size: 0.9rem;
  }
}
</style>

</body>
</html>
