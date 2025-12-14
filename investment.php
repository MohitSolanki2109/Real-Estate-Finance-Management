<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Investment Services - Aditya Reality & Investment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

  <!-- ✅ Bootstrap CSS -->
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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* Optimized Background - Reduced complexity */
    @media (min-width: 769px) {
      body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
          radial-gradient(circle at 30% 20%, rgba(255,255,255,0.08) 0%, transparent 50%),
          radial-gradient(circle at 70% 80%, rgba(255,255,255,0.08) 0%, transparent 50%);
        animation: backgroundFloat 25s ease-in-out infinite;
        z-index: -2;
      }
    }
    
    @keyframes backgroundFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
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
      transition: opacity 0.3s ease;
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
    
    /* Header Enhancement - Optimized */
    header {
      background: rgba(34, 34, 34, 0.95) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: all 0.2s ease;
    }
    
    header.scrolled {
      background: rgba(34, 34, 34, 0.98) !important;
      box-shadow: 0 6px 25px rgba(0,0,0,0.3);
    }
    
    .navbar-brand {

      -webkit-background-clip: text;
      -webkit-text-fill-color: white;
      background-clip: text;
      transition: transform 0.2s ease;
    }
    
    .navbar-brand:hover {
      transform: scale(1.03);
    }
    
    .navbar-nav a {
      position: relative;
      transition: all 0.2s ease;
      color: white !important;
      text-decoration: none !important;
      padding: 8px 16px !important;
      border-radius: 20px;
      margin: 0 5px;
    }
    
    .navbar-nav a:hover {
      background: linear-gradient(45deg, #667eea, #764ba2);
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    /* Hero Section - Simplified */
    .hero {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      position: relative;
      min-height: 280px;
    }
    
    .hero h1 {
      animation: fadeInUp 0.8s ease 0.2s both;
    }
    
    .hero p {
      animation: fadeInUp 0.8s ease 0.4s both;
    }
    
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Partners Section */
    .bg-light {
      background: rgba(255,255,255,0.95) !important;
      position: relative;
    }
    
    /* Partner Logos - Optimized Animation */
    .partner-logo {
      transition: all 0.3s ease;
      filter: grayscale(100%);
      opacity: 0.7;
      animation: logoFadeIn 0.6s ease both;
    }
    
    .partner-logo:hover {
      transform: scale(1.1);
      filter: grayscale(0%);
      opacity: 1;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    
    @keyframes logoFadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 0.7; transform: translateY(0); }
    }
    
    /* Staggered logo animations - Reduced delays */
    .col-6:nth-child(1) .partner-logo { animation-delay: 0.05s; }
    .col-6:nth-child(2) .partner-logo { animation-delay: 0.1s; }
    .col-6:nth-child(3) .partner-logo { animation-delay: 0.15s; }
    .col-6:nth-child(4) .partner-logo { animation-delay: 0.2s; }
    .col-6:nth-child(5) .partner-logo { animation-delay: 0.25s; }
    .col-6:nth-child(6) .partner-logo { animation-delay: 0.3s; }
    .col-6:nth-child(7) .partner-logo { animation-delay: 0.35s; }
    .col-6:nth-child(8) .partner-logo { animation-delay: 0.4s; }
    .col-6:nth-child(9) .partner-logo { animation-delay: 0.45s; }
    .col-6:nth-child(10) .partner-logo { animation-delay: 0.5s; }
    .col-6:nth-child(11) .partner-logo { animation-delay: 0.55s; }
    .col-6:nth-child(12) .partner-logo { animation-delay: 0.6s; }
    .col-6:nth-child(13) .partner-logo { animation-delay: 0.65s; }
    .col-6:nth-child(14) .partner-logo { animation-delay: 0.7s; }
    
    /* Services Section with Progress Bars */
    .services {
      background: transparent;
      position: relative;
    }
    
    .services-header {
      -webkit-background-clip: text;
      -webkit-text-fill-color: white;
      background-clip: text;
      position: relative;
      margin-bottom: 40px;
    }
    
    .services-header::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      border-radius: 2px;
      animation: underlineExpand 1s ease 0.5s both;
    }
    
    @keyframes underlineExpand {
      from { width: 0; }
      to { width: 80px; }
    }
    
    /* Enhanced Service Cards with Progress */
    .service-card {
      background: rgba(255,255,255,0.95);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border: 1px solid rgba(255,255,255,0.3);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      animation: serviceCardSlideIn 0.6s ease both;
      transform: translate3d(0, 0, 0);
    }
    
    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    @keyframes serviceCardSlideIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Staggered service card animations */
    .services .col-12:nth-child(2) .service-card { animation-delay: 0.1s; }
    .services .col-12:nth-child(3) .service-card { animation-delay: 0.2s; }
    .services .col-12:nth-child(4) .service-card { animation-delay: 0.3s; }
    .services .col-12:nth-child(5) .service-card { animation-delay: 0.4s; }
    
    .service-card h3 {
      background: linear-gradient(45deg, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 15px;
    }
    
    /* Service Progress Bars */
    .service-progress {
      margin-top: 20px;
    }
    
    .progress-item {
      margin-bottom: 12px;
    }
    
    .progress-label {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
      font-size: 14px;
      font-weight: 500;
    }
    
    .progress-bar-container {
      height: 6px;
      background: rgba(102, 126, 234, 0.1);
      border-radius: 3px;
      overflow: hidden;
    }
    
    .progress-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, #667eea, #764ba2);
      border-radius: 3px;
      transition: width 2s ease;
      width: 0%;
    }
    
    /* Call to Action Section - Simplified */
    .cta-section {
      background: linear-gradient(135deg, rgba(0,0,0,0.9), rgba(0,0,0,0.7)) !important;
      position: relative;
    }
    
    .cta-section h2 {
      animation: fadeInScale 0.8s ease 0.2s both;
    }
    
    .cta-section p {
      animation: fadeInScale 0.8s ease 0.4s both;
    }
    
    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
    
    .cta-section .btn {
      background: linear-gradient(45deg, #ff6b6b, #ee5a24);
      border: none;
      transition: all 0.3s ease;
      border-radius: 25px;
      padding: 12px 30px;
      animation: buttonBounceIn 0.8s ease 0.6s both;
    }
    
    .cta-section .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }
    
    @keyframes buttonBounceIn {
      0% { opacity: 0; transform: scale(0.8); }
      100% { opacity: 1; transform: scale(1); }
    }
    
    /* Footer Enhancement */
    footer {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
      position: relative;
    }
    
    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
      animation: gradientShift 3s ease-in-out;
    }
    
    @keyframes gradientShift {
      0%, 100% { transform: translateX(-100%); }
      50% { transform: translateX(100%); }
    }
    
    footer h3, footer h4 {
      animation: fadeInUp 0.6s ease both;
    }
    
    footer a {
      transition: all 0.2s ease;
    }
    
    footer a:hover {
      color: #667eea !important;
      transform: translateX(3px);
    }
    
    /* Progress Bar */
    .progress-bar-scroll {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      z-index: 9998;
      transition: width 0.1s ease;
    }
    
    /* Optimized Floating Stats */
    .floating-stats {
      position: fixed;
      top: 50%;
      right: 20px;
      transform: translateY(-50%);
      z-index: 1000;
    }
    
    .stat-bubble {
      background: rgba(255,255,255,0.9);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      transition: all 0.2s ease;
      font-size: 12px;
    }
    
    .stat-bubble:hover {
      transform: scale(1.05);
      background: rgba(102, 126, 234, 0.9);
      color: white;
    }
    
    /* Minimal Particles - Only on desktop */
    @media (min-width: 1024px) {
      .floating-particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
      }
      
      .particle {
        position: absolute;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: floatParticles 20s linear infinite;
      }
      
      @keyframes floatParticles {
        0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
      }
    }
    
    /* Scroll Animations */
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }
    
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Mobile Optimization */
    @media (max-width: 768px) {
      .floating-stats,
      .floating-particles,
      body::before {
        display: none !important;
      }
      
      .hero h1 {
        font-size: 1.8rem;
      }
      
      .service-card {
        margin-bottom: 20px;
      }
      
      * {
        animation-duration: 0.3s !important;
        transition-duration: 0.3s !important;
      }
    }
  </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-content">
    <div class="spinner"></div>
    <h5>Loading Investment Services</h5>
  </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar-scroll" id="progressBar"></div>

<!-- Minimal Particles -->
<div class="floating-particles" id="particles"></div>

<!-- Floating Stats -->
<div class="floating-stats">
  <div class="stat-bubble" title="Investment Partners">
    <div>🏦</div>
  </div>
  <div class="stat-bubble" title="Services">
    <div>📈</div>
  </div>
  <div class="stat-bubble" title="Growth">
    <div>💰</div>
  </div>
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
<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-5 text-white">
  <div class="container">
    <h1 class="display-5 fw-bold">Investment & Wealth Management</h1>
    <p class="lead">Smart strategies for your financial growth and long-term security.</p>
  </div>
</section>

<!-- Investment Partners -->
<section class="py-5 bg-light fade-in">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Our Trusted Investment Partners</h2>
    <div class="row g-4">
      <?php 
      $partners = ["hdfc_logo.png","sbi_logo.png","icici_logo.png","uti_logo.png","ab_logo.png","nippon_logo.png","sundaram_logo.png","bandhan_logo.png","bajaj_logo.png","kotak_logo.png","lic_logo.png","tata_logo.png","ma_logo.png","iifl_logo.png"];
      foreach($partners as $logo){
          echo '<div class="col-6 col-md-3 d-flex justify-content-center align-items-center"><img src="image/'.$logo.'" class="img-fluid partner-logo" style="max-height:100px;" alt=""></div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Investment Services -->
<section class="services text-center py-5 fade-in">
  <div class="container">
    <h2 class="mb-4 fw-bold services-header text-white">Our Investment Services</h2>
    <div class="row g-4">
      <div class="col-12 col-md-6">
        <div class="service-card p-4 h-100">
          <h3>Mutual Fund Advisory</h3>
          <p>Tailored mutual fund portfolio building with SIP, ELSS, and index funds to match your goals.</p>
          <div class="service-progress">
            <div class="progress-item">
              <div class="progress-label">
                <span>Portfolio Growth</span>
                <span>95%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="95"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-label">
                <span>Client Satisfaction</span>
                <span>92%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="92"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="service-card p-4 h-100">
          <h3>Tax & Retirement Planning</h3>
          <p>Maximize tax savings while planning for long-term financial security and retirement needs.</p>
          <div class="service-progress">
            <div class="progress-item">
              <div class="progress-label">
                <span>Tax Optimization</span>
                <span>88%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="88"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-label">
                <span>Retirement Goals Met</span>
                <span>90%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="90"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="service-card p-4 h-100">
          <h3>Wealth Management</h3>
          <p>Comprehensive financial strategies for high-net-worth individuals and families.</p>
          <div class="service-progress">
            <div class="progress-item">
              <div class="progress-label">
                <span>Wealth Growth</span>
                <span>93%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="93"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-label">
                <span>Risk Management</span>
                <span>96%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="96"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="service-card p-4 h-100">
          <h3>SIP & Goal-Based Planning</h3>
          <p>Invest in systematic plans designed for children's education, marriage, and future goals.</p>
          <div class="service-progress">
            <div class="progress-item">
              <div class="progress-label">
                <span>Goal Achievement</span>
                <span>91%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="91"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-label">
                <span>SIP Success Rate</span>
                <span>94%</span>
              </div>
              <div class="progress-bar-container">
                <div class="progress-bar-fill" data-width="94"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="cta-section text-center py-5 text-white fade-in">
  <div class="container">
    <h2 class="fw-bold">Start Your Investment Journey Today</h2>
    <p class="mb-4">Join hundreds of clients who trust us with their financial planning and wealth management.</p>
    <a href="add_client.php" class="btn btn-light btn-lg">Become a Client</a>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5 fade-in">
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

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Performance optimized JavaScript with throttling
let ticking = false;

// Page Loading Animation
window.addEventListener('load', function() {
  setTimeout(function() {
    document.getElementById('pageLoader').style.opacity = '0';
    setTimeout(function() {
      document.getElementById('pageLoader').style.display = 'none';
    }, 300);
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

// Optimized particles - reduced count and complexity
function createParticles() {
  if (window.innerWidth < 1024) return; // Don't create on mobile/tablet
  
  const particlesContainer = document.getElementById('particles');
  if (!particlesContainer) return;
  
  setInterval(function() {
    if (document.querySelectorAll('.particle').length < 3) { // Reduced from 8 to 3
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = Math.random() * 100 + '%';
      particle.style.width = Math.random() * 8 + 6 + 'px';
      particle.style.height = particle.style.width;
      particle.style.animationDelay = Math.random() * 5 + 's';
      particle.style.animationDuration = (Math.random() * 15 + 15) + 's';
      
      particlesContainer.appendChild(particle);
      
      setTimeout(function() {
        if (particle.parentNode) {
          particle.parentNode.removeChild(particle);
        }
      }, 25000);
    }
  }, 8000); // Increased interval from 2500ms to 8000ms
}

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

// Enhanced service progress bars
function animateProgressBars() {
  const progressBars = document.querySelectorAll('.progress-bar-fill');
  progressBars.forEach(function(bar, index) {
    const targetWidth = bar.getAttribute('data-width');
    setTimeout(function() {
      bar.style.width = targetWidth + '%';
    }, index * 200);
  });
}

// Service cards interaction
document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth >= 1024) {
    createParticles();
  }
  
  // Enhanced partner logo interactions
  const partnerLogos = document.querySelectorAll('.partner-logo');
  partnerLogos.forEach(function(logo) {
    logo.addEventListener('mouseenter', function() {
      this.style.transform = 'scale(1.1)';
      this.style.filter = 'grayscale(0%)';
      this.style.opacity = '1';
    });
    
    logo.addEventListener('mouseleave', function() {
      this.style.transform = 'scale(1)';
      this.style.filter = 'grayscale(100%)';
      this.style.opacity = '0.7';
    });
  });
  
  // Service card interactions
  const serviceCards = document.querySelectorAll('.service-card');
  serviceCards.forEach(function(card) {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-8px)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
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
});

// Intersection Observer for better performance
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const sectionObserver = new IntersectionObserver(function(entries) {
  entries.forEach(function(entry) {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      
      // Trigger progress bars when services section is visible
      if (entry.target.classList.contains('services')) {
        setTimeout(animateProgressBars, 500);
      }
    }
  });
}, observerOptions);

// Observe all fade-in elements
document.querySelectorAll('.fade-in').forEach(function(el) {
  sectionObserver.observe(el);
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

// Initialize on page load
window.addEventListener('load', function() {
  handleScrollAnimations();
  
  // Trigger progress bars for visible service sections
  const servicesSection = document.querySelector('.services');
  if (servicesSection && isElementInViewport(servicesSection)) {
    setTimeout(animateProgressBars, 1000);
  }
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
    // Disable animations on slow connections
    document.documentElement.style.setProperty('--animation-duration', '0.1s');
    const particles = document.getElementById('particles');
    if (particles) particles.style.display = 'none';
  }
}
</script>

<style>
/* Additional optimized animations */
@keyframes logoClick {
  0% { transform: scale(1.1); }
  50% { transform: scale(1.15); }
  100% { transform: scale(1.1); }
}

/* Keyboard navigation focus styles */
.keyboard-navigation *:focus {
  outline: 2px solid #667eea;
  outline-offset: 2px;
}

/* Progress bar animations */
.progress-bar-fill {
  position: relative;
}

.progress-bar-fill::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 30px;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
  animation: progressShimmer 2s ease-in-out infinite;
}

@keyframes progressShimmer {
  0% { transform: translateX(-30px); }
  100% { transform: translateX(200px); }
}

/* Service card hover effects */
.service-card {
  position: relative;
}

.service-card::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
  opacity: 0;
  transition: opacity 0.3s ease;
  border-radius: 20px;
}

.service-card:hover::after {
  opacity: 1;
}

/* Enhanced responsive design */
@media (max-width: 576px) {
  .hero h1 {
    font-size: 1.6rem;
  }
  
  .service-card {
    padding: 15px;
  }
  
  .progress-label {
    font-size: 12px;
  }
  
  .stat-bubble {
    width: 40px;
    height: 40px;
    font-size: 10px;
  }
}

/* Reduce motion for users who prefer it */
@media (prefers-reduced-motion: reduce) {
  .floating-particles,
  .particle,
  body::before {
    display: none !important;
  }
  
  .progress-bar-fill::after {
    animation: none !important;
  }
}
</style>

</body>
</html>