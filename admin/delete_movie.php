<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM movies WHERE movie_id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Movie deleted!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "<script>alert('Error deleting movie.');</script>";
}
?>
