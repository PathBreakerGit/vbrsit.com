<?php
include_once('../config/dbconnection.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//print_r($_REQUEST);exit;
$total_days=addslashes($_POST['total_days']);
$total_daysoff=addslashes($_POST['total_daysoff']);
$public_holidays=addslashes($_POST['public_holidays']);
$working_days=addslashes($_POST['working_days']);
$selected_month=addslashes($_POST['selected_month']);
$year=addslashes($_POST['selected_year']);
//$year = date("Y");



$insert_settings="INSERT INTO `employee_attendance_settings`( `month`, `year`, `total_days`, `weekoffs`, `public_holidays`, `total_workingdays`) VALUES ('$selected_month','$year','$total_days','$total_daysoff','$public_holidays','$working_days')";
$result=$db->query($insert_settings);
$id = $db->insert_id;

for($i = 0; $i < count($_REQUEST['employee_id']); $i++){
    $total_worked_days = ($working_days - $_REQUEST['no_of_leaves'][$_REQUEST['employee_id'][$i]] - $_REQUEST['no_absent_days'][$_REQUEST['employee_id'][$i]]);
    $insert="INSERT INTO `employee_attendance`( `employee_attendance_id`, `employee_id`, `no_of_leaves`, `no_of_absent`, `total_worked_days`) VALUES ('$id','".$_REQUEST['employee_id'][$i]."','".$_REQUEST['no_of_leaves'][$_REQUEST['employee_id'][$i]]."','".$_REQUEST['no_absent_days'][$_REQUEST['employee_id'][$i]]."','".$total_worked_days."')";
    $result1=$db->query($insert);
}


            echo '<script type="text/javascript">'; 
            echo 'alert("Attendance has been saved Successfully");'; 
            echo 'window.location.href = "../Admin/employee-attendance.php";';
            echo '</script>';
?>
                  