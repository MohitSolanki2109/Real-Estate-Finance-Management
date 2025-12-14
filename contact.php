<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <!-- ✅ EmailJS -->
    <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
    <script>
        (function(){
            emailjs.init("qdeh1ugCCWZyU9VtJ"); // Replace with your EmailJS public key
        })();
    </script>

    <style>
        /* Enhanced Animations & Interactivity */
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: backgroundFloat 15s ease-in-out infinite;
            z-index: -2;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(2deg); }
            66% { transform: translateY(15px) rotate(-1deg); }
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
        
        /* Header Enhancement */
        header {
            background: rgba(34, 34, 34, 0.95) !important;
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        header.scrolled {
            background: rgba(34, 34, 34, 0.98) !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.4);
        }
        
        .navbar-brand {
            transition: all 0.3s ease;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: white;
            background-clip: text;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.3));
        }
        
        .navbar-nav a {
            position: relative;
            transition: all 0.3s ease;
            padding: 8px 16px !important;
            border-radius: 25px;
            margin: 0 8px;
            color: white !important;
            text-decoration: none !important;
        }
        
        .navbar-nav a:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            min-height: 300px;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,700 1000,1000"/><polygon fill="rgba(255,255,255,0.05)" points="0,800 1000,600 1000,800"/></svg>');
            animation: heroWave 12s ease-in-out infinite;
        }
        
        @keyframes heroWave {
            0%, 100% { transform: translateX(0px) translateY(0px); }
            25% { transform: translateX(-20px) translateY(-10px); }
            50% { transform: translateX(20px) translateY(10px); }
            75% { transform: translateX(-10px) translateY(5px); }
        }
        
        .hero h1 {
            animation: slideInDown 1s ease 0.3s both;
            position: relative;
            z-index: 2;
        }
        
        .hero p {
            animation: slideInUp 1s ease 0.6s both;
            position: relative;
            z-index: 2;
        }
        
        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Breadcrumb Enhancement */
        .breadcrumb {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 15px 25px;
            animation: fadeInLeft 1s ease;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .breadcrumb a:hover {
            color: #764ba2;
            transform: translateX(5px);
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Form Container */
        .form-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.3);
            animation: scaleIn 1s ease;
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            animation: shimmer 3s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .form-container > * {
            position: relative;
            z-index: 1;
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9) translateY(40px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeIn 1s ease 0.3s both;
            position: relative;
        }
        
        .form-container h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: slideInWidth 1s ease 0.6s both;
        }
        
        @keyframes slideInWidth {
            from { width: 0; }
            to { width: 60px; }
        }
        
        .form-container p {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            animation: fadeIn 1s ease 0.5s both;
        }
        
        /* Form Fields */
        .form-field {
            position: relative;
            margin-bottom: 25px;
            animation: fadeInUp 0.6s ease both;
        }
        
        .form-field:nth-child(4) { animation-delay: 0.1s; }
        .form-field:nth-child(5) { animation-delay: 0.2s; }
        .form-field:nth-child(6) { animation-delay: 0.3s; }
        .form-field:nth-child(7) { animation-delay: 0.4s; }
        .form-field:nth-child(8) { animation-delay: 0.5s; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-control, textarea {
            border-radius: 15px;
            border: 2px solid #e0e6ed;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
            position: relative;
        }
        
        .form-control:focus, textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 10px 30px rgba(102, 126, 234, 0.15);
            transform: translateY(-3px);
            background: white;
            outline: none;
        }
        
        .form-control:hover, textarea:hover {
            border-color: #764ba2;
            transform: translateY(-2px);
        }
        
        /* Character counter for textarea */
        .char-counter {
            position: absolute;
            bottom: 10px;
            right: 15px;
            font-size: 12px;
            color: #999;
            transition: all 0.3s ease;
        }
        
        /* Submit Button */
        button[type="submit"] {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 15px;
            padding: 15px 30px;
            width: 100%;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            animation: fadeInUp 0.6s ease 0.6s both;
        }
        
        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }
        
        button[type="submit"]:hover::before {
            width: 400px;
            height: 400px;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        button[type="submit"]:active {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* Status Message */
        #status-msg {
            margin-top: 20px !important;
            padding: 15px;
            border-radius: 10px;
            transition: all 0.5s ease;
            font-weight: 500;
        }
        
        .success-msg {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 2px solid rgba(40, 167, 69, 0.3);
            animation: successPulse 0.5s ease;
        }
        
        .error-msg {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 2px solid rgba(220, 53, 69, 0.3);
            animation: errorShake 0.5s ease;
        }
        
        .sending-msg {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 2px solid rgba(255, 193, 7, 0.3);
            animation: sendingPulse 1s ease infinite;
        }
        
        @keyframes successPulse {
            0% { transform: scale(0.95); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        @keyframes sendingPulse {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 1; }
        }
        
        /* Footer Enhancement */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
            position: relative;
            overflow: hidden;
            margin-top: 50px;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            animation: gradientShift 4s ease-in-out infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
        }
        
        footer h3, footer h4 {
            animation: fadeInUp 0.8s ease both;
        }
        
        footer p, footer li {
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        footer a {
            transition: all 0.3s ease;
            position: relative;
        }
        
        footer a:hover {
            color: #667eea !important;
            transform: translateX(5px);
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
        
        /* Floating Elements */
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: floatShape 15s linear infinite;
        }
        
        @keyframes floatShape {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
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
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .form-container {
                margin: 30px 20px;
                padding: 25px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .form-control, textarea {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="spinner"></div>
        <h4>Loading Contact Page</h4>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Floating Shapes -->
<div class="floating-shapes" id="floatingShapes"></div>

<!-- ✅ Responsive Navbar -->
<header class="shadow-sm" id="navbar">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
            <a class="navbar-brand fw-bold" href="#">Aditya Reality & Investment</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item"><a href="index.php">Home</a></li>
                    <li class="nav-item"><a href="login.php">Login</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<!-- ✅ Hero Banner -->
<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-5 text-white">
    <h1 class="display-6 fw-bold">Contact Us</h1>
    <p class="lead">We're here to help you with your real estate & investment queries</p>
</section>

<!-- ✅ Breadcrumb -->
<nav class="container my-3" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contact</li>
    </ol>
</nav>

<!-- ✅ Contact Form -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="form-container">
                <h2>Get in Touch</h2>
                <p>Fill out the form below and we'll get back to you soon.</p>
                <form id="contact-form">
                    <div class="form-field">
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your Full Name" required>
                    </div>
                    <div class="form-field">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Your Email Address" required>
                    </div>
                    <div class="form-field">
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Your Phone Number">
                    </div>
                    <div class="form-field" style="position: relative;">
                        <textarea id="message" name="message" class="form-control" rows="5" placeholder="Your Message" required maxlength="500"></textarea>
                        <div class="char-counter" id="charCounter">0/500</div>
                    </div>
                    <div class="form-field">
                        <button type="submit">Send Message</button>
                    </div>
                </form>
                <p id="status-msg" class="text-center"></p>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Footer -->
<footer class="bg-dark text-white py-5 fade-in">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-3">
                <h3>Aditya Reality & Investment</h3>
                <p>Your trusted partner in Investment and real estate planning.</p>
            </div>
            <div class="col-6 col-md-2">
                <h4>Quick Links</h4>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="#about" class="text-white text-decoration-none">About</a></li>
           
                    <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4">
                <h4>Contact Us</h4>
                <p>📍 244, Second Floor  _________________ Rajputpara main road, Rajkot , Gujarat - 360001</p>
                <p>📞 <a href="tel:+91X8X8253511" class="text-white">+91 X8X8253511</a></p>
                <p>✉️ <a href="mailto:rajeshdavexxxx@gmail.com" class="text-white">rajeshdavexxxx@gmail.com</a></p>
            </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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

// Floating Shapes
function createFloatingShapes() {
    const shapesContainer = document.getElementById('floatingShapes');
    
    setInterval(function() {
        if (document.querySelectorAll('.floating-shape').length < 8) {
            const shape = document.createElement('div');
            shape.className = 'floating-shape';
            shape.style.left = Math.random() * 100 + '%';
            shape.style.width = Math.random() * 20 + 10 + 'px';
            shape.style.height = shape.style.width;
            shape.style.animationDelay = Math.random() * 5 + 's';
            shape.style.animationDuration = (Math.random() * 10 + 10) + 's';
            
            shapesContainer.appendChild(shape);
            
            setTimeout(function() {
                if (shape.parentNode) {
                    shape.parentNode.removeChild(shape);
                }
            }, 20000);
        }
    }, 2000);
}

// Character Counter for Textarea
document.getElementById('message').addEventListener('input', function() {
    const counter = document.getElementById('charCounter');
    const current = this.value.length;
    const max = this.getAttribute('maxlength');
    counter.textContent = current + '/' + max;
    
    if (current > max * 0.9) {
        counter.style.color = '#dc3545';
    } else if (current > max * 0.7) {
        counter.style.color = '#ffc107';
    } else {
        counter.style.color = '#999';
    }
});

// Form Field Animations and Validation
document.addEventListener('DOMContentLoaded', function() {
    createFloatingShapes();
    
    const formFields = document.querySelectorAll('.form-control, textarea');
    
    formFields.forEach(function(field) {
        // Focus animations
        field.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        field.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
        
        // Real-time validation
        field.addEventListener('input', function() {
            validateField(this);
        });
    });
});

// Field Validation Function
function validateField(field) {
    const fieldType = field.type || field.tagName.toLowerCase();
    let isValid = true;
    
    if (fieldType === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        isValid = emailRegex.test(field.value);
    } else if (fieldType === 'text' && field.name === 'phone') {
        const phoneRegex = /^[0-9+\-\s\(\)]{10,}$/;
        isValid = field.value === '' || phoneRegex.test(field.value);
    } else if (field.hasAttribute('required')) {
        isValid = field.value.trim() !== '';
    }
    
    // Update field appearance
    if (field.value === '') {
        field.style.borderColor = '#e0e6ed';
        field.style.boxShadow = 'none';
    } else if (isValid) {
        field.style.borderColor = '#28a745';
        field.style.boxShadow = '0 0 0 0.1rem rgba(40, 167, 69, 0.25)';
    } else {
        field.style.borderColor = '#dc3545';
        field.style.boxShadow = '0 0 0 0.1rem rgba(220, 53, 69, 0.25)';
    }
}

// Enhanced Form Submission with Animation
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const statusMsg = document.getElementById('status-msg');
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.textContent;
    
    // Button loading state
    submitBtn.textContent = 'Sending Message...';
    submitBtn.style.background = 'linear-gradient(45deg, #6c757d, #495057)';
    submitBtn.disabled = true;
    
    // Show sending message
    statusMsg.textContent = "Sending your message...";
    statusMsg.className = "text-center sending-msg";
    statusMsg.style.display = 'block';
    
    // ✅ EmailJS Script - EXACT SAME AS ORIGINAL
    emailjs.send("service_681hqch", "template_mf6zccc", {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        message: document.getElementById('message').value
    })
    .then(function() {
        // Success animation
        submitBtn.style.background = 'linear-gradient(45deg, #28a745, #20c997)';
        submitBtn.textContent = '✅ Message Sent!';
        
        statusMsg.style.color = "green";
        statusMsg.textContent = "Message sent successfully!";
        statusMsg.className = "text-center success-msg";
        
        // Form reset with animation
        setTimeout(function() {
            document.getElementById('contact-form').reset();
            resetFormStyles();
            document.getElementById('charCounter').textContent = '0/500';
            
            // Reset button
            submitBtn.textContent = originalBtnText;
            submitBtn.style.background = 'linear-gradient(45deg, #667eea, #764ba2)';
            submitBtn.disabled = false;
            
            // Hide message after delay
            setTimeout(function() {
                statusMsg.style.display = 'none';
            }, 3000);
        }, 2000);
        
    }, function(error) {
        // Error handling
        submitBtn.style.background = 'linear-gradient(45deg, #dc3545, #c82333)';
        submitBtn.textContent = '❌ Send Failed';
        
        statusMsg.style.color = "red";
        statusMsg.textContent = "Failed to send message. Please try again.";
        statusMsg.className = "text-center error-msg";
        
        // Reset button after delay
        setTimeout(function() {
            submitBtn.textContent = originalBtnText;
            submitBtn.style.background = 'linear-gradient(45deg, #667eea, #764ba2)';
            submitBtn.disabled = false;
        }, 3000);
    });
});

// Reset form field styles
function resetFormStyles() {
    const formFields = document.querySelectorAll('.form-control, textarea');
    formFields.forEach(function(field) {
        field.style.borderColor = '#e0e6ed';
        field.style.boxShadow = 'none';
    });
}

// Scroll animations
function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    return rect.top < window.innerHeight && rect.bottom > 0;
}

function handleScrollAnimations() {
    const elements = document.querySelectorAll('.fade-in');
    elements.forEach(function(el) {
        if (isElementInViewport(el) && !el.classList.contains('visible')) {
            el.classList.add('visible');
        }
    });
}

// Initialize scroll animations
window.addEventListener('scroll', handleScrollAnimations);
window.addEventListener('load', handleScrollAnimations);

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

// Keyboard navigation enhancement
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.type !== 'submit' && e.target.tagName !== 'TEXTAREA') {
        const form = e.target.closest('form');
        if (form) {
            const formElements = form.querySelectorAll('input, textarea, button');
            const currentIndex = Array.from(formElements).indexOf(e.target);
            
            if (currentIndex < formElements.length - 1) {
                formElements[currentIndex + 1].focus();
            }
        }
    }
});

// Add ripple effect to submit button
document.querySelector('button[type="submit"]').addEventListener('click', function(e) {
    if (!this.disabled) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(function() {
            ripple.remove();
        }, 600);
    }
});

// Form validation on submit
function validateForm() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();
    
    let isValid = true;
    let errorMessage = '';
    
    if (name.length < 2) {
        errorMessage = 'Please enter a valid name (at least 2 characters)';
        isValid = false;
    } else if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
        errorMessage = 'Please enter a valid email address';
        isValid = false;
    } else if (message.length < 10) {
        errorMessage = 'Please enter a message (at least 10 characters)';
        isValid = false;
    }
    
    if (!isValid) {
        const statusMsg = document.getElementById('status-msg');
        statusMsg.textContent = errorMessage;
        statusMsg.className = 'text-center error-msg';
        statusMsg.style.display = 'block';
        
        setTimeout(function() {
            statusMsg.style.display = 'none';
        }, 4000);
    }
    
    return isValid;
}

// Add form validation before submission
const originalSubmitHandler = document.getElementById('contact-form').onsubmit;
document.getElementById('contact-form').addEventListener('submit', function(e) {
    if (!validateForm()) {
        e.preventDefault();
        e.stopPropagation();
    }
}, true);
</script>

<style>
/* Additional Ripple Effect Styles */
.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.6);
    transform: scale(0);
    animation: rippleEffect 0.6s linear;
    pointer-events: none;
}

@keyframes rippleEffect {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

/* Additional enhancements */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Focus ring enhancement */
.form-control:focus, textarea:focus {
    outline: none;
}

/* Improved button states */
button[type="submit"]:disabled {
    cursor: not-allowed;
    opacity: 0.8;
}

button[type="submit"]:disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}
</style>

</body>
</html>