<?php
session_start();
include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        // If you store plain text passwords, use: if ($password == $admin['password'])
        // But it's recommended to use password_hash() and password_verify()
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - MondyCinema</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      height: 100vh;
      background: linear-gradient(135deg, #dd2476, #ff512f);
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      width: 350px;
      text-align: center;
      box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    }
    .login-box h2 {
      margin-bottom: 20px;
      color: #ff512f;
    }
    .login-box input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .login-box button {
      width: 95%;
      padding: 12px;
      background: #dd2476;
      border: none;
      color: #fff;
      font-size: 16px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      margin-top: 10px;
    }
    .login-box button:hover {
      background: #ff512f;
    }
    .error {
      margin-top: 15px;
      color: red;
      font-weight: bold;
    }
    .back-link {
      margin-top: 20px;
      display: block;
      text-decoration: none;
      color: #555;
    }
    .back-link:hover {
      color: #ff512f;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>🎬 Admin Login</h2>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Admin Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Login</button>
    </form>
    <?php if($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <a href="../index.php" class="back-link">⬅ Back to Home</a>
  </div>
</body>
</html>

