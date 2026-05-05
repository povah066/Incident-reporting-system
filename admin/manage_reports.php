<?php
include '../config/config.php';


// Secure admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Handle POST actions (assign authority, update status, delete)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['assign_authority'])){
        $incident_id = intval($_POST['incident_id']);
        $authority_id = intval($_POST['authority_id']);
        mysqli_query($conn, "UPDATE incidents SET assigned_authority='$authority_id', status='In-Progress' WHERE incident_id='$incident_id'");
        header("Location: manage_reports.php"); exit;
    }
    if(isset($_POST['update_status'])){
        $incident_id = intval($_POST['incident_id']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        mysqli_query($conn, "UPDATE incidents SET status='$status' WHERE incident_id='$incident_id'");
        header("Location: manage_reports.php"); exit;
    }
    if(isset($_POST['delete_report'])){
        $incident_id = intval($_POST['incident_id']);
        mysqli_query($conn, "DELETE FROM incidents WHERE incident_id='$incident_id'");
        header("Location: manage_reports.php"); exit;
    }
}

// Fetch reports and authorities
$incidents = mysqli_query($conn, "
    SELECT i.*, u.fullname AS reporter_name 
    FROM incidents i
    LEFT JOIN users u ON i.user_id = u.user_id
    ORDER BY i.created_at DESC
");
$authorities = mysqli_query($conn, "SELECT user_id, fullname FROM users WHERE role='authority' ORDER BY fullname ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Reports - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Segoe UI'; background: linear-gradient(135deg,#141e30,#243b55); color:white; margin:0; }
.sidebar {
    background:#1e293b;
    position:fixed;
    top:0; left:0;
    height:100vh;
    width:220px;
    padding:20px;
}
.sidebar h2 { font-size:20px; margin-bottom:20px; }
.sidebar a { display:block; color:white; margin:8px 0; text-decoration:none; padding:8px; border-radius:5px; }
.sidebar a:hover, .sidebar a.active { background:#38bdf8; color:black; }
.main { margin-left:240px; padding:20px; }
.card { background: rgba(255,255,255,0.08); border:none; border-radius:15px; padding:20px; backdrop-filter: blur(10px); }
.table th { background: rgba(255,255,255,0.15); }
.urgency-High { color:#ff4d4f; font-weight:bold; }
.urgency-Medium { color:#faad14; font-weight:bold; }
.urgency-Low { color:#52c41a; font-weight:bold; }
.reporter-anonymous { font-style: italic; color:#bbb; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Hub</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="users.php">👥 Manage Users</a>
    <a href="view_incidents.php" class="active">🚨 View Incidents</a>
    <a href="admin_map.php">🗺 Emergency Map</a>
    <a href="settings.php">⚙ Settings</a>
    <a href="../auth/logout.php" style="color:var(--accent-red);">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h2>📝 Manage Reports</h2>
    <div class="card mt-3">
        <table class="table table-bordered text-white">
            <tr>
                <th>#</th>
                <th>Reporter</th>
                <th>Type</th>
                <th>Description</th>
                <th>Urgency</th>
                <th>Authority</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Actions</th>
            </tr>
            <?php if(mysqli_num_rows($incidents) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($incidents)): ?>
                    <?php
                    $reporter = ($row['is_anonymous']==1)?"Anonymous":($row['reporter_name'] ?? 'Unknown');
                    $urgency_class = "urgency-" . ucfirst(strtolower($row['urgency']));
                    $assigned_authority = !empty($row['assigned_authority'])?$row['assigned_authority']:"Not Assigned";
                    ?>
                    <tr>
                        <td><?php echo $row['incident_id']; ?></td>
                        <td class="<?php echo $reporter==="Anonymous"?'reporter-anonymous':''; ?>"><?php echo htmlspecialchars($reporter); ?></td>
                        <td><?php echo htmlspecialchars($row['incident_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td class="<?php echo $urgency_class; ?>"><?php echo htmlspecialchars($row['urgency']); ?></td>
                        <td><?php echo htmlspecialchars($assigned_authority); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <!-- Assign Authority -->
                            <form method="POST" style="margin-bottom:5px;">
                                <input type="hidden" name="incident_id" value="<?php echo $row['incident_id']; ?>">
                                <select name="authority_id" class="form-select form-select-sm mb-1" required>
                                    <option value="">Assign Authority</option>
                                    <?php mysqli_data_seek($authorities, 0); ?>
                                    <?php while($auth = mysqli_fetch_assoc($authorities)): ?>
                                        <option value="<?php echo $auth['user_id']; ?>"><?php echo htmlspecialchars($auth['fullname']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <button type="submit" name="assign_authority" class="btn btn-sm btn-primary w-100">Assign</button>
                            </form>
                            <!-- Update Status -->
                            <form method="POST" style="margin-bottom:5px;">
                                <input type="hidden" name="incident_id" value="<?php echo $row['incident_id']; ?>">
                                <select name="status" class="form-select form-select-sm mb-1" required>
                                    <option value="pending">Pending</option>
                                    <option value="In-Progress">In-Progress</option>
                                    <option value="Resolved">Resolved</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-warning w-100">Update Status</button>
                            </form>
                            <!-- Delete -->
                            <form method="POST">
                                <input type="hidden" name="incident_id" value="<?php echo $row['incident_id']; ?>">
                                <button type="submit" name="delete_report" class="btn btn-sm btn-danger w-100">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" class="text-center">No reports found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>