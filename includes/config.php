<?php
$conn = mysqli_connect("localhost", "root", "", "umkm");
if (!$conn) { die("Database Error: " . mysqli_connect_error()); }

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>