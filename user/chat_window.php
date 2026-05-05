<?php
include '../config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get support ID
$support_id = isset($_GET['id']) ? $_GET['id'] : 'admin';

// Define support info (UNCHANGED)
$support_options = [
    "admin" => [
        "title" => "Admin Support",
        "desc" => "General inquiries and safety support.",
        "icon" => "🛡️"
    ],
    "police" => [
        "title" => "Police Officer",
        "desc" => "Report crime or danger.",
        "icon" => "👮"
    ],
    "fire" => [
        "title" => "Fire Department",
        "desc" => "Report fire emergencies.",
        "icon" => "🔥"
    ],
    "medic" => [
        "title" => "Medical Team",
        "desc" => "Report medical emergencies.",
        "icon" => "🏥"
    ]
];

// fallback
if(!isset($support_options[$support_id])) {
    $support_id = 'admin';
}

$support = $support_options[$support_id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chat with <?= $support['title'] ?></title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body class="bg-[#161b22] text-white flex flex-col min-h-screen p-4">

<!-- Header -->
<div class="flex items-center gap-4 mb-4">
    <a href="chat_support.php">⬅️</a>
    <div>
        <h1 class="font-bold"><?= $support['icon'] ?> <?= $support['title'] ?></h1>
        <p class="text-gray-400 text-xs"><?= $support['desc'] ?></p>
    </div>
</div>

<!-- Chat Box -->
<div id="chat-box" class="flex-1 overflow-y-auto mb-4 space-y-2 p-3 bg-[#21262d] rounded-xl h-[400px]"></div>

<!-- Input -->
<form id="chat-form" class="flex gap-2">
    <input type="text" id="chat-input" placeholder="Type a message..."
           class="flex-1 p-3 rounded-xl bg-[#1e2129] border border-gray-700 text-sm">
    <button class="bg-[#e54b4b] px-4 py-2 rounded-xl">Send</button>
</form>

<script>
const supportRole = "<?= $support_id ?>";

// Load messages
function loadMessages(){
    $.ajax({
        url: "fetch_messages.php",
        method: "GET",
        data: { role: supportRole },
        success: function(data){
            $("#chat-box").html(data);
            $("#chat-box").scrollTop($("#chat-box")[0].scrollHeight);
        }
    });
}

// Send message
$("#chat-form").on("submit", function(e){
    e.preventDefault();

    let msg = $("#chat-input").val();

    if(msg.trim() === "") return;

    $.ajax({
        url: "send_message.php",
        method: "POST",
        data: {
            message: msg,
            role: supportRole
        },
        success: function(){
            $("#chat-input").val('');
            loadMessages();
        }
    });
});

// Auto refresh
setInterval(loadMessages, 3000);
loadMessages();
</script>

</body>
</html>