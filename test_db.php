<?php
include('db_connect.php'); // Your connection file

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connection is working!";
}
?>
