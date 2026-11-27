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
$post_id = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);
$comment = trim($_POST["comment"] ?? "");

if (!$post_id || $comment === "") {
    header("Location: my_posts.php");
    exit;
}

$check = $conn->prepare("SELECT id FROM posts WHERE id = ?");
$check->bind_param("i", $post_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    $check->close();
    header("Location: my_posts.php");
    exit;
}

$check->close();

$stmt = $conn->prepare(
    "INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)"
);

$stmt->bind_param("iis", $post_id, $user_id, $comment);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: my_posts.php");
    exit;
}

$stmt->close();
die("Unable to save comment.");
?>