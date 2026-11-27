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

$user_id = (int) $_SESSION["user_id"];
$comment_id = filter_input(INPUT_POST, "comment_id", FILTER_VALIDATE_INT);

if (!$comment_id) {
    header("Location: my_posts.php");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM comments WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $comment_id, $user_id);
$stmt->execute();
$stmt->close();

header("Location: my_posts.php");
exit;
?>