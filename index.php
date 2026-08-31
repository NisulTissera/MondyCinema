<?php
session_start();
include "config/db.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM movies WHERE title LIKE ? OR genre LIKE ? ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MondyCinema - Home</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* Colorful Header */
    header {
      background: linear-gradient(90deg, #ff512f, #dd2476);
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header .logo {
      font-size: 1.5em;
      font-weight: bold;
    }
    nav a {
      margin-left: 15px;
      color: #fff;
      font-weight: bold;
    }
    nav a:hover {
      color: #ffeb3b;
    }

    /* Search bar */
    .search-bar {
      margin: 20px auto;
      text-align: center;
    }
    .search-bar input {
      padding: 10px;
      width: 280px;
      border-radius: 25px;
      border: 2px solid #ff512f;
      outline: none;
    }
    .search-bar button {
      padding: 10px 20px;
      border-radius: 25px;
      border: none;
      background: #dd2476;
      color: #fff;
      cursor: pointer;
      margin-left: 10px;
    }
    .search-bar button:hover {
      background: #ff512f;
    }

    /* Movie grid */
    .movie-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .movie-card {
      background: #fff;
      border-radius: 12px;
      padding: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s, box-shadow 0.3s;
    }
    .movie-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(255, 81, 47, 0.6);
    }
    .movie-card img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }
    .movie-card h3 {
      color: #dd2476;
    }
    .movie-card p {
      margin: 5px 0;
    }
    .movie-card .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      border-radius: 25px;
      background: #ff512f;
      color: #fff;
      text-decoration: none;
      transition: background 0.3s;
    }
    .movie-card .btn:hover {
      background: #dd2476;
    }

    /* Page Title */
    h2 {
      text-align: center;
      color: #ff512f;
      margin-top: 20px;
    }
  </style>
</head>
<body style="background-color: black;">
<header>
  <div class="logo">🎬 MondyCinema</div>
  <nav>
    <a href="contact.php">Contact Us</a> <!-- Added only here -->
    <?php if(isset($_SESSION['customer_id'])): ?>
      <a href="customer/customer_dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
    <a href="admin/admin_login.php">Admin</a>
  </nav>
</header>

<section>
  <h2>🍿 Now Showing</h2>
  
  <!-- Search Bar -->
  <form method="get" action="index.php" class="search-bar">
    <input type="text" name="search" placeholder="Search by title or genre" 
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">🔍 Search</button>
  </form>

  <!-- Movies -->
  <div class="movie-list">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="movie-card">
        <img src="uploads/<?php echo $row['poster'] ?? 'placeholder.jpg'; ?>" alt="">
        <h3><?php echo $row['title']; ?></h3>
        <p><strong>Genre:</strong> <?php echo $row['genre']; ?></p>
        <p><strong>Duration:</strong> <?php echo $row['duration']; ?> mins</p>
        <p><strong>Showtime:</strong> <?php echo $row['showtime']; ?></p>

        <?php if(isset($_SESSION['customer_id'])): ?>
          <a href="customer/book_movie.php?movie_id=<?php echo $row['movie_id']; ?>" class="btn">🎟️ Book Now</a>
          <?php else: ?>
            <p style="color:#888;">Login to book tickets</p>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>
</section>
</body>
</html>


