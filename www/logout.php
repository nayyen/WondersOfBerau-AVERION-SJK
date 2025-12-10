// logout.php

<?php
session_start();
$_SESSION = array(); // Unset semua variabel sesi
session_destroy();  // Hancurkan sesi
header("location: login.php");
exit;
?>