<?php 
ob_start();
session_start();
session_unset();
session_destroy();
$_SESSION['LOGIN_MSG']='Logged Out Successfully';
header('location:index.php');
?>