<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=" . urlencode("Please login first to book a seat."));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['event_id'])) {
    $event_id = intval($_POST['event_id']);
    $user_id  = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        header("Location: events.php?msg=" . urlencode("Event not found."));
        exit;
    }

    // check if already booked
    $check = $pdo->prepare("SELECT * FROM registrations WHERE event_id = ? AND user_id = ?");
    $check->execute([$event_id, $user_id]);

    if ($check->rowCount() > 0) {
        header("Location: event_details.php?id=$event_id&msg=" . urlencode("You already booked this event!"));
        exit;
    }

    // insert booking
    $insert = $pdo->prepare("INSERT INTO registrations (event_id, user_id, booked_at) VALUES (?, ?, NOW())");
    $insert->execute([$event_id, $user_id]);

    header("Location: event_details.php?id=$event_id&msg=" . urlencode("Seat booked successfully 🎉"));
    exit;
} else {
    header("Location: events.php?msg=" . urlencode("Invalid request."));
    exit;
}
