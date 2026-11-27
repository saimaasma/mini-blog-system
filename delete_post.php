<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_posts.php");
    exit;
}

if (
    !isset($_POST["id"]) ||
    !filter_var($_POST["id"], FILTER_VALIDATE_INT)
) {
    die("Invalid post ID.");
}

$id = (int) $_POST["id"];
$user_id = (int) $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM posts WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: my_posts.php");
    exit;
} else {
    echo "Post deletion failed.";
}

mysqli_stmt_close($stmt);
?>