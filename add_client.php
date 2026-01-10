<?php include 'db_connect.php'; ?>
<?php
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $service_type = trim($_POST['service_type']);

    // ✅ Check for duplicate email using prepared statement
    $check = $conn->prepare("SELECT id FROM new_client_data WHERE email = ?");
    if (!$check) {
        $message = "<div class='alert alert-danger'>❌ Database error: " . $conn->error . "</div>";
    } else {
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>⚠️ Email already exists! Please use a different email.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO new_client_data (name, email, phone, service_type) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                $message = "<div class='alert alert-danger'>❌ Database error: " . $conn->error . "</div>";
            } else {
                $stmt->bind_param("ssss", $name, $email, $phone, $service_type);
                if ($stmt->execute()) {
                    $message = "<div class='alert alert-success'>✅ Client added successfully!</div>";
                } else {
                    $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
                }
                $stmt->close();
            }
        }
        $check->close();
    }
}

// ✅ fetch clients to display below form
$result = $conn->query("SELECT * FROM new_client_data ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Client | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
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
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: backgroundFloat 20s ease-in-out infinite;
            z-index: -1;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(1deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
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
        
        /* Header Enhancements */
        header {
            background: rgba(34, 34, 34, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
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
            text-shadow: 0 0 20px rgba(255,255,255,0.5);
        }
        
        .navbar-nav a {
            position: relative;
            transition: all 0.3s ease;
            padding: 8px 15px !important;
            border-radius: 25px;
            margin: 0 5px;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,800 1000,1000"/></svg>');
            animation: heroFloat 8s ease-in-out infinite;
        }
        
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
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
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px 20px;
            animation: fadeInLeft 1s ease;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .breadcrumb a:hover {
            color: #764ba2;
            transform: translateX(3px);
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Form Container */
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 40px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
            animation: scaleIn 1s ease;
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 2s ease;
        }
        
        .form-container:hover::before {
            left: 100%;
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        .form-container h2 {
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            animation: fadeIn 1s ease 0.3s both;
        }
        
        .form-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: slideInWidth 1s ease 0.6s both;
        }
        
        @keyframes slideInWidth {
            from { width: 0; }
            to { width: 50px; }
        }
        
        /* Form Fields */
        .form-field {
            position: relative;
            margin-bottom: 25px;
            animation: fadeInUp 0.6s ease both;
        }
        
        .form-field:nth-child(2) { animation-delay: 0.1s; }
        .form-field:nth-child(3) { animation-delay: 0.2s; }
        .form-field:nth-child(4) { animation-delay: 0.3s; }
        .form-field:nth-child(5) { animation-delay: 0.4s; }
        .form-field:nth-child(6) { animation-delay: 0.5s; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e0e6ed;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
            position: relative;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 8px 25px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
            background: white;
        }
        
        .form-control:hover, .form-select:hover {
            border-color: #764ba2;
            transform: translateY(-1px);
        }
        
        /* Floating Labels Effect */
        .form-field input::placeholder,
        .form-field select option[value=""] {
            color: #999;
            transition: all 0.3s ease;
        }
        
        .form-field input:focus::placeholder {
            transform: translateY(-20px);
            font-size: 12px;
            opacity: 0.7;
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
            width: 300px;
            height: 300px;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        button[type="submit"]:active {
            transform: translateY(0px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* Success/Error Messages */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: slideInDown 0.5s ease;
            backdrop-filter: blur(10px);
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.9);
            color: white;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.9);
            color: white;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }
        
        /* Footer Enhancement */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            animation: gradientShift 3s ease-in-out infinite;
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
        
        /* Floating Particles */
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
            animation: floatParticles 10s linear infinite;
        }
        
        @keyframes floatParticles {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .form-container {
                margin: 20px;
                padding: 25px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="spinner"></div>
        <h4>Loading Client Registration</h4>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Floating Particles -->
<div class="floating-particles" id="particles"></div>

<!-- ✅ Header -->
<header class="shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-dark container">
        <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
        <a class="navbar-brand fw-bold" href="#">Aditya Reality & Investment</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <div class="navbar-nav gap-3">
                <a href="index.php" class="text-white text-decoration-none">Home</a>
                <a href="index.php#about" class="text-white text-decoration-none">About</a>
                <a href="index.php#myservice" class="text-white text-decoration-none">Services</a>
                <a href="contact.php" class="text-white text-decoration-none">Contact</a>
                <a href="login.php" class="text-white text-decoration-none">Login</a>
            </div>
        </div>
    </nav>
</header>

<!-- ✅ Hero Banner -->
<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-4 text-white">
    <h1 class="display-6 fw-bold">Become a Client</h1>
    <p class="lead">Register yourself in our system</p>
</section>

<!-- ✅ Breadcrumb -->
<nav class="container my-3" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Add Client</li>
    </ol>
</nav>

<!-- ✅ Add Client Form -->
<div class="container">
    <div class="form-container">
        <h2>Client Details</h2>

        <!-- ✅ Status Message -->
        <div id="statusMessage"></div>
        <?php if ($message) echo $message; ?>

        <form method="POST" id="clientForm">
            <div class="form-field">
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>
            <div class="form-field">
                <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
            </div>
            <div class="form-field">
                <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
            </div>
            <div class="form-field">
                <select name="service_type" class="form-select" required>
                    <option value="">-- Select Service Type --</option>
                    <option value="Investment Advisory">Investment Advisory</option>
                    <option value="Real Estate Advisory">Real Estate Advisory</option>
                </select>
            </div>
            <div class="form-field">
                <button type="submit">Register as Client</button>
            </div>
        </form>
    </div>
</div>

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
                    <li><a href="#about" class="text-white text-decoration-none">About</a></li>           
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ EmailJS SDK -->
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<script>
// EmailJS initialization
(function(){
    emailjs.init("LiWngfQlhFtoFf0MV"); // Replace with your EmailJS Public Key
})();

// Page Loading Animation
window.addEventListener('load', function() {
    setTimeout(function() {
        document.getElementById('pageLoader').style.opacity = '0';
        setTimeout(function() {
            document.getElementById('pageLoader').style.display = 'none';
        }, 500);
    }, 1200);
});

// Progress Bar
window.addEventListener('scroll', function() {
    const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
    document.getElementById('progressBar').style.width = scrolled + '%';
});

// Floating Particles
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    
    setInterval(function() {
        if (document.querySelectorAll('.particle').length < 15) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 10 + 5 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 2 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            
            particlesContainer.appendChild(particle);
            
            // Remove particle after animation
            setTimeout(function() {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 20000);
        }
    }, 1000);
}

// Form Enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Start particles
    createParticles();
    
    // Form field animations
    const formFields = document.querySelectorAll('.form-control, .form-select');
    
    formFields.forEach(function(field) {
        // Focus animations
        field.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
            this.style.borderColor = '#667eea';
        });
        
        field.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
            if (!this.value) {
                this.style.borderColor = '#e0e6ed';
            }
        });
        
        // Input validation animations
        field.addEventListener('input', function() {
            if (this.value.length > 0) {
                this.style.borderColor = '#28a745';
                this.style.boxShadow = '0 0 0 0.2rem rgba(40, 167, 69, 0.25)';
            }
        });
    });
    
    // Real-time validation
    const nameField = document.querySelector('input[name="name"]');
    const emailField = document.querySelector('input[name="email"]');
    const phoneField = document.querySelector('input[name="phone"]');
    
    nameField.addEventListener('input', function() {
        if (this.value.length < 2) {
            this.style.borderColor = '#dc3545';
        } else {
            this.style.borderColor = '#28a745';
        }
    });
    
    emailField.addEventListener('input', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(this.value)) {
            this.style.borderColor = '#dc3545';
        } else {
            this.style.borderColor = '#28a745';
        }
    });
    
    phoneField.addEventListener('input', function() {
        const phoneRegex = /^[0-9+\-\s\(\)]{10,}$/;
        if (!phoneRegex.test(this.value)) {
            this.style.borderColor = '#dc3545';
        } else {
            this.style.borderColor = '#28a745';
        }
    });
});

// Enhanced form submission
document.getElementById('clientForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Stop default submit first
    
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    // Button loading state
    submitBtn.textContent = 'Registering...';
    submitBtn.style.background = 'linear-gradient(45deg, #6c757d, #495057)';
    submitBtn.disabled = true;
    
    const formData = {
        name: document.querySelector("[name='name']").value,
        email: document.querySelector("[name='email']").value,
        phone: document.querySelector("[name='phone']").value,
        service_type: document.querySelector("[name='service_type']").value,
    };
    
    // ✅ Send Email via EmailJS
    emailjs.send("service_c2xc4i8", "template_ikrtlwp", formData)
    .then(function() {
        // Success animation
        submitBtn.style.background = 'linear-gradient(45deg, #28a745, #20c997)';
        submitBtn.textContent = '✅ Registration Successful!';
        
        // Show success message
        showMessage('✅ Client registration successful! Welcome to Aditya Reality & Investment.', 'success');
        
        // Reset form with animation
        setTimeout(function() {
            document.getElementById('clientForm').reset();
            resetFormStyles();
            submitBtn.textContent = originalText;
            submitBtn.style.background = 'linear-gradient(45deg, #667eea, #764ba2)';
            submitBtn.disabled = false;
        }, 3000);
        
        // Continue with PHP form submission
        e.target.submit();
    }, function(error) {
        // Error handling
        submitBtn.style.background = 'linear-gradient(45deg, #dc3545, #c82333)';
        submitBtn.textContent = '❌ Registration Failed';
        
        showMessage('❌ Failed to send confirmation email: ' + JSON.stringify(error), 'danger');
        
        setTimeout(function() {
            submitBtn.textContent = originalText;
            submitBtn.style.background = 'linear-gradient(45deg, #667eea, #764ba2)';
            submitBtn.disabled = false;
        }, 3000);
        
        // Still submit to DB even if email fails
        e.target.submit();
    });
});

// Message display function
function showMessage(message, type) {
    const messageDiv = document.getElementById('statusMessage');
    messageDiv.innerHTML = `<div class="alert alert-${type}" role="alert">${message}</div>`;
    
    // Auto-hide message after 5 seconds
    setTimeout(function() {
        messageDiv.innerHTML = '';
    }, 5000);
}

// Reset form styles
function resetFormStyles() {
    const formFields = document.querySelectorAll('.form-control, .form-select');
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

// Form container entrance animation
window.addEventListener('load', function() {
    const formContainer = document.querySelector('.form-container');
    setTimeout(function() {
        formContainer.style.transform = 'scale(1) translateY(0)';
        formContainer.style.opacity = '1';
    }, 300);
});

// Keyboard navigation enhancement
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.type !== 'submit') {
        const form = e.target.closest('form');
        const formElements = form.querySelectorAll('input, select, button');
        const currentIndex = Array.from(formElements).indexOf(e.target);
        
        if (currentIndex < formElements.length - 1) {
            formElements[currentIndex + 1].focus();
        }
    }
});

// Add ripple effect to button
document.querySelector('button[type="submit"]').addEventListener('click', function(e) {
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
});

</script>

<style>
/* Ripple effect for button */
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
</style>

</body>
</html>
