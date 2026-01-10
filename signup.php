<?php
session_start();
include 'db_connect.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Use password_hash for secure password storage

    if ($role === 'admin') {
        $arn_code = trim($_POST['arn_code']);
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        // ✅ Check for duplicate email
        $check = $conn->prepare("SELECT id FROM admins WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = "❌ Email already exists. Please use a different email.";
        } else {
            $stmt = $conn->prepare("INSERT INTO admins (name, email, arn_code, password, role) VALUES (?, ?, ?, ?, 'admin')");
            $stmt->bind_param("ssss", $name, $email, $arn_code, $password);

            if ($stmt->execute()) {
                $success = "✅ Admin account created successfully!";
            } else {
                $error = "❌ Failed to create Admin account: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();

    } elseif ($role === 'assistant') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        // ✅ Check for duplicate email
        $check = $conn->prepare("SELECT id FROM admins WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = "❌ Email already exists. Please use a different email.";
        } else {
            $stmt = $conn->prepare("INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, 'assistant')");
            $stmt->bind_param("sss", $name, $email, $password);

            if ($stmt->execute()) {
                $success = "✅ Assistant account created successfully!";
            } else {
                $error = "❌ Failed to create Assistant account: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();

    } elseif ($role === 'client') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $mobile = trim($_POST['mobile_no']);

        // ✅ Check for duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = "❌ Email already exists. Please use a different email.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, email, mobile_no, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $mobile, $password);

            if ($stmt->execute()) {
                $success = "✅ Client account created successfully!";
            } else {
                $error = "❌ Failed to create Client account: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
                radial-gradient(circle at 30% 40%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: backgroundFloat 18s ease-in-out infinite;
            z-index: -2;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-25px) rotate(1deg); }
            50% { transform: translateY(15px) rotate(-2deg); }
            75% { transform: translateY(-10px) rotate(1deg); }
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
            min-height: 250px;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,750 1000,1000"/><circle fill="rgba(255,255,255,0.05)" cx="200" cy="200" r="100"/><circle fill="rgba(255,255,255,0.05)" cx="800" cy="150" r="80"/></svg>');
            animation: heroFloat 10s ease-in-out infinite;
        }
        
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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
        
        /* Signup Container */
        .signup-container {
            max-width: 500px;
            margin: 60px auto;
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
        
        .signup-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            animation: shimmer 4s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .signup-container > * {
            position: relative;
            z-index: 1;
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9) translateY(40px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeIn 1s ease 0.3s both;
            position: relative;
        }
        
        h2::after {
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
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: alertSlideIn 0.5s ease;
            backdrop-filter: blur(10px);
            font-weight: 500;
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
        
        @keyframes alertSlideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            animation: fadeInUp 0.6s ease 0.1s both;
        }
        
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e0e6ed;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
            animation: fadeInUp 0.6s ease both;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 10px 30px rgba(102, 126, 234, 0.15);
            transform: translateY(-3px);
            background: white;
            outline: none;
        }
        
        .form-control:hover, .form-select:hover {
            border-color: #764ba2;
            transform: translateY(-2px);
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Field Groups */
        .form-field-group {
            transition: all 0.5s ease;
            transform-origin: top;
        }
        
        .field-slide-in {
            animation: slideInFromRight 0.6s ease both;
        }
        
        .field-slide-out {
            animation: slideOutToRight 0.4s ease both;
        }
        
        @keyframes slideInFromRight {
            from { 
                opacity: 0; 
                transform: translateX(50px) scale(0.95); 
                max-height: 0;
            }
            to { 
                opacity: 1; 
                transform: translateX(0) scale(1); 
                max-height: 500px;
            }
        }
        
        @keyframes slideOutToRight {
            from { 
                opacity: 1; 
                transform: translateX(0) scale(1); 
                max-height: 500px;
            }
            to { 
                opacity: 0; 
                transform: translateX(-50px) scale(0.95); 
                max-height: 0;
            }
        }
        
        /* Role-specific field styling */
        #admin-fields {
            background: rgba(220, 53, 69, 0.05);
            border-radius: 15px;
        }
        
        #assistant-fields {
            background: rgba(40, 167, 69, 0.05);
            border-radius: 15px;
        }
        
        #client-fields {
            background: rgba(0, 123, 255, 0.05);
            border-radius: 15px;
        }
        
        /* Password Eye Icon */
        .toggle-password {
            transition: all 0.3s ease;
            color: #666;
        }
        
        .toggle-password:hover {
            color: #667eea;
            transform: scale(1.1);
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
            animation: fadeInUp 0.6s ease 0.8s both;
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
            animation: floatParticles 12s linear infinite;
        }
        
        @keyframes floatParticles {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .signup-container {
                margin: 30px 20px;
                padding: 25px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .form-control, .form-select {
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
        <h4>Loading Signup Page</h4>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Floating Particles -->
<div class="floating-particles" id="particles"></div>

<header class="shadow-sm" id="navbar">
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

<section class="hero text-center d-flex flex-column justify-content-center align-items-center p-4 text-white">
    <h1 class="display-6 fw-bold">Sign Up</h1>
    <p class="lead">Join us and take your first step towards growth</p>
</section>

<nav class="container my-3" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Sign Up</li>
    </ol>
</nav>

<div class="signup-container">
    <h2>Create Account</h2>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="signupForm">
        <div class="mb-3">
            <label for="role" class="form-label">Sign up as:</label>
            <select name="role" id="role" class="form-select" required onchange="toggleSignupFields()">
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="assistant">Assistant</option>
                <option value="client">Client</option>
            </select>
        </div>

        <!-- Admin Fields -->
        <div id="admin-fields" class="d-none form-field-group">
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="text" name="arn_code" class="form-control" placeholder="ARN Code" required>
            </div>
            <div class="mb-3 position-relative">
                <input type="password" name="password" id="passwordAdmin" class="form-control" placeholder="Password" required>
                <i class="bi bi-eye toggle-password" onclick="togglePassword('passwordAdmin','eyeIconAdmin')" 
                   id="eyeIconAdmin" style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
            </div>
        </div>

        <!-- Assistant Fields -->
        <div id="assistant-fields" class="d-none form-field-group">
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3 position-relative">
                <input type="password" name="password" id="passwordAssistant" class="form-control" placeholder="Password" required>
                <i class="bi bi-eye toggle-password" onclick="togglePassword('passwordAssistant','eyeIconAssistant')" 
                   id="eyeIconAssistant" style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
            </div>
        </div>

        <!-- Client Fields -->
        <div id="client-fields" class="d-none form-field-group">
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="text" name="mobile_no" class="form-control" placeholder="Mobile Number" required>
            </div>
            <div class="mb-3 position-relative">
                <input type="password" name="password" id="passwordClient" class="form-control" placeholder="Password" required>
                <i class="bi bi-eye toggle-password" onclick="togglePassword('passwordClient','eyeIconClient')" 
                   id="eyeIconClient" style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
            </div>
        </div>
        
        <button type="submit" id="submitBtn">Sign Up</button>
    </form>
</div>

<footer class="bg-dark text-white py-5">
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

// Floating Particles
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    
    setInterval(function() {
        if (document.querySelectorAll('.particle').length < 10) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 15 + 8 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 3 + 's';
            particle.style.animationDuration = (Math.random() * 8 + 8) + 's';
            
            particlesContainer.appendChild(particle);
            
            setTimeout(function() {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 16000);
        }
    }, 1500);
}

// Enhanced Role Field Toggle Function
function setSectionEnabled(id, enabled) {
    const section = document.getElementById(id);
    
    if (enabled) {
        section.classList.remove('d-none', 'field-slide-out');
        section.classList.add('field-slide-in');
        
        // Enable all controls in that section
        section.querySelectorAll('input, select, textarea, button').forEach(el => {
            el.disabled = false;
        });
    } else {
        section.classList.remove('field-slide-in');
        section.classList.add('field-slide-out');
        
        setTimeout(function() {
            section.classList.add('d-none');
            // Disable and clear all controls
            section.querySelectorAll('input, select, textarea, button').forEach(el => {
                el.disabled = true;
                if (el.type !== 'button' && el.type !== 'submit') {
                    el.value = '';
                }
            });
        }, 400);
    }
}

function toggleSignupFields() {
    const role = document.getElementById("role").value;
    const roleSelect = document.getElementById("role");
    
    // Add visual feedback to role selection
    if (role) {
        roleSelect.style.borderColor = '#28a745';
        roleSelect.style.boxShadow = '0 0 0 0.1rem rgba(40, 167, 69, 0.25)';
    } else {
        roleSelect.style.borderColor = '#e0e6ed';
        roleSelect.style.boxShadow = 'none';
    }
    
    setSectionEnabled("admin-fields", role === "admin");
    setSectionEnabled("assistant-fields", role === "assistant");
    setSectionEnabled("client-fields", role === "client");
}

// Initialize on first load
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    toggleSignupFields();
    
    // Form field animations and validation
    const formFields = document.querySelectorAll('.form-control, .form-select');
    
    formFields.forEach(function(field) {
        // Focus animations
        field.addEventListener('focus', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 10px 30px rgba(102, 126, 234, 0.15)';
        });
        
        field.addEventListener('blur', function() {
            if (!this.value) {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
                this.style.borderColor = '#e0e6ed';
            }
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
    } else if (fieldType === 'text' && field.name === 'mobile_no') {
        const phoneRegex = /^[0-9+\-\s\(\)]{10,}$/;
        isValid = field.value === '' || phoneRegex.test(field.value);
    } else if (fieldType === 'text' && field.name === 'arn_code') {
        isValid = field.value.length >= 3;
    } else if (fieldType === 'password') {
        isValid = field.value.length >= 6;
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

// Enhanced Form Submission
document.getElementById('signupForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.textContent;
    
    // Validate form before submission
    if (!validateForm()) {
        e.preventDefault();
        return;
    }
    
    // Button loading state
    submitBtn.textContent = 'Creating Account...';
    submitBtn.style.background = 'linear-gradient(45deg, #6c757d, #495057)';
    submitBtn.disabled = true;
    
    // Add spinner to button
    const spinner = document.createElement('span');
    spinner.className = 'spinner-border spinner-border-sm me-2';
    submitBtn.prepend(spinner);
});

// Form validation function
function validateForm() {
    const role = document.getElementById('role').value;
    if (!role) {
        showValidationError('Please select a role');
        return false;
    }
    
    const activeFields = document.querySelector(`#${role}-fields:not(.d-none)`);
    if (!activeFields) return false;
    
    const requiredFields = activeFields.querySelectorAll('input[required]');
    
    for (let field of requiredFields) {
        if (!field.value.trim()) {
            showValidationError(`Please fill in the ${field.placeholder}`);
            field.focus();
            return false;
        }
        
        // Email validation
        if (field.type === 'email' && !field.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
            showValidationError('Please enter a valid email address');
            field.focus();
            return false;
        }
        
        // Password validation
        if (field.type === 'password' && field.value.length < 6) {
            showValidationError('Password must be at least 6 characters');
            field.focus();
            return false;
        }
        
        // Mobile validation for clients
        if (field.name === 'mobile_no' && !field.value.match(/^[0-9+\-\s\(\)]{10,}$/)) {
            showValidationError('Please enter a valid mobile number');
            field.focus();
            return false;
        }
    }
    
    return true;
}

// Show validation error
function showValidationError(message) {
    const existingAlert = document.querySelector('.validation-alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = 'alert alert-danger validation-alert';
    alert.textContent = message;
    
    const form = document.getElementById('signupForm');
    form.insertBefore(alert, form.firstChild);
    
    setTimeout(function() {
        alert.remove();
    }, 4000);
}

// Password toggle function - EXACTLY THE SAME AS ORIGINAL
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);
    if (!passwordInput) return;

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon?.classList.remove("bi-eye");
        eyeIcon?.classList.add("bi-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon?.classList.remove("bi-eye-slash");
        eyeIcon?.classList.add("bi-eye");
    }
}

// Add ripple effect to submit button
document.getElementById('submitBtn').addEventListener('click', function(e) {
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

// Keyboard navigation enhancement
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.type !== 'submit') {
        const form = e.target.closest('form');
        if (form) {
            const formElements = form.querySelectorAll('input:not([disabled]), select:not([disabled]), button');
            const currentIndex = Array.from(formElements).indexOf(e.target);
            
            if (currentIndex < formElements.length - 1) {
                formElements[currentIndex + 1].focus();
                e.preventDefault();
            }
        }
    }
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

/* Loading spinner */
.spinner-border-sm {
    width: 1rem;
    height: 1rem;
    border-width: 0.15em;
}

/* Enhanced button disabled state */
button[type="submit"]:disabled {
    cursor: not-allowed;
    opacity: 0.8;
}

button[type="submit"]:disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
