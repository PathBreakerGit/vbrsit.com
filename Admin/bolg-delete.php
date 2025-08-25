<?php
	
	    include_once('../config/dbconnection.php');

	$id=$_GET['id'];

	$delete="DELETE FROM `bolg` WHERE id='$id'";
	$result=$db->query($delete);
		if($result)
			{
				echo '<script type="text/javascript">'; 
				echo 'alert("Record Deleted Successfully");'; 
				echo 'window.location.href = "../Admin/view-bolg.php";';
				echo '</script>';
			}
?>