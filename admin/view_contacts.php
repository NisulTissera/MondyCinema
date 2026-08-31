<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Contacts - Admin</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { background: #111; color: white; }
    .container { width: 90%; margin: 30px auto; }
    h2 { color: #e50914; margin-bottom: 20px; }
    table {
      width: 100%; border-collapse: collapse; margin-top: 20px;
      background: rgba(255,255,255,0.05);
      box-shadow: 0 0 10px rgba(229,9,20,0.4);
      border-radius: 8px; overflow: hidden;
    }
    th, td {
      padding: 12px; text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    th { background: #e50914; color: white; }
    tr:hover { background: rgba(255,255,255,0.1); }
    nav a { color: #ffcc00; margin-right: 15px; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
  </style>
</head>
<body>
<header>
  <h2>📩 Contact Messages</h2>
  <nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Message</th>
      <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['name']); ?></td>
      <td><?php echo htmlspecialchars($row['email']); ?></td>
      <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
      <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
