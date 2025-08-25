
<!DOCTYPE html>
<html lang="en">

<head>
 <?php include 'header.php';?>
 <style>
   .error{
     color:red;
   }
   .mand{
     color:red;
   }
   </style>
</head>

<body class="fix-header fix-sidebar">
    <!-- Preloader - style you can find in spinners.css -->
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>
    <!-- Main wrapper  -->
    <div id="main-wrapper">
          <?php 
      if(isset($_SESSION['STATUS']))
      {
    ?>
  <h4 style="text-align:center;color:green;"> <?php echo $_SESSION['STATUS'];?></h4>
  <?php 
  unset($_SESSION['STATUS']); 
  }
  ?>
        <!-- header header  -->
        <div class="header">
            <?php include 'header_navbar.php';?>
			
			
			
                            <?php
                                 include_once('../config/dbconnection.php');
                                $id=$_GET["id"];
                                $select="select * from careers where id='$id'";
                                $result=$db->query($select);
                                $row=$result->fetch_assoc();

                            ?>
        </div>
        <!-- End header header -->
        <!-- Left Sidebar  -->
        <?php include 'navbar.php';?>
        <!-- End Left Sidebar  -->
        <!-- Page wrapper  -->
        <div class="page-wrapper">
            
            

            
  <div class="container">
  <div class="row">
		<div class="col-sm-12 mt15">
			<h1 class="h3 mb-2 text-gray-800">Careers Edit</h1>
		</div>
	</div>
                <!-- Start Page Content -->
        <div class="row justify-content-center">
     <div class="col-lg-6">
    <div class="card">
	<div class="card-header"> <?php echo $row['title']; ?></div>
    <div class="card-body">
    <div class="form-validation">
     <form class="form-valide" action="" method="post">
   
    
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Job Title <span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="text" class="form-control"  name="job_title" value="<?php echo $row['title']; ?>" required>
    </div>
    </div>
 
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-skils">Skills<span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="text" class="form-control"  name="skills"  value="<?php echo $row['key_skills']; ?>" required>
    </div>
    </div>
	
	<div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-skils">Location<span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="text" class="form-control"  name="location" value="<?php echo $row['location']; ?>" required>

    </div>

    </div>

    
<div class="form-group row">
<label class="col-lg-4 col-form-label" for="val-suggestions">Description <span class="text-danger">*</span></label>
<div class="col-lg-6">
<textarea class="form-control"   rows="8"  name="description"  required><?php echo $row['description']; ?></textarea>
</div>
</div>
</div>
<div class="form-group row">
<div class="col-lg-8 ml-auto">
<button type="submit" name="UpDate" class="btn btn-primary">UpDate</button></div></div></form></div>
                            </div>
                        </div>


      <?php

                                        if(isset($_POST['UpDate']))
                                            {
                                                
                                                
                                                $job_title=$_POST['job_title'];
                                                $skills=$_POST['skills'];
                                                $description=$_POST['description'];
                                                
                                                //$id=substr($_POST['job_title'], 0, 3);

                                                $update="UPDATE `careers` SET `title`='$job_title',`key_skills`='$skills',`description`='$description',`updated_at`=now() WHERE id='$id'";

                                                 $result=$db->query($update);

                                                    if($result)
                                                        {
                                                            echo '<script type="text/javascript">'; 
                                                            echo 'alert("Data Updated Successfully");'; 
                                                            echo 'window.location.href = "../Admin/careers-Report.php";';
                                                            echo '</script>';
                                                        }
                                            }
                                        ?>
                    </div>

                    
                </div>
                <!-- End PAge Content -->
            </div>

<?php include 'footer.php';?>



               </body>
            </html>