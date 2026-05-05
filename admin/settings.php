<?php
include '../config/config.php';


// Secure admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

/* ============================
   HANDLE FORM SUBMISSIONS
============================ */

// Update system settings
if(isset($_POST['update_settings'])){
    $allow_anonymous = intval($_POST['allow_anonymous']);
    $default_status = mysqli_real_escape_string($conn, $_POST['default_status']);

    mysqli_query($conn, "
        UPDATE system_settings 
        SET allow_anonymous='$allow_anonymous', default_status='$default_status'
        WHERE id=1
    ");

    $success = "Settings updated successfully!";
}

// Change password
if(isset($_POST['change_password'])){
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "UPDATE users SET password='$new_password' WHERE user_id='$user_id'");

    $success = "Password updated successfully!";
}

/* ============================
   FETCH SETTINGS + STATS
============================ */

$settingsQuery = mysqli_query($conn, "SELECT * FROM system_settings WHERE id=1");

if(mysqli_num_rows($settingsQuery) > 0){
    $settings = mysqli_fetch_assoc($settingsQuery);
}else{
    $settings = ['allow_anonymous'=>1, 'default_status'=>'pending'];
}

// Stats
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalIncidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents"))['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings | Safespace Hub</title>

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

/* General */
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background-color:var(--bg-dark);
    color:var(--text-main);
}

/* Sidebar */
.sidebar{
    width:220px; /* reduced */
    background-color:var(--sidebar-bg);
    height:100vh;
    position:fixed;
    left:0;
    padding:25px;
    overflow-y:auto;
}

.sidebar h2{
    color:var(--accent-red);
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:14px;
    color:white;
    text-decoration:none;
    border-radius:12px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.05);
}

/* Main */
.main-wrapper{
    margin-left:220px; /* match sidebar */
    padding:30px;
}

/* Cards */
.card{
    background:var(--card-bg);
    border-radius:15px;
    padding:20px;
    margin-bottom:20px;
}

/* Inputs */
input,select{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border-radius:8px;
    border:none;
}

/* Buttons */
button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#4ade80;
    color:black;
    font-weight:bold;
}

/* Alert */
.alert{
    padding:10px;
    border-radius:8px;
    background:#22c55e;
    margin-bottom:15px;
}

/* Responsive */
@media(max-width:768px){
    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }
    .main-wrapper{
        margin-left:0;
    }
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>Admin Hub</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="users.php">👥 Manage Users</a>
<a href="view_incidents.php">🚨 View Incidents</a>
<a href="admin_map.php">🗺 Emergency Map</a>
<a href="settings.php">⚙ Settings</a>
<a href="../auth/logout.php" style="color:var(--accent-red);">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main-wrapper">

<h1>⚙ System Settings</h1>

<?php if(isset($success)) echo "<div class='alert'>$success</div>"; ?>

<!-- SYSTEM SETTINGS -->
<div class="card">
<h3>General Settings</h3>

<form method="POST">

<label>Allow Anonymous Reporting</label>
<select name="allow_anonymous">
    <option value="1" <?php if($settings['allow_anonymous']==1) echo "selected"; ?>>Yes</option>
    <option value="0" <?php if($settings['allow_anonymous']==0) echo "selected"; ?>>No</option>
</select>

<label>Default Incident Status</label>
<select name="default_status">
    <option value="pending" <?php if($settings['default_status']=='pending') echo "selected"; ?>>Pending</option>
    <option value="In-Progress" <?php if($settings['default_status']=='In-Progress') echo "selected"; ?>>In Progress</option>
    <option value="Resolved" <?php if($settings['default_status']=='Resolved') echo "selected"; ?>>Resolved</option>
</select>

<button type="submit" name="update_settings">Save Settings</button>

</form>
</div>

<!-- CHANGE PASSWORD -->
<div class="card">
<h3>Change Admin Password</h3>

<form method="POST">

<label>New Password</label>
<input type="password" name="new_password" required>

<button type="submit" name="change_password">Update Password</button>

</form>
</div>

<!-- SYSTEM INFO -->
<div class="card">
<h3>System Info</h3>

<p>Total Users: <strong><?php echo $totalUsers; ?></strong></p>
<p>Total Incidents: <strong><?php echo $totalIncidents; ?></strong></p>

</div>

</div>

</body>
</html>