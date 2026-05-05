<?php
include '../config/config.php';

// Check if user_id is provided
if(!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])){
    exit("Invalid user");
}

$user_id = intval($_GET['user_id']);

// Fetch messages
$result = mysqli_query($conn, "
    SELECT * FROM live_chat 
    WHERE user_id='$user_id' 
    ORDER BY created_at ASC
");

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        // USER MESSAGE (right side)
        if($row['sender'] == 'user'){
            echo "
            <div class='msg user-msg'>
                ".htmlspecialchars($row['message'])."
            </div>
            ";
        }
        // ADMIN/AUTHORITY MESSAGE (left side)
        else{
            echo "
            <div class='msg admin-msg'>
                ".htmlspecialchars($row['message'])."
            </div>
            ";
        }
    }

}else{
    echo "<p style='text-align:center;color:gray;'>No messages yet</p>";
}
?>