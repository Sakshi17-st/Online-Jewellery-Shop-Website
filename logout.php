<?php
session_start();
session_unset($_SESSION['user']);
session_destroy();
ob_start();
header("location:index.php");
?>