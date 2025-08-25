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
			<h1 class="h3 mb-2 text-gray-800">Employee Attendance Report</h1>
		</div>
	</div>
                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-8">

    <div class="card">
	<div class="card-header">Employee Attendance Report</div>
    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="" method="post">

   

    
    
    <!--<div class="form-group row" style="padding-top:10px;">

    <label class="col-lg-4 col-form-label" for="val-password">Employee ID<span class="text-danger">*</span></label>

    <div class="col-lg-6">
    <select name="employee_id" class="form-control">
         <option value="-1">--All--</option>
         <?php while($row=$result->fetch_assoc()){?>
             <option value="<?php echo $row['employee_id'];?>" <?php if(isset($_REQUEST['employee_id']) && $row['employee_id'] == $_REQUEST['employee_id']) echo "selected";?>><?php echo $row['employee_prefix_id'];?> - <?php echo $row['name'];?></option>
         <?php }?>
    </select>
    </div>

    </div>-->
    
    <div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-password">Month<span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <select name="month" class="form-control">
         <option value="">--Select Month--</option>
             <option value="1" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 1) echo "selected";?>>January</option>
             <option value="2" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 2) echo "selected";?>>February</option>
             <option value="3" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 3) echo "selected";?>>March</option>
             <option value="4" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 4) echo "selected";?>>April</option>
             <option value="5" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 5) echo "selected";?>>May</option>
             <option value="6" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 6) echo "selected";?>>June</option>
             <option value="7" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 7) echo "selected";?>>July</option>
             <option value="8" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 8) echo "selected";?>>August</option>
             <option value="9" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 9) echo "selected";?>>September</option>
             <option value="10" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 10) echo "selected";?>>October</option>
             <option value="11" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 11) echo "selected";?>>November</option>
             <option value="12" <?php if(isset($_REQUEST['month']) && $_REQUEST['month'] == 12) echo "selected";?>>December</option>
    </select>

    </div>

    </div>
    
    <div class="form-group row">

    <label class="col-lg-4 col-form-label" for="val-password">Year<span class="text-danger">*</span></label>

    <div class="col-lg-6">

    <select name="year" class="form-control">
             <option value="2022" <?php if(isset($_REQUEST['year']) && $_REQUEST['year'] == 2022) echo "selected";?>>2022</option>
             <option value="2023" <?php if(isset($_REQUEST['year']) && $_REQUEST['year'] == 2023) echo "selected";?>>2023</option>
             <option value="2024" <?php if(isset($_REQUEST['year']) && $_REQUEST['year'] == 2024) echo "selected";?>>2024</option>
    </select>

    </div>

    </div>
</div>

<div class="form-group row">

<div class="col-lg-8 ml-auto">

<button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div></form></div>

                            </div>

                        </div>

<?php if(isset($_REQUEST['month']) && $_REQUEST['month'] != ""){
?>
<div class="col-lg-8">
    <div class="card">
    <div class="card-body">
    <form class="form-valide" method="post">
    <div class="form-validation">
      
    <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Employee ID</th>
                                                <th>Employee Name</th>
                                                <th>Total Working days</th>
                                                <th>No. of Working days</th>
                                                <th>No. of Leaves</th>
                                                <th>No. of Absents</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           <?php 
                                            include_once('../config/dbconnection.php');
                                             $limit =3;  
                                             if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
                                             $start_from = ($page-1) * $limit;  
                                             
                                            $employee_atten_list = "select e.*,es.total_workingdays, ea.no_of_leaves,ea.no_of_absent,ea.total_worked_days from employee_mgnt e, employee_attendance_settings es, employee_attendance ea where e.employee_id=ea.employee_id and es.employee_attendance_id=ea.employee_attendance_id and es.month='".$_REQUEST['month']."' and es.year='".$_REQUEST['year']."'";  
                                             $result=$db->query($employee_atten_list);
                                             $i=1;
                                                while($row=$result->fetch_assoc())
                                                    {
                                           ?>
                                            <tr>
                                                <td><?php echo $row['employee_prefix_id'] ; ?></td>
                                                <td><?php echo $row['name'] ; ?></td>
                                                <td><?php echo $row['total_workingdays'] ; ?></td>
                                                <td><?php echo $row['total_worked_days'] ; ?></td>
                                                <td><?php echo $row['no_of_leaves'] ; ?></td>
                                                <td><?php echo $row['no_of_absent'] ; ?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                             }
                                             ?>
                                        </tbody>
                                    </table>
    <?php }?>




                         

                    </div>



                    

                </div>

                <!-- End PAge Content -->

            </div>



<?php include 'footer.php';?>

<script>
$(document).ready(function(){
  $("#total_days, #total_daysoff, #public_holidays").blur(function(){
     var total_days = $("#total_days").val();
     var total_daysoff = ($("#total_daysoff").val()) ? $("#total_daysoff").val() : 0;
     var public_holidays = ($("#public_holidays").val()) ? $("#public_holidays").val() : 0;
     var total = (parseInt(total_days) - parseInt(total_daysoff) - parseInt(public_holidays));
     $("#working_days").val(total);
  });
});
</script>





               </body>

            </html>