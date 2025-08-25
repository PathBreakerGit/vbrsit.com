<?php
include_once('../config/dbconnection.php');

$employee_id=addslashes($_POST['employee_id']);
$fixed_pay=addslashes($_POST['fixed_pay']);
$variable_pay=addslashes($_POST['variable_pay']);
$gross_pay=addslashes($_POST['gross_pay']);
$relieving_date=addslashes($_POST['relieving_date']);

$chk_user="SELECT employee_id FROM `employee_salary` where employee_id='".$employee_id."'";
$result=$db->query($chk_user);
$row=mysqli_num_rows($result);
if($row > 0){
 $insert="update `employee_salary` set `fixed_amount`='$fixed_pay', `variable_amount`='$variable_pay', `gross_amount`='$gross_pay' where employee_id='".$employee_id."'";   
 $result1=$db->query($insert);
 
 $insert1="update `employee_mgnt` set `status`='2', `relieving_date`='$relieving_date' where employee_id='".$employee_id."'";   
 $result2=$db->query($insert1);
}
 

    if($result1)
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("Salary has been saved Successfully");'; 
            echo 'window.location.href = "../Admin/manage-relieved-employees.php";';
            echo '</script>';
        }
?>
                  