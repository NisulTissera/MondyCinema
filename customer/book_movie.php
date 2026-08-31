<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit();
}
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $movie_id = $_POST['movie_id'];
    $customer_id = $_SESSION['customer_id'];

    $stmt = $conn->prepare("INSERT INTO bookings (movie_id, customer_id, status, created_at) VALUES (?, ?, 'Pending', NOW())");
    $stmt->bind_param("ii", $movie_id, $customer_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Booking request sent!'); window.location='customer_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error booking movie.');</script>";
    }
}

$movies = $conn->query("SELECT * FROM movies ORDER BY title ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Movie - MondyCinema</title>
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
      margin-top: 50px;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.3);
      width: 400px;
      text-align: center;
    }
    .form-box h3 {
      color: #dd2476;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 10px;
    }
    select {
      width: 90%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
    }
    button {
      width: 95%;
      padding: 12px;
      background: #ff512f;
      border: none;
      color: #fff;
      font-size: 16px;
      border-radius: 25px;
      cursor: pointer;
    }
    button:hover {
      background: #dd2476;
    }
  </style>
</head>
<body>
<header>
  <h2>🎬 MondyCinema</h2>
  <nav>
    <a href="customer_dashboard.php">Dashboard</a>
    <a href="update_profile.php">Update Profile</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="form-box">
  <h3>Book Your Favorite Movie 🎟</h3>
  <form method="POST" action="book_movie.php">
    <label for="movie">Choose a Movie:</label>
    <select name="movie_id" id="movie" required>
      <?php while($row = $movies->fetch_assoc()): ?>
        <option value="<?php echo $row['movie_id']; ?>">
          <?php echo $row['title']; ?> — <?php echo date("M d, Y H:i", strtotime($row['showtime'])); ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button type="submit">Confirm Booking</button>
  </form>
</div>
</body>
</html>

