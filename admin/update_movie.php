<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$genre = $_POST['genre'];
$duration = $_POST['duration'];
$showtime = $_POST['showtime'];
$poster = null;

if (!empty($_FILES['poster']['name'])) {
    $poster = time() . "_" . $_FILES['poster']['name'];
    move_uploaded_file($_FILES['poster']['tmp_name'], "../uploads/" . $poster);
}

if ($poster) {
    $stmt = $conn->prepare("UPDATE movies SET title=?, genre=?, duration=?, showtime=?, poster=? WHERE movie_id=?");
    $stmt->bind_param("ssissi", $title, $genre, $duration, $showtime, $poster, $id);
} else {
    $stmt = $conn->prepare("UPDATE movies SET title=?, genre=?, duration=?, showtime=? WHERE movie_id=?");
    $stmt->bind_param("ssisi", $title, $genre, $duration, $showtime, $id);
}

if ($stmt->execute()) {
    echo "<script>alert('Movie updated!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
}
?>
