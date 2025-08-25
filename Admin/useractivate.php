<?php
	
include_once('../config/dbconnection.php');

			$id=$_GET["id"];
			$select="select * from applied_user where id='$id'";
			/*$select="SELECT * FROM `applied_user`,`job_title` where applied_user.id=job_title.id ORDER BY applied_user.id";*/
			$result=$db->query($select);
			$row=$result->fetch_assoc();

				if($row['status']==1)
					{
						$change="update applied_user set status='0' where id='$id'";
						/*$change="update applied_user,job_title where applied_user.id='$id'  set status='0' ORDER BY applied_user.id";*/
						$result=$db->query($change);
							if($result)
								{
									echo '<script type="text/javascript">'; 
									echo 'alert("Data Deactivated Successfully");'; 
									echo 'window.location.href = "../Admin/job-applied.php";';
									echo '</script>';
								}
					}
					else
					{
						$change="update applied_user set status='1' where id='$id'";
						/*$change="update applied_user,job_title where applied_user.id='$id'  set status='1' ORDER BY applied_user.id";*/
						$result=$db->query($change);
						
							if($result)
								{
									echo '<script type="text/javascript">'; 
									echo 'alert("Data Activated Successfully");'; 
									echo 'window.location.href = "../Admin/job-applied.php";';
									echo '</script>';
								}
					}
?>
			