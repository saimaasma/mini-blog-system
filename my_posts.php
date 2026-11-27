<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT posts.id, posts.title, posts.content,
            posts.created_at, categories.name AS category_name
     FROM posts
     LEFT JOIN categories ON posts.category_id = categories.id
     WHERE posts.user_id = ?
     ORDER BY posts.created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts - Mini Blog</title>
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

<h1>My Blog Posts</h1>

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($post = mysqli_fetch_assoc($result)): ?>

        <div class="post">

            <h2>
                <?php echo htmlspecialchars($post["title"]); ?>
            </h2>

            <p>
                <strong>Category:</strong>
                <?php echo htmlspecialchars($post["category_name"] ?? "Uncategorized"); ?>
            </p>

            <p class="post-content">
                <?php echo htmlspecialchars($post["content"]); ?>
            </p>

            <p>
                <small>
                    Published:
                    <?php echo htmlspecialchars($post["created_at"]); ?>
                </small>
            </p>

            <div class="post-actions">

                <a class="edit-link"
                   href="edit_post.php?id=<?php echo (int) $post["id"]; ?>">
                    Edit
                </a>

                <form method="POST"
                      action="delete_post.php"
                      onsubmit="return confirm('Are you sure you want to delete this post?');">

                    <input type="hidden"
                           name="id"
                           value="<?php echo (int) $post["id"]; ?>">

                    <button type="submit" class="delete-button">
                        Delete
                    </button>

                </form>

            </div>

            <hr>

            <h3>Comments</h3>

            <?php
            $post_id = (int) $post["id"];

            $commentsStmt = $conn->prepare(
                "SELECT comments.id, comments.user_id,
                        comments.comment, comments.created_at,
                        users.username
                 FROM comments
                 JOIN users ON comments.user_id = users.id
                 WHERE comments.post_id = ?
                 ORDER BY comments.created_at DESC"
            );

            $commentsStmt->bind_param("i", $post_id);
            $commentsStmt->execute();

            $commentsResult = $commentsStmt->get_result();
            ?>

            <?php if ($commentsResult->num_rows > 0): ?>

                <?php while ($comment = $commentsResult->fetch_assoc()): ?>

                    <div class="comment">

                        <strong>
                            <?php echo htmlspecialchars($comment["username"]); ?>
                        </strong>

                        <p>
                            <?php echo htmlspecialchars($comment["comment"]); ?>
                        </p>

                        <small>
                            <?php echo htmlspecialchars($comment["created_at"]); ?>
                        </small>

                        <?php if ((int) $comment["user_id"] === $user_id): ?>

                            <form method="POST"
                                  action="delete_comment.php"
                                  onsubmit="return confirm('Are you sure you want to delete this comment?');">

                                <input type="hidden"
                                       name="comment_id"
                                       value="<?php echo (int) $comment["id"]; ?>">

                                <button type="submit" class="delete-button">
                                    Delete Comment
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No comments yet.</p>

            <?php endif; ?>

            <?php $commentsStmt->close(); ?>

            <form method="POST"
                  action="add_comment.php"
                  class="validate-form">

                <input type="hidden"
                       name="post_id"
                       value="<?php echo $post_id; ?>">

                <label>Write a Comment</label>

                <textarea name="comment"
                          rows="3"
                          placeholder="Write your comment here..."
                          required></textarea>

                <button type="submit">Submit Comment</button>

            </form>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>You have not published any posts yet.</p>

<?php endif; ?>

<?php mysqli_stmt_close($stmt); ?>

<script src="js/script.js"></script>

</body>
</html>