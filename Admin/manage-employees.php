<?php
   setlocale(LC_MONETARY, 'en_IN');
   function money_format($ignore,$value) {
       $fmt = new NumberFormatter( 'en_IN', NumberFormatter::CURRENCY );
       return $fmt->formatCurrency($value,"INR");
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <?php include 'header.php';?>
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
      <!-- header header  -->
      <div class="header">
         <?php include 'header_navbar.php';?>
      </div>
      <!-- End header header -->
      <!-- Left Sidebar  -->
      <div class="left-sidebar">
         <!-- Sidebar scroll-->
         <div class="scroll-sidebar">
            <!-- Sidebar navigation-->
            <?php include 'navbar.php';?>
            <!-- End Sidebar navigation -->
         </div>
         <!-- End Sidebar scroll-->
      </div>
      <!-- End Left Sidebar  -->
      <!-- Page wrapper  -->
      <div class="page-wrapper">
      <!-- Bread crumb -->
      <!-- End Bread crumb -->
      <!-- Container fluid  -->
      <div class="container-fluid">
		  <div class="row">					
			<div class="col-sm-12 mt15">						
				<h1 class="h3 mb-2 text-gray-800">
					Manage Employee 
					<a class="btn btn-primary pull-right" href="add-employee.php">Add Employee</a>
				</h1>					
			</div>				
		  </div>
         <!-- Start Page Content -->
		 <div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">Employee Filter</div>
					<div class="card-body">
						<div class="row">
							
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Slect Designation</label>
									<select name="designation_id" id="designation_id" class="form-control">
									  <option value="" selected="" disabled="">Select Designation</option>
									  <?php                                    include_once('../config/dbconnection.php');                                    $designation="SELECT * from employee_designation order by designation_id asc";                                     $designation_result=$db->query($designation);                                     while($designation_row=$designation_result->fetch_assoc())                                     {                                     ?>                                                                           
									  <option value="<?php echo $designation_row['designation_id'];?>"><?php echo $designation_row['designation_name'];?></option>
									  <?php }?>                                    
								   </select>
								</div>
							</div>
							
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Select Reporting Manager</label>
									<select name="reporting_manager" id="reporting_manager" class="form-control">
									  <option value="">Select Reporting Manager</option>
									  <?php                                    $rm="SELECT * from employee_mgnt where designation=1 order by name ASC";                                     $rm_result=$db->query($rm);                                        while($rm_row=$rm_result->fetch_assoc())                                            {                                           ?>                                       
									  <option value="<?php echo $rm_row['employee_id'];?>"><?php echo $rm_row['name'];?></option>
									  <?php }?>                                    
								   </select>
								</div>
							</div>
							
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Select Department</label>
									<select name="department_id" id="department_id" class="form-control">
									  <option value="">Select Department</option>
									  <?php                                    $dept="SELECT * from employee_departments order by department_id ASC";                                     $dept_result=$db->query($dept);                                        while($dept_row=$dept_result->fetch_assoc())                                            {                                           ?>                                       
									  <option value="<?php echo $dept_row['department_id'];?>"><?php echo $dept_row['department_name'];?></option>
									  <?php }?>                                    
								   </select>
								</div>
							</div>
							
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Select Reference</label>
									<select name="reference" id="reference" class="form-control">
									  <option value="">Select Reference</option>
									  <?php                                    $ref="SELECT * from employee_mgnt order by name ASC";                                     $ref_result=$db->query($ref);                                        while($ref_row=$ref_result->fetch_assoc())                                            {                                           ?>                                       
									  <option value="<?php echo $ref_row['employee_id'];?>"><?php echo $ref_row['name'];?></option>
									  <?php }?>                                    
								   </select>
								</div>
							</div>
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Date Of Birth:</label>
									<input type="date" class="form-control"  name="dob" id="dob" placeholder="Date of Birth">
								</div>
							</div>
							
							
							<div class="col-sm-4">
								<div class="form-group">
									<label>Joining Date:</label>
									<input type="date" class="form-control"  name="joining_date" id="joining_date" placeholder="Joining Date">
								</div>
							</div>
							
							
							<div class="col-sm-12 text-right">
								<input type="submit" name="search" value="Search" class="btn btn-primary">
							</div>
							
								
						 </div>
					</div>
				</div>
			</div>
		 </div>
		 
		 
         <div class="row">
            <div class="col-12">
               <div class="card">
				  <div class="card-header">Manage Employee</div>	
                  <div class="card-body">
					 <div class="row">
						 <div class="col-lg-3">
							<div class="form-group">
								<input type="text" name="" class="form-control" value="">
							</div>
						 </div>
						 
						 
					 </div>
					 
					 
					 
					 
					 
                     <div class="table-responsive">
                        <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                           <thead>
                              <tr>
                                 <th>Employee ID</th>
                                 <th>Employee Name</th>
                                 <th>Designation</th>
                                 <th>Email ID</th>
                                 <th>Mobile</th>
                                 <th>Joining date</th>
                                 <th>Salary</th>
                                 <th>#</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php 
                                 $limit =15;  
                                 if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
                                 $start_from = ($page-1) * $limit;  
                                 
                                 $select="SELECT employee_mgnt.*,employee_salary.gross_amount FROM `employee_mgnt` LEFT JOIN employee_salary on employee_salary.employee_id=employee_mgnt.employee_id where employee_mgnt.status=1 ORDER BY employee_mgnt.employee_id DESC LIMIT $start_from, $limit";
                                 $result=$db->query($select);
                                 $i=1;
                                    while($row=$result->fetch_assoc())
                                        {
                                            $designation="SELECT * from employee_designation where designation_id='".$row['designation']."'";
                                            $designation_result=$db->query($designation);
                                            $designation_row=$designation_result->fetch_assoc();
                                 ?>
                              <tr>
                                 <td><?php echo $row['employee_prefix_id'] ; ?></td>
                                 <td><?php echo $row['name'] ; ?></td>
                                 <td><?php echo $designation_row['designation_name'] ; ?></td>
                                 <td><?php echo $row['email'] ; ?></td>
                                 <td><?php echo $row['contact_no'] ; ?></td>
                                 <td><?php echo $row['joining_date'] ; ?></td>
                                 <td><?php echo money_format('%!i',$row['gross_amount']);?></td>
                                 <td><a href="edit-employee.php?emp_id=<?php echo $row['employee_id'] ; ?>">Edit</a></td>
                              </tr>
                              <?php
                                 $i++;
                                  }
                                  ?>
                           </tbody>
                        </table>
                        <?php  
                           $sql = "SELECT COUNT(employee_id) FROM employee_mgnt";  
                           $rs_result  =$db->query($sql);  
                           $row =mysqli_fetch_array($rs_result);  
                           $total_records = $row[0];  
                           $total_pages = ceil($total_records / $limit);  
                           $pagLink = "<div class='pagination'>";  
                           for ($i=1; $i<=$total_pages; $i++) {  
                                        $pagLink .= "<li><a href='manage-employees.php?page=".$i."'>".$i."</a></li>";  
                           };  
                           echo $pagLink . "</ul>";  
                           ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- End PAge Content -->
      </div>
      <!-- End Container fluid  -->
      <!-- footer -->
      <?php include 'footer.php';?>
   </body>
</html>