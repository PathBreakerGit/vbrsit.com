<?php
include_once('../config/dbconnection.php');
$employee_list = "select * from employee_tax order by employee_tax_id asc";
$result=$db->query($employee_list);
?>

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

                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-8">

    <div class="card">

    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="tax-calculation-result.php" method="post">

   

    
    <div style="text-align:center !important; font-weight:bold;background-color:#607d8b; padding: 5px 5px 5px 5px;color:#ffffff !important;">TDS CALCULATION</div>
    <div class="form-group row" style="padding-top:10px;">

    <label class="col-lg-4 col-form-label" for="val-password">Employee ID<span class="text-danger">*</span></label>

    <div class="col-lg-6">
    <select name="employee_id" class="form-control">
         <option value="">--Select--</option>
         <?php while($row=$result->fetch_assoc()){?>
             <option value="<?php echo $row['employee_tax_id'];?>"><?php echo $row['employee_id'];?> - <?php echo $row['employee_name'];?></option>
         <?php }?>
    </select>
    </div>

    </div>
    
    <div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-password">Gross Salary<span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <input type="number" class="form-control"  name="gross_salary" placeholder="enter your Gross Salary" required>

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