<?php
include_once('../config/dbconnection.php');

$employee_id=addslashes($_POST['employee_id']);
$employee_name=addslashes($_POST['employee_name']);
$monthly_rent=addslashes($_POST['monthly_rent']);
$employee_name=addslashes($_POST['employee_name']);
$landlord_pan=addslashes($_POST['landlord_pan']);
$landlord_address=addslashes($_POST['landlord_address']);
$section_80c=addslashes($_POST['section_80c']);
$section_80ccd=addslashes($_POST['section_80ccd']);
$section_80d=addslashes($_POST['section_80d']);
$section_80dd=addslashes($_POST['section_80dd']);
$section_80e=addslashes($_POST['section_80e']);
$section_80eeb=addslashes($_POST['section_80eeb']);
$section_80g=addslashes($_POST['section_80g']);
$section_80u=addslashes($_POST['section_80u']);
$annual_interest=addslashes($_POST['annual_interest']);
$additional_benefit=addslashes($_POST['additional_benefit']);

$lender_name=addslashes($_POST['lender_name']);
$lender_pan=addslashes($_POST['lender_pan']);
$lender_address=addslashes($_POST['lender_address']);
$section_80eea=addslashes($_POST['section_80eea']);
$leave_allowance=addslashes($_POST['leave_allowance']);
$leave_origin=addslashes($_POST['leave_origin']);
$destination=addslashes($_POST['destination']);
$voluntary_amount=addslashes($_POST['voluntary_amount']);
$submitted_date=date("Y-m-d H:i:s");


//$id=substr($_POST['job_title'], 0, 3);

 $update="INSERT INTO `employee_tax`(`employee_id`, `employee_name`, `monthly_rent`, `landlord_pan`, `landlord_address`, `section_80c`, `section_80ccd`, `section_80d`, `section_80dd`, `section_80e`, `section_80eeb`, `section_80g`, `section_80u`, `annual_interest`, `additional_benefit`, `lender_name`, `lender_pan`, `lender_address`, `section_80eea`, `leave_allowance`, `leave_origin`, `destination`, `voluntary_amount`, `submitted_date`) VALUES ('$employee_id','$employee_name','$monthly_rent','$landlord_pan','$landlord_address','$section_80c','$section_80ccd','$section_80d','$section_80dd','$section_80e','$section_80eeb','$section_80g','$section_80u','$annual_interest','$additional_benefit','$lender_name','$lender_pan','$lender_address','$section_80eea','$leave_allowance','$leave_origin','$destination','$voluntary_amount','$submitted_date')";

 $result=$db->query($update);

    if($result)
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("Data inserted Successfully");'; 
            echo 'window.location.href = "../Admin/salary-structure.php";';
            echo '</script>';
        }
?>
                  