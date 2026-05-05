<?php

echo password_hash("admin123", PASSWORD_DEFAULT);
echo "<br>";

echo password_hash("auth123", PASSWORD_DEFAULT);
echo "<br>";

echo password_hash("user123", PASSWORD_DEFAULT);
echo "<br>";

// ✅ ADD THESE
echo password_hash("police123", PASSWORD_DEFAULT);
echo "<br>";

echo password_hash("fire123", PASSWORD_DEFAULT);
echo "<br>";

echo password_hash("medic123", PASSWORD_DEFAULT);

?>