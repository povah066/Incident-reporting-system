<?php
include '../config/config.php';

// Ensure admin is logged in
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Get selected user
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Fetch users who have chats
$users = mysqli_query($conn, "
    SELECT DISTINCT u.user_id, u.fullname 
    FROM live_chat lc
    JOIN users u ON lc.user_id = u.user_id
    ORDER BY lc.created_at DESC
");

// Fetch selected user info
if($user_id){
    $user_query = mysqli_query($conn, "SELECT fullname FROM users WHERE user_id='$user_id'");
    $user = mysqli_fetch_assoc($user_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#141e30,#243b55);
    color:white;
    font-family:'Segoe UI', sans-serif;
}

/* MAIN STRUCTURE LIKE DASHBOARD */
.wrapper{
    display:flex;
}

/* SIDEBAR SPACE (matches dashboard) */
.main{
    margin-left:260px;
    padding:20px;
    width:100%;
}

/* CHAT LAYOUT */
.chat-container{
    display:flex;
    gap:20px;
}

/* USER LIST */
.user-list{
    width:250px;
    background:rgba(255,255,255,0.05);
    padding:15px;
    border-radius:15px;
    height:500px;
    overflow-y:auto;
}

.user-item{
    padding:10px;
    border-radius:10px;
    background:#1e2235;
    margin-bottom:10px;
    cursor:pointer;
}

.user-item:hover{
    background:#2c2f4a;
}

/* CHAT BOX */
.chat-box{
    flex:1;
    height:500px;
    background:rgba(255,255,255,0.05);
    padding:15px;
    border-radius:15px;
    overflow-y:auto;
}

/* MESSAGES */
.msg{
    max-width:70%;
    padding:10px 15px;
    border-radius:15px;
    margin-bottom:10px;
    display:inline-block;
    clear:both;
}

.user-msg{
    background:#e54b4b;
    float:right;
}

.admin-msg{
    background:#444;
    float:left;
}

/* INPUT */
.chat-input{
    margin-top:10px;
    display:flex;
    gap:10px;
}

.chat-input input{
    flex:1;
    padding:10px;
    border-radius:10px;
    border:none;
}

.chat-input button{
    background:#e54b4b;
    border:none;
    padding:10px 20px;
    border-radius:10px;
    color:white;
}
</style>
</head>
<body>

<div class="wrapper">
    <div class="main">

        <h4>💬 Admin Chat</h4>

        <div class="chat-container">

            <!-- USER LIST -->
            <div class="user-list">
                <h6>Users</h6>
                <?php while($u = mysqli_fetch_assoc($users)): ?>
                    <a href="admin_chat.php?user_id=<?= $u['user_id'] ?>" style="text-decoration:none;color:white;">
                        <div class="user-item">
                            👤 <?= htmlspecialchars($u['fullname']) ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

            <!-- CHAT AREA -->
            <div style="flex:1;">

                <?php if($user_id && $user): ?>

                    <h6>Chat with <?= htmlspecialchars($user['fullname']) ?></h6>

                    <!-- Messages -->
                    <div class="chat-box" id="chatBox"></div>

                    <!-- Input -->
                    <form id="chatForm" class="chat-input">
                        <input type="text" id="message" placeholder="Type message..." required>
                        <button type="submit">Send</button>
                    </form>

                <?php else: ?>
                    <p>Select a user to start chatting.</p>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

<script>
const chatBox = document.getElementById("chatBox");
const form = document.getElementById("chatForm");
const messageInput = document.getElementById("message");

// Load messages
function loadMessages(){
    <?php if($user_id): ?>
    fetch("fetch_chat.php?user_id=<?= $user_id ?>")
    .then(res => res.text())
    .then(data => {
        chatBox.innerHTML = data;
        chatBox.scrollTop = chatBox.scrollHeight;
    });
    <?php endif; ?>
}

// Send message
if(form){
    form.addEventListener("submit", function(e){
        e.preventDefault();

        let message = messageInput.value;

        fetch("send_chat.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: "user_id=<?= $user_id ?>&message=" + encodeURIComponent(message)
        }).then(()=>{
            messageInput.value = "";
            loadMessages();
        });
    });
}

// Auto refresh
setInterval(loadMessages, 2000);

// Initial load
loadMessages();
</script>

</body>
</html>