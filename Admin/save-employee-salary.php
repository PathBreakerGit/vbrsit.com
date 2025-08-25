<?php
include_once('../config/dbconnection.php');

$employee_id=addslashes($_POST['employee_id']);
$fixed_pay=addslashes($_POST['fixed_pay']);
$variable_pay=addslashes($_POST['variable_pay']);
$gross_pay=addslashes($_POST['gross_pay']);

$chk_user="SELECT employee_id FROM `employee_salary` where employee_id='".$employee_id."'";
$result=$db->query($chk_user);
$row=mysqli_num_rows($result);
if($row > 0){
 $insert="update `employee_salary` set `fixed_amount`='$fixed_pay', `variable_amount`='$variable_pay', `gross_amount`='$gross_pay' where employee_id='".$employee_id."'";   
}else{
 $insert="INSERT INTO `employee_salary`(`employee_id`, `fixed_amount`, `variable_amount`, `gross_amount`) VALUES ('$employee_id','$fixed_pay','$variable_pay','$gross_pay')";
}
 $result1=$db->query($insert);

    if($result1)
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("Salary has been saved Successfully");'; 
            echo 'window.location.href = "../Admin/employee-salary-package.php";';
            echo '</script>';
        }
?>
                  