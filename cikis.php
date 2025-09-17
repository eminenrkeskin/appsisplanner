<?php
session_start();

// Oturumu sonlandır
$_SESSION = array();
session_destroy();

// Ana sayfaya yönlendir
header("location: login.php");
exit();
?>