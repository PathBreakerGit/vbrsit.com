<?php
$host = "localhost";
$username = "srivenb8_vbrsit";
$password = "srivenb8_vbrsit";
$name = "srivenb8_vbrsit";


$db = new mysqli($host,$username,$password,$name);
// check connection
if ($db->connect_error) {echo "fail1".$db->connect_error;exit;
  trigger_error('Database connection failed: '  . $db->connect_error, E_USER_ERROR);
}
?>