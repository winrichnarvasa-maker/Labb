<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?auth=required");
    exit();
}

$data = json_decode(file_get_contents("https://dummyjson.com/products"), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Products</title>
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
            <a class="navlink active" href="products.php">Products</a>
            <a class="navlink" href="users.php">Users</a>
            <a class="navlink" href="posts.php">Posts</a>
            <a class="navlink logout" href="../auth/logout.php">Logout</a>
          </nav>

          <!-- Main Section -->
           <main class="main-section">
                <h2 class="page-title">Products</h2>

                <div class="grid-container">
                    <?php foreach ($data['products'] as $p): ?>
                        <div class="product-card">
                            <h3 class="product-title">
                                <?= htmlspecialchars($p['title']) ?>
                            </h3>
                            
                            <p class="product-price">
                                Price: <?= $p['price'] ?>
                            </p>

                            <p class="product-category">
                                Category: <?= htmlspecialchars($p['category']) ?>
                            </p>

                            <p class="product-stock">
                                Stock: <?= $p['stock'] ?>
                            </p>

                        </div>
                        <?php endforeach; ?>
                </div>
           </main>
    </div>
</body>
</html>