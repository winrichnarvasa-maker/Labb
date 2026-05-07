<?php
session_start();
require_once '../config/db.php';

$errors = [];
$fullname = $email = $username = "";

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Input Validation
    if (empty($fullname)) {
        $errors['fullname'] = "Full name is required.";
    }
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    }
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    }
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }
    if ($password !== $confirm) {
        $errors['confirm'] = "Passwords do not match.";
    }

    // Duplicate Checking (runs only if no input validation error occurs.)
    if (empty($errors)) {
        $check = $conn->prepare("SELECT email, username FROM users WHERE email=? OR username=?");
        $check->bind_param("ss", $email, $username);
        $check->execute();
        $result = $check->get_result();

        while ($row = $result->fetch_assoc()) {
            if ($row['email'] === $email) {
                $errors['email'] = "Email already exists.";
            }
            if ($row['username'] === $username) {
                $errors['username'] = "Username already exists.";
            }
        }
    }

    // Information Insertion
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $fullname, $email, $username, $hashed);

        if ($stmt->execute()) {
            $_SESSION['registered'] = true;
            header("Location: success.php");
            exit();
        }else {
            $errors['email'] = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account - API Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="auth-page">
    <div class="shape circle-1"></div>
    <div class="shape circle-2"></div>

    <div class="auth-container" style="max-width: 500px;"> <div class="glass-card">
            <h2 class="auth-title">Join Us</h2>
            <p class="auth-subtitle">Create your account to get started</p>
            
            <form action="" method="POST">
                <div class="input-row">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" required placeholder="John Doe">
                    </div>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="john@example.com">
                </div>

                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="johndoe123">
                </div>
                
                <div class="input-row" style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>Confirm</label>
                        <input type="password" name="confirm_password" required placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" class="btn-auth">Create Account</button>
            </form>
            
            <p class="auth-footer">Already have an account? <a href="login.php">Sign In</a></p>
        </div>
    </div>
</body>
</html>