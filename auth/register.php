<?php
include '../config/config.php';

$message = "";

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // user, authority, admin
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $specialty = mysqli_real_escape_string($conn, $_POST['specialty']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $message = "<div class='alert alert-danger text-center'>Email already exists!</div>";
    } else {
        mysqli_query($conn, "INSERT INTO users(fullname,email,password,role,location,specialty) 
        VALUES('$name','$email','$pass','$role','$location','$specialty')");
        $message = "<div class='alert alert-success text-center'>Registration successful! <a href='login.php'>Login now</a></div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - SafeSpace ReportHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('../assets/img/bg-register.jpg') no-repeat center center fixed;
    background-size: cover;
}
.register-card {
    max-width: 500px;
    margin: auto;
    margin-top: 5%;
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.4);
    padding: 40px 30px;
    animation: fadeIn 1s ease-in-out;
}
.register-card:hover { transform: translateY(-5px); transition: 0.3s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
h2 { text-align: center; margin-bottom: 25px; color: #0d6efd; font-weight: 700; }
.form-control { border-radius: 12px; padding: 12px 15px; font-size: 15px; border: 1px solid #ccc; transition: all 0.3s; }
.form-control:focus { border-color: #6610f2; box-shadow: 0 0 8px rgba(102,16,242,0.3); }
.btn-register { background: linear-gradient(90deg,#0d6efd,#6610f2); border: none; border-radius: 50px; padding: 12px 0; font-size: 16px; font-weight: 600; transition: 0.3s ease-in-out; width: 100%; }
.btn-register:hover { transform: scale(1.05); background: linear-gradient(90deg,#6610f2,#0d6efd); }
.alert { border-radius: 12px; font-weight: 500; }
.register-link { text-align: center; margin-top: 15px; }
.register-link a { color: #6610f2; font-weight: 500; text-decoration: none; }
.register-link a:hover { text-decoration: underline; }
@media(max-width: 576px){ .register-card { padding: 30px 20px; margin-top: 10%; } }
</style>
</head>
<body>

<div class="register-card">
    <h2>Register - SafeSpace ReportHub</h2>
    <?php echo $message; ?>
    <form method="POST">
        <div class="mb-3">
            <label for="fullname" class="form-label"><i class="fa-solid fa-user me-2"></i>Full Name</label>
            <input type="text" name="fullname" class="form-control" id="fullname" placeholder="Enter full name" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label"><i class="fa-solid fa-envelope me-2"></i>Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" required>
        </div>

        <!-- ✅ PASSWORD WITH EYE -->
        <div class="mb-3">
            <label for="password" class="form-label"><i class="fa-solid fa-lock me-2"></i>Password</label>

            <div class="input-group">
                <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>

                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                    <i class="fa-solid fa-eye" id="toggleIcon"></i>
                </span>
            </div>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label"><i class="fa-solid fa-user-shield me-2"></i>Role</label>
            <select name="role" class="form-control" id="role" required>
                <option value="">Select Role</option>
                <option value="user">User</option>
                <option value="police">police</option>
                <option value="fire">fire</option>
                <option value="medic dept">medic</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label"><i class="fa-solid fa-location-dot me-2"></i>Location (user only)</label>
            <div class="input-group">
                <input type="text" name="location" class="form-control" id="location" placeholder="Enter location">
                <button type="button" class="btn btn-outline-primary" onclick="getLocation()">📍 Use My Location</button>
            </div>
        </div>

        <div class="mb-3">
            <label for="specialty" class="form-label"><i class="fa-solid fa-briefcase me-2"></i>Specialty (Authorities only)</label>
            <input type="text" name="specialty" class="form-control" id="specialty" placeholder="Enter specialty">
        </div>

        <button type="submit" name="register" class="btn btn-register">Register</button>
    </form>

    <p class="register-link">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<script>
function getLocation() {
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation is not supported by your browser.");
    }
}

function showPosition(position){
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    document.getElementById("location").value = lat + ", " + lng;
}

function showError(error){
    switch(error.code){
        case error.PERMISSION_DENIED:
            alert("User denied the request for Geolocation.");
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Location information is unavailable.");
            break;
        case error.TIMEOUT:
            alert("The request to get user location timed out.");
            break;
        case error.UNKNOWN_ERROR:
            alert("An unknown error occurred.");
            break;
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>