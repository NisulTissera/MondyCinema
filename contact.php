<?php
session_start();
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {
        // Save to database (create a 'contacts' table first)
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Thank you for contacting us! We will get back to you soon.'); window.location='contact.php';</script>";
        } else {
            echo "<script>alert('Error saving message. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please fill in all fields.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - MondyCinema</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background: linear-gradient(135deg, #000, #111); color: white; }
    .contact-container {
      max-width: 600px; margin: 50px auto; padding: 20px;
      background: rgba(255, 255, 255, 0.05); border-radius: 10px;
      box-shadow: 0 0 15px rgba(229,9,20,0.4);
    }
    .contact-container h2 { text-align: center; margin-bottom: 20px; color: #e50914; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, textarea {
      width: 100%; padding: 10px; margin-top: 5px;
      border: none; border-radius: 5px; font-size: 16px;
    }
    textarea { height: 120px; resize: none; }
    .btn {
      margin-top: 15px; background: #e50914; color: white;
      padding: 10px 20px; border: none; border-radius: 5px;
      cursor: pointer; transition: 0.3s;
    }
    .btn:hover { background: #b20710; }
    nav a { color: #ffcc00; margin-right: 15px; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
  </style>
</head>
<body>
<header>
  <h2>Contact Us 📩</h2>
  <nav>
    <a href="index.php">Home</a>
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

<div class="contact-container">
  <h2>Get in Touch</h2>
  <form method="POST" action="contact.php">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Message:</label>
    <textarea name="message" required></textarea>

    <button type="submit" class="btn">Send Message</button>
  </form>
</div>
</body>
</html>
