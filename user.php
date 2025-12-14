<?php
session_start();
include 'db_connect.php';

// ✅ Security check: Only logged-in client can view
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'client') {
    header("Location: login.php");
    exit();
}

$mobile = $_SESSION['mobile_no'];

// ✅ Fetch user info
$stmt = $conn->prepare("SELECT * FROM users WHERE mobile_no = ?");
$stmt->bind_param("s", $mobile);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// ✅ Fetch investments
$inv_stmt = $conn->prepare("SELECT * FROM investments WHERE user_id = ?");
$inv_stmt->bind_param("i", $user['id']);
$inv_stmt->execute();
$investments = $inv_stmt->get_result();

// ✅ Fetch real estate
$re_stmt = $conn->prepare("SELECT * FROM real_estate WHERE user_id = ?");
$re_stmt->bind_param("i", $user['id']);
$re_stmt->execute();
$real_estates = $re_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Dashboard | Aditya Reality & Investment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Enhanced Animations & Interactivity */
        * {
            scroll-behavior: smooth;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: backgroundFloat 25s ease-in-out infinite;
            z-index: -2;
        }
        
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-40px) rotate(3deg); }
            50% { transform: translateY(30px) rotate(-2deg); }
            75% { transform: translateY(-20px) rotate(1deg); }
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
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        header.scrolled {
            background: rgba(34, 34, 34, 0.95) !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        }
        
        .logo {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 0 10px rgba(102, 126, 234, 0.3));
        }
        
        header nav a {
            color: white !important;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 20px;
            position: relative;
        }
        
        header nav a:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .text-danger:hover {
            background: linear-gradient(45deg, #dc3545, #c82333) !important;
            color: white !important;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,700 1000,1000"/><circle fill="rgba(255,255,255,0.08)" cx="800" cy="200" r="150"/><circle fill="rgba(255,255,255,0.08)" cx="200" cy="300" r="100"/></svg>');
            animation: heroWave 12s ease-in-out infinite;
        }
        
        @keyframes heroWave {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-25px); }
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
        
        /* Enhanced Cards */
        .card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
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
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 30px 60px rgba(0,0,0,0.25);
        }
        
        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        /* Staggered card animations */
        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.3s; }
        .card:nth-child(3) { animation-delay: 0.5s; }
        
        .card-title {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: bold;
            position: relative;
            margin-bottom: 20px;
        }
        
        .card-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: underlineExpand 0.8s ease 0.8s both;
        }
        
        @keyframes underlineExpand {
            from { width: 0; }
            to { width: 60px; }
        }
        
        /* Profile Section Enhancement */
        .profile-info {
            display: grid;
            gap: 15px;
            animation: fadeInUp 0.6s ease 0.3s both;
        }
        
        .profile-info p {
            padding: 12px 15px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        
        .profile-info p:hover {
            background: rgba(102, 126, 234, 0.15);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Enhanced Tables */
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: tableSlideIn 0.8s ease 0.5s both;
        }
        
        @keyframes tableSlideIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .table-dark {
            background: linear-gradient(45deg, #333, #555);
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            animation: rowFadeIn 0.6s ease both;
        }
        
        .table tbody tr:nth-child(odd) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(even) { animation-delay: 0.2s; }
        
        @keyframes rowFadeIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table td, .table th {
            padding: 15px;
            vertical-align: middle;
        }
        
        /* Empty State Enhancement */
        .text-muted {
            color: #666 !important;
            font-style: italic;
            text-align: center;
            padding: 40px 20px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 15px;
            border: 2px dashed rgba(102, 126, 234, 0.3);
            animation: emptyStateFloat 3s ease-in-out infinite;
        }
        
        @keyframes emptyStateFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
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
        
        /* Floating Statistics */
        .floating-stats {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            animation: floatStats 4s ease-in-out infinite;
        }
        
        @keyframes floatStats {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .stat-card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            text-align: center;
            min-width: 120px;
        }
        
        .stat-card:hover {
            transform: scale(1.05);
            background: rgba(102, 126, 234, 0.9);
            color: white;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card:hover .stat-number {
            color: white;
            -webkit-text-fill-color: white;
        }
        
        .stat-label {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 5px;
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
            animation: floatParticles 18s linear infinite;
        }
        
        @keyframes floatParticles {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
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
        
        /* Amount Highlighting */
        .amount-highlight {
            color: #28a745;
            font-weight: bold;
            font-size: 1.1em;
            position: relative;
        }
        
        .amount-highlight::before {
            content: '₹';
            color: #667eea;
            font-weight: bold;
            margin-right: 2px;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .floating-stats {
                display: none;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .table-responsive {
                border-radius: 15px;
            }
            
            .profile-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="spinner"></div>
        <h4>Loading Your Dashboard</h4>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar" id="progressBar"></div>

<!-- Floating Particles -->
<div class="floating-particles" id="particles"></div>

<!-- Floating Stats -->
<div class="floating-stats" id="floatingStats">
    <div class="stat-card" title="Total Investment Records">
        <div class="stat-number" id="investmentCount">0</div>
        <div class="stat-label">Investments</div>
    </div>
    <div class="stat-card" title="Real Estate Holdings">
        <div class="stat-number" id="realEstateCount">0</div>
        <div class="stat-label">Properties</div>
    </div>
</div>

<header class="shadow-sm" id="navbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center py-3">
        <img src="image/ar_logo.png" alt="company_logo" style="width: 50px; length: 50px;">
        <div class="logo fw-bold fs-5">Aditya Reality & Investment</div>
        <nav class="d-flex flex-wrap gap-3">
            <a href="index.php" class="text-decoration-none">Home</a>
            <a href="logout.php" class="text-decoration-none text-danger">Logout</a>
        </nav>
    </div>
</header>

<section class="hero text-center p-4 text-white">
    <h1 class="fw-bold">Welcome, <?= htmlspecialchars($user['name']) ?></h1>
    <p class="lead">Your personal dashboard for investments & real estate</p>
</section>

<div class="container my-5">

    <!-- User Profile -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="card-title">Profile</h4>
            <div class="profile-info">
                <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Mobile:</strong> <?= htmlspecialchars($user['mobile_no']) ?></p>
            </div>
        </div>
    </div>

    <!-- Investments -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="card-title">Investment Records</h4>
            <?php if ($investments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Scheme</th>
                                <th>Amount (₹)</th>
                                <th>Invested On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $investments->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['scheme_name']) ?></td>
                                <td class="amount-highlight"><?= number_format($row['amount'], 2) ?></td>
                                <td><?= $row['invested_on'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No investments found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Real Estate -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="card-title">Real Estate Holdings</h4>
            <?php if ($real_estates->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Property</th>
                                <th>Type</th>
                                <th>Investment (₹)</th>
                                <th>Purchase Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $real_estates->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['property_name']) ?></td>
                                <td><?= htmlspecialchars($row['property_type']) ?></td>
                                <td class="amount-highlight"><?= number_format($row['investment_amount'], 2) ?></td>
                                <td><?= $row['purchase_date'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No real estate holdings found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Page Loading Animation
window.addEventListener('load', function() {
    setTimeout(function() {
        document.getElementById('pageLoader').style.opacity = '0';
        setTimeout(function() {
            document.getElementById('pageLoader').style.display = 'none';
        }, 500);
    }, 1500);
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
        if (document.querySelectorAll('.particle').length < 6) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 15 + 10 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 5 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
            
            particlesContainer.appendChild(particle);
            
            setTimeout(function() {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 25000);
        }
    }, 3000);
}

// Count Statistics
function updateStatistics() {
    // Count investment rows
    const investmentRows = document.querySelectorAll('.card:nth-child(2) tbody tr');
    const realEstateRows = document.querySelectorAll('.card:nth-child(3) tbody tr');
    
    const investmentCount = investmentRows.length;
    const realEstateCount = realEstateRows.length;
    
    // Animate counter updates
    animateCounter('investmentCount', investmentCount);
    animateCounter('realEstateCount', realEstateCount);
}

// Animate number counting
function animateCounter(elementId, target) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    let current = 0;
    const increment = Math.ceil(target / 20);
    const timer = setInterval(function() {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = current;
    }, 50);
}

// Enhanced Table Interactions
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    updateStatistics();
    
    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(function(row, index) {
        // Add staggered animation delays
        row.style.animationDelay = (index * 0.1) + 's';
        
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Enhanced profile info animations
    const profileItems = document.querySelectorAll('.profile-info p');
    profileItems.forEach(function(item, index) {
        item.style.animationDelay = (index * 0.2) + 's';
    });
    
    // Add click effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(function(card) {
        card.addEventListener('click', function(e) {
            // Create ripple effect
            const ripple = document.createElement('div');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(102, 126, 234, 0.3)';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'rippleEffect 0.6s linear';
            ripple.style.pointerEvents = 'none';
            
            this.appendChild(ripple);
            
            setTimeout(function() {
                ripple.remove();
            }, 600);
        });
    });
});

// Scroll Animations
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

// Enhanced amount highlighting
function highlightAmounts() {
    const amounts = document.querySelectorAll('.amount-highlight');
    amounts.forEach(function(amount, index) {
        setTimeout(function() {
            amount.style.animation = 'amountGlow 0.8s ease';
        }, index * 200);
    });
}

// Initialize amount highlighting after page load
window.addEventListener('load', function() {
    setTimeout(highlightAmounts, 2000);
});

// Add welcome message animation
function showWelcomeMessage() {
    const heroSection = document.querySelector('.hero');
    if (heroSection) {
        setTimeout(function() {
            heroSection.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9))';
        }, 2000);
    }
}

// Initialize welcome animation
window.addEventListener('load', showWelcomeMessage);

// Table responsive enhancements for mobile
function enhanceTableResponsiveness() {
    const tables = document.querySelectorAll('.table');
    tables.forEach(function(table) {
        if (window.innerWidth < 768) {
            table.classList.add('table-sm');
        } else {
            table.classList.remove('table-sm');
        }
    });
}

// Check responsiveness on load and resize
window.addEventListener('load', enhanceTableResponsiveness);
window.addEventListener('resize', enhanceTableResponsiveness);
</script>

<style>
/* Additional animations */
@keyframes amountGlow {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); color: #28a745; text-shadow: 0 0 10px rgba(40, 167, 69, 0.5); }
    100% { transform: scale(1); }
}

@keyframes rippleEffect {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

/* Enhanced responsive table */
.table-responsive {
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* Loading skeleton effect for empty states */
.text-muted::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
    animation: skeletonShimmer 2s ease-in-out infinite;
}

@keyframes skeletonShimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
</style>

</body>
</html>