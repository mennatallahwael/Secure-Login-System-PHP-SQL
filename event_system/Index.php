<?php
session_start();   

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'connect.php'; 

$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
 <meta charset="UTF-8">
 <title>Home - Events</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="user-status-nav">
<?php if (isset($_SESSION['current_user'])): ?>
    <div class="user-info">
        <span>Welcome, <?= htmlspecialchars($_SESSION['current_user']) ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
<?php else: ?>
    <div class="auth-links">
        <a href="login.php">Login</a> | <a href="register.php">Register</a>
    </div>
<?php endif; ?>
</div>

<h2>Upcoming Events</h2>

<?php if (count($events) > 0): ?>
  <?php foreach ($events as $event): ?>
 <div class="event-box">
 <h3><?= htmlspecialchars($event['title']) ?></h3>
 <p><?= htmlspecialchars($event['description']) ?></p>
 <p class="event-date">Date: <?= $event['event_date'] ?></p>
 <a class="event-link" href="event_details.php?id=<?= $event['id'] ?>">View Details</a>
 </div>
 <?php endforeach; ?>
<?php else: ?>
 <p>No events found.</p>
<?php endif; ?>

</body>
</html>