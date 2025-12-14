<?php session_start(); ?>
<header>
    <div class="logo">AdvisorPro</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <?php if (isset($_SESSION['loggedin'])): ?>
            <a href="clients.php">Client Portal</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
        <a href="contact.php">Contact</a>
    </nav>
</header>
