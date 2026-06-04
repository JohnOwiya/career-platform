<?php
// Use a strong password you haven't used before
$admin_password = "Junior9247"; 
$hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);

echo "Hashed Password: " . $hashed_password;
?>
