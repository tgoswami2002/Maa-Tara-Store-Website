<?php
$password_to_hash = 'manager123*'; // <--- CHANGE THIS to your desired manager password!
$hashed_password = password_hash($password_to_hash, PASSWORD_DEFAULT);
echo "Your hashed password is: " . $hashed_password;
?>