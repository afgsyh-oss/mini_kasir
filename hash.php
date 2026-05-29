<?php

$password_baru = "admin123"; 
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

echo "<pre style='font-family:monospace;background:#111;color:#C9A84C;padding:20px'>";
echo "Password asli : " . $password_baru . "\n";
echo "Hash bcrypt   : " . $hash . "\n\n";
echo "Salin hash di atas, lalu jalankan query SQL ini:\n\n";
echo "UPDATE admin SET password = '" . $hash . "' WHERE username = 'admin';";
echo "</pre>";
?>