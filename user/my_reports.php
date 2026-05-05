<?php
include '../config/config.php';



// Ensure only logged-in users can access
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

// Get user incidents
$res = mysqli_query($conn,"SELECT * FROM incidents WHERE user_id='$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | My Reports</title>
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
    overflow-x:hidden;
}

/* SIDEBAR (same dashboard style) */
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

.section-label{
    color:var(--text-muted);
    font-size:0.7rem;
    margin:20px 0 10px 10px;
}

.nav-link{
    display:flex;
    align-items:center;
    padding:12px 16px;
    color:white;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:5px;
}
.nav-link.active{
    background:var(--accent-red);
}

/* MAIN */
.main-wrapper{
    transition:0.3s;
    padding:25px;
}

/* HEADER */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.profile-btn{
    width:35px;
    height:35px;
    background:#ff5722;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

/* TABLE */
.card{
    background:var(--card-bg);
    padding:20px;
    border-radius:15px;
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

th,td{
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

th{
    text-align:left;
}

/* STATUS */
.status{
    padding:4px 10px;
    border-radius:10px;
    font-size:12px;
}

.pending{background:#ffc107;color:black;}
.resolved{background:#28a745;}
.rejected{background:#dc3545;}

/* RESPONSE BOX */
.response-box{
    background:#111827;
    padding:8px;
    margin-top:5px;
    border-radius:8px;
    font-size:0.85rem;
}

.response-title{
    color:#38bdf8;
    font-weight:bold;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<nav id="mySidebar" class="sidebar">
    <div class="section-label">MENU</div>

    <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="report_incident.php" class="nav-link"><i class="fas fa-bullseye"></i> Report Incident</a>
    <a href="my_reports.php" class="nav-link active"><i class="fas fa-list-ul"></i> My Reports</a>
    <a href="safety_tips.php" class="nav-link"><i class="fas fa-lightbulb"></i> Safety Tips</a>
    <a href="nearby_safety.php" class="nav-link"><i class="fas fa-map-marker-alt"></i> Nearby Safety</a>
    <a href="chat_support.php" class="nav-link"><i class="fas fa-comment-dots"></i> Chat Support</a>

    <div class="section-label">OTHER</div>
    <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
    <a href="../auth/logout.php" class="nav-link" style="color:red;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- MAIN -->
<div class="main-wrapper">

<header>
    <i class="fas fa-bars" style="font-size:20px;cursor:pointer;" onclick="toggleMenu()"></i>
    <div class="profile-btn"><?php echo $profileInitial; ?></div>
</header>

<h2>My Incident Reports</h2>
<p>View all incidents you have reported</p>

<div class="card">
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Type</th>
    <th>Location</th>
    <th>Urgency</th>
    <th>Status</th>
    <th>Date</th>
    <th>Video</th>
    <th>Response</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>

<td><?php echo $row['incident_id']; ?></td>
<td><?php echo $row['incident_type']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['urgency']; ?></td>

<td>
<?php
$status = strtolower($row['status']);
if($status=='pending') echo "<span class='status pending'>Pending</span>";
elseif($status=='resolved') echo "<span class='status resolved'>Resolved</span>";
else echo "<span class='status rejected'>Rejected</span>";
?>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>
<?php if(!empty($row['video_path'])): ?>
<video width="120" height="80" controls>
<source src="../uploads/<?php echo $row['video_path']; ?>" type="video/mp4">
</video>
<?php else: ?>
N/A
<?php endif; ?>
</td>

<!-- RESPONSE COLUMN -->
<td>
<?php
$incident_id = $row['incident_id'];

$responseQuery = mysqli_query($conn,"
SELECT * FROM authority_responses 
WHERE report_id='$incident_id'
ORDER BY created_at DESC
");

if(mysqli_num_rows($responseQuery) > 0){
    while($resp = mysqli_fetch_assoc($responseQuery)){
        echo "
        <div class='response-box'>
            <div class='response-title'>Authority Response:</div>
            ".htmlspecialchars($resp['response'])."
            <br><small>".$resp['created_at']."</small>
        </div>
        ";
    }
}else{
    echo "<span style='color:gray;'>No response yet</span>";
}
?>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</div>

<script>
function toggleMenu(){
    document.getElementById('mySidebar').classList.toggle('active');
}
</script>

</body>
</html>