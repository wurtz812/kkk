<?php
session_start();
include("connection.php"); // contains $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['pass']);

    if (empty($username) || empty($password)) {
        die("⚠ Username and Password are required.");
    }

    // Prepare statement to prevent SQL injection
    $sql = "SELECT user_id, username, password FROM user WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $username); // only 1 placeholder
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // ✅ Verify password (hashed in DB)
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['user_id'];

            header("Location: dashboard.php"); // redirect after login
            exit();
        } else {
            $error = "❌ Invalid username or password.";
        }
    } 

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #f2f2f2; }
    .login-box { background: #fff; padding: 30px; width: 350px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .login-box h2 { text-align: center; margin-bottom: 20px; color: #333; }
    .input-box { margin-bottom: 15px; position: relative; }
    .input-box input { width: 100%; padding: 12px 40px 12px 12px; border: 1px solid #ccc; border-radius: 8px; outline: none; font-size: 16px; }
    .input-box i { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #666; }
    .btn { width: 100%; padding: 12px; background: #3498db; border: none; border-radius: 8px; color: white; font-size: 16px; cursor: pointer; transition: 0.3s; }
    .btn:hover { background: #2980b9; }
    .extra { text-align: center; margin-top: 15px; }
    .extra a { color: #3498db; text-decoration: none; font-size: 14px; }
    .error { color: red; text-align: center; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form action="login.php" method="POST">
      <div class="input-box">
        <input type="text" name="username" placeholder="Username" required>
        <i class='bx bxs-user'></i>
      </div>
      <div class="input-box">
        <input type="password" name="pass" placeholder="Password" required>
        <i class='bx bxs-lock'></i>
      </div>
      <button type="submit" name="login" class="btn">Login</button>
      <div class="extra">
        <p>Don't have an account? <a href="register.php">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>
