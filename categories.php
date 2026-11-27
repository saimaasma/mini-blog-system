<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM categories ORDER BY name ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Mini Blog</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar">
    <div class="logo">Mini Blog</div>

    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="create_post.php">Create Post</a>
        <a href="my_posts.php">My Posts</a>
        <a href="categories.php">Categories</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<h1>Blog Categories</h1>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

    <?php while ($category = mysqli_fetch_assoc($result)): ?>

        <div class="post">

            <h2>
                <a href="category_posts.php?id=<?php echo (int) $category['id']; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </a>
            </h2>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No categories found.</p>

<?php endif; ?>

</body>
</html>