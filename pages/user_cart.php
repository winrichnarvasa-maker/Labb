<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?auth=required");
    exit();
}

if (!isset($_GET['user_id'])) {
    echo "Invalid Request.";
    exit();
}

$user_id = $_GET['user_id'];
$carts = json_decode(file_get_contents("https://dummyjson.com/carts"), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>User Cart</title>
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
            <a class="navlink" href="users.php">Users</a>
            <a class="navlink" href="posts.php">Posts</a>
            <a class="navlink" href="../auth/logout.php">Logout</a>
          </nav>

          <!-- Main Section -->
           <main class="main-section">
                <h2 class="page-title">User Cart</h2>

                <?php foreach ($carts['carts'] as $cart) {
                    if ($cart['userId'] == $user_id):
                ?>

                <div class="cart-summary">
                    <p class="cart-id">Cart ID: <?= $cart['id'] ?></p>
                    <p class="cart-total">Total Price: <?= $cart['total'] ?></p>
                    <p class="cart-items-count">Total Products: <?= $cart['totalProducts'] ?></p>
                </div>

                <div class="cart-items">
                    <?php foreach ($cart['products'] as $prod): ?>

                        <div class="cart-item">
                            <p class="item-title"><?= htmlspecialchars($prod['title']) ?></p>
                            <p class="item-qty">Qty: <?= $prod['quantity'] ?></p>
                            <p class="item-price">Price: <?= $prod['price'] ?></p>
                        </div>
                        <?php endforeach; ?>
                </div>
                <?php endif; } ?>
           </main>
</body>
</html>