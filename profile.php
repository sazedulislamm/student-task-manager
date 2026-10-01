<?php

require_once "includes/auth.php";
require_once "config/database.php";

$backgroundImage = "images/Pic_3_wi.gif";
$stmt = $pdo->prepare("
    SELECT name, email, created_at
    FROM users
    WHERE id = ?
");

$stmt->execute([
    $_SESSION["user_id"]
]);

$user = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Profile - Student Task Manager</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body style="background-image: url('<?php echo $backgroundImage; ?>');
background-repeat: no-repeat; background-position: center; background-size: cover; height: 100vh">

<nav class="navbar">

    <a href="dashboard.php" class="logo">
        Student Task Manager
    </a>

    <div class="nav-links">

        <a href="index.php" class="nav-link">Home</a>

        <a href="dashboard.php" class="nav-link">Dashboard</a>

        <a href="profile.php" class="nav-link active">Profile</a>

        <a href="logout.php" class="nav-link nav-link-muted">Logout</a>

    </div>

</nav>

<main class="form-container">

    <div class="form-card">

        <a href="dashboard.php" class="back-link">&larr; Back to dashboard</a>

        <div class="profile-heading">
            <div class="profile-avatar">
                <?= htmlspecialchars(strtoupper(substr($user["name"], 0, 1))) ?>
            </div>

            <div>
                <p class="eyebrow">Account overview</p>
                <h1>My Profile</h1>
            </div>
        </div>

        <div class="profile-details">
            <div class="profile-detail">
                <span>Name</span>
                <strong><?= htmlspecialchars($user["name"]) ?></strong>
            </div>

            <div class="profile-detail">
                <span>Email address</span>
                <strong><?= htmlspecialchars($user["email"]) ?></strong>
            </div>

            <div class="profile-detail">
                <span>Member since</span>
                <strong><?= htmlspecialchars($user["created_at"]) ?></strong>
            </div>
        </div>

    </div>

</main>
<script src="js/script.js"></script>

</body>

</html>
