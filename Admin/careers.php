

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
						<h1 class="h3 mb-2 text-gray-800">Careers</h1>
					</div>
				</div>

                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-6">

    <div class="card">
<div class="card-header">Careers</div>
    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="" method="post">

   

    

    <div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-password">Job Title <span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <input type="text" class="form-control"  name="job_title" placeholder="enter your job Title.." required>

    </div>

    </div>

 

    <div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-skils">Skills<span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <input type="text" class="form-control"  name="skills" placeholder="enter your job Title.." required>

    </div>

    </div>
	
	<div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-skils">Location<span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <input type="text" class="form-control"  name="location" placeholder="enter the job Location.." required>

    </div>

    </div>



    

<div class="form-group row">

<label class="col-lg-4 col-form-label" for="val-suggestions">Description <span class="text-danger">*</span></label>

<div class="col-lg-6">

<textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea>

</div>

</div>

</div>

<div class="form-group row">

<div class="col-lg-8 ml-auto">

<button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div></form></div>

                            </div>

                        </div>







                         <?php

include_once('../config/dbconnection.php');



            if(isset($_POST['submit']))

            {

           $job_title=$_POST['job_title'];

           $skills=$_POST['skills'];

           $description=$_POST['description'];
		   
		   $location=$_POST['location'];

           $id=substr($_POST['job_title'], 0, 3);

         $select="select * from careers order by id desc limit 1";

           $result=$db->query($select);

          $row=$result->fetch_assoc();

                                

                                 

                               

                                





                            $insert="INSERT INTO `careers`(`title`, `key_skills`, `location`, `description`, `created_at`) VALUES ('$job_title','$skills','$location','$description',now())";

                            $result=$db->query($insert);



                                if($result)

                                    {

                                        $_SESSION['STATUS']='Data Inserted Successfully';

                                        echo "<script>alert('Data Inserted Successfully')</script>";

                                        exit;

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