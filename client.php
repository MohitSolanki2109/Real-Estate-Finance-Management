<?php
session_start();
include 'db_connect.php';

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ✅ Enhanced Security: Check session and auto-logout if invalid
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !in_array($_SESSION['user_type'], ['admin', 'assistant'])) {
    // Destroy session if invalid
    session_destroy();
    header("Location: login.php?logout=forced");
    exit();
}

// ✅ Prevent browser caching (important for back button handling)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Enable error reporting for debugging (keep this if needed, remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$success = $error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password_raw = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($mobile) || empty($password_raw)) {
        $error = "❌ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Invalid email format.";
    } else {
        // Check for duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$check) {
            $error = "❌ Prepare failed: " . $conn->error;
        } else {
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) {
                $error = "❌ Email already exists.";
            } else {
                $password = password_hash($password_raw, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, mobile_no, password) VALUES (?, ?, ?, ?)");
                if (!$stmt) {
                    $error = "❌ Prepare failed: " . $conn->error;
                } else {
                    $stmt->bind_param("ssss", $name, $email, $mobile, $password);
                    if ($stmt->execute()) {
                        $success = "✅ Client added successfully!";
                    } else {
                        $error = "❌ Error adding client: " . $stmt->error;
                    }
                    $stmt->close();
                }
            }
            $check->close();
        }
    }
}


// ✅ Handle Add Investment
if (isset($_POST['add_investment'])) {
    $user_id = intval($_POST['user_id']);
    $scheme_name = trim($_POST['scheme_name']);
    $amount = floatval($_POST['amount']);
    $date = $_POST['invested_on'];

    $stmt = $conn->prepare("INSERT INTO investments (user_id, scheme_name, amount, invested_on) VALUES (?,?,?,?)");
    $stmt->bind_param("isds", $user_id, $scheme_name, $amount, $date);
    if ($stmt->execute()) {
        $success = "✅ Investment added successfully!";
    } else {
        $error = "❌ Error adding investment: " . $conn->error;
    }
    $stmt->close();
}

// ✅ Handle Add Real Estate
if (isset($_POST['add_realestate'])) {
    $user_id = intval($_POST['user_id']);
    $property_name = trim($_POST['property_name']);
    $property_type = trim($_POST['property_type']);
    $amount = floatval($_POST['investment_amount']);
    $date = $_POST['purchase_date'];

    $stmt = $conn->prepare("INSERT INTO real_estate (user_id, property_name, property_type, investment_amount, purchase_date) VALUES (?,?,?,?,?)");
    $stmt->bind_param("issds", $user_id, $property_name, $property_type, $amount, $date);
    if ($stmt->execute()) {
        $success = "✅ Real estate record added successfully!";
    } else {
        $error = "❌ Error adding real estate: " . $conn->error;
    }
    $stmt->close();
}

// ✅ Fetch all clients (for investment & real estate forms)
$clients = $conn->query("SELECT id, name, mobile_no FROM users ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($_SESSION['user_type']) ?> Dashboard | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Enhanced Animations & Interactivity */
        * {
            scroll-behavior: smooth;
        }
        
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', sans-serif; 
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
                radial-gradient(circle at 25% 75%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: backgroundFloat 20s ease-in-out infinite;
            z-index: -2;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(2deg); }
            50% { transform: translateY(20px) rotate(-1deg); }
            75% { transform: translateY(-15px) rotate(1deg); }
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
        
        header h5 {
            -webkit-background-clip: text;
            -webkit-text-fill-color: white;
            background-clip: text;
            transition: all 0.3s ease;
        }
        
        header h5:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.3));
        }
        
        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            transition: all 0.3s ease;
            border-radius: 25px;
            padding: 8px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-danger::before {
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
        
        .btn-danger:hover::before {
            width: 200px;
            height: 200px;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            min-height: 200px;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,800 1000,1000"/><polygon fill="rgba(255,255,255,0.05)" points="200,0 800,0 600,400"/></svg>');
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
        
        /* Alert Messages */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: alertSlideIn 0.6s ease;
            backdrop-filter: blur(10px);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: alertShimmer 2s ease-in-out infinite;
        }
        
        @keyframes alertShimmer {
            0% { left: -100%; }
            100% { left: 100%; }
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
        
        /* Enhanced Cards */
        .card { 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: cardSlideIn 0.8s ease both;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 1.5s ease;
        }
        
        .card:hover::before {
            left: 100%;
        }
        
        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        
        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateY(40px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        /* Staggered card animations */
        .col-md-4:nth-child(1) .card { animation-delay: 0.1s; }
        .col-md-4:nth-child(2) .card { animation-delay: 0.3s; }
        .col-md-4:nth-child(3) .card { animation-delay: 0.5s; }
        
        h3 { 
            font-weight: bold; 
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: white;
            background-clip: text;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        h4 { 
            font-weight: bold; 
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        h4::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: underlineExpand 0.8s ease 0.8s both;
        }
        
        @keyframes underlineExpand {
            from { width: 0; }
            to { width: 50px; }
        }
        
        /* Enhanced Form Elements */
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e0e6ed;
            padding: 12px 15px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
            position: relative;
            z-index: 1;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25), 0 8px 25px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
            background: white;
            outline: none;
        }
        
        .form-control:hover, .form-select:hover {
            border-color: #764ba2;
            transform: translateY(-1px);
        }
        
        /* Enhanced Submit Buttons */
        .btn-dark {
            background: linear-gradient(45deg, #333, #555);
            border: none;
            border-radius: 15px;
            padding: 12px 20px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            font-weight: 600;
        }
        
        .btn-dark::before {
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
        
        .btn-dark:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-dark:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-dark:active {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }
        
        /* Form Field Animations */
        .form-field {
            margin-bottom: 15px;
            animation: fadeInUp 0.6s ease both;
        }
        
        .form-field:nth-child(2) { animation-delay: 0.1s; }
        .form-field:nth-child(3) { animation-delay: 0.2s; }
        .form-field:nth-child(4) { animation-delay: 0.3s; }
        .form-field:nth-child(5) { animation-delay: 0.4s; }
        .form-field:nth-child(6) { animation-delay: 0.5s; }
        .form-field:nth-child(7) { animation-delay: 0.6s; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
        
        /* Floating Action Elements */
        .floating-stats {
            position: fixed;
            top: 50%;
            right: 30px;
            transform: translateY(-50%);
            z-index: 1000;
            animation: floatStats 3s ease-in-out infinite;
        }
        
        @keyframes floatStats {
            0%, 100% { transform: translateY(-50%) translateX(0px); }
            50% { transform: translateY(-50%) translateX(-5px); }
        }
        
        .stat-bubble {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        
        .stat-bubble:hover {
            transform: scale(1.1);
            background: rgba(102, 126, 234, 0.9);
            color: white;
        }
        
        .stat-number {
            font-size: 16px;
            font-weight: bold;
        }
        
        .stat-label {
            font-size: 10px;
            opacity: 0.8;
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
            animation: floatParticles 15s linear infinite;
        }
        
        @keyframes floatParticles {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        
        /* Success Animation */
        .success-animation {
            animation: successPulse 0.6s ease;
        }
        
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .floating-stats {
                display: none;
            }
            
            .card {
                margin-bottom: 20px;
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
        <h3>Loading Dashboard</h3>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Floating Particles -->
<div class="floating-particles" id="particles"></div>

<!-- Floating Stats -->
<div class="floating-stats">
    <div class="stat-bubble" title="Total Forms">
        <div class="stat-number">3</div>
        <div class="stat-label">Forms</div>
    </div>
    <div class="stat-bubble" title="Dashboard">
        <div class="stat-number">📊</div>
        <div class="stat-label">Stats</div>
    </div>
</div>

<header class="shadow-sm text-white" id="navbar">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
        <h5 class="mb-0">Aditya Reality & Investment</h5>
        <nav>
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </nav>
    </div>
</header>

<section class="hero text-center p-4 text-white">
    <h1 class="fw-bold"><?= ucfirst($_SESSION['user_type']) ?> Dashboard</h1>
    <p class="lead">Manage clients, investments, and real estate data</p>
</section>

<div class="container my-4">
    <?php if ($success): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Add Client -->
        <div class="col-md-4">
            <div class="card p-3">
                <h4>Add Client</h4>
                <form method="POST" action="" class="client-form" novalidate>
                    <div class="form-field mb-2">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="form-field mb-2">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="form-field mb-2">
                        <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required>
                    </div>
                    <div class="form-field mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="form-field">
                        <button type="submit" name="add_client" class="btn btn-dark w-100">Add Client</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Investment -->
        <div class="col-md-4">
            <div class="card p-3">
                <h4>Add Investment</h4>
                <form method="POST" class="investment-form" novalidate>
                    <div class="form-field">
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Select Client --</option>
                            <?php while($c = $clients->fetch_assoc()): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?> (<?= $c['mobile_no'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-field">
                        <input type="text" name="scheme_name" class="form-control" placeholder="Scheme Name" required>
                    </div>
                    <div class="form-field">
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount (₹)" required>
                    </div>
                    <div class="form-field">
                        <input type="date" name="invested_on" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <button type="submit" name="add_investment" class="btn btn-dark w-100">Add Investment</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Real Estate -->
        <div class="col-md-4">
            <div class="card p-3">
                <h4>Add Real Estate</h4>
                <form method="POST" class="realestate-form" novalidate>
                    <div class="form-field">
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Select Client --</option>
                            <?php
                            // reload client list because first loop exhausted
                            $clients2 = $conn->query("SELECT id, name, mobile_no FROM users ORDER BY name ASC");
                            while($c = $clients2->fetch_assoc()): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?> (<?= $c['mobile_no'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-field">
                        <input type="text" name="property_name" class="form-control" placeholder="Property Name" required>
                    </div>
                    <div class="form-field">
                        <input type="text" name="property_type" class="form-control" placeholder="Property Type" required>
                    </div>
                    <div class="form-field">
                        <input type="number" step="0.01" name="investment_amount" class="form-control" placeholder="Investment (₹)" required>
                    </div>
                    <div class="form-field">
                        <input type="date" name="purchase_date" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <button type="submit" name="add_realestate" class="btn btn-dark w-100">Add Real Estate</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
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
                <h3>Quick Links</h3>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="index.php#about" class="text-white text-decoration-none">About</a></li>   
                    <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-12 col-md-4">
                <h3>Contact Us</h3>
                <p>📍 244, Second Floor  _________________ Rajputpara main road, Rajkot , Gujarat - 360001</p>
                <p>📞 <a href="tel:+91X8X8253511" class="text-white">+91 X8X8253511</a></p>
                <p>✉️ <a href="mailto:rajeshdavexxxx@gmail.com" class="text-white">rajeshdavexxxx@gmail.com</a></p>
            </div>

            <!-- Social Media -->
            <div class="col-6 col-md-3">
                <h3>Follow Us</h3>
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
    }, 1200);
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
        if (document.querySelectorAll('.particle').length < 8) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 12 + 8 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 5 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            
            particlesContainer.appendChild(particle);
            
            setTimeout(function() {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 20000);
        }
    }, 2000);
}

// Form Enhancements
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    
    // Enhanced form field interactions
    const formFields = document.querySelectorAll('.form-control, .form-select');
    
    formFields.forEach(function(field) {
        // Focus animations
        field.addEventListener('focus', function() {
            this.style.borderColor = '#667eea';
            this.style.transform = 'translateY(-2px)';
        });
        
        field.addEventListener('blur', function() {
            if (!this.value) {
                this.style.borderColor = '#e0e6ed';
                this.style.transform = 'translateY(0)';
            }
        });
        
        // Real-time validation
        field.addEventListener('input', function() {
            validateField(this);
        });
    });
    
    // Enhanced submit button animations
    const submitButtons = document.querySelectorAll('.btn-dark');
    
submitButtons.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        // Add ripple effect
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

        // Do NOT disable or change button text here to avoid blocking form submission
        // Let the form submit normally
    });
});
    // Form validation and success animations
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (validateForm(this)) {
                this.closest('.card').classList.add('success-animation');
                setTimeout(function() {
                    form.closest('.card').classList.remove('success-animation');
                }, 600);
            } else {
                e.preventDefault();
                shakeCard(this.closest('.card'));
            }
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
    } else if (fieldType === 'text' && field.name === 'mobile') {
        const phoneRegex = /^[0-9+\-\s\(\)]{10,}$/;
        isValid = field.value === '' || phoneRegex.test(field.value);
    } else if (fieldType === 'number') {
        isValid = field.value > 0;
    } else if (fieldType === 'date') {
        isValid = field.value !== '';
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
    
    return isValid;
}

// Form validation function
function validateForm(form) {
    const requiredFields = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    requiredFields.forEach(function(field) {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

// Shake animation for invalid forms
function shakeCard(card) {
    card.style.animation = 'shake 0.5s ease-in-out';
    setTimeout(function() {
        card.style.animation = '';
    }, 500);
}

// Auto-hide alerts
const alerts = document.querySelectorAll('.alert');
alerts.forEach(function(alert) {
    setTimeout(function() {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(function() {
            alert.style.display = 'none';
        }, 300);
    }, 5000);
});

// Keyboard navigation enhancement
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.type !== 'submit' && e.target.tagName !== 'TEXTAREA') {
        const form = e.target.closest('form');
        if (form) {
            const formElements = form.querySelectorAll('input, select, button');
            const currentIndex = Array.from(formElements).indexOf(e.target);
            
            if (currentIndex < formElements.length - 1) {
                formElements[currentIndex + 1].focus();
                e.preventDefault();
            }
        }
    }
});

// Dynamic stat updates (simulated)
function updateStats() {
    const statBubbles = document.querySelectorAll('.stat-bubble');
    const forms = document.querySelectorAll('form').length;
    
    if (statBubbles[0]) {
        statBubbles[0].querySelector('.stat-number').textContent = forms;
    }
}

// Initialize stats
updateStats();

// Smooth scrolling for any navigation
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

// Enhanced hover effects for cards
document.querySelectorAll('.card').forEach(function(card) {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Form reset after successful submission (simulated)
function resetFormWithAnimation(form) {
    const fields = form.querySelectorAll('.form-control, .form-select');
    
    fields.forEach(function(field, index) {
        setTimeout(function() {
            field.style.opacity = '0.5';
            field.value = '';
            
            setTimeout(function() {
                field.style.opacity = '1';
                field.style.borderColor = '#e0e6ed';
                field.style.boxShadow = 'none';
            }, 200);
        }, index * 100);
    });
}

// Add success feedback for form submissions
document.querySelectorAll('form').forEach(function(form) {
    const originalSubmit = form.onsubmit;
    form.addEventListener('submit', function(e) {
        if (validateForm(this)) {
            showSuccessMessage('Data submitted successfully!');
            setTimeout(function() {
                resetFormWithAnimation(form);
            }, 1000);
        }
    });
});

// Show success message
function showSuccessMessage(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success';
    successDiv.textContent = message;
    successDiv.style.position = 'fixed';
    successDiv.style.top = '20px';
    successDiv.style.right = '20px';
    successDiv.style.zIndex = '9999';
    successDiv.style.animation = 'slideInRight 0.5s ease';
    
    document.body.appendChild(successDiv);
    
    setTimeout(function() {
        successDiv.style.animation = 'slideOutRight 0.5s ease';
        setTimeout(function() {
            successDiv.remove();
        }, 500);
    }, 3000);
}
// ✅ Auto-logout on back button navigation
window.addEventListener('popstate', function(event) {
    // Detect back/forward navigation
    if (event.state && event.state.loggedIn) {
        // User is trying to go back while logged in - force logout
        if (confirm('You are navigating away. Do you want to log out?')) {
            // Make AJAX call to logout (optional, for seamless experience)
            fetch('logout.php', { method: 'POST' })
                .then(() => {
                    window.location.href = 'login.php';
                })
                .catch(() => {
                    // Fallback: direct redirect
                    window.location.href = 'login.php';
                });
        } else {
            // If user cancels, push current state back to prevent going back
            history.pushState({ loggedIn: true }, '', window.location.href);
        }
    }
});

// ✅ On page load, push current state to history to track logged-in state
window.addEventListener('load', function() {
    // Push current page to history stack to detect back navigation
    history.pushState({ loggedIn: true }, '', window.location.href);
    
    // Optional: Prevent accidental back navigation with a warning
    window.history.forward();
});

// ✅ Fix for your existing submit button JS (ensure it doesn't interfere)
const submitButtons = document.querySelectorAll('.btn-dark');
submitButtons.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        // Add ripple effect (your existing code, but simplified to not block submit)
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

        // Do NOT disable button or change text here - let form submit normally
        // (This was the previous fix we applied)
    });
});
</script>

<style>
/* Additional animations */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

@keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}

/* Ripple effect */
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

/* Enhanced button disabled state */
.btn-dark:disabled {
    cursor: not-allowed;
    opacity: 0.7;
}

.btn-dark:disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}
</style>

</body>
</html>