<?php
include '../config/config.php';

$message = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Secure query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    $user = $res->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        
        // ✅ STORE SESSION DATA
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['fullname'] = $user['fullname'];

        // ✅ ROLE-BASED REDIRECTION
        switch($user['role']){
            case 'admin':
                header("Location: ../admin/dashboard.php");
                exit;

            case 'police':
                header("Location: ../authority/dashboard.php");
                exit;
            case 'fire':
                 header("Location: ../authority/dashboard.php");
                exit;
                
            case 'medic':
                header("Location: ../authority/dashboard.php");
                exit;

            case 'user':
                header("Location: ../user/dashboard.php");
                exit;

            default:
                echo  $user['role'];
                exit;
        }

    } else {
        $message = "<div class='alert alert-danger text-center'>Invalid email or password!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SafeSpace ReportHub Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('../assets/img/bg-login.jpg') no-repeat center center fixed;
    background-size: cover;
}

.login-card {
    max-width: 420px;
    margin: auto;
    margin-top: 8%;
    background: rgba(255,255,255,0.95);
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    padding: 40px 30px;
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
    color: #333;
}

.form-control {
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 15px;
}

.btn-login {
    background: linear-gradient(90deg,#0d6efd,#6610f2);
    border: none;
    border-radius: 50px;
    padding: 12px 0;
    font-size: 16px;
    font-weight: 600;
}

.btn-login:hover {
    transform: scale(1.05);
}

.register-link a {
    color: #6610f2;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="login-card">
    <h2>SafeSpace ReportHub</h2>

    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">
                <i class="fa-solid fa-envelope me-2"></i>Email
            </label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- ✅ UPDATED PASSWORD FIELD WITH EYE ICON -->
        <div class="mb-3">
            <label class="form-label">
                <i class="fa-solid fa-lock me-2"></i>Password
            </label>

            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" required>

                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                    <i class="fa-solid fa-eye" id="toggleIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Login
        </button>
    </form>

    <p class="mt-3 text-center register-link">
        Don't have an account? <a href="register.php">Register</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ PASSWORD TOGGLE SCRIPT -->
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

</body>
</html>