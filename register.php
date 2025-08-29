<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fname = $_POST['fullname'];
    $email = $_POST['mail'];
    $username = $_POST['uname'];
    $password = $_POST['pass'];

    // ✅ Hash the password before storing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (fullname, email, username, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    // Bind the values (use the hashed password)
    $stmt->bind_param("ssss", $fname, $email, $username, $hashedPassword);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: login.php"); // redirect to login after successful registration
        exit();
    } else {
        echo "Error inserting data: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Page</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body {
      background: #f4f4f9;
    }
    .register-container {
      max-width: 500px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .register-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-custom {
      background-color: black;
      color: whitesmoke;
    }
    .btn-custom:hover {
      background-color: #444;
      color: #ffcc00;
    }
  </style>
</head>
<body>

<div class="register-container">
  <h2>Registration</h2>
  <form action="register.php" method="POST" name="save">
    <div class="form-group">
      <label for="fullname">Full Name</label>
      <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter your full name" required>
    </div>
    <div class="form-group">
      <label for="email">Email address</label>
      <input type="email" class="form-control" id="email" name="mail" placeholder="Enter email" required>
    </div>
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" class="form-control" id="username" name="uname" placeholder="Choose a username" required>
    </div>
     <div class="form-group">
      <label for="username">Password</label>
      <input type="password" class="form-control" id="username" name="pass" placeholder="Enter password" required>
    </div>
    <button type="submit" name="submit" class="btn btn-custom btn-block">Register</button>
  </form>
</div>

</body>
</html>
