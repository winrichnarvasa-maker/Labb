<?php
session_start();
if (!isset($_SESSION['registered'])) {
    header("Location: login.php");
    exit();
}

unset($_SESSION['registered']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Successful Registration</title>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card success-card">
            <h2 class="success-title">Registration Successful</h2>

            <p class="success-message">
                Your account has been successfully registered.
            </p>

            <a class="btn auth-btn" href="login.php">Sign In</a>
        </div>
    </div>
</body>
</html>