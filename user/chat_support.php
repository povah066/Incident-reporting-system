<?php
include '../config/config.php';

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$userQuery = mysqli_query($conn, "SELECT fullname FROM users WHERE user_id='$user_id'");
$userRow = mysqli_fetch_assoc($userQuery);
$userName = $userRow['fullname'];
$profileInitial = strtoupper(substr($userName, 0, 1));

// Chat support options (UPDATED ONLY)
$support_options = [
    [
        "id" => "admin",
        "title" => "Admin Support",
        "desc" => "General inquiries and safety support.",
        "members" => "1 member",
        "icon" => "🛡️"
    ],
    [
        "id" => "police",
        "title" => "Police Officer",
        "desc" => "Report crime or danger.",
        "members" => "2 members",
        "icon" => "👮"
    ],
    [
        "id" => "fire",
        "title" => "Fire Department",
        "desc" => "Report fire emergencies.",
        "members" => "2 members",
        "icon" => "🔥"
    ],
    [
        "id" => "medic",
        "title" => "Medical Team",
        "desc" => "Report medical emergencies.",
        "members" => "2 members",
        "icon" => "🏥"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Chat Support</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{
    --bg-dark:#1e2235;
    --sidebar-bg:#282d47;
    --card-bg:#2b304d;
    --accent-red:#f44336;
    --text-main:#fff;
    --text-muted:#8b8ea3;
}

*{box-sizing:border-box;}

body{
    margin:0;
    font-family:'Inter',sans-serif;
    background-color:var(--bg-dark);
    color:var(--text-main);
}

/* Sidebar */
.sidebar{
    width:280px;
    background-color:var(--sidebar-bg);
    height:100vh;
    position:fixed;
    left:-280px;
    transition:0.3s;
    z-index:1000;
    padding:25px;
}

.sidebar.active{left:0;}

.nav-link{
    display:flex;
    align-items:center;
    padding:12px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:5px;
}

.nav-link.active{
    background:var(--accent-red);
}

/* Main */
.main-wrapper{
    padding:25px;
}

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.profile-btn{
    width:35px;
    height:35px;
    background:#ff5722;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* Chat cards */
.chat-container{
    display:flex;
    flex-direction:column;
    gap:15px;
    margin-top:20px;
    max-width:700px;
}

.chat-card{
    display:flex;
    gap:15px;
    padding:15px;
    border-radius:10px;
    background:var(--card-bg);
    text-decoration:none;
    color:white;
    transition:0.2s;
}

.chat-card:hover{
    border:2px solid var(--accent-red);
}

.chat-icon{font-size:1.8rem;}

.chat-info h2{margin:0;}
.chat-info p{margin:2px 0;color:var(--text-muted);}
</style>
</head>

<body>

<!-- Sidebar -->
<nav id="mySidebar" class="sidebar">
    <a href="dashboard.php" class="nav-link">Dashboard</a>
    <a href="chat_support.php" class="nav-link active">Chat Support</a>
    <a href="settings.php" class="nav-link">Settings</a>
    <a href="../auth/logout.php" class="nav-link">Logout</a>
</nav>

<!-- Main -->
<div class="main-wrapper">

<header>
    <i class="fas fa-bars" onclick="toggleMenu()" style="cursor:pointer;"></i>
    <div class="profile-btn"><?php echo $profileInitial; ?></div>
</header>

<h2>Chat Support</h2>
<p>Select who you want to chat with</p>

<div class="chat-container">

<?php foreach($support_options as $option): ?>
    <a href="chat_window.php?id=<?= $option['id'] ?>" class="chat-card">
        <div class="chat-icon"><?= $option['icon'] ?></div>
        <div class="chat-info">
            <h2><?= $option['title'] ?></h2>
            <p><?= $option['desc'] ?></p>
            <p><?= $option['members'] ?></p>
        </div>
    </a>
<?php endforeach; ?>

</div>

</div>

<script>
function toggleMenu(){
    document.getElementById("mySidebar").classList.toggle("active");
}
</script>

</body>
</html>