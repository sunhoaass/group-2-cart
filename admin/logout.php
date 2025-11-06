<?php
session_start();
// ท าลาย session
session_destroy();
// กลับไปหน้า login
header("location: login.php");
exit;
?>