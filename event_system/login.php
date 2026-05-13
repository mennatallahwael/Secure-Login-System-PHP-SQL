<?php
session_start();
include 'connect.php';

$msg = ""; 

if (!isset($_SESSION['current_user']) && isset($_COOKIE['remember_user_id'])) {
    $remembered_id = $_COOKIE['remember_user_id'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$remembered_id]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['current_user'] = $user['fullname']; 
        $_SESSION['user_id'] = $user['id']; 
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['current_user'] = $user['fullname'];
            $_SESSION['user_id'] = $user['id']; 

            // Remember Me
            if (!empty($_POST['remember'])) {
                setcookie("remember_user_id", $user['id'], time() + (86400 * 30), "/");
            } else {
                if (isset($_COOKIE['remember_user_id'])) {
                    setcookie("remember_user_id", "", time() - 3600, "/");
                }
            }

            header("Location: index.php");
            exit;
        } else {
            $msg = "Incorrect password. Try again.";
        }
    } else {
        $msg = "This email is not registered. Please sign up first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="login-container">
  <h2>Login</h2>

  <?php if (!empty($msg)) echo "<p style='color:red;'>$msg</p>"; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>

    <div class="password-field">
      <input type="password" id="password" name="password" placeholder="Password" required>
      <span class="toggle-icon">
        <i class="fa-solid fa-eye-slash" id="togglePassword"></i>
      </span>
    </div>

    <div class="forgot">
      <a href="forgot_password.php">Forgot password?</a>
    </div>

    <label><input type="checkbox" name="remember"> Remember Me</label>

    <button type="submit">Login</button>
  </form>

  <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<script>
const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");

togglePassword.addEventListener("click", function () {
  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    this.classList.remove("fa-eye-slash");
    this.classList.add("fa-eye");
  } else {
    passwordInput.type = "password";
    this.classList.remove("fa-eye");
    this.classList.add("fa-eye-slash");
  }
});
</script>

</body>
</html>

