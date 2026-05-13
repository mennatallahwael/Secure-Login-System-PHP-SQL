<?php
require '../connect.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $title=$_POST['title'];
    $desc=$_POST['description'];
    $date=$_POST['event_date'];

    $stmt=$pdo->prepare("INSERT INTO events(title,description,event_date) VALUES(?,?,?)");
    $stmt->execute([$title,$desc,$date]);
    echo "Event added.";
}
?>
<form method="post">
  Title:<input name="title" required><br>
  Description:<textarea name="description"></textarea><br>
  Date:<input type="date" name="event_date" required><br>
  <button type="submit">Add Event</button>
</form>
<link rel="stylesheet" href="style.css">
