<?php
// generate_hash.php
$password = 'alan@123'; // the admin password you want
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Plain password: $password <br>";
echo "Hashed password: $hash <br>";
?>
