<?php
session_start();
include 'db_connect.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($role === 'admin') {
        $arn_code = trim($_POST['arn_code'] ?? '');
        if (empty($arn_code) || empty($password)) {
            $error = "Please enter ARN code and password.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM admins WHERE arn_code = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("s", $arn_code);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $admin = $result->fetch_assoc();
                    if (password_verify($password, $admin['password'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_type'] = 'admin';
                        $_SESSION['arn_code'] = $arn_code;
                        header("Location: client.php");
                        exit();
                    } else {
                        $error = "❌ Invalid Admin credentials! Password mismatch.";
                    }
                } else {
                    $error = "❌ Invalid Admin credentials! ARN code not found.";
                }
            } else {
                $error = "Database query failed: " . $stmt->error;
            }
            $stmt->close();
        }
    } elseif ($role === 'assistant') {
        $email = trim($_POST['email'] ?? '');
        if (empty($email) || empty($password)) {
            $error = "Please enter email and password.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("s", $email);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $assistant = $result->fetch_assoc();
                    if (password_verify($password, $assistant['password'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_type'] = 'assistant';
                        $_SESSION['email'] = $email;
                        header("Location: client.php");
                        exit();
                    } else {
                        $error = "❌ Invalid Assistant credentials! Password mismatch.";
                    }
                } else {
                    $error = "❌ Invalid Assistant credentials! Email not found.";
                }
            } else {
                $error = "Database query failed: " . $stmt->error;
            }
            $stmt->close();
        }
    } elseif ($role === 'client') {
        $mobile = trim($_POST['mobile_no'] ?? '');
        if (empty($mobile) || empty($password)) {
            $error = "Please enter mobile number and password.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE mobile_no = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("s", $mobile);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $client = $result->fetch_assoc();
                    if (password_verify($password, $client['password'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_type'] = 'client';
                        $_SESSION['mobile_no'] = $mobile;
                        header("Location: user.php");
                        exit();
                    } else {
                        $error = "❌ Invalid Client credentials! Password mismatch.";
                    }
                } else {
                    $error = "❌ Invalid Client credentials! Mobile number not found.";
                }
            } else {
                $error = "Database query failed: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        $error = "Invalid role selected.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            color: #333;
        }

        /* Page Loader */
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
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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

        /* Header */
        header {
            background: rgba(34, 34, 34, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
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
            font-weight: 700;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        .navbar-nav a {
            position: relative;
            transition: all 0.3s ease;
            padding: 8px 15px !important;
            border-radius: 25px;
            margin: 0 5px;
            color: white !important;
        }

        .navbar-nav a:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white !important;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            min-height: 250px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
            text-align: center;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            animation: slideInDown 1s ease 0.3s both;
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
        .hero p {
            font-size: 1.1rem;
            animation: slideInUp 1s ease 0.6s both;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Breadcrumb */
        .breadcrumb {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px 20px;
            animation: fadeInLeft 1s ease;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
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
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Login Container */
        .login-container {
            max-width: 420px;
            margin: 0 auto 60px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: scaleIn 1s ease;
            position: relative;
            overflow: hidden;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(30px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            animation: fadeIn 1s ease 0.3s both;
        }

        .login-container h2::after {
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
            from {
                width: 0;
            }

            to {
                width: 50px;
            }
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
        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 15px;
            border: 2px solid #e0e6ed;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            position: relative;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 8px 25px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
            background: white;
            outline: none;
        }

        .form-control:hover,
        .form-select:hover {
            border-color: #764ba2;
            transform: translateY(-1px);
        }

        /* Toggle Password Icon */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #667eea;
            transition: color 0.3s ease;
            user-select: none;
        }

        .toggle-password:hover {
            color: #764ba2;
        }

        /* Submit Button */
        button[type='submit'] {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 15px;
            padding: 15px 30px;
            width: 100%;
            font-size: 18px;
            font-weight: 700;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            animation: fadeInUp 0.6s ease 0.6s both;
        }

        button[type='submit']::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }

        button[type='submit']:hover::before {
            width: 300px;
            height: 300px;
        }

        button[type='submit']:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        button[type='submit']:active {
            transform: translateY(0px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        /* Alert Messages */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: slideInDown 0.5s ease;
            backdrop-filter: blur(10px);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.9);
            color: white;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-container {
                margin: 20px;
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="spinner"></div>
        <h4>Loading Login Page</h4>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>



<div class="floating-shapes" id="floatingShapes"></div>

<!-- Header -->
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
                <a href="signup.php" class="text-white text-decoration-none">Sign Up</a>
            </div>
        </div>
    </nav>
</header>

<!-- Hero -->
<section class="hero">
    <h1>Login</h1>
    <p>Because every decision deserves clarity and control</p>
</section>

<!-- Breadcrumb -->
<nav class="container" aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Login</li>
    </ol>
</nav>

<!-- Login Form -->
<div class="login-container">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-4">
            <label for="role" class="form-label fw-semibold">Login as:</label>
            <select name="role" id="role" class="form-select" required onchange="toggleFields()">
                <option value="">-- Select Role --</option>
                <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] == "admin") ? "selected" : "" ?>>Admin</option>
                <option value="assistant" <?= (isset($_POST['role']) && $_POST['role'] == "assistant") ? "selected" : "" ?>>Assistant</option>
                <option value="client" <?= (isset($_POST['role']) && $_POST['role'] == "client") ? "selected" : "" ?>>Client</option>
            </select>
        </div>

        <!-- Admin -->
        <div id="admin-fields" class="<?= (isset($_POST['role']) && $_POST['role'] == "admin") ? '' : 'd-none' ?>">
            <div class="mb-3">
                <input type="text" name="arn_code" class="form-control" placeholder="ARN Code" value="<?= htmlspecialchars($_POST['arn_code'] ?? '') ?>" />
            </div>
            <div class="mb-4 position-relative">
                <input type="password" id="adminPass" name="password" class="form-control" placeholder="Password" autocomplete="current-password" />
                <span class="toggle-password" onclick="togglePassword('adminPass','adminEye')"><i class="bi bi-eye" id="adminEye"></i></span>
            </div>
        </div>

        <!-- Assistant -->
        <div id="assistant-fields" class="<?= (isset($_POST['role']) && $_POST['role'] == "assistant") ? '' : 'd-none' ?>">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
            </div>
            <div class="mb-4 position-relative">
                <input type="password" id="assistantPass" name="password" class="form-control" placeholder="Password" autocomplete="current-password" />
                <span class="toggle-password" onclick="togglePassword('assistantPass','assistantEye')"><i class="bi bi-eye" id="assistantEye"></i></span>
            </div>
        </div>

        <!-- Client -->
        <div id="client-fields" class="<?= (isset($_POST['role']) && $_POST['role'] == "client") ? '' : 'd-none' ?>">
            <div class="mb-3">
                <input type="text" name="mobile_no" class="form-control" placeholder="Mobile Number" value="<?= htmlspecialchars($_POST['mobile_no'] ?? '') ?>" />
            </div>
            <div class="mb-4 position-relative">
                <input type="password" id="clientPass" name="password" class="form-control" placeholder="Password" autocomplete="current-password" />
                <span class="toggle-password" onclick="togglePassword('clientPass','clientEye')"><i class="bi bi-eye" id="clientEye"></i></span>
            </div>
        </div>

        <button type="submit">Login</button>
    </form>
</div>

<!-- Footer -->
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
                <p>📍 244, Second Floor  _________________ Rajputpara main road, Rajkot, Gujarat - 360001</p>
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

        <hr class="border-light my-4" />

        <div class="text-center">
            <p>© <?php echo date("Y"); ?> Aditya Reality & Investment. All Rights Reserved. | Designed & Developed by Mohit Solanki</p>
        </div>
    </div>
</footer>

<!-- JS -->
<script>
    // Toggle visible fields based on role selection
    function toggleFields() {
        const role = document.getElementById("role").value;

        const adminFields = document.getElementById("admin-fields");
        const assistantFields = document.getElementById("assistant-fields");
        const clientFields = document.getElementById("client-fields");

        adminFields.classList.toggle("d-none", role !== "admin");
        assistantFields.classList.toggle("d-none", role !== "assistant");
        clientFields.classList.toggle("d-none", role !== "client");

        // Disable all password inputs initially
        document.getElementById("adminPass").disabled = true;
        document.getElementById("assistantPass").disabled = true;
        document.getElementById("clientPass").disabled = true;

        // Enable password input for selected role
        if (role === "admin") {
            document.getElementById("adminPass").disabled = false;
        } else if (role === "assistant") {
            document.getElementById("assistantPass").disabled = false;
        } else if (role === "client") {
            document.getElementById("clientPass").disabled = false;
        }
    }


    // Toggle password visibility
    function togglePassword(inputId, eyeId) {
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeId);
        if (input.type === "password") {
            input.type = "text";
            eyeIcon.classList.replace("bi-eye", "bi-eye-slash");
        } else {
            input.type = "password";
            eyeIcon.classList.replace("bi-eye-slash", "bi-eye");
        }
    }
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

    // Initialize fields on page load
    window.addEventListener("DOMContentLoaded", () => {
        toggleFields();
    });

    // Page Loader
    window.addEventListener("load", () => {
        setTimeout(() => {
            const loader = document.getElementById("pageLoader");
            loader.style.opacity = "0";
            setTimeout(() => {
                loader.style.display = "none";
            }, 500);
        }, 1000);
    });

    // Progress Bar
    window.addEventListener("scroll", () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrolled = (scrollTop / docHeight) * 100;
        document.getElementById("progressBar").style.width = scrolled + "%";
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
