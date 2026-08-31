<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
include "../config/db.php";

// Handle Add Movie form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $duration = $_POST['duration'];
    $showtime = $_POST['showtime'];
    $poster = "placeholder.jpg";

    // Upload poster if provided
    if (!empty($_FILES['poster']['name'])) {
        $poster = time() . "_" . basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], "../uploads/" . $poster);
    }

    $stmt = $conn->prepare("INSERT INTO movies (title, genre, duration, showtime, poster) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $title, $genre, $duration, $showtime, $poster);
    $stmt->execute();
}

// Fetch movies
$movies = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");

// Fetch bookings with customer info
$bookings = $conn->query("SELECT b.booking_id, c.name, m.title, m.showtime, b.status 
                          FROM bookings b
                          JOIN customers c ON b.customer_id = c.customer_id
                          JOIN movies m ON b.movie_id = m.movie_id
                          ORDER BY m.showtime DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - MondyCinema</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #dd2476, #ff512f);
      margin: 0;
      color: #333;
    }
    header {
      background: #111;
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
      width: 90%;
      max-width: 1100px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }
    h3 {
      color: #ff512f;
      border-bottom: 2px solid #dd2476;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }

    .btn {
      padding: 8px 15px;
      border-radius: 20px;
      background: #dd2476;
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      margin: 3px;
      display: inline-block;
    }
    .btn:hover { background: #ff512f; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    table th, table td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    table th {
      background: #ff512f;
      color: #fff;
    }
    table tr:nth-child(even) { background: #f9f9f9; }

    .status {
      font-weight: bold;
      padding: 5px 10px;
      border-radius: 8px;
    }
    .status.pending { background: orange; color: #fff; }
    .status.confirmed { background: green; color: #fff; }
    .status.rejected { background: red; color: #fff; }

    form input, form select {
      padding: 10px;
      width: 90%;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    form button {
      background: #ff512f;
      border: none;
      padding: 10px 20px;
      border-radius: 25px;
      color: #fff;
      cursor: pointer;
    }
    form button:hover {
      background: #dd2476;
    }
  </style>
</head>
<body>
<header>
  <h2>🎬 Admin Dashboard</h2>
  <nav>
    <a href="../index.php">Home</a>
    <a href="../logout.php">Logout</a>
    <a href="view_contacts.php">View Contact</a>
  </nav>
</header>

<div class="container">
  <h3>➕ Add New Movie</h3>
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Movie Title" required><br>
    <input type="text" name="genre" placeholder="Genre" required><br>
    <input type="number" name="duration" placeholder="Duration (mins)" required><br>
    <input type="datetime-local" name="showtime" required><br>
    <input type="file" name="poster" accept="image/*"><br>
    <button type="submit">Add Movie</button>
  </form>
</div>

<div class="container">
  <h3>🎞️ Manage Movies</h3>
  <table>
    <tr>
      <th>Poster</th>
      <th>Title</th>
      <th>Genre</th>
      <th>Duration</th>
      <th>Showtime</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $movies->fetch_assoc()): ?>
      <tr>
        <td><img src="../uploads/<?php echo htmlspecialchars($row['poster']); ?>" width="80"></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['genre']); ?></td>
        <td><?php echo htmlspecialchars($row['duration']); ?> mins</td>
        <td><?php echo date("M d, Y H:i", strtotime($row['showtime'])); ?></td>
        <td>
          <a href="edit_movie.php?id=<?php echo $row['movie_id']; ?>" class="btn">✏️ Edit</a>
          <a href="delete_movie.php?id=<?php echo $row['movie_id']; ?>" class="btn" onclick="return confirm('Delete this movie?')">🗑️ Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<div class="container">
  <h3>📋 Manage Bookings</h3>
  <table>
    <tr>
      <th>Customer</th>
      <th>Movie</th>
      <th>Showtime</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $bookings->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo date("M d, Y H:i", strtotime($row['showtime'])); ?></td>
        <td>
          <span class="status <?php echo strtolower($row['status']); ?>">
            <?php echo ucfirst($row['status']); ?>
          </span>
        </td>
        <td>
          <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&status=approved" class="btn">✅ Approve</a>
          <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&status=rejected" class="btn">❌ Reject</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>

