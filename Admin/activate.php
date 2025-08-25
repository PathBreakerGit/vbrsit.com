<?php
	
	 include_once('../config/dbconnection.php');

			$ID=$_GET["ID"];
			$select="select * from careers where ID='$ID'";
			$result=$db->query($select);
			$row=$result->fetch_assoc();

				if($row['status']==1)
					{
						$change="update careers set status='0' where ID='$ID'";
						$result=$db->query($change);
							if($result)
								{
									echo '<script type="text/javascript">'; 
									echo 'alert("Data Deactivated Successfully");'; 
									echo 'window.location.href = "../Admin/careers-Report.php";';
									echo '</script>';
								}
					}
					else
					{
						$change="update careers set status='1' where ID='$ID'";
						$result=$db->query($change);
							if($result)
								{
									echo '<script type="text/javascript">'; 
									echo 'alert("Data Activated Successfully");'; 
									echo 'window.location.href = "../Admin/careers-Report.php";';
									echo '</script>';
								}
					}
?>
			