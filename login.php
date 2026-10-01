<?php

require_once "includes/security.php";
require_once "config/database.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$backgroundImage = "images/WI_Background.gif";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf_token();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Email and password are required.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit;

        } else {

            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Student Task Manager</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-image: url('<?php echo $backgroundImage; ?>');
background-repeat: no-repeat; background-position: center; background-size: cover; height:600px">
<!--body style="background-image: url('<?php echo $backgroundImage; ?>'); height: 400px; width:400px"*/t-->


<div class="auth-container">

    <div class="auth-box">

        <a href="index.php" class="back-link">&larr; Back to home</a>

        <h1>Welcome Back</h1>

        <p>Login to manage your tasks.</p>

        <?php if ($message): ?>
            <div class="error">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["registered"])): ?>
            <div class="success">
                Registration successful. Please login.
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

            <label>Email</label>

            <input
                type="email"
                name="email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

            <button type="submit">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>
</div>
<script src="js/script.js"></script>

</body>
</html>
