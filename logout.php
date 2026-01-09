<?php
session_start();
session_destroy(); // Hancurkan sesi login
header("location:login.php"); // Balikin ke halaman login
?>