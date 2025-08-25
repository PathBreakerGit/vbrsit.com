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
			<h1 class="h3 mb-2 text-gray-800">Employee Salary Package</h1>
		</div>
	</div>

                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-8">

    <div class="card">
	<div class="card-header">Employee Salary Package</div>
    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="save-employee-salary.php" method="post">

   

    
    
    <div class="form-group row" style="padding-top:10px;">

    <label class="col-lg-4 col-form-label" for="val-password">Employee ID<span class="text-danger">*</span></label>

    <div class="col-lg-6">
    <select name="employee_id" class="form-control" required>
         <option value="">--Select Employee--</option>
         <?php while($row=$result->fetch_assoc()){?>
             <option value="<?php echo $row['employee_id'];?>"><?php echo $row['employee_prefix_id'];?> - <?php echo $row['name'];?></option>
         <?php }?>
    </select>
    </div>

    </div>
    
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Fixed Amount<span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="number" name="fixed_pay" id="fixed_pay" value="" class="form-control">
    </div>
    </div>
    
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Variable Amount<span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="number" name="variable_pay" id="variable_pay" value="0" class="form-control">
    </div>
    </div>
    
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Gross Salary<span class="text-danger">*</span></label>
    <div class="col-lg-6">
    <input type="text" name="gross_pay" id="gross_pay" value="0" class="form-control" readonly>
    </div>
    </div>
</div>

<div class="form-group row">

<div class="col-lg-8 ml-auto">

<button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div></form></div>
                            </div>
                        </div>
                    </div>



                    

                </div>

                <!-- End PAge Content -->

            </div>



<?php include 'footer.php';?>

<script>
$(document).ready(function(){
  $("#fixed_pay").blur(function(){
     var fixed_pay = $("#fixed_pay").val();
     var variable_pay = $("#variable_pay").val();
     var total = (parseInt(fixed_pay)+parseInt(variable_pay));
     $("#gross_pay").val(total);
  });
  
   $("#variable_pay").blur(function(){
     var fixed_pay = $("#fixed_pay").val();
     var variable_pay = $("#variable_pay").val();
     var total = (parseInt(fixed_pay)+parseInt(variable_pay));
     $("#gross_pay").val(total);
  });
  
  //$("#gross_pay").val();
});
</script>





               </body>

            </html>