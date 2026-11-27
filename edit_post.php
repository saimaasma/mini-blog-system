<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid post ID.");
}

$id = (int) $_GET["id"];
$user_id = (int) $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, title, content
     FROM posts
     WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$post) {
    die("Post not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if (empty($title) || empty($content)) {

        $message = "Please fill in all fields.";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE posts
             SET title = ?, content = ?
             WHERE id = ? AND user_id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssii",
            $title,
            $content,
            $id,
            $user_id
        );

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            header("Location: my_posts.php");
            exit;
        } else {
            $message = "Post update failed.";
            mysqli_stmt_close($update);
        }
    }

    $post["title"] = $title;
    $post["content"] = $content;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Mini Blog</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <nav class="navbar">
        <div class="logo">Mini Blog</div>

        <div class="nav-links">
            <a href="dashboard.php">Home</a>
            <a href="create_post.php">Create Post</a>
            <a href="my_posts.php">My Posts</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <h1>Edit Blog Post</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Post Title:</label>

        <input
            type="text"
            name="title"
            value="<?php echo htmlspecialchars($post["title"]); ?>"
            required
        >

        <br><br>

        <label>Post Content:</label>

        <textarea name="content" rows="10" required><?php
            echo htmlspecialchars($post["content"]);
        ?></textarea>

        <br><br>

        <button type="submit">Update Post</button>

        <a href="my_posts.php">Cancel</a>

    </form>

</body>
</html>