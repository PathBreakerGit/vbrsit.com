 <?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
include_once('../config/dbconnection.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/home3/srivenb8/vbrsit.com/vendor/autoload.php';


        if(isset($_POST['login']))
        {
            $select="select * from admin where email='".$_POST['email']."' and password='".$_POST['password']."'";
            $result=$db->query($select);
                $row=$result->fetch_assoc();
//print_r($row);
                if($_POST['email']==$row['email'] && $_POST['password']==$row['password'])
                {
                    //$_SESSION['id']=$row['id'];
                    //$otp=rand(111111,999999); 
                    $otp=9966;
                    $update="update admin set otp='".$otp."' where email='".$_POST['email']."'";
                        $db->query($update);
                        
                      
                        
                         $subject  = "New Message  : Your OTP Details"; // <--- Contact for Subject here.
                         $msg      = 'Your OTP Details:';
                         $msg     .= $otp;
    
                        $to = $row['email'];
                    	$from = 'admin@pathbreakertech.com';
                    	$fromName = 'Path Breaker Tech';
                        
                        $htmlContent = $msg;
                      
                    	/*$headers = "From: $fromName"." <".$from.">";
                    	$semi_rand = md5(time());  
                    	$mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";
                    	$headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\"";
                    	$message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" . 
                    	"Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";
                    	$message .= "--{$mime_boundary}--"; 
                    	$returnpath = "-f" . $from;
                    	$mail = @mail($to, $subject, $message, $headers, $returnpath);*/
                    	
                    	$headers = "MIME-Version: 1.0" . "\r\n";
                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                        $headers .= "From: $fromName"." <".$from.">" . "\r\n";
                        //$headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                        
                        $sender = 'bhaskarp@pathbreakertech.com';
                		$senderName = 'PATH BREAKER TECH';
                		$usernameSmtp = 'bhaskarp@pathbreakertech.com';
                		$passwordSmtp = 'nrpnfyzqggmiaomx';
                		$host = 'smtp.gmail.com';
                		$port = 587;
                		
                		$mail1 = new PHPMailer(true);
                		
                		try {
            				// Specify the SMTP settings.
            				$mail1->isSMTP();
            				$mail1->setFrom($sender, $senderName);
            				$mail1->Username   = $usernameSmtp;
            				$mail1->Password   = $passwordSmtp;
            				$mail1->Host       = $host;
            				$mail1->Port       = $port;
            				$mail1->SMTPAuth   = true;
            				$mail1->SMTPSecure = 'tls';
            				//$mail1->addCustomHeader('X-SES-CONFIGURATION-SET', $configurationSet);				
            
            				// Specify the message recipients.
            				  $mail1->addAddress($_POST['email']);				  

            
            				// Specify the content of the message.
            				$mail1->isHTML(true);
            				$mail1->Subject    = $subject;
            				$mail1->Body       = $htmlContent;
            				$mail1->AltBody    = '';
            				$mail1->Send();
            				//echo "Email sent!" , PHP_EOL;
            			} catch (phpmailerException $e) {
            				echo "An error occurred. {$e->errorMessage()}", PHP_EOL; //Catch errors from PHPMailer.
            			} catch (Exception $e) {
            				echo "Email not sent. {$mail1->ErrorInfo}", PHP_EOL; //Catch errors from Amazon SES.
            			}

                    //	mail("bhaskar.msc2005@gmail.com","Hello","This is for test",$headers);
                    	
                    	
                        echo '<script type="text/javascript">'; 
                        echo 'window.location.href = "../verify_otp.php";';
                        echo '</script>';
                        //header('Location:../dashboard.php');
                        exit;

                }else{
                    
                        echo '<script type="text/javascript">'; 
                        echo 'alert("Incorrect Username And Password");'; 
                        echo 'window.location.href = "../index.php";';
                        echo '</script>';
                    
}

        }/*else{
            
            $_SESSION['STATUS']='Please Fill The Details First';
        echo header("location:../index.php");
        exit;
        }*/

if(isset($_POST['otp_login']))
        {
            $select="select * from admin where otp='".$_POST['otp']."'";
            $result=$db->query($select);
                $row=$result->fetch_assoc();

                if($_POST['otp']==$row['otp'])
                {
                    $_SESSION['id']=$row['id'];
                    $otp=rand(111111,999999); 
                    $update="update admin set otp='',last_login=now() where email='".$_POST['email']."'";
                        $db->query($update);
                    	
                        echo '<script type="text/javascript">'; 
                        echo 'window.location.href = "../dashboard.php";';
                        echo '</script>';
                        //header('Location:../dashboard.php');
                        exit;

                }else{
                    
                        echo '<script type="text/javascript">'; 
                        echo 'alert("Incorrect Username And Password");'; 
                        echo 'window.location.href = "../index.php";';
                        echo '</script>';
                    
}

        }/*else{
            
            $_SESSION['STATUS']='Please Fill The Details First';
        echo header("location:../index.php");
        exit;
        }*/

if($_REQUEST['submit']=='submit')
   {


    $title = $_POST['title'];
    $description = $_POST['description'];
    $blog_image=time().$_FILES["blog_image"]["name"];
    $extension=array("jpeg","jpg","png","gif");
    $file_name=time().$_FILES["blog_image"]["name"];
    $file_tmp=$_FILES["blog_image"]["tmp_name"];
    $ext=strtolower(pathinfo($file_name,PATHINFO_EXTENSION));
    $target_path= "../upload" .time().$_FILES["blog_image"]["name"];
    if(in_array($ext,$extension))
    {
        move_uploaded_file($_FILES["blog_image"]["tmp_name"],$target_path);
        $sqlusers=$db->query("insert into blog(title,description,blog_image) values('$title','$description','$blog_image')");   
    
        $_SESSION['STATUS']='Data Inserted Successfully';
        header('location:../Admin/bolg.php');
        exit;   
    }else{
        $_SESSION['STATUS']='Image Extension does not support(only allow jpeg,jpg,png,gif formats).';
        header('location:../blog.php');
        exit;

    }   
}


?>