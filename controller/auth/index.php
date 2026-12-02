<?php
session_start();

if (isset($_SESSION['username'])) {
    require('controller/dashboard.php'); // atau file lain jika dibutuhkan
} else {
    require('controller/auth/admin.php');
}
