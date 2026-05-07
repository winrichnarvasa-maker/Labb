<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?auth=required");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="brand">
                <h1 class="app-title">DummyJSON App</h1>
            </div>

            <nav class="navbar">
                <a class="navlink active" href="dashboard.php">Dashboard</a>
                <a class="navlink" href="products.php">Products</a>
                <a class="navlink" href="users.php">Users</a>
                <a class="navlink" href="posts.php">Posts</a>
            </nav>

            <a class="btn logout-btn" href="../auth/logout.php">Logout</a>
        </header>

        <main class="main-section">
            <section class="hero-block">
                <h2 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
                <p class="page-subtitle">Select a category to explore live API data.</p>
            </section>

            <section class="card-container">
                <div class="card">
                    <div class="card-icon">🛒</div>
                    <h3 class="card-title">Products</h3>
                    <p class="card-copy">Explore catalog<br>Manage inventory</p>
                    <a class="card-button" href="products.php">View Products</a>
                </div>

                <div class="card">
                    <div class="card-icon">👥</div>
                    <h3 class="card-title">Users</h3>
                    <p class="card-copy">View user data<br>Profile management</p>
                    <a class="card-button" href="users.php">View Users</a>
                </div>

                <div class="card">
                    <div class="card-icon">📝</div>
                    <h3 class="card-title">Posts</h3>
                    <p class="card-copy">Read articles<br>Community content</p>
                    <a class="card-button" href="posts.php">View Posts</a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>