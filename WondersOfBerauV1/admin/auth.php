<?php
session_start();
require_once '../config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

function require_admin() {
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}
?>
