<?php
include_once('../config/dbconnection.php');
$employee_list = "select * from employee_mgnt order by employee_id asc";
$result=$db->query($employee_list);

function countWeekendDays($month, $year){
        $daytime = strtotime(date($year."/".$month."/01 00:00:01"));
        $daysOfMonth = date("t", $daytime);
        $weekdays = 0;
        for ($day=1;  $day <= $daysOfMonth; $day++) { 
            $time = strtotime(date($year.'/'.$month.'/'.$day.' 00:00:01'));
            $dayStr = date('l', $time);
            if ($dayStr == 'Saturday' || $dayStr == 'Sunday') {
                $weekdays++;
            }
        }

        return $weekdays;
    }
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
			<h1 class="h3 mb-2 text-gray-800">Employee Attendance</h1>
		</div>
	</div>
                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-8">

    <div class="card">
	
	<div class="card-header">Employee Attendance</div>

    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="employee-attendance.php" method="post">

   
    <div class="form-group row" style="padding-top:10px;">

    <label class="col-lg-4 col-form-label" for="val-password">Employee ID<span class="text-danger">*</span></label>

    <div class="col-lg-6">
    <select name="employee_id" class="form-control">
         <option value="-1">--All--</option>
         <?php while($row=$result->fetch_assoc()){?>
             <option value="<?php echo $row['employee_id'];?>" <?php if(isset($_REQUEST['employee_id']) && $row['employee_id'] == $_REQUEST['employee_id']) echo "selected";?>><?php echo $row['employee_prefix_id'];?> - <?php echo $row['name'];?></option>
         <?php }?>
    </select>
    </div>

    </div>
    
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

<?php if(isset($_REQUEST['employee_id']) && $_REQUEST['employee_id'] != ""){
 $chk_record ="SELECT count(*) as totalcount from employee_attendance_settings where month='".$_REQUEST['month']."' and year='".$_REQUEST['year']."'";
$chk_result=$db->query($chk_record);
$chk_row=$chk_result->fetch_assoc();


    if($_REQUEST['employee_id'] == -1){
    $employee_atten_list = "select * from employee_mgnt order by employee_id asc";
    }else{
    $employee_atten_list = "select * from employee_mgnt where employee_id='".$_REQUEST['employee_id']."'";    
    }
    $result_atten_list=$db->query($employee_atten_list);
    if($chk_row['totalcount'] > 0){
?>
<div align="center">Attendance already created for the given month.</div>
<?php }else{
$days=cal_days_in_month(CAL_GREGORIAN,$_REQUEST['month'],$_REQUEST['year']);
$holiday_count = countWeekendDays($_REQUEST['month'],$_REQUEST['year']);
$working_days = $days - $holiday_count;
?>
<div class="col-lg-8">
    <div class="card">
    <div class="card-body">
    <form class="form-valide" action="save-employee-attendance.php" method="post">
    <div class="form-validation">
    <div class="row">
          <div class="form-group col-lg-3 ">
               <label class=" col-form-label" for="val-name">Total Days<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="total_days" id="total_days" placeholder="Total Days" value="<?php echo $days;?>" required="" readonly>
          </div>
          <div class="form-group col-lg-3 ">
             <label class=" col-form-label" for="val-name">Total Daysoff<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="total_daysoff" id="total_daysoff" value="<?php echo $holiday_count;?>" placeholder="Total Daysoff" required="" readonly>
          </div>
          <div class="form-group col-lg-3">
             <label class="  col-form-label" for="val-father_name">Public Holidays<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="public_holidays" id="public_holidays" value="" placeholder="Public Holidays" required="">
          </div>  
          <div class="form-group col-lg-3">
             <label class="  col-form-label" for="val-father_name">Total working days<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="working_days" id="working_days" placeholder="Working Days" value="<?php echo $working_days;?>" readonly>
          </div>
    </div>    
     <form class="form-valide" action="employee-attendance.php" method="post">
    <?php while($row_atten=$result_atten_list->fetch_assoc()){?>
    <div class="row">
          <div class="form-group col-lg-4 ">
                <?php echo $row_atten['name'];?>
          </div>
          <div class="form-group col-lg-4 ">
                <input type="hidden" class="form-control" name="employee_id[]" id="employee_id" value="<?php echo $row_atten['employee_id'];?>">
                <input type="text" class="form-control" name="no_of_leaves[<?php echo $row_atten['employee_id'];?>]" id="no_of_leaves" value="0" placeholder="No of Leaves">
          </div>
          <div class="form-group col-lg-4">
                <input type="text" class="form-control" name="no_absent_days[<?php echo $row_atten['employee_id'];?>]" id="no_absent_days" value="0" placeholder="No of Absents">
          </div>                              
    </div>
    <?php }?>
</div>

<div class="form-group row">
<div class="col-lg-8 ml-auto">
    <input type="hidden" name="selected_employee_id" value="<?php echo $_REQUEST['employee_id'];?>">
    <input type="hidden" name="selected_month" value="<?php echo $_REQUEST['month'];?>">
    <input type="hidden" name="selected_year" value="<?php echo $_REQUEST['year'];?>">
<button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div></form></div>
                            </div>
                        </div>
<?php }}?>




                         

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