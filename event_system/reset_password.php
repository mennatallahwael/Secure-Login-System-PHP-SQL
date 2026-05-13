<?php
session_start();
include 'connect.php';

$msg = "";
$msg_type = "error"; 
$show_form = false;
$token = "";

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE token = ? AND token_expiry > ?");
    $stmt->execute([$token, date("U")]);
    $user = $stmt->fetch();

    if ($user) {
        $show_form = true;
    } else {
        $msg = "Invalid or expired password reset link.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['password'])) {
    $token = $_POST['token'];
    $new_password = trim($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE token = ? AND token_expiry > ?");
    $stmt->execute([$token, date("U")]);
    $user = $stmt->fetch();

    if ($user) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt_update = $pdo->prepare("UPDATE users SET password = ?, token = NULL, token_expiry = NULL WHERE token = ?");
        $stmt_update->execute([$hashed_password, $token]);
        
        $msg = "Your password has been successfully reset. You can now <a href='login.php'>log in</a>.";
        $msg_type = "success";
        $show_form = false; 
    } else {
        $msg = "Invalid or expired password reset link.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Reset Password</h2>

<?php if (!empty($msg)): ?>
    <p class="<?= $msg_type ?>"><?= $msg ?></p>
<?php endif; ?>

<?php if ($show_form): ?>
<form method="POST">
    <p>Please enter your new password.</p>
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <input type="password" name="password" placeholder="New Password" required><br><br>
    <button type="submit">Reset Password</button>
</form>
<?php endif; ?>

</body>
</html>
