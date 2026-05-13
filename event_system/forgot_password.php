<?php
session_start();
include 'connect.php';

$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(50));
        
        $expire_time = date("U") + 1800; 
        $stmt_token = $pdo->prepare("UPDATE users SET token = ?, token_expiry = ? WHERE email = ?");
        $stmt_token->execute([$token, $expire_time, $email]);

        $reset_link = "http://localhost/your_project_folder/reset_password.php?token=" . $token;

        $msg = "A password reset link has been sent to your email address.";
        $msg_type = "success";
    } else {
        $msg = "This email is not registered.";
        $msg_type = "error";
    }
}
?>

<h2>Forgot Password</h2>
<?php if (!empty($msg)) echo "<p style='color:" . ($msg_type == "success" ? "green" : "red") . ";'>$msg</p>"; ?>
<form method="POST">
    <p>Please enter your email address. You will receive a link to create a new password via email.</p>
    <input type="email" name="email" placeholder="Email" required><br>
    <button type="submit">Send Reset Link</button>
</form>
<a href="login.php">Back to Login</a>