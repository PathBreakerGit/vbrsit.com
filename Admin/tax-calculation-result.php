<?php
include_once('../config/dbconnection.php');

setlocale(LC_MONETARY, 'en_IN');
    function money_format($ignore,$value) {
        $fmt = new NumberFormatter( 'en_IN', NumberFormatter::CURRENCY );
        return $fmt->formatCurrency($value,"INR");
    }
    
$employee_list = "select * from employee_tax where employee_tax_id='".$_REQUEST['employee_id']."'";
$result=$db->query($employee_list);
$row=$result->fetch_assoc();
$earnings = $_REQUEST['gross_salary'];
$hra_yearly = ($row['monthly_rent'] * 12);
$pf_tax  = (200 * 12);
$hra = ($hra_yearly + $pf_tax);
$standard_deduction = 50000;
$other_deductions = ($row['section_80c'] + $row['section_80ccd'] + $row['section_80d'] + $row['section_80dd'] + $row['section_80e'] + $row['section_80eeb'] + $row['section_80g'] + $row['section_80u'] + $row['annual_interest'] + $row['additional_benefit'] + $row['section_80eea'] + $row['leave_allowance']);
$taxable_income = ($earnings - $hra - $standard_deduction - $other_deductions);
$tax_amount = 0;
if($taxable_income <= 250000)
{
    $tax_amount = 0;
}
if($taxable_income >250000 && $taxable_income <= 500000)
{
    $tax_amount = (($taxable_income - 250000)*5/100);
}
if($taxable_income > 500000 && $taxable_income <= 1000000){
    $tax_amount =12500+(($taxable_income -500000)*20/100);
}
if($taxable_income >1000000){
    $tax_amount =(12500+100000)+(($taxable_income -1000000)*30/100);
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

                <!-- Start Page Content -->

        <div class="row justify-content-center">

     <div class="col-lg-8">

    <div class="card">

    <div class="card-body">

    <div class="form-validation">

     <form class="form-valide" action="save-salary-structure.php" method="post">

   

    
    <div style="text-align:center !important; font-weight:bold;background-color:#607d8b; padding: 5px 5px 5px 5px;color:#ffffff !important;">TDS CALCULATION</div>
    <div class="form-group row" style="padding-top:10px;">
    <label class="col-lg-4 col-form-label" for="val-password">Employee ID</label>
    <div class="col-lg-6"><?php echo $row['employee_id'];?></div>
    </div>
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Employee Name</label>
    <div class="col-lg-6"><?php echo $row['employee_name'];?></div>
    </div>
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Earnings</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$earnings);?></div>
    </div>
    
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Less: Exemptions</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$hra);?></div>
    </div>
     <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Less: Standard Deduction</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$standard_deduction);?></div>
    </div>
     <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Less: Other Deductions</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$other_deductions);?></div>
    </div>
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Taxable Income</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$taxable_income);?></div>
    </div>
    <div class="form-group row">
    <label class="col-lg-4 col-form-label" for="val-password">Total Tax</label>
    <div class="col-lg-6"><?php echo money_format('%!i',$tax_amount);?></div>
    </div>
</div>

<div class="form-group row">

<div class="col-lg-8 ml-auto">

<a href="tax-calculation.php">Back</a></div></div></form></div>

                            </div>

                        </div>

                    </div>



                    

                </div>

                <!-- End PAge Content -->

            </div>



<?php include 'footer.php';?>







               </body>

            </html>