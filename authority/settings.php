<?php
include '../config/config.php';

/* ACCESS CONTROL */
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','fire','medic'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

/* FETCH CURRENT USER DATA */
$userQuery = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $specialty = mysqli_real_escape_string($conn,$_POST['specialty']);

    mysqli_query($conn,"
        UPDATE users SET 
        fullname='$fullname',
        email='$email',
        location='$location',
        specialty='$specialty'
        WHERE user_id='$user_id'
    ");

    $message = "Profile updated successfully!";
}

/* CHANGE PASSWORD */
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    if(password_verify($current, $user['password'])){
        $hashed = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            UPDATE users SET password='$hashed'
            WHERE user_id='$user_id'
        ");

        $message = "Password changed successfully!";
    } else {
        $message = "Current password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings</title>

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

/* HEADER */
.header{
    margin-bottom:20px;
}

/* CARD */
.card{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
}

/* INPUT */
input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border-radius:6px;
    border:none;
}

/* BUTTON */
button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    background:#38bdf8;
    color:white;
    cursor:pointer;
}

/* ALERT */
.alert{
    background:#22c55e;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
}
.error{
    background:#ef4444;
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
    <a href="map.php">🗺️ Map</a>
    <a href="settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="header">
    <h2>⚙️ Settings</h2>
</div>

<?php if($message != ""): ?>
<div class="alert"><?php echo $message; ?></div>
<?php endif; ?>

<!-- PROFILE UPDATE -->
<div class="card">
    <h3>👤 Edit Profile</h3>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>Location</label>
        <input type="text" name="location" value="<?php echo $user['location']; ?>">

        <label>Specialty</label>
        <input type="text" name="specialty" value="<?php echo $user['specialty']; ?>">

        <button name="update_profile">Update Profile</button>
    </form>
</div>

<!-- PASSWORD CHANGE -->
<div class="card">
    <h3>🔒 Change Password</h3>

    <form method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <button name="change_password">Change Password</button>
    </form>
</div>

</div>

</body>
</html>