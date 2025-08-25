<?php 
session_start();
  if (!isset($_SESSION["id"]))
   {
	    echo '<script type="text/javascript">'; 
		echo 'alert("Login Fisrt");'; 
		echo 'window.location.href = "../Admin/index.php";';
		echo '</script>';
   }
?>