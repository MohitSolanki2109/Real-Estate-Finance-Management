<?php 
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investment Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">AdvisorPro</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="investment.php">Investment</a>
        <a href="clients.php">Clients</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="Investment-dashboard">
    <h2>Investment Overview</h2>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card">
            <h3>Total Clients</h3>
            <p class="big-number"><?php echo $total_clients; ?></p>
        </div>
        <div class="card">
            <h3>Total Investments</h3>
            <p class="big-number">₹14,50,000</p>
        </div>
        <div class="card">
            <h3>Average ROI</h3>
            <p class="big-number">11.5%</p>
        </div>
    </div>

    <!-- Investment Cards -->
    <h3 style="margin-top:30px;">Current Investments</h3>
    <div class="investment-cards">
        <?php foreach ($investments as $inv): ?>
        <div class="invest-card">
            <h4><?php echo $inv['company']; ?></h4>
            <p><strong>Investment Type:</strong> <?php echo $inv['type']; ?></p>
            <p><strong>Amount:</strong> <?php echo $inv['amount']; ?></p>
            <p><strong>Expected Returns:</strong> <?php echo $inv['returns']; ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    <p>© <?php echo date("Y"); ?> AdvisorPro | All Rights Reserved</p>
</footer>
</body>
</html>
