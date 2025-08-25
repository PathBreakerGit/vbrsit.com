<?php
include_once('../config/dbconnection.php');
$employee_list = "select * from employee_mgnt order by employee_id asc";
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
<div class="row">
               <div class="col-sm-12 mt15">
                  <h1 class="h3 mb-2 text-gray-800">Salary Structure</h1>
               </div>
            </div>
                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-12">

    <div class="form-validation">
      <form class="form-valide" action="save-salary-structure.php" method="post">
<div class="card">
  <div class="card-header">Tax Deductions FY 2022-2023</div>	
  <div class="card-body">
    
        
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-password">Employee ID <span class="text-danger">*</span>
          </label>
          <div class="col-lg-6">
            <select name="employee_id" class="form-control" required>
              <option value="">--Select Employee--</option> <?php while($row=$result->fetch_assoc()){?> <option value="
								<?php echo $row['employee_id'];?>"> <?php echo $row['employee_prefix_id'];?> - <?php echo $row['name'];?> </option> <?php }?>
            </select>
          </div>
        </div>
        <!--<div class="form-group row"><label class="col-lg-4 col-form-label" for="val-password">Employee Name<span class="text-danger">*</span></label><div class="col-lg-6"><input type="text" class="form-control"  name="employee_name" placeholder="enter your Employee Name" required></div></div>-->
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-password">Current Monthly Rent <span class="text-danger">*</span>
          </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="monthly_rent" placeholder="Current Monthly Rent" required>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-skils">PAN of landlord</label>
          <div class="col-lg-6">
            <input type="text" class="form-control" name="landlord_pan" placeholder="PAN of landlord">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-skils">Address of landlord</label>
          <div class="col-lg-6">
            <input type="text" class="form-control" name="landlord_address" placeholder="Address of landlord">
          </div>
        </div>
		</div>	
	</div>		
	
		
		<div class="card">
  <div class="card-header">Section 80 deductions (investments, education loans, medical insurance etc.)</div>	
  <div class="card-body">
        
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80C </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80c" placeholder="Section 80C">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80CCD (1B) </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80ccd" placeholder="Section 80CCD (1B)">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80D </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80d" placeholder="Section 80D">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80DD </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80dd" placeholder="Section 80DD">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80E</label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80e" placeholder="Section 80E">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80EEB </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80eeb" placeholder="Section 80EEB">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80G </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80g" placeholder="Section 80G">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80U </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80u" placeholder="Section 80U">
          </div>
        </div>
	</div>	
	</div>		
	

<div class="card">
  <div class="card-header">Interest on home loan</div>	
  <div class="card-body">
		
        
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Annual interest payable / paid </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="annual_interest" placeholder="Annual interest payable / paid">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Additional benefit under Section 80EE </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="additional_benefit" placeholder="Additional benefit under Section 80EE">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Name of lender </label>
          <div class="col-lg-6">
            <textarea class="form-control" rows="8" placeholder="Name of lender" name="lender_name"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">PAN of lender </label>
          <div class="col-lg-6">
            <textarea class="form-control" rows="8" placeholder="PAN of lender" name="lender_pan"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Address of lender </label>
          <div class="col-lg-6">
            <textarea class="form-control" rows="8" placeholder="Address of lender" name="lender_address"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Section 80EEA</label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="section_80eea" placeholder="Section 80EEA">
          </div>
        </div>
		</div>	
	</div>		


<div class="card">
  <div class="card-header">Leave Travel Allowance</div>	
  <div class="card-body">
        
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Amount </label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="leave_allowance" placeholder="Amount">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Origin </label>
          <div class="col-lg-6">
            <textarea class="form-control" rows="8" placeholder="Origin" name="leave_origin"></textarea>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Destination </label>
          <div class="col-lg-6">
            <textarea class="form-control" rows="8" placeholder="Destination" name="destination"></textarea>
          </div>
        </div>
		
		</div>	
	</div>		


<div class="card">
  <div class="card-header">Voluntary PF Contribution</div>	
  <div class="card-body">
        <div class="form-group row">
          <label class="col-lg-4 col-form-label" for="val-suggestions">Amount</label>
          <div class="col-lg-6">
            <input type="number" class="form-control" name="voluntary_amount" placeholder="Amount">
          </div>
        </div>
		
		</div>	
	</div>		

        <!--<div style="text-align:center !important; font-weight:bold;background-color:#607d8b; padding: 5px 5px 5px 5px;color:#ffffff !important;">TDS CALCULATION</div><div class="form-group row"><label class="col-lg-4 col-form-label" for="val-suggestions">Earnings<span class="text-danger">*</span></label><div class="col-lg-6"><textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea></div></div><div class="form-group row"><label class="col-lg-4 col-form-label" for="val-suggestions">Less: Exemptions<span class="text-danger">*</span></label><div class="col-lg-6"><textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea></div></div><div class="form-group row"><label class="col-lg-4 col-form-label" for="val-suggestions">Less: Standard Deduction<span class="text-danger">*</span></label><div class="col-lg-6"><textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea></div></div><div class="form-group row"><label class="col-lg-4 col-form-label" for="val-suggestions">Less: Other Deductions<span class="text-danger">*</span></label><div class="col-lg-6"><textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea></div></div><div class="form-group row"><label class="col-lg-4 col-form-label" for="val-suggestions">Taxable Income<span class="text-danger">*</span></label><div class="col-lg-6"><textarea class="form-control"   rows="8" placeholder="What would you like to see?" name="description" required></textarea></div></div>-->
  
    <div class="form-group row">
      <div class="col-lg-8 ml-auto">
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
      </div>
    </div>
 	

  </form>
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