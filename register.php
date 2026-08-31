<?php
include "config/db.php";

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO customers (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $message = "Registration successful! You can now <a href='login.php'>Login</a>";
    } else {
        $message = "Error: Could not register. Email may already exist.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - MondyCinema</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff512f, #dd2476);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 380px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
      text-align: center;
    }
    h2 {
      color: #ff512f;
      margin-bottom: 20px;
    }
    input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      width: 95%;
      padding: 10px;
      border: none;
      border-radius: 25px;
      background: #dd2476;
      color: white;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background: #ff512f;
    }
    .message {
      margin-top: 15px;
      color: green;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #ff512f;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>🍿 Register</h2>
    <form method="POST" action="register.php">
      <input type="text" name="name" placeholder="Full Name" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Register</button>
    </form>
    <?php if($message): ?><p class="message"><?php echo $message; ?></p><?php endif; ?>
    <a href="login.php">Already have an account? Login</a>
  </div>
</body>
</html>
