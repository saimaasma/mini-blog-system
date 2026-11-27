<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int) $_POST['category_id'];
    $user_id = (int) $_SESSION['user_id'];

    $check = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    $check->bind_param("i", $category_id);
    $check->execute();
    $category_result = $check->get_result();

    if ($title == "" || $content == "" || $category_result->num_rows == 0) {
        $message = "Please fill all fields and select a valid category.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO posts (user_id, category_id, title, content) VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("iiss", $user_id, $category_id, $title, $content);

        if ($stmt->execute()) {
            header("Location: my_posts.php");
            exit;
        } else {
            $message = "Error creating post.";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post - Mini Blog</title>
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

<h1>Create New Post</h1>

<?php if ($message != ""): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST" class="validate-form">

    <label>Post Title</label>
    <input type="text" name="title" required>

    <label>Choose Category</label>
    <select name="category_id" required>
        <option value="">Select Category</option>

        <?php while ($category = mysqli_fetch_assoc($categories)): ?>
            <option value="<?php echo $category['id']; ?>">
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
        <?php endwhile; ?>

    </select>

    <label>Post Content</label>
    <textarea name="content" rows="8" required></textarea>

    <button type="submit">Publish Post</button>

</form>
<script src="js/script.js"></script>
</body>
</html>