<?php
include '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$user_id = $_SESSION['user_id'];

// Fetch messages without support_role
$query = mysqli_query($conn, "
    SELECT * FROM chats 
    WHERE sender_id='$user_id'
    ORDER BY created_at ASC
");

if (!$query) {
    die("Query failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($query)) {

    if ($row['sender'] == 'user') {
        echo "<div class='text-right mb-2'>
                <span class='bg-red-500 text-white px-3 py-2 rounded-xl inline-block'>
                    " . htmlspecialchars($row['message']) . "
                </span>
              </div>";
    } else {
        echo "<div class='text-left mb-2'>
                <span class='bg-gray-700 text-white px-3 py-2 rounded-xl inline-block'>
                    " . htmlspecialchars($row['message']) . "
                </span>
              </div>";
    }
}
?>