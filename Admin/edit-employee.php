<?php
include_once('../config/dbconnection.php');

$select="SELECT * FROM `employee_mgnt` where employee_id='".$_REQUEST['emp_id']."'";
$result=$db->query($select);
$edit_row=$result->fetch_assoc();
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
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
         </svg>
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
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-body">
                        <div class="form-validation">
                           <form class="form-valide" action="save-employee.php" method="post">
                              <div style="text-align:center !important; font-weight:bold;background-color:#607d8b; padding: 5px 5px 5px 5px;color:#ffffff !important;">Add Employee</div>
                            <div class="row">
                              <div class="form-group col-lg-4 ">
                                 <label class="col-form-label" for="val-employee_prefix_id">Employee ID<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="employee_prefix_id" id="employee_prefix_id" placeholder="Employee ID." value="<?php echo $edit_row['employee_prefix_id'];?>" required>
                              </div>
                              <div class="form-group col-lg-4 ">
                                 <label class=" col-form-label" for="val-name">Employee Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="name" id="name" placeholder="Employee Name" value="<?php echo $edit_row['name'];?>" required>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="  col-form-label" for="val-father_name">Father Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="father_name" id="father_name" value="<?php echo $edit_row['father_name'];?>" placeholder="Father Name">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-mother_name">Mother Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="mother_name" id="mother_name" value="<?php echo $edit_row['mother_name'];?>" placeholder="Mother Name">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-marital_status">Marital Status<span class="text-danger">*</span></label>
                                    <select name="marital_status" id="marital_status" class="form-control">
                                       <option value="">Select one</option>
                                       <option value="1" <?php if($edit_row['marital_status'] == 1) echo "selected=selected";?>>Married</option>
                                       <option value="2" <?php if($edit_row['marital_status'] == 2) echo "selected=selected";?>>Single</option>
                                       <option value="3" <?php if($edit_row['marital_status'] == 3) echo "selected=selected";?>>Divorced</option>
                                       <option value="4" <?php if($edit_row['marital_status'] == 4) echo "selected=selected";?>>Separated</option>
                                       <option value="5" <?php if($edit_row['marital_status'] == 5) echo "selected=selected";?>>Widowed</option>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-spouse_name">Spouse Name</label>
                                    <input type="text" class="form-control"  name="spouse_name" id="spouse_name" value="<?php echo $edit_row['spouse_name'];?>" placeholder="Spouse Name">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-email">Email  <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control"  name="email" id="email" value="<?php echo $edit_row['email'];?>" placeholder="Email">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-contact_no">Contact No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="contact_no" id="contact_no" value="<?php echo $edit_row['contact_no'];?>" placeholder="Contact No" required>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-emergency_contact">Emergency Contact <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control"  name="emergency_contact" id="emergency_contact" value="<?php echo $edit_row['emergency_contact'];?>" placeholder="Emergency Contact">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-gender">Gender  <span class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-control" required>
                                       <option value="">Select one</option>
                                       <option value="m" <?php if($edit_row['gender'] == "m") echo "selected=selected";?>>Male</option>
                                       <option value="f" <?php if($edit_row['gender'] == "f") echo "selected=selected";?>>Female</option>
                                       <option value="t" <?php if($edit_row['gender'] == "t") echo "selected=selected";?>>Transgender</option>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-joining_date">Joining Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control"  name="joining_date" id="joining_date" placeholder="Joining Date" value="<?php echo $edit_row['joining_date'];?>" required>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-present_address">Present Address <span class="text-danger">*</span></label>
                                     <textarea class="form-control"  name="present_address" id="present_address" placeholder="Present Address"><?php echo $edit_row['present_address'];?></textarea>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-permanent_address">Permanent Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control"  name="permanent_address" id="permanent_address" placeholder="Permanent Address"><?php echo $edit_row['permanent_address'];?></textarea>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-id_name">ID Name <span class="text-danger">*</span></label>
                                    <select name="id_name" id="id_name" class="form-control">
                                       <option value="" selected="">Select one</option>
                                       <option value="1" <?php if($edit_row['id_name'] == "1") echo "selected=selected";?>>PAN Card</option>
                                       <option value="2" <?php if($edit_row['id_name'] == "2") echo "selected=selected";?>>Aadhar</option>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-id_number">ID Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="id_number" id="id_number" placeholder="ID Number" value="<?php echo $edit_row['id_number'];?>">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-designation_id">Designation  <span class="text-danger">*</span></label>
                                    <select name="designation_id" id="designation_id" class="form-control">
                                        <option value="" selected="" disabled="">Select one</option>
                                    <?php
                                    $designation="SELECT * from employee_designation order by designation_id asc";
                                     $designation_result=$db->query($designation);
                                        while($designation_row=$designation_result->fetch_assoc())
                                            {
                                                if($edit_row['designation_id'] == $designation_row['designation_id']){
                                                    $selected = "selected=selected";
                                                }else{
                                                    $selected = "";
                                                }
                                           ?>
                                       
                                       <option value="<?php echo $designation_row['designation_id'];?>" <?php echo $selected;?>><?php echo $designation_row['designation_name'];?></option>
                                       <?php }?>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-reporting_manager">Reporting Manager </label>
                                    <select name="reporting_manager" id="reporting_manager" class="form-control">
                                       <option value="">Select one</option>
                                       <?php
                                    $rm="SELECT * from employee_mgnt where designation=1 order by name ASC";
                                     $rm_result=$db->query($rm);
                                        while($rm_row=$rm_result->fetch_assoc())
                                            {
                                                if($edit_row['reporting_manager'] == $rm_row['employee_id']){
                                                    $selected1 = "selected=selected";
                                                }else{
                                                    $selected1 = "";
                                                }
                                           ?>
                                       <option value="<?php echo $rm_row['employee_id'];?>" <?php echo $selected1;?>><?php echo $rm_row['name'];?></option>
                                        <?php }?>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-department_id">Department <span class="text-danger">*</span></label>
                                    <select name="department_id" id="department_id" class="form-control">
                                       <option value="">Select one</option>
                                       <?php
                                    $dept="SELECT * from employee_departments order by department_id ASC";
                                     $dept_result=$db->query($dept);
                                        while($dept_row=$dept_result->fetch_assoc())
                                            {
                                                if($edit_row['department_id'] == $dept_row['department_id']){
                                                    $selected2 = "selected=selected";
                                                }else{
                                                    $selected2 = "";
                                                }
                                           ?>
                                       <option value="<?php echo $dept_row['department_id'];?>" <?php echo $selected2;?>><?php echo $dept_row['department_name'];?></option>
                                       <?php }?>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-reference">Reference</label>
                                    <select name="reference" id="reference" class="form-control">
                                       <option value="">Select one</option>
                                       <?php
                                    $ref="SELECT * from employee_mgnt order by name ASC";
                                     $ref_result=$db->query($ref);
                                        while($ref_row=$ref_result->fetch_assoc())
                                            {
                                                if($edit_row['reference'] == $ref_row['department_id']){
                                                    $selected3 = "selected=selected";
                                                }else{
                                                    $selected3 = "";
                                                }
                                           ?>
                                       <option value="<?php echo $ref_row['employee_id'];?>" <?php echo $selected3;?>><?php echo $ref_row['name'];?></option>
                                     <?php }?>
                                    </select>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-dob">Current Location <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"  name="current_working_location" id="current_working_location" placeholder="Current Location" value="<?php echo $edit_row['current_working_location'];?>">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-dob">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control"  name="dob" id="dob" placeholder="Date of Birth" value="<?php echo $edit_row['dob'];?>">
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-dob">Educational Details <span class="text-danger">*</span></label>
                                 <textarea name="educational_details" id="educational_details" placeholder="Educational Details"><?php echo $edit_row['educational_details'];?></textarea>
                              </div>
                              <div class="form-group col-lg-4">
                                 <label class="col-form-label" for="val-dob">Professional Details <span class="text-danger">*</span></label>
                                    <textarea name="professional_details" id="professional_details" placeholder="Professional Details"><?php echo $edit_row['professional_details'];?></textarea>
                              </div>
                        </div>
                        <div class="form-group row">
                        <div class="col-lg-8 ml-auto">
                        <input type="hidden" name="action_type" value="edit">     
                        <input type="hidden" name="empl_id" value="<?php echo $_REQUEST['emp_id'];?>">
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div>
                        </div>
                        </form>
                     </div>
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