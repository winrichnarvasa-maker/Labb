<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?auth=required");
    exit();
}

$data = json_decode(file_get_contents("https://dummyjson.com/users"), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Users</title>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1 class="app-title">DummyJSON App</h1>
        </header>

        <!-- Navigation Bar -->
          <nav class="navbar">
            <a class="navlink" href="dashboard.php">Dashboard</a>
            <a class="navlink" href="products.php">Products</a>
            <a class="navlink active" href="users.php">Users</a>
            <a class="navlink" href="posts.php">Posts</a>
            <a class="navlink logout" href="../auth/logout.php">Logout</a>
          </nav>

          <!-- Main Section -->
           <main class="main-section">
            <h2 class="page-title">Users</h2>
            
            <div class="list-container">
                <?php foreach ($data['users'] as $u): ?>

                    <div class="user-card">
                        <h3 class="user-name">
                            <?= htmlspecialchars($u['firstName'] . " " . $u['lastName']) ?>
                        </h3>

                        <p class="user-email">
                            Email: <?= htmlspecialchars($u['email']) ?>
                        </p>

                        <p class="user-age">
                            Age: <?= $u['age'] ?>
                        </p>

                        <a class="btn view-cart-btn" 
                        href="user_cart.php?user_id=<?= $u['id'] ?>">
                            View Cart
                        </a>
                    </div>
                    <?php endforeach; ?>
            </div>
           </main>
    </div>
</body>
</html>