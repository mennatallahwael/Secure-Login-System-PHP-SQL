<?php
session_start();
require 'connect.php';

if (!isset($_GET['id'])) {
    header("Location: events.php?msg=" . urlencode("Event not found."));
    exit;
}

$event_id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: events.php?msg=" . urlencode("Event not found."));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($event['title']); ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2><?php echo htmlspecialchars($event['title']); ?></h2>

  <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === "Seat booked successfully 🎉"): ?>
      <p style="color: green; font-weight: bold;">
        ✅ <?php echo htmlspecialchars($_GET['msg']); ?>
      </p>
    <?php elseif ($_GET['msg'] === "You already booked this event!"): ?>
      <p style="color: orange; font-weight: bold;">
        ⚠️ <?php echo htmlspecialchars($_GET['msg']); ?>
      </p>
    <?php else: ?>
      <p style="color: red; font-weight: bold;">
        ❌ <?php echo htmlspecialchars($_GET['msg']); ?>
      </p>
    <?php endif; ?>
  <?php endif; ?>

  <p><?php echo htmlspecialchars($event['description']); ?></p>
  <p><strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?></p>

  <?php if (isset($_SESSION['user_id'])): ?>
    <form method="POST" action="book_seat.php">
      <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
      <button type="submit">Book your seat</button>
    </form>
  <?php else: ?>
    <p><a href="login.php">Login</a> to book your seat.</p>
  <?php endif; ?>

 
</body>
</html>
