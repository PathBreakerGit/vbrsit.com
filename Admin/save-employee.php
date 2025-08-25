<?php
include_once('../config/dbconnection.php');

$employee_prefix_id=addslashes($_POST['employee_prefix_id']);
$name=addslashes($_POST['name']);
$father_name=addslashes($_POST['father_name']);
$mother_name=addslashes($_POST['mother_name']);
$maritial_status=addslashes($_POST['marital_status']);
$spouse_name=addslashes($_POST['spouse_name']);
$email=addslashes($_POST['email']);
$contact_no=addslashes($_POST['contact_no']);
$present_address=addslashes($_POST['present_address']);
$permanent_address=addslashes($_POST['permanent_address']);
$emergency_contact=addslashes($_POST['emergency_contact']);
$gender=addslashes($_POST['gender']);
$joining_date=addslashes($_POST['joining_date']);
$id_name=addslashes($_POST['id_name']);
$id_number=addslashes($_POST['id_number']);
$designation=addslashes($_POST['designation_id']);
$reporting_manager=addslashes($_POST['reporting_manager']);
$department_id=addslashes($_POST['department_id']);
$reference=addslashes($_POST['reference']);
$educational_details=addslashes($_POST['educational_details']);
$professional_details=addslashes($_POST['professional_details']);
$current_working_location=addslashes($_POST['current_working_location']);
$dob=addslashes($_POST['dob']);
$created_date=date("Y-m-d H:i:s");
$action_type = $_POST['action_type'];
$empl_id = $_POST['empl_id'];

if($action_type == "edit"){
 $insert = "UPDATE `employee_mgnt` SET `employee_prefix_id`='$employee_prefix_id',`name`='$name',`father_name`='$father_name',`mother_name`='$mother_name',`maritial_status`='$maritial_status',`spouse_name`='$spouse_name',`email`='$email',`contact_no`='$contact_no',`present_address`='$present_address',`permanent_address`='$permanent_address',`emergency_contact`='$emergency_contact',`gender`='$gender',`joining_date`='$joining_date',`id_name`='$id_name',`id_number`='$id_number',`designation`='$designation',`reporting_manager`='$reporting_manager',`department_id`='$department_id',`reference`='$reference',`dob`='$dob',`educational_details`='$educational_details',`professional_details`='$professional_details',`current_working_location`='$current_working_location' WHERE employee_id='$empl_id'";   
}else{
 $insert="INSERT INTO `employee_mgnt`(`employee_prefix_id`, `name`, `father_name`, `mother_name`, `maritial_status`, `spouse_name`, `email`, `contact_no`, `present_address`, `permanent_address`, `emergency_contact`, `gender`, `joining_date`, `id_name`, `id_number`, `designation`, `reporting_manager`, `department_id`, `reference`, `dob`, `created_date`, `educational_details`, `professional_details`, `current_working_location`) VALUES ('$employee_prefix_id','$name','$father_name','$mother_name','$maritial_status','$spouse_name','$email','$contact_no','$present_address','$permanent_address','$emergency_contact','$gender','$joining_date','$id_name','$id_number','$designation','$reporting_manager','$department_id','$reference','$dob','$created_date','$educational_details','$professional_details','$current_working_location')";
} 
 $result=$db->query($insert);

    if($result)
        {
            if($action_type == "edit"){
            echo '<script type="text/javascript">'; 
            echo 'alert("Employee has been updated Successfully");'; 
            echo 'window.location.href = "../Admin/manage-employees.php";';
            echo '</script>';    
            }else{
            echo '<script type="text/javascript">'; 
            echo 'alert("Employee has been created Successfully");'; 
            echo 'window.location.href = "../Admin/add-employee.php";';
            echo '</script>';
            }
        }
?>
                  