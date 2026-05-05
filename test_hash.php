<?php
$hash = '$2y$10$dXJ4uCj5G.6MPE/ZApQx1.7gqvVIGvtXEQxGvRH2S5eFJZgLy887S'; // Admin password hash
$password = 'admin123';

if(password_verify($password, $hash)){
    echo "Password is correct!";
} else {
    echo "Password is wrong!";
}
?>
