<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid category ID.");
}

$category_id = (int) $_GET['id'];

$categoryStmt = mysqli_prepare(
    $conn,
    "SELECT name FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($categoryStmt, "i", $category_id);
mysqli_stmt_execute($categoryStmt);

$categoryResult = mysqli_stmt_get_result($categoryStmt);
$category = mysqli_fetch_assoc($categoryResult);

if (!$category) {
    die("Category not found.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT posts.id, posts.title, posts.content,
            posts.created_at, users.username
     FROM posts
     JOIN users ON posts.user_id = users.id
     WHERE posts.category_id = ?
     ORDER BY posts.created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $category_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Posts - Mini Blog</title>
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

<h1>
    <?php echo htmlspecialchars($category['name']); ?> Posts
</h1>

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($post = mysqli_fetch_assoc($result)): ?>

        <div class="post">

            <h2>
                <?php echo htmlspecialchars($post['title']); ?>
            </h2>

            <p>
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </p>

            <p>
                <strong>Author:</strong>
                <?php echo htmlspecialchars($post['username']); ?>
            </p>

            <small>
                Published:
                <?php echo htmlspecialchars($post['created_at']); ?>
            </small>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No posts found in this category.</p>

<?php endif; ?>

<p><a href="categories.php">Back to Categories</a></p>

<?php
mysqli_stmt_close($stmt);
mysqli_stmt_close($categoryStmt);
?>

</body>
</html>