<?php
require 'connect.php';
if(!isset($_SESSION['user_id'])) die("Login first.");

$event_id=$_POST['event_id'];
$user_id=$_SESSION['user_id'];

$stmt=$pdo->prepare("INSERT INTO registrations(user_id,event_id) VALUES(?,?)");
$stmt->execute([$user_id,$event_id]);

header('Location: my_events.php');