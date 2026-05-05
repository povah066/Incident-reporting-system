<?php

include '../config/config.php';

/* ACCESS CONTROL */
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','fire','medic'])){
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];

/* FETCH NOTIFICATIONS FOR THIS ROLE */
$notifications = mysqli_query($conn,"
SELECT * FROM notifications
WHERE role='$role'
ORDER BY created_at DESC
");

/* MARK ALL AS READ */
mysqli_query($conn,"
UPDATE notifications 
SET is_read=1 
WHERE role='$role'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#0f172a;
    color:white;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:#020617;
    position:fixed;
    padding:20px;
}
.sidebar h2{
    color:#38bdf8;
    margin-bottom:30px;
}
.sidebar a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    margin-bottom:10px;
    border-radius:8px;
}
.sidebar a:hover{
    background:#1e293b;
    color:#38bdf8;
}

/* MAIN */
.main{
    margin-left:260px;
    padding:30px;
}

/* NOTIFICATION CARDS */
.notification-box{
    background:#1e293b;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
    border-left:5px solid #38bdf8;
}

.notification-box.unread{
    border-left:5px solid red;
}

.notification-box small{
    color:#94a3b8;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🚨 Authority</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="view_incidents.php">🚨 Incidents</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>🔔 Notifications (<?php echo strtoupper($role); ?>)</h2>

<?php if(mysqli_num_rows($notifications) > 0){ ?>

    <?php while($row = mysqli_fetch_assoc($notifications)){ ?>
        
        <div class="notification-box <?php echo ($row['is_read']==0 ? 'unread' : ''); ?>">
            
            <b>🚨 Alert</b><br>
            <?php echo $row['message']; ?><br>

            <small><?php echo $row['created_at']; ?></small>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>No notifications available.</p>

<?php } ?>

</div>

</body>
</html>