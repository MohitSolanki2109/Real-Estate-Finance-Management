<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Aditya Reality & Investment</title>
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    /* Enhanced Animations & Interactivity */
    * {
      scroll-behavior: smooth;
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
      transition: opacity 0.5s ease;
    }
    
    .loader-content {
      text-align: center;
      color: white;
    }
    
    .spinner {
      width: 50px;
      height: 50px;
      border: 4px solid rgba(255,255,255,0.3);
      border-top: 4px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 20px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Header Animations */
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
      min-height: 100vh;
      position: relative;
      overflow: hidden;
    }
    
    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,800 1000,1000"/></svg>');
      animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    
    .hero-content {
      position: relative;
      z-index: 2;
      animation: fadeInUp 1s ease;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .hero h1 {
      animation: slideInLeft 1s ease 0.3s both;
    }
    
    .hero p {
      animation: slideInRight 1s ease 0.6s both;
    }
    
    .hero .btn {
      animation: bounceIn 1s ease 0.9s both;
      background: linear-gradient(45deg, #ff6b6b, #ee5a24);
      border: none;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .hero .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
    }
    
    .hero .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.6s;
    }
    
    .hero .btn:hover::before {
      left: 100%;
    }
    
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-100px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(100px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes bounceIn {
      0% { opacity: 0; transform: scale(0.3); }
      50% { transform: scale(1.05); }
      70% { transform: scale(0.9); }
      100% { opacity: 1; transform: scale(1); }
    }
    
    /* Scroll Animations */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }
    
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    .slide-in-left {
      opacity: 0;
      transform: translateX(-50px);
      transition: all 0.8s ease;
    }
    
    .slide-in-left.visible {
      opacity: 1;
      transform: translateX(0);
    }
    
    .slide-in-right {
      opacity: 0;
      transform: translateX(50px);
      transition: all 0.8s ease;
    }
    
    .slide-in-right.visible {
      opacity: 1;
      transform: translateX(0);
    }
    
    /* Partner Logos Animation */
    .partner-logo {
      transition: all 0.3s ease;
      filter: grayscale(100%);
      opacity: 0.7;
    }
    
    .partner-logo:hover {
      transform: scale(1.1) rotateY(10deg);
      filter: grayscale(0%);
      opacity: 1;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    /* Project Images */
    .project-img {
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      border-radius: 15px !important;
    }
    
    .project-img:hover {
      transform: scale(1.03);
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }
    
    .project-img::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .project-img:hover::before {
      opacity: 1;
    }
    
    /* Team Cards */
    .team-card {
      transition: all 0.4s ease;
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      color: white;
      border: none !important;
      border-radius: 20px;
      transform: translateY(0);
    }
    
    .team-card:hover {
      transform: translateY(-10px) rotateX(5deg);
      box-shadow: 0 20px 50px rgba(240, 147, 251, 0.4);
    }
    
    /* Services Section */
    .service-card {
      transition: all 0.4s ease;
      background: white;
      border: none;
      border-radius: 20px;
      position: relative;
      overflow: hidden;
    }
    
    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      transition: all 0.4s ease;
      z-index: -1;
    }
    
    .service-card:hover::before {
      left: 0;
    }
    
    .service-card:hover {
      color: white !important;
      transform: translateY(-10px);
      box-shadow: 0 25px 50px rgba(102, 126, 234, 0.3);
    }
    
    /* Footer Animations */
    footer {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    }
    
    footer a {
      transition: all 0.3s ease;
      position: relative;
    }
    
    footer a:hover {
      color: #667eea !important;
      transform: translateX(5px);
    }
    
    /* Floating Action Button */
    .floating-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      animation: pulse 2s infinite;
    }
    
    .floating-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.6);
    }
    
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); }
      70% { box-shadow: 0 0 0 10px rgba(102, 126, 234, 0); }
      100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
    }
    
    /* Progress Bar */
    .progress-bar {
      position: fixed;
      top: 0;
      left: 0;
      height: 4px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      z-index: 9998;
      transition: width 0.1s ease;
    }
    
    /* Responsive Improvements */
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      
      .floating-btn {
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
      }
    }
  </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-content">
    <div class="spinner"></div>
    <h4>Loading Aditya Reality & Investment</h4>
  </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Header -->
<header class="shadow-sm" style="background: #222;" id="navbar">
  <div class="container-sm">
    <nav class="navbar navbar-expand-lg navbar-dark">
      <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
      <a class="navbar-brand fw-bold fs-5 text-white" href="#">Aditya Reality & Investment</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end text-white" id="navbarNav">
        <ul class="navbar-nav gap-2 text-white">
          <li class="nav-item"><a href="index.php">Home</a></li>
          <li class="nav-item"><a href="#about">About</a></li>
          <li class="nav-item"><a href="#myservice">Services</a></li>
          <li class="nav-item"><a href="contact.php" target="_blank">Contact</a></li>
          <li class="nav-item"><a href="login.php" target="_blank">Login</a></li>
          <li class="nav-item"><a href="signup.php" target="_blank">Sign Up</a></li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<!-- Hero -->
<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-5 text-white">
  <div class="container hero-content">
    <h1 class="display-5 fw-bold">Your Trusted Partner in Investment & Real Estate Success</h1>
    <p class="lead">Helping you make smart Investment decisions and property investments.</p>
    <a class="btn btn-light btn-lg mt-4" href="add_client.php" target="_blank">Become a Client</a>
  </div>
</section>

<!-- About -->
<section class="about py-5 bg-light" id="about">
  <div class="container text-center py-5">
    <img src="image/ar_logo.png" alt="Aditya Reality Logo" class="img-fluid mb-3 fade-in" style="max-height:100px;">
    <h2 class="fw-bold fade-in">Welcome to Aditya Reality & Investment</h2>
    <p class="text-muted fs-5 fade-in">
      Your trusted partner in real estate and Investment planning. With 10+ years of industry experience, 
      we specialize in personalized investment strategies, mutual funds, and property consulting that 
      deliver long-term value to our clients.
    </p>

    <hr class="my-5 fade-in">
<!-- Services -->
<section class="servicestext-left py-5" id="myservice">
  <div class="container py-5">
    <h2 class="mb-4 fade-in">Our Services</h2>
    <div class="row g-4">
      <div class="col-12 col-md-6 slide-in-left">
        <a href="Investment.php" class="card p-4 text-decoration-none text-dark h-100 service-card" target="_blank">
          <h3>Investment & Wealth Management</h3>
          <p>Expert guidance in Mutual Funds, Tax Planning, Wealth Management, SIPs, and retirement planning.</p>
        </a>
      </div>
      <div class="col-12 col-md-6 slide-in-right">
        <a href="real_state.php" class="card p-4 text-decoration-none text-dark h-100 service-card" target="_blank">
          <h3>Property Consulting & Solutions</h3>
          <p>Property buying & selling, land acquisition, project consulting, and investment opportunities.</p>
        </a>
      </div>
    </div>
  </div>
</section>
    <hr class="my-5 fade-in">
    <!-- Partners Section -->
    <h3 class="mb-4 fade-in">Our Trusted Investment Partners</h3>
    <div class="row g-4">
      <?php 
      $partners = ["hdfc_logo.png","sbi_logo.png","icici_logo.png","uti_logo.png","ab_logo.png","nippon_logo.png","sundaram_logo.png","bandhan_logo.png","bajaj_logo.png","kotak_logo.png","lic_logo.png","tata_logo.png","ma_logo.png","iifl_logo.png"];
      foreach($partners as $logo){
          echo '<div class="col-6 col-md-3 d-flex justify-content-center align-items-center fade-in"><img src="image/'.$logo.'" class="img-fluid partner-logo" style="max-height:100px;" alt=""></div>';
      }
      ?>
    </div>
    <hr class="my-5 fade-in">
    <h3 class="mt-5 mb-4 fade-in">Our Real Estate Partner</h3>
    <div class="row g-4">
      <div class="col-6 col-md-3 mx-auto fade-in"><img src="image/jd.png" class="img-fluid partner-logo" style="max-height:100px;" alt="Builder Partner"></div>
    </div>

    <h3 class="mt-5 mb-4 fade-in">Our Real Estate Projects</h3>
    <div class="row g-4">
      <div class="col-12 col-md-6 slide-in-left"><img src="image/balaji_upvan.png" class="img-fluid project-img rounded shadow-sm" alt="Balaji Upvan"></div>
      <div class="col-12 col-md-6 slide-in-right"><img src="image/dream_city.png" class="img-fluid project-img rounded shadow-sm" alt="Balaji Dream City"></div>
    </div>

    <hr class="my-5 fade-in">
    <!-- Team Section -->
    <h3 class="fade-in">Partner Details</h3>
    <div class="d-flex flex-nowrap overflow-auto gap-3 py-3">
      <div class="card p-3 flex-shrink-0 team-card" style="min-width:200px;">
        <h5>Rajesh Dave</h5>
        <p>📞 +91 X8X8253511</p>
      </div>
      <div class="card p-3 flex-shrink-0 team-card" style="min-width:200px;">
        <h5>Dilip Joshi</h5>
        <p>📞 +91 X426X81207</p>
      </div>
      <div class="card p-3 flex-shrink-0 team-card" style="min-width:200px;">
        <h5>Bipin Joshi</h5>
        <p>📞 +91 X42772X320</p>
      </div>
      <div class="card p-3 flex-shrink-0 team-card" style="min-width:200px;">
        <h5>Rajendra Joshi</h5>
        <p>📞 +91 X3764X3763</p>
      </div>
    </div>

    <hr class="my-5 fade-in">

    <!-- Office Location -->
    <h3 class="fade-in">Our Offices</h3>
    <div class="mt-3 fade-in">
      <p><strong>Office:</strong> 244, Second Floor  _________________ Rajputpara main road, Rajkot , Gujarat - 360001</p>
      <p><strong>Branch:</strong> Bhavnagar, Kutchh, Junagadh, Bagodra</p>
      <p><strong>Email:</strong> rajeshdavexxxx@gmail.com</p>
      <p><strong>Support:</strong> +91 884X651086, 86200X3577</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5">
  <div class="container">
    <div class="row g-4">
      <!-- Company Info -->
      <div class="col-12 col-md-3 fade-in">
        <h3>Aditya Reality & Investment</h3>
        <p>Your trusted partner in Investment and real estate planning.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-6 col-md-2 fade-in">
        <h4>Quick Links</h4>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#about" class="text-white text-decoration-none">About</a></li>
          <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-12 col-md-4 fade-in">
        <h4>Contact Us</h4>
        <p>📍 244, Second Floor  _________________ Rajputpara main road, Rajkot , Gujarat - 360001</p>
        <p>📞 <a href="tel:+91X8X8253511" class="text-white">+91 X8X8253511</a></p>
        <p>✉️ <a href="mailto:rajeshdavexxxx@gmail.com" class="text-white">rajeshdavexxxx@gmail.com</a></p>
      </div>

      <!-- Social Media -->
      <div class="col-6 col-md-3 fade-in">
        <h4>Follow Us</h4>
        <a href="#" class="d-block text-white text-decoration-none mb-2">Facebook</a>
        <a href="#" class="d-block text-white text-decoration-none mb-2">Instagram</a>
        <a href="https://www.linkedin.com/in/mohit-solanki-794521306?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" class="d-block text-white text-decoration-none">LinkedIn</a>
      </div>
    </div>

    <hr class="border-light my-4">

    <div class="text-center fade-in">
      <p>© <?php echo date("Y"); ?> Aditya Reality & Investment. All Rights Reserved. | Designed & Developed by Mohit Solanki</p>
    </div>
  </div>
</footer>

<!-- Floating Action Button -->
<a href="#" class="floating-btn text-white text-decoration-none" id="scrollToTop">
  <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
    <path d="M7 14l5-5 5 5z"/>
  </svg>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Page Loading Animation
window.addEventListener('load', function() {
  setTimeout(function() {
    document.getElementById('pageLoader').style.opacity = '0';
    setTimeout(function() {
      document.getElementById('pageLoader').style.display = 'none';
    }, 500);
  }, 1000);
});

// Progress Bar
window.addEventListener('scroll', function() {
  const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
  document.getElementById('progressBar').style.width = scrolled + '%';
});

// Header Scroll Effect
window.addEventListener('scroll', function() {
  const header = document.getElementById('navbar');
  if (window.scrollY > 50) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});

// Scroll Animations
function isElementInViewport(el) {
  const rect = el.getBoundingClientRect();
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}

function handleScrollAnimations() {
  const elements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right');
  elements.forEach(function(el) {
    if (isElementInViewport(el)) {
      el.classList.add('visible');
    }
  });
}

// Enhanced scroll detection
function isElementPartiallyInViewport(el) {
  const rect = el.getBoundingClientRect();
  const windowHeight = window.innerHeight || document.documentElement.clientHeight;
  return rect.top < windowHeight && rect.bottom > 0;
}

function betterHandleScrollAnimations() {
  const elements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right');
  elements.forEach(function(el) {
    if (isElementPartiallyInViewport(el) && !el.classList.contains('visible')) {
      el.classList.add('visible');
    }
  });
}

// Scroll to Top Button
document.getElementById('scrollToTop').addEventListener('click', function(e) {
  e.preventDefault();
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

// Team Cards Scroll Animation
function animateTeamCards() {
  const teamCards = document.querySelectorAll('.team-card');
  teamCards.forEach(function(card, index) {
    setTimeout(function() {
      card.style.opacity = '1';
      card.style.transform = 'translateY(0)';
    }, index * 200);
  });
}

// Initialize animations on scroll
window.addEventListener('scroll', betterHandleScrollAnimations);
window.addEventListener('load', betterHandleScrollAnimations);

// Smooth scrolling for navigation links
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

// Initialize team cards animation when they come into view
const teamSection = document.querySelector('.team-card').closest('section');
const teamObserver = new IntersectionObserver(function(entries) {
  entries.forEach(function(entry) {
    if (entry.isIntersecting) {
      animateTeamCards();
      teamObserver.unobserve(entry.target);
    }
  });
});

if (teamSection) {
  teamObserver.observe(teamSection);
}

// Add hover effects to service cards
document.querySelectorAll('.service-card').forEach(function(card) {
  card.addEventListener('mouseenter', function() {
    this.style.transform = 'translateY(-10px) scale(1.02)';
  });
  
  card.addEventListener('mouseleave', function() {
    this.style.transform = 'translateY(0) scale(1)';
  });
});

// Partner logos - removed moving animation on scroll

// Initialize all animations on page load
document.addEventListener('DOMContentLoaded', function() {
  // Set initial states for team cards
  document.querySelectorAll('.team-card').forEach(function(card) {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
  });
  
  // Trigger scroll animations
  betterHandleScrollAnimations();
});
</script>

</body>
</html>
