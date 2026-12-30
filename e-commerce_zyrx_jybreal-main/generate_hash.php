<?php
// generate_hash.php - Jalankan sekali saja
echo "=== GENERATE HASH PASSWORD ===\n";
$password = '123456';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash untuk password '$password':\n";
echo $hash . "\n\n";
echo "=== COPY HASH INI KE SQL DI BAWAH ===\n";
?>