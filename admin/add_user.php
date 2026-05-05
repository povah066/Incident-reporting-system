<?php

include '../config/config.php';

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Handle form submission
$message = '';

if(isset($_POST['submit'])){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if email already exists
    $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($checkEmail) > 0){
        $message = "Email already exists. Please use another email.";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $insert = mysqli_query($conn, "INSERT INTO users (fullname, email, password, role, created_at) 
                                       VALUES ('$fullname', '$email', '$hashedPassword', '$role', NOW())");
        if($insert){
            header("Location: users.php");
            exit;
        } else {
            $message = "Error adding user: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User | SafeSpace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#0f172a; color:white; font-family:'Segoe UI', sans-serif; }
.container{ max-width:600px; margin:50px auto; }
input, select{ margin-bottom:10px; }
</style>
</head>
<body>

<div class="container">
<h2>Add New User</h2>

<?php if($message != ''): ?>
<div class="alert alert-warning"><?php echo $message; ?></div>
<?php endif; ?>

<form method="post">
    <label>Full Name</label>
    <input type="text" name="fullname" placeholder="Full Name" class="form-control" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="Email" class="form-control" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Password" class="form-control" required>

    <label>Role</label>
    <select name="role" class="form-control" required>
        <option value="user">User</option>
        <option value="police">Police</option>
        <option value="fire">Fire</option>
        <option value="medic">Medic</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit" name="submit" class="btn btn-success mt-2">Add User</button>
</form>
</div>

</body>
</html>