<?php
session_start();
session_destroy();
// Arahkan kembali ke halaman utama
header("Location: ../../index.html");
exit;
?>