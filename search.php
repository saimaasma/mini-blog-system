<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$search = "";
$result = null;

if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    if ($search !== "") {

        $keyword = "%" . $search . "%";

        $stmt = $conn->prepare(
            "SELECT posts.id, posts.title, posts.content,
                    posts.created_at, categories.name AS category_name,
                    users.username
             FROM posts
             LEFT JOIN categories ON posts.category_id = categories.id
             JOIN users ON posts.user_id = users.id
             WHERE posts.title LIKE ? OR posts.content LIKE ?
             ORDER BY posts.created_at DESC"
        );

        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();

        $result = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Posts - Mini Blog</title>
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
        <a href="search.php">Search</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<h1>Search Blog Posts</h1>

<form method="GET" action="search.php">

    <label>Enter a keyword</label>

    <input
        type="text"
        name="search"
        placeholder="Search by title or content..."
        value="<?php echo htmlspecialchars($search); ?>"
        required
    >

    <button type="submit">Search</button>

</form>

<?php if ($search !== ""): ?>

    <h2>Search Results</h2>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($post = $result->fetch_assoc()): ?>

            <div class="post">

                <h2>
                    <?php echo htmlspecialchars($post["title"]); ?>
                </h2>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($post["category_name"] ?? "Uncategorized"); ?>
                </p>

                <p>
                    <strong>Author:</strong>
                    <?php echo htmlspecialchars($post["username"]); ?>
                </p>

                <p class="post-content">
                    <?php echo htmlspecialchars($post["content"]); ?>
                </p>

                <small>
                    Published:
                    <?php echo htmlspecialchars($post["created_at"]); ?>
                </small>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No matching posts found.</p>

    <?php endif; ?>

<?php endif; ?>
<script src="js/script.js"></script>
</body>
</html>