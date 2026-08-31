<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM movies WHERE movie_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Movie - MondyCinema</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff512f, #dd2476);
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    header {
      width: 100%;
      background: #111;
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h2 {
      margin: 0;
      color: #ff512f;
    }
    nav a {
      color: #fff;
      margin-left: 15px;
      text-decoration: none;
      font-weight: bold;
    }
    nav a:hover {
      color: #ff512f;
    }
    .form-box {
      background: #fff;
      margin-top: 40px;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.3);
      width: 450px;
    }
    .form-box h3 {
      color: #dd2476;
      margin-bottom: 20px;
      text-align: center;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
    }
    input[type="text"],
    input[type="number"],
    input[type="datetime-local"],
    input[type="file"] {
      width: 95%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #ff512f;
      border: none;
      color: #fff;
      font-size: 16px;
      border-radius: 25px;
      cursor: pointer;
      margin-top: 20px;
    }
    button:hover {
      background: #dd2476;
    }
  </style>
</head>
<body>
<header>
  <h2>🎬 Edit Movie</h2>
  <nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="form-box">
  <h3>Update Movie Details</h3>
  <form method="POST" action="update_movie.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $movie['movie_id']; ?>">
    
    <label>Title:</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
    
    <label>Genre:</label>
    <input type="text" name="genre" value="<?php echo htmlspecialchars($movie['genre']); ?>" required>
    
    <label>Duration (mins):</label>
    <input type="number" name="duration" value="<?php echo htmlspecialchars($movie['duration']); ?>" required>
    
    <label>Showtime:</label>
    <input type="datetime-local" name="showtime" value="<?php echo date('Y-m-d\TH:i', strtotime($movie['showtime'])); ?>" required>
    
    <label>Poster:</label>
    <input type="file" name="poster">
    
    <button type="submit">Update Movie</button>
  </form>
</div>
</body>
</html>
