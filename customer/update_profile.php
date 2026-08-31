<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit();
}
include "../config/db.php";

$customer_id = $_SESSION['customer_id'];
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE customers SET name=?, phone=? WHERE customer_id=?");
    $update->bind_param("ssi", $name, $phone, $customer_id);

    if ($update->execute()) {
        $_SESSION['customer_name'] = $name;
        echo "<script>alert('✅ Profile updated!'); window.location='customer_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error updating profile.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Profile - MondyCinema</title>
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
      margin-top: 15px;
      text-align: left;
    }
    input[type="text"], input[type="email"] {
      width: 90%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }
    input[disabled] {
      background: #f4f4f4;
      color: #777;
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
      margin-top: 20px;
    }
    button:hover {
      background: #dd2476;
    }
  </style>
</head>
<body>
<header>
  <h2>👤 Update Profile</h2>
  <nav>
    <a href="customer_dashboard.php">Dashboard</a>
    <a href="book_movie.php">Book Movie</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="form-box">
  <h3>Edit Your Details</h3>
  <form method="POST" action="update_profile.php">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
    
    <label>Email (cannot change):</label>
    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
    
    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
    
    <button type="submit">Update Profile</button>
  </form>
</div>
</body>
</html>

