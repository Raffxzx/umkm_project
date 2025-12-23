<?php
session_start();
session_unset();
session_destroy();

// Harus lari ke folder UMKM_Project
header("Location: login.php");
exit();
?>