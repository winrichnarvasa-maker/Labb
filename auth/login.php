<?php
session_start();
// Change line 10 to exactly this:
require_once '../config/db.php';

$errors = [];
$input = "";

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = trim($_POST['input'] ?? '');
    $password = $_POST['password'] ?? '';

    // Input Validation
    if (empty($input)) {
        $errors['input'] = "Email or Username is required.";
    }
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    // Input Authentication (runs if no validation error occurs.)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
        $stmt->bind_param("ss", $input, $input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user['username'];
                header("Location: ../pages/dashboard.php");
                exit();
            }else {
                $errors['password'] = "Incorrect password.";
            }
        }else {
            $errors['input'] = "User not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In - API Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="auth-page">
    <div class="shape circle-1"></div>
    <div class="shape triangle-1"></div>

    <div class="auth-container">
        <div class="glass-card">
            <h2 class="auth-title">Welcome Back</h2>
            <p class="auth-subtitle">Login to access your dashboard</p>
            
            <form action="" method="POST">
                <div class="input-group">
                    <label>Username or Email</label>
                    <input type="text" name="input" required placeholder="Enter your username">
                </div>
                
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-auth">Sign In</button>
            </form>
            
            <p class="auth-footer">Don't have an account? <a href="register.php">Sign Up</a></p>
        </div>
    </div>
</body>
</html>