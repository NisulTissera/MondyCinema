<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $duration = $_POST['duration'];
    $showtime = $_POST['showtime'];
    $poster = "placeholder.jpg";

    // Upload poster
    if (!empty($_FILES['poster']['name'])) {
        $poster = time() . "_" . $_FILES['poster']['name'];
        move_uploaded_file($_FILES['poster']['tmp_name'], "../uploads/" . $poster);
    }

    $stmt = $conn->prepare("INSERT INTO movies (title, genre, duration, showtime, poster) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $title, $genre, $duration, $showtime, $poster);

    if ($stmt->execute()) {
        echo "<script>alert('Movie added!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Movie</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h2>Add Movie</h2>
  <nav><a href="admin_dashboard.php">Dashboard</a> | <a href="../logout.php">Logout</a></nav>
</header>

<section>
  <form method="POST" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required>
    <label>Genre:</label>
    <input type="text" name="genre" required>
    <label>Duration (mins):</label>
    <input type="number" name="duration" required>
    <label>Showtime:</label>
    <input type="datetime-local" name="showtime" required>
    <label>Poster:</label>
    <input type="file" name="poster">
    <button type="submit" class="btn">Add</button>
  </form>
</section>
</body>
</html>
