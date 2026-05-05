<?php
include '../config/config.php'; // DB connection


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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Help Center</title>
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
.nav-link{display:flex;align-items:center;padding:14px 18px;color:var(--text-main);text-decoration:none;border-radius:12px;margin-bottom:4px;transition:0.2s;}
.nav-link i{width:25px;font-size:1.1rem;margin-right:12px;}
.nav-link.active{background-color:var(--accent-red);font-weight:600;}
.nav-link:hover:not(.active){background:rgba(255,255,255,0.05);}
.main-wrapper{transition:0.3s;padding:25px;}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.top-icons{display:flex;align-items:center;gap:20px;}
.icon-badge{position:relative;cursor:pointer;color:var(--text-muted);font-size:1.2rem;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}
.card{background:var(--card-bg);border-radius:15px;padding:22px;margin-bottom:20px;}
.contact-box{background:var(--card-bg);border-radius:15px;padding:20px;}
.contact-box h3{margin-top:0;}
.contact-box ul{list-style:none;padding:0;}
.contact-box li{margin:10px 0;font-size:0.95rem;}
.contact-box a{color:var(--accent-red);text-decoration:none;}
.contact-box a:hover{text-decoration:underline;}
.dropdown-box{display:none;position:absolute;top:35px;right:0;width:300px;background:var(--card-bg);border-radius:10px;max-height:400px;overflow-y:auto;box-shadow:0 2px 8px rgba(0,0,0,0.4);}
.dropdown-item{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.dropdown-item p{margin:5px 0;font-size:0.9rem;}
.dropdown-item small{color:var(--text-muted);}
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
  <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
  <a href="report_incident.php" class="nav-link"><i class="fas fa-bullseye"></i> Report Incident</a>
  <a href="my_reports.php" class="nav-link"><i class="fas fa-list-ul"></i> My Reports</a>
  <a href="safety_tips.php" class="nav-link"><i class="fas fa-lightbulb"></i> Safety Tips</a>
  <a href="nearby_safety.php" class="nav-link"><i class="fas fa-map-marker-alt"></i> Nearby Safety</a>
  <a href="chat_support.php" class="nav-link"><i class="fas fa-comment-dots"></i> Chat Support</a>
  <a href="emergency_contacts.php" class="nav-link"><i class="fas fa-address-book"></i> Emergency Contacts</a>

  <div class="section-label">OTHER</div>
  <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
  <a href="helpcenter.php" class="nav-link active"><i class="fas fa-question-circle"></i> Help Center</a>
  <a href="../auth/logout.php" style="color: var(--accent-red);" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- Main Wrapper -->
<div class="main-wrapper">
  <header>
    <i class="fas fa-bars" style="font-size:1.5rem;cursor:pointer;" onclick="toggleMenu()"></i>
    <div class="top-icons">
      <div class="profile-btn"><?php echo $profileInitial; ?></div>
    </div>
  </header>

  <section class="welcome-area">
    <h1>Help Center</h1>
    <p class="subtitle">Contact our support team directly via phone or social media.</p>
  </section>

  <!-- Contact Box -->
  <div class="contact-box">
    <h3>Contact Support</h3>
    <p>You can reach us directly via:</p>
    <ul>
      <li>📞 Phone: <a href="tel:+254700123456">+254 700 123 456</a></li>
      <li>📧 Email: <a href="mailto:support@safespacehub.com">support@safespacehub.com</a></li>
      <li>💬 WhatsApp: <a href="https://wa.me/254700123456" target="_blank">Chat on WhatsApp</a></li>
      <li>🐦 Twitter: <a href="https://twitter.com/safespacehub" target="_blank">@safespacehub</a></li>
      <li>📘 Facebook: <a href="https://facebook.com/safespacehub" target="_blank">Safespace Hub</a></li>
    </ul>
  </div>

</div> <!-- main-wrapper -->

<script>
function toggleMenu() {
  document.getElementById('mySidebar').classList.toggle('active');
}
</script>

</body>
</html>