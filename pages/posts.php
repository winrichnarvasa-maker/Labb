<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?auth=required");
    exit();
}

$data = json_decode(file_get_contents("https://dummyjson.com/posts"), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Posts</title>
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
            <a class="navlink active" href="posts.php">Posts</a>
            <a class="navlink logout" href="../auth/logout.php">Logout</a>
          </nav>

          <!-- Main Section -->
           <main class="main-section">
                <h2 class="page-title">Posts</h2>

                <div class="posts-container">
                    <?php foreach ($data['posts'] as $post): ?>
                        <div class="post-card">
                            <h3 class="post-title">
                                <?= htmlspecialchars($post['title']) ?>
                            </h3>

                            <p class="post-body">
                                <?= htmlspecialchars($post['body']) ?>
                            </p>

                            <p class="post-reactions">
                                Likes: <?= $post['reactions']['likes'] ?>
                                Dislikes: <?= $post['reactions']['dislikes'] ?>
                            </p>
                        </div>
                        <?php endforeach; ?>
                </div>
           </main>
</body>
</html>