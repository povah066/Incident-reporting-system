<?php

include '../config/config.php';

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY id DESC");
?>

<h2>Notifications</h2>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<p><b>".$row['title']."</b><br>".$row['message']."</p><hr>";
}
?>