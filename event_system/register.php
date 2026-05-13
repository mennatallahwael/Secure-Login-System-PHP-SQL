<?php
// session_start();  
include 'connect.php'; 

$msg = "";
$color = "red";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (!empty($fullname) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password)) {
        
        //Check if email already exists in the database
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            // Email is already taken
            $msg = "This email is already registered.";
            $color = "red";
        } else {
            //Hash the password for security
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            //Insert the new user into the database
            $insertStmt = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            if ($insertStmt->execute([$fullname, $email, $hashedPassword])) {
                $msg = "Registered successfully! You can login now.";
                $color = "green";
            } else {
                $msg = "An error occurred. Please try again.";
                $color = "red";
            }
        }
    } else {
        $msg = "Please enter valid data in all fields!";
        $color = "red";
    }
}
?>

<h2>Register</h2>
<?php if (!empty($msg)) echo "<p style='color:$color;'>" . htmlspecialchars($msg) . "</p>"; ?>
<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>
<a href="login.php">Already have an account? Login here</a>