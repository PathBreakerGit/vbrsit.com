	<?php
		include('../config/dbconnection.php');
		if(isset($_POST['submit']))
			{
				$name=$_POST["name"];
				$email=$_POST["email"];
				$mobile=$_POST["mobile"];
				$job_title=$_POST["job_title"];
				$ip_address=$_SERVER["REMOTE_ADDR"];
				$browser=$_SERVER['HTTP_USER_AGENT'];
				$filetmp=$_FILES["resume"]["tmp_name"];

				 $imagetype = array(image_type_to_mime_type(IMAGETYPE_GIF), image_type_to_mime_type(IMAGETYPE_JPEG),
                                    image_type_to_mime_type(IMAGETYPE_PNG), image_type_to_mime_type(IMAGETYPE_BMP));
	
						if (!in_array($_FILES["resume"]["type"], $imagetype)) 
			                 {
										
					                 			$resume=$_FILES["resume"]["name"];
					                 			$filepat= "../Resume/" . basename($resume);
							                  	 move_uploaded_file($filetmp,$filepat);

												$mailto="seshu.vbrsit@gmail.com";
												$from_name="seshu.vbrsit@gmail.com";
												$from_mail="seshu.vbrsit@gmail.com";
												$replyto="seshu.vbrsit@gmail.com";
												$subject="APPLIED USER";
												$message="Submitted By:-".$name."\r\nApplied for:-".$job_title."\r\n Contact No:-".$mobile."\r\n";
												

													$file = "../Resume/".$resume;
													$content = file_get_contents( $file);
													$content = chunk_split(base64_encode($content));
													$uid = md5(uniqid(time()));
													$nname = basename($file);

													// header
													$header = "From: ".$from_name." <".$from_mail.">\r\n";
													$header .= "Reply-To: ".$replyto."\r\n";
													$header .= "MIME-Version: 1.0\r\n";
													$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";

													// message & attachment
													$nmessage = "--".$uid."\r\n";
													$nmessage .= "Content-type:text/plain; charset=iso-8859-1\r\n";
													$nmessage .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
													$nmessage .= $message."\r\n\r\n";
													$nmessage .= "--".$uid."\r\n";
													$nmessage .= "Content-Type: application/octet-stream; name=\"".$resume."\"\r\n";
													$nmessage .= "Content-Transfer-Encoding: base64\r\n";
													$nmessage .= "Content-Disposition: attachment; filename=\"".$resume."\"\r\n\r\n";
													$nmessage .= $content."\r\n\r\n";
													$nmessage .= "--".$uid."--";

													mail($mailto, $subject, $nmessage, $header);


					                 		$insert = "INSERT INTO `applied_user`(`name`, `email`, `mobile`, `job_title`, `uploaded_resume`, `applied_at`, `ip_address`, `browser`) VALUES ('$name','$email','$mobile','$job_title','$resume',now(),'$ip_address','$browser')";
					                 		 $result=$db->query($insert);
					                                if($result)
					                                    {
					                                        echo '<script type="text/javascript">'; 
															echo 'alert("Data Inserted Successfully");'; 
															echo 'window.location.href = "../careers.php";';
															echo '</script>';
					                                    }
					                    
					                    
                              }
                              else
                              {
                              		echo '<script type="text/javascript">'; 
									echo 'alert("File Extension does not support(only allow pdf,docx,doc,txt formats).");'; 
									echo 'window.location.href = "../careers.php";';
									echo '</script>';
                              }
			}
		

    if(isset($_POST['submit_apply']))
        {
            $id=$_POST["id"];
            $fname=$_POST['fname'];
            $lname=$_POST['lname'];
            $email=$_POST['email'];
            $mobile=$_POST['mobile'];
            $username=$_POST['username'];
            $document="";
            $files_uploaded=$_FILES["document"]["name"];
            $timesheet=$_FILES['timesheet']['name'];
          

            $imagetype = array(image_type_to_mime_type(IMAGETYPE_GIF), image_type_to_mime_type(IMAGETYPE_JPEG),
                    image_type_to_mime_type(IMAGETYPE_PNG), image_type_to_mime_type(IMAGETYPE_BMP));

		   if (!in_array($_FILES["document"]["type"], $imagetype)) 
             {
						
     			for($i=0; $i<count($files_uploaded); $i++) 
		        {
		          $filetmp=$_FILES["document"]["tmp_name"][$i];
		          $filename=$_FILES["document"]["name"][$i];
		          $filetype=$_FILES["document"]["type"][$i];
		          $filepath= "../Documents/" . basename($filename);
		          
		          move_uploaded_file($filetmp,$filepath);
		          $document .= $filename.',';
                  $profile=explode(',', $document);
		        }
		          $file=implode($profile,',');
		   if (!in_array($_FILES["timesheet"]["type"], $imagetype)) 
             {

                 $filetmp=$_FILES["timesheet"]["tmp_name"];
		 		 $filepath= "../Timesheet/" . basename($timesheet);
		 		 move_uploaded_file($filetmp,$filepath);
		 		 $body .= "Hello, \n " . "\n" . "Some one Registered in your account " . $fname .$lanme. ".\n" . "\n";
			    $body .= "======================= DETAILS OF PERSON ==============================" . "\n" ;
			        
			    $body .= "Name: " . $fname.$lname."\n"; 
			    $body .= "Email: " . $email. "\n";
			    $body .= "Phone: " . $mobile. "\n";	
			    

			    //replace with your email
			    mail("seshu.vbrsit@gmail.com","Registered By $fname ",$body);

                  $insert="UPDATE `register` SET `first_name`='$fname',`last_name`='$lname',`email`='$email',`mobile`='$mobile',`username`='$username',`documents`='$file',`time_sheet`='$timesheet' WHERE id='$id'";
                $result=$db->query($insert);
                    if($result)
                        {
                            echo '<script type="text/javascript">'; 
                            echo 'alert("Record Updated Successfully");'; 
                            echo 'window.location.href = "../home.php";';
                            echo '</script>';
                        }
                    else
                    {
                        echo '<script type="text/javascript">'; 
                        echo 'alert("New Password Do Not Match To Confirm Password");'; 
                        echo 'window.location.href = "../edit_view.php";';
                        echo '</script>'; 
                    }

                            
              

            }
            else
            {
                echo '<script type="text/javascript">'; 
                echo 'alert("Old Password Do Not Match");'; 
                echo 'window.location.href = "../edit_view.php";';
                echo '</script>';
            }
           } 
            else
            {
                echo '<script type="text/javascript">'; 
                echo 'alert("Old Password Do Not Match");'; 
                echo 'window.location.href = "../edit_view.php";';
                echo '</script>';
            }




}			//Register


	?>