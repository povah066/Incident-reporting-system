<?php
include '../config/config.php'; // Your DB connectionsession_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$userQuery = mysqli_query($conn, "SELECT fullname FROM users WHERE user_id='$user_id'");
$userRow = mysqli_fetch_assoc($userQuery);
$userName = $userRow['fullname'];
$profileInitial = strtoupper(substr($userName, 0, 1));

// Dashboard metrics
$totalReports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM incidents WHERE user_id='$user_id'"))['total'] ?? 0;
$reportsThisWeek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM incidents WHERE user_id='$user_id' AND YEARWEEK(created_at,1)=YEARWEEK(CURDATE(),1)"))['total'] ?? 0;
$highUrgency = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM incidents WHERE user_id='$user_id' AND urgency='high'"))['total'] ?? 0;
$responseCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as responded FROM incidents WHERE user_id='$user_id' AND response IS NOT NULL"))['responded'] ?? 0;
$responseRate = $totalReports > 0 ? round(($responseCount / $totalReports) * 100) . '%' : '0%';

// Fetch authority responses for messages and mark unread
$messagesQuery = mysqli_query($conn, "
    SELECT ar.response, ar.created_at, i.incident_type, ar.seen_by_user 
    FROM authority_responses ar
    JOIN incidents i ON ar.incident_id = i.incident_id
    WHERE i.user_id = '$user_id'
    ORDER BY ar.created_at DESC
");

// Fetch urgent incidents for notifications
$notificationsQuery = mysqli_query($conn, "
    SELECT incident_type, created_at 
    FROM incidents 
    WHERE user_id = '$user_id' AND urgency='high'
    ORDER BY created_at DESC
");

// Unread counts
$unreadMessages = 0;
mysqli_data_seek($messagesQuery, 0); // reset pointer
while($msgCount = mysqli_fetch_assoc($messagesQuery)){
    if($msgCount['seen_by_user'] == 0) $unreadMessages++;
}
$unreadNotifications = mysqli_num_rows($notificationsQuery);

// Urgency distribution
$urgencyHigh = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM incidents WHERE user_id='$user_id' AND urgency='high'"))['cnt'] ?? 0;
$urgencyMedium = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM incidents WHERE user_id='$user_id' AND urgency='medium'"))['cnt'] ?? 0;
$urgencyLow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM incidents WHERE user_id='$user_id' AND urgency='low'"))['cnt'] ?? 0;

// Report categories
$categories = [];
$categoryQuery = mysqli_query($conn, "SELECT category, COUNT(*) as total FROM incidents WHERE user_id='$user_id' GROUP BY category");
while ($row = mysqli_fetch_assoc($categoryQuery)) {
    $categories[] = $row;
}

// Trend data (last 7 days)
$trendData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM incidents WHERE user_id='$user_id' AND DATE(created_at)='$date'"))['cnt'] ?? 0;
    $trendData[$date] = $count;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
/* CSS unchanged from your working version */
:root{--bg-dark:#1e2235;--sidebar-bg:#282d47;--card-bg:#2b304d;--accent-red:#f44336;--text-main:#fff;--text-muted:#8b8ea3;--green-glow:#4ade80;--highlight-bg:#3a4160;}
*{box-sizing:border-box;}
body{margin:0;font-family:'Inter',sans-serif;background-color:var(--bg-dark);color:var(--text-main);overflow-x:hidden;}
.sidebar{width:280px;background-color:var(--sidebar-bg);height:100vh;position:fixed;left:-280px;transition:0.3s;z-index:1000;padding:25px;box-shadow:10px 0 20px rgba(0,0,0,0.3);}
.sidebar.active{left:0;}
.sidebar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;}
.logo-brand{font-size:1.4rem;font-weight:bold;display:flex;align-items:center;gap:10px;}
.logo-brand i{background:var(--accent-red);padding:8px;border-radius:8px;}
.section-label{color:var(--text-muted);font-size:0.7rem;letter-spacing:1px;margin:25px 0 10px 10px;}
.nav-link{display:flex;align-items:center;padding:14px 18px;color:var(--text-main);text-decoration:none;border-radius:12px;margin-bottom:4px;transition:0.2s;}
.nav-link i{width:25px;font-size:1.1rem;margin-right:12px;}
.nav-link.active{background-color:var(--accent-red);font-weight:600;}
.nav-link:hover:not(.active){background:rgba(255,255,255,0.05);}
.main-wrapper{transition:0.3s;padding:25px;}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.top-icons{display:flex;align-items:center;gap:20px;}
.icon-badge{position:relative;cursor:pointer;color:var(--text-muted);font-size:1.2rem;}
.badge{position:absolute;top:-5px;right:-8px;background:var(--accent-red);color:white;font-size:10px;padding:2px 5px;border-radius:50%;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}
.time-filters{margin:20px 0;display:flex;gap:10px;}
.filter-btn{background:#363b5e;border:none;color:white;padding:10px 20px;border-radius:8px;cursor:pointer;}
.filter-btn.active{background:var(--accent-red);}
.grid-container{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:25px;}
.card{background:var(--card-bg);border-radius:15px;padding:22px;position:relative;}
.card h3{color:var(--text-muted);font-size:0.9rem;margin:0 0 15px 0;font-weight:400;}
.card .value{font-size:1.8rem;font-weight:bold;}
.card .percent{position:absolute;right:20px;bottom:20px;color:var(--green-glow);font-size:0.9rem;}
.details-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-top:20px;}
.chart-box{background:var(--card-bg);border-radius:15px;padding:20px;}
.chart-box h4{margin-top:0;color:#fff;}
.category-list{list-style:none;padding:0;}
.category-list li{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(255,255,255,0.05);}

.dropdown-box{display:none;position:absolute;top:35px;right:0;width:300px;background:#2b304d;border-radius:10px;max-height:400px;overflow-y:auto;box-shadow:0 2px 8px rgba(0,0,0,0.4);}
.dropdown-item{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.dropdown-item p{margin:5px 0;font-size:0.9rem;}
.dropdown-item small{color:var(--text-muted);}
.dropdown-item.unread{background:var(--highlight-bg);border-left:3px solid var(--accent-red);}
@media(max-width:900px){.grid-container{grid-template-columns:repeat(2,1fr);}.details-grid{grid-template-columns:1fr;}}
.close-btn{cursor:pointer;font-size:1.5rem;}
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
    <a href="dashboard.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="report_incident.php" class="nav-link"><i class="fas fa-bullseye"></i> Report Incident</a>
    <a href="my_reports.php" class="nav-link"><i class="fas fa-list-ul"></i> My Reports</a>
    <a href="safety_tips.php" class="nav-link"><i class="fas fa-lightbulb"></i> Safety Tips</a>
    <a href="nearby_safety.php" class="nav-link"><i class="fas fa-map-marker-alt"></i> Nearby Safety</a>
    <a href="chat_support.php" class="nav-link"><i class="fas fa-comment-dots"></i> Chat Support</a>
    <a href="emergency_contacts.php" class="nav-link"><i class="fas fa-address-book"></i> Emergency Contacts</a>

    <div class="section-label">OTHER</div>
    <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
    <a href="helpcenter.php" class="nav-link"><i class="fas fa-question-circle"></i> Help Center</a>
    <a href="../auth/logout.php" style="color: var(--accent-red);" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- Main Wrapper -->
<div class="main-wrapper">
<header>
<i class="fas fa-bars" style="font-size:1.5rem;cursor:pointer;" onclick="toggleMenu()"></i>
<div class="top-icons">

<!-- Messages -->
<div class="icon-badge" id="messagesIcon">
    <i class="fas fa-comment-alt"></i>
    <span class="badge"><?php echo $unreadMessages; ?></span>
    <div id="messagesDropdown" class="dropdown-box">
        <?php mysqli_data_seek($messagesQuery, 0); ?>
        <?php if(mysqli_num_rows($messagesQuery) > 0): ?>
            <?php while($msg = mysqli_fetch_assoc($messagesQuery)): ?>
            <div class="dropdown-item <?php echo $msg['seen_by_user'] == 0 ? 'unread' : ''; ?>">
                <strong><?php echo $msg['incident_type']; ?></strong>
                <p><?php echo $msg['response']; ?></p>
                <small><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></small>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="dropdown-item">No messages</div>
        <?php endif; ?>
    </div>
</div>

<!-- Notifications -->
<div class="icon-badge" id="notificationsIcon">
    <i class="fas fa-bell"></i>
    <span class="badge"><?php echo $unreadNotifications; ?></span>
    <div id="notificationsDropdown" class="dropdown-box">
        <?php if(mysqli_num_rows($notificationsQuery) > 0): ?>
            <?php while($note = mysqli_fetch_assoc($notificationsQuery)): ?>
            <div class="dropdown-item unread">
                <strong><?php echo $note['incident_type']; ?></strong>
                <small><?php echo date('d M Y H:i', strtotime($note['created_at'])); ?></small>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="dropdown-item">No notifications</div>
        <?php endif; ?>
    </div>
</div>

<div class="profile-btn"><?php echo $profileInitial; ?></div>
</div>
</header>

<!-- ========== Dashboard Content ========== -->
<section class="welcome-area">
<h1>Welcome back, <?php echo $userName; ?></h1>
<p class="subtitle">Here's what's happening in your community</p>
<div class="time-filters">
    <button class="filter-btn active">This week</button>
    <button class="filter-btn active">This month</button>
    <button class="filter-btn active">This year</button>
</div>
</section>

<div class="grid-container">
<div class="card"><h3>Total Reports</h3><div class="value"><?php echo $totalReports; ?></div></div>
<div class="card"><h3>Reports This Week</h3><div class="value"><?php echo $reportsThisWeek; ?></div></div>
<div class="card"><h3>High Urgency</h3><div class="value"><?php echo $highUrgency; ?></div></div>
<div class="card"><h3>Response Rate</h3><div class="value"><?php echo $responseRate; ?></div></div>
</div>

<div class="details-grid">
<div class="chart-box">
<h4>Activity Trend (Last 7 Days)</h4>
<ul class="category-list">
<?php foreach($trendData as $date=>$count): ?>
<li><?php echo $date; ?> <span><?php echo $count; ?></span></li>
<?php endforeach; ?>
</ul>
</div>

<div class="chart-box">
<h4>Urgency Distribution</h4>
<ul class="category-list">
<li>High <span><?php echo $urgencyHigh; ?></span></li>
<li>Medium <span><?php echo $urgencyMedium; ?></span></li>
<li>Low <span><?php echo $urgencyLow; ?></span></li>
</ul>
</div>
</div>

<div class="details-grid" style="grid-template-columns:1fr;">
<div class="chart-box">
<h4>Report Categories</h4>
<div class="grid-container" style="grid-template-columns:repeat(3,1fr);margin-top:0;">
<?php foreach($categories as $cat): ?>
<div class="card" style="background: rgba(255,255,255,0.03);">
<h3><?php echo $cat['category']; ?></h3>
<div class="value"><?php echo $cat['total']; ?></div>
</div>
<?php endforeach; ?>
</div>
</div>
</div>

</div> <!-- main-wrapper -->

<script>
function toggleMenu() {
document.getElementById('mySidebar').classList.toggle('active');
}

// Messages dropdown toggle
document.getElementById('messagesIcon').addEventListener('click', function(e){
    e.stopPropagation();
    const dropdown = document.getElementById('messagesDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Notifications dropdown toggle
document.getElementById('notificationsIcon').addEventListener('click', function(e){
    e.stopPropagation();
    const dropdown = document.getElementById('notificationsDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Close dropdown if click outside
document.addEventListener('click', function(){
    document.getElementById('messagesDropdown').style.display = 'none';
    document.getElementById('notificationsDropdown').style.display = 'none';
});
</script>
</body>
</html>