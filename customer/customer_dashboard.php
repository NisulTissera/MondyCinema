<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}
include "../config/db.php";

$customer_id = $_SESSION['customer_id'];
$name = $_SESSION['customer_name'] ?? "Guest";

// Fetch user bookings
$stmt = $conn->prepare("SELECT b.booking_id, m.title, m.showtime, b.status 
                        FROM bookings b 
                        JOIN movies m ON b.movie_id = m.movie_id 
                        WHERE b.customer_id = ? 
                        ORDER BY m.showtime DESC");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Dashboard - MondyCinema</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff512f, #dd2476);
      margin: 0;
      color: #333;
    }
    header {
      background: #222;
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h2 {
      margin: 0;
    }
    nav a {
      margin-left: 15px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
    }
    nav a:hover {
      color: #ffeb3b;
    }

    .container {
      background: #fff;
      margin: 30px auto;
      padding: 30px;
      border-radius: 12px;
      width: 80%;
      max-width: 900px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }
    h3 {
      color: #dd2476;
      border-bottom: 2px solid #ff512f;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }

    .bookings {
      width: 100%;
      border-collapse: collapse;
    }
    .bookings th, .bookings td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    .bookings th {
      background: #ff512f;
      color: #fff;
    }
    .bookings tr:nth-child(even) {
      background: #f9f9f9;
    }
    .status {
      font-weight: bold;
      padding: 5px 10px;
      border-radius: 8px;
    }
    .status.pending { background: orange; color: #fff; }
    .status.confirmed { background: green; color: #fff; }
    .status.rejected { background: red; color: #fff; }

    .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      border-radius: 25px;
      background: #dd2476;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #ff512f;
    }
  </style>
</head>
<body>
<header>
  <h2>🎟️ Welcome, <?php echo htmlspecialchars($name); ?></h2>
  <nav>
    <a href="../index.php">Home</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <h3>Your Bookings</h3>
  <?php if ($bookings->num_rows > 0): ?>
    <table class="bookings">
      <tr>
        <th>Movie Title</th>
        <th>Showtime</th>
        <th>Status</th>
      </tr>
      <?php while($row = $bookings->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['title']; ?></td>
          <td><?php echo date("M d, Y H:i", strtotime($row['showtime'])); ?></td>
          <td>
            <span class="status <?php echo strtolower($row['status']); ?>">
              <?php echo ucfirst($row['status']); ?>
            </span>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>You don’t have any bookings yet. 🍿</p>
  <?php endif; ?>

  <a href="book_movie.php" class="btn">🎬 Book Another Movie</a>
  <a href="update_profile.php" class="btn">👤 Update Profile</a>
</div>
</div>
</body>
</html>
