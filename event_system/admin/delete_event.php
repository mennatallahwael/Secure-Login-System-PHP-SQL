<?php
require '../connect.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$id]);
    echo "Deleted";
}
$stmt=$pdo->query("SELECT * FROM events");
while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
    echo $row['title']." <a href='?id=".$row['id']."'>Delete</a><br>";
}
?>
<link rel="stylesheet" href="style.css">
