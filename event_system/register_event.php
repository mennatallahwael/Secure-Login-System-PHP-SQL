<?php
session_start(); 
require 'connect.php';  

$msg = ""; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($fullname) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password)) {
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $msg = "<p class='error'>This email is already registered!</p>";
        } else {
            
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (fullname, email, password, created_at) VALUES (?, ?, ?, NOW())");
            $insert->execute([$fullname, $email, $hashedPassword]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['fullname'] = $fullname;

            $msg = "<p class='success'>Registered successfully! Welcome, $fullname 🎉</p>";

            header("Location: events.php?msg=" . urlencode("Welcome, $fullname! Your account has been created."));
            exit;
        }
    } else {
        $msg = "<p class='error'>Please enter valid data!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Register</h2>
  <?php if (!empty($msg)) echo $msg; ?>
  <form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
  </form>

  <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
