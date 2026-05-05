<?php
include '../config/config.php'; // DB & session

// Ensure logged-in user
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

// Handle form submission
if(isset($_POST['update_settings'])){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if(!empty($password)){
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET fullname='$fullname', email='$email', password='$password_hashed' WHERE user_id='$user_id'";
    } else {
        $update_query = "UPDATE users SET fullname='$fullname', email='$email' WHERE user_id='$user_id'";
    }

    if(mysqli_query($conn, $update_query)){
        $_SESSION['fullname'] = $fullname;
        $success = "Settings updated successfully.";
        $user['fullname'] = $fullname;
        $user['email'] = $email;
    } else {
        $error = "Error updating settings: " . mysqli_error($conn);
    }
}

// Profile initial for header
$profileInitial = strtoupper(substr($user['fullname'],0,1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Settings</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root{
    --bg-dark:#1e2235; --sidebar-bg:#282d47; --card-bg:#2b304d;
    --accent-red:#f44336; --text-main:#fff; --text-muted:#8b8ea3;
    --bg-light:#f5f5f5; --text-dark:#1e1e1e;
}
body{margin:0;font-family:'Inter',sans-serif;background-color:var(--bg-dark);color:var(--text-main);}
.sidebar{width:280px;background-color:var(--sidebar-bg);height:100vh;position:fixed;left:-280px;transition:0.3s;z-index:1000;padding:25px;}
.sidebar.active{left:0;}
.sidebar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;}
.logo-brand{font-size:1.4rem;font-weight:bold;display:flex;align-items:center;gap:10px;}
.logo-brand i{background:var(--accent-red);padding:8px;border-radius:8px;}
.nav-link{display:flex;align-items:center;padding:12px 16px;color:var(--text-main);text-decoration:none;border-radius:10px;margin-bottom:4px;transition:0.2s;font-size:0.95rem;}
.nav-link i{width:25px;font-size:1.1rem;margin-right:10px;}
.nav-link.active{background-color:var(--accent-red);font-weight:600;}
.nav-link:hover:not(.active){background:rgba(255,255,255,0.05);}
.main-wrapper{transition:0.3s;padding:25px;margin-left:0;}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}
.card{background:var(--card-bg);border-radius:15px;padding:25px;box-shadow:0 8px 32px rgba(0,0,0,0.3);max-width:600px;margin:0 auto;}
input{width:100%;padding:10px;margin:10px 0;border-radius:8px;border:none;}
button{padding:10px 15px;background:var(--accent-red);color:white;border:none;border-radius:8px;cursor:pointer;margin-top:10px;}
button:hover{background:#c0392b;}
.success{color:#2ecc71;margin-bottom:10px;}
.error{color:#e74c3c;margin-bottom:10px;}
.toggle-label{display:flex;align-items:center;justify-content:space-between;margin:10px 0;font-size:0.95rem;}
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
    <div class="section-label">OTHER</div>
    <a href="settings.php" class="nav-link active"><i class="fas fa-cog"></i> Settings</a>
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
        <h1>Settings</h1>
        <p class="subtitle">Update your account details and preferences</p>
    </section>

    <div class="card">
        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>New Password <small>(leave blank to keep current)</small></label>
            <input type="password" name="password">

            <label class="toggle-label">🌞 Light / 🌙 Dark Mode
                <input type="checkbox" id="darkModeToggle">
            </label>

            <button type="submit" name="update_settings">Update Settings</button>
        </form>
    </div>
</div>

<script>
function toggleMenu(){document.getElementById('mySidebar').classList.toggle('active');}

// Dark/Light Mode toggle
const toggle = document.getElementById('darkModeToggle');
toggle.addEventListener('change', ()=>{
    if(toggle.checked){
        document.body.style.backgroundColor = '#f5f5f5';
        document.body.style.color = '#1e1e1e';
    } else {
        document.body.style.backgroundColor = 'var(--bg-dark)';
        document.body.style.color = 'var(--text-main)';
    }
});
</script>

</body>
</html>