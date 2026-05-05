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

// Emergency contacts array
$contacts = [
    ["title"=>"Police Emergency","desc"=>"Immediate police assistance","number"=>"911","icon"=>"🚨","category"=>"Emergency"],
    ["title"=>"Fire Department","desc"=>"Fire and rescue services","number"=>"911","icon"=>"🚒","category"=>"Emergency"],
    ["title"=>"Poison Control","desc"=>"24/7 poison assistance","number"=>"1-800-222-1222","icon"=>"🧪","category"=>"Medical"],
    ["title"=>"Suicide Prevention","desc"=>"Mental health crisis support","number"=>"988","icon"=>"💬","category"=>"Crisis"],
    ["title"=>"Domestic Violence","desc"=>"Domestic abuse support","number"=>"1-800-799-7233","icon"=>"🛡️","category"=>"Crisis"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Emergency Contacts</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root{
    --bg-dark:#1e2235; --sidebar-bg:#282d47; --card-bg:#2b304d;
    --accent-red:#f44336; --text-main:#fff; --text-muted:#8b8ea3;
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
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}

/* Contact Card */
.contact-card{
    background:var(--card-bg);
    border-radius:12px;
    padding:12px 16px;
    margin-bottom:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    max-width:350px;   /* Limit width */
    width:100%;
}
.contact-card .info{display:flex;align-items:center;gap:12px;}
.contact-card h3{font-size:1rem;margin:0;}
.contact-card p{margin:1px 0;font-size:0.8rem;}
.contact-card .text-2xl{font-size:1.5rem;}
.contact-card .actions{display:flex;gap:6px;margin-top:6px;}
.contact-card .actions a{padding:6px;font-size:0.9rem;border-radius:8px;display:flex;align-items:center;justify-content:center;}
.contact-card .actions a.bg-red-500:hover{background-color:#e53935;}
.contact-card .actions a.bg-gray-700:hover{background-color:#4b4f66;}
@media(max-width:640px){
    .contact-card{flex-direction:column;align-items:flex-start;}
    .contact-card .actions{margin-top:8px;}
}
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
    <a href="emergency_contacts.php" class="nav-link active"><i class="fas fa-address-book"></i> Emergency Contacts</a>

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

    <section class="welcome-area">
        <h1>Emergency Contacts</h1>
        <p class="subtitle">Quick access to emergency services and support</p>
    </section>

    <!-- Categories -->
    <div class="flex gap-2 overflow-x-auto mb-6 px-2 justify-start no-scrollbar" id="categoryButtons">
        <button class="bg-red-500 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap">All Contacts</button>
        <button class="bg-gray-700 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap">Emergency</button>
        <button class="bg-gray-700 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap">Medical</button>
        <button class="bg-gray-700 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap">Crisis</button>
    </div>

    <!-- Contacts List -->
    <div class="space-y-3" id="contactsContainer">
        <?php foreach ($contacts as $contact): ?>
        <div class="contact-card" data-category="<?php echo $contact['category']; ?>">
            <div class="info">
                <div class="text-2xl"><?php echo $contact['icon']; ?></div>
                <div>
                    <h3><?php echo $contact['title']; ?></h3>
                    <p class="text-gray-400"><?php echo $contact['category']; ?></p>
                    <p class="text-red-500 font-bold"><?php echo $contact['number']; ?></p>
                </div>
            </div>
            <div class="actions">
                <a href="tel:<?php echo preg_replace('/[^0-9+]/','',$contact['number']); ?>" class="bg-red-500" aria-label="Call <?php echo $contact['title']; ?>">📞</a>
                <a href="sms:<?php echo preg_replace('/[^0-9+]/','',$contact['number']); ?>" class="bg-gray-700" aria-label="SMS <?php echo $contact['title']; ?>">💬</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function toggleMenu(){document.getElementById('mySidebar').classList.toggle('active');}

const categoryButtons = document.querySelectorAll('#categoryButtons button');
const contactCards = document.querySelectorAll('.contact-card');

categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        const category = button.textContent.trim();
        contactCards.forEach(card => {
            card.style.display = category === 'All Contacts' || card.dataset.category === category ? 'flex' : 'none';
        });
        categoryButtons.forEach(btn => btn.classList.replace('bg-red-500','bg-gray-700'));
        button.classList.replace('bg-gray-700','bg-red-500');
    });
});
</script>

</body>
</html>