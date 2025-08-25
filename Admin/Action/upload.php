<?php

include_once('../config/dbconnection.php');

if(isset($_POST['submit']))
			{
				$title=$_POST["title"];
				$description=$_POST["description"];
				
				
				$browser=$_SERVER['HTTP_USER_AGENT'];
				$filetmp=$_FILES["image"]["tmp_name"];

				 
	
						if (!in_array($_FILES["image"]["type"])) 
			                 {
										
					                 			$image=$_FILES["image"]["name"];
					                 			$filepat= "../upload/" . basename($image);
							                  	 move_uploaded_file($filetmp,$filepat);

												


					                 		$insert = "INSERT INTO `bolg`(`title`, `description`, `image`, `applied_at`, `status`, `browser`) VALUES ('$title','$description','$image','$image',now(),'$browser')";
					                 		 $result=$db->query($insert);
					                                if($result)
					                                    {
					                                        echo '<script type="text/javascript">'; 
															echo 'alert("Data Inserted Successfully");'; 
															echo 'window.location.href = "../bolg.php";';
															echo '</script>';
					                                    }
					                    
					                    
                              }
                              else
                              {
                              		echo '<script type="text/javascript">'; 
									echo 'alert("File Extension does not support(only allow png,Jpg,Jpge).");'; 
									echo 'window.location.href = "../bolg.php";';
									echo '</script>';
                              }
			}
		
?>