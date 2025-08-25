
<!DOCTYPE html>
<html lang="en">

<head>
     <?php include 'header.php';?>
</head>

<body class="fix-header fix-sidebar">
    <!-- Preloader - style you can find in spinners.css -->
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
			<circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>
    <!-- Main wrapper  -->
    <div id="main-wrapper">
        <div class="header">
             <?php include 'header_navbar.php';?>
 
        </div>
        <!-- End header header -->
        <!-- Left Sidebar  -->
        <div class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                 <?php include 'navbar.php';?>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </div>
        <!-- End Left Sidebar  -->
        <!-- Page wrapper  -->
        <div class="page-wrapper">
            <!-- Bread crumb -->
           
            <!-- End Bread crumb -->
            <!-- Container fluid  -->
            <div class="container-fluid">			<div class="row">					<div class="col-sm-12 mt15">						<h1 class="h3 mb-2 text-gray-800">Change Password</h1>					</div>				</div>
                <!-- Start Page Content -->
                <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12">
                        <div class="card">							
                            <div class="card-body">
                                <div class="card-two">
                                    <header>
                                        <div class="avatar">
                                            <img src="../Admin/images/logo.png" alt="VBRS IT" />
                                        </div>
                                    </header>

                                    <h3>VBRS IT Solution (p)LTD.</h3>
                                    <div class="desc">
                                        
                                    </div>
                                    <div class="contacts">
        
                                        <a href=""><i class="fa fa-facebook"></i></a>
                                          <a href=""><i class="fa fa-twitter"></i></a>
                                            <a href=""><i class="fa fa-linkedin"></i></a>
                                             
                                        <div class="clear"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-12">
                        <div class="card"><div class="card-header">Change Password</div>
                            <!-- Nav tabs -->
                            <div><?php if(isset($message)) { echo $message; } ?></div>
                            <!-- Tab panes -->
         <div class="tab-pane" id="settings" role="tabpanel">
         <div class="card-body">
         <form class="form-horizontal form-material" action="" method="post">
         <div class="form-group">
        <label class="col-md-4">Old Password</label>
        <div class="col-md-6">
        <input type="password" name="old_password" class="form-control form-control-line" required>
        </div>
        </div>
        <div class="form-group">
        <label class="col-md-12">New Password</label>
        <div class="col-md-6">
        <input type="password"  name="New_Password" class="form-control form-control-line" required>
        </div>
        </div>
        <div class="form-group">
        <label class="col-md-12">Confirm Password</label>
        <div class="col-md-6">
        <input type="password"  name="Confirm_Password" class="form-control form-control-line" required>
        </div>
        </div>
        <div class="form-group">
        <div class="col-sm-12">
        <button name="submit" class="btn btn-success">Update</button>
      </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>

                <!-- End PAge Content -->
            </div>
            <!-- End Container fluid  -->
<?php
include_once('../config/dbconnection.php');

if(isset($_POST['submit'])) 
{
$id=$_SESSION['id'];
$select="select password from admin where id='$id'";
$result=$db->query($select);
$details=$result->fetch_assoc();
$password=$details['password'];
$old_password=$_POST['old_password'];
$New_Password=$_POST['New_Password'];
$Confirm_Password=$_POST['Confirm_Password'];

        if($old_password==$password)
        {
            if($New_Password==$Confirm_Password)
            {
               $update="UPDATE `admin` SET `password`='$Confirm_Password' WHERE id='$id'";

                $result=$db->query($update);

                    if($result)
                         {
                            $message = "Password Changed Sucessfully";
                         }

            }else{
                echo '<script type="text/javascript">';
                echo 'alert(Confirm_Password Dose not Match.);';
                echo 'window.location.href = "../Admin/changepassword.php";';
                echo '</script>';
            }


                }else{
                    $message = "Password Changed Sucessfully";
        }
}
            ?>
            <!-- footer -->
            <?php include 'footer.php';?>

</body>

</html>