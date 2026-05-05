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
$profileInitial = strtoupper(substr($userName,0,1));

// Safety tips array (replace with DB fetch if needed)
$safetyTips = [
    ["title"=>"Stay Alert in Public", "desc"=>"Always be aware of your surroundings when walking alone."],
    ["title"=>"Avoid Risky Areas", "desc"=>"Stay away from poorly lit or isolated areas at night."],
    ["title"=>"Emergency Contacts", "desc"=>"Keep local emergency numbers saved on your phone."],
    ["title"=>"Trust Your Instincts", "desc"=>"If something feels wrong, remove yourself from the situation."],
    ["title"=>"Travel in Groups", "desc"=>"Whenever possible, walk with friends or in groups."],
    ["title"=>"Secure Your Belongings", "desc"=>"Keep bags and valuables close to your body."],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Safety Tips</title>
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
body{margin:0;font-family:'Inter',sans-serif;background-color:var(--bg-dark);color:var(--text-main);overflow-x:hidden;}
.sidebar{width:280px;background-color:var(--sidebar-bg);height:100vh;position:fixed;left:-280px;transition:0.3s;z-index:1000;padding:25px;box-shadow:10px 0 20px rgba(0,0,0,0.3);}
.sidebar.active{left:0;}
.sidebar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;}
.logo-brand{font-size:1.4rem;font-weight:bold;display:flex;align-items:center;gap:10px;}
.logo-brand i{background:var(--accent-red);padding:8px;border-radius:8px;}
.section-label{color:var(--text-muted);font-size:0.7rem;letter-spacing:1px;margin:25px 0 10px 10px;}
.nav-link{display:flex;align-items:center;padding:12px 16px;color:var(--text-main);text-decoration:none;border-radius:10px;margin-bottom:4px;transition:0.2s;font-size:0.95rem;}
.nav-link i{width:25px;font-size:1.1rem;margin-right:10px;}
.nav-link.active{background-color:var(--accent-red);font-weight:600;}
.nav-link:hover:not(.active){background:rgba(255,255,255,0.05);}
.main-wrapper{transition:0.3s;padding:25px;}

/* Header */
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}

/* Section Title */
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}

/* Cards Container */
.cards-container{display:flex;flex-direction:column;gap:15px;max-width:800px;}

/* Individual Card */
.card{background:var(--card-bg);border-radius:15px;padding:16px 20px;box-shadow:0 8px 32px rgba(0,0,0,0.3);width:100%;flex-shrink:0;}
.card h3{margin:0 0 6px 0;font-size:1.1rem;}
.card p{margin:0;font-size:0.9rem;color:var(--text-main);}

/* Back Button */
.back-btn{display:inline-block;margin-top:15px;color:var(--accent-red);text-decoration:none;font-weight:500;}
.back-btn:hover{text-decoration:underline;}
</style>
</head>
<body>

<!-- Sidebar -->
<nav id="mySidebar" class="sidebar">
    <div class="sidebar-header">
        <div class="logo-brand"><i class="fas fa-shield-alt"></i> Safespace Hub</div>
        <div class="close-btn" onclick="toggleMenu()">&times;</div>
    </div>

    <div class="section-label">MENU</div>
    <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="report_incident.php" class="nav-link"><i class="fas fa-bullseye"></i> Report Incident</a>
    <a href="my_reports.php" class="nav-link"><i class="fas fa-list-ul"></i> My Reports</a>
    <a href="safety_tips.php" class="nav-link active"><i class="fas fa-lightbulb"></i> Safety Tips</a>
    <a href="nearby_safety.php" class="nav-link"><i class="fas fa-map-marker-alt"></i> Nearby Safety</a>
    <a href="chat_support.php" class="nav-link"><i class="fas fa-comment-dots"></i> Chat Support</a>

    <div class="section-label">OTHER</div>
    <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
    <a href="helpcenter.php" class="nav-link"><i class="fas fa-question-circle"></i> Help Center</a>
    <a href="../auth/logout.php" style="color: var(--accent-red);" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <header>
        <i class="fas fa-bars" style="font-size:1.5rem;cursor:pointer;" onclick="toggleMenu()"></i>
        <div class="profile-btn"><?php echo $profileInitial; ?></div>
    </header>

    <section class="welcome-area mb-4">
        <h1>Safety Tips</h1>
        <p class="subtitle">Tips to stay safe in different situations</p>
    </section>

    <!-- Cards -->
    <div class="cards-container">
        <?php foreach($safetyTips as $tip): ?>
        <div class="card">
            <h3><?php echo $tip['title']; ?></h3>
            <p><?php echo $tip['desc']; ?></p>
        </div>
        <?php endforeach; ?>

        
    </div>
</div>

<script>
function toggleMenu(){document.getElementById('mySidebar').classList.toggle('active');}
</script>
</body>
</html>