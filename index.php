<?php

require_once "includes/security.php";

$isAuthenticated = isset($_SESSION["user_id"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Task Manager</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar">

    <a href="index.php" class="logo">
        Student Task Manager
    </a>

    <div class="nav-links">
        <a href="index.php" class="nav-link active">Home</a>

        <?php if ($isAuthenticated): ?>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="profile.php" class="nav-link">Profile</a>
            <a href="logout.php" class="nav-link nav-link-muted">Logout</a>
        <?php else: ?>
            <a href="login.php" class="nav-link">Login</a>
            <a href="register.php" class="nav-link">Register</a>
        <?php endif; ?>
    </div>

</nav>

<section class="hero">

    <h1>Manage Your Academic Tasks</h1>

    <p>
        Organize assignments, projects and study tasks
        in one simple platform.
    </p>

    <div>

        <?php if ($isAuthenticated): ?>
            <a class="btn" href="dashboard.php">
                Open Dashboard
            </a>

            <a class="btn secondary" href="profile.php">
                View Profile
            </a>
        <?php else: ?>
            <a class="btn" href="register.php">
                Get Started
            </a>

            <a class="btn secondary" href="login.php">
                Login
            </a>
        <?php endif; ?>

    </div>

</section>

<section class="features">

    <div class="feature-card">
        <h2>Organize</h2>
        <p>
            Keep all your academic tasks organized.
        </p>
    </div>

    <div class="feature-card">
        <h2>Track</h2>
        <p>
            Track pending, active and completed tasks.
        </p>
    </div>

    <div class="feature-card">
        <h2>Search</h2>
        <p>
            Quickly find tasks using search and filters.
        </p>
    </div>

</section>
<script src="js/script.js"></script>

</body>
</html>
