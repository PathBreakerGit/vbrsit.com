<?php
   setlocale(LC_MONETARY, 'en_IN');
   function money_format($ignore,$value) {
       $fmt = new NumberFormatter( 'en_IN', NumberFormatter::CURRENCY );
       return $fmt->formatCurrency($value,"INR");
   }
   include_once('../config/dbconnection.php');   
   $employee_list = "select * from employee_mgnt where status=1 order by employee_id asc";
   $result=$db->query($employee_list);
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
                  Manage Relieved Employee 
               </h1>
            </div>
         </div>
         <!-- Start Page Content -->
         <div class="row justify-content-center">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">Employee Relieving Details</div>
                  <div class="card-body">
                     <div class="form-validation">
                        <form class="form-valide" action="update-employee-salary.php" method="post">
                           
						   <div class="row">
							<div class="col-lg-4">
								<div class="form-group">
									<label for="val-password">Employee ID<span class="text-danger">*</span></label>
									<select name="employee_id" class="form-control" required>
										<option value="">--Select Employee--</option>
										<?php while($row=$result->fetch_assoc()){?>
										<option value="<?php echo $row['employee_id'];?>"><?php echo $row['employee_prefix_id'];?> - <?php echo $row['name'];?></option>
										<?php }?>
									 </select>
								</div>
							</div>
							
							<div class="col-lg-4">
								<div class="form-group">
									<label for="val-password">Relieving Date<span class="text-danger">*</span></label>
									<input type="date" name="relieving_date" id="relieving_date" value="" class="form-control" required="required">
								</div>
							</div>
							
							<div class="col-lg-4">
								<div class="form-group">
									<label for="val-password">Fixed Amount<span class="text-danger">*</span></label>
									<input type="number" name="fixed_pay" id="fixed_pay" value="" class="form-control">
								</div>
							</div>
							
							<div class="col-lg-4">
								<div class="form-group">
									<label for="val-password">Variable Amount<span class="text-danger">*</span></label>
									<input type="number" name="variable_pay" id="variable_pay" value="0" class="form-control">
								</div>
							</div>
							
							<div class="col-lg-4">
								<div class="form-group">
									<label for="val-password">Gross Salary<span class="text-danger">*</span></label>
									<input type="text" name="gross_pay" id="gross_pay" value="0" class="form-control" readonly>
								</div>
							</div>
							
						   </div>
						   
						   
                     </div>
                     <div class="form-group row">
                     <div class="col-lg-8 ml-auto">
                     <button type="submit" name="submit" class="btn btn-primary">Submit</button></div></div></form>
                  </div>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-12">
               <div class="card">
                  <div class="card-header">Manage Relieved Employees</div>
                  <div class="card-body">
                     <div class="row">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <input type="text" name="" class="form-control" value="" placeholder="Search">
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
                                 <th>Relieved date</th>
                                 <th>Salary</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php 
                                 $limit =15;  
                                 if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
                                 $start_from = ($page-1) * $limit;  
                                 
                                 $select="SELECT employee_mgnt.*,employee_salary.gross_amount FROM `employee_mgnt` LEFT JOIN employee_salary on employee_salary.employee_id=employee_mgnt.employee_id where employee_mgnt.status=2 ORDER BY employee_mgnt.employee_id DESC LIMIT $start_from, $limit";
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
                                 <td><?php echo date("d-m-Y",strtotime($row['joining_date'])) ; ?></td>
                                 <td><?php echo date("d-m-Y",strtotime($row['relieving_date'])) ; ?></td>
                                 <td><?php echo money_format('%!i',$row['gross_amount']);?></td>
                              </tr>
                              <?php
                                 $i++;
                                  }
                                  ?>
                           </tbody>
                        </table>
                        <?php  
                           $sql = "SELECT COUNT(employee_id) FROM employee_mgnt where status=2";  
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
      <script>
         $(document).ready(function(){
           $("#fixed_pay").blur(function(){
              var fixed_pay = $("#fixed_pay").val();
              var variable_pay = $("#variable_pay").val();
              var total = (parseInt(fixed_pay)+parseInt(variable_pay));
              $("#gross_pay").val(total);
           });
           
            $("#variable_pay").blur(function(){
              var fixed_pay = $("#fixed_pay").val();
              var variable_pay = $("#variable_pay").val();
              var total = (parseInt(fixed_pay)+parseInt(variable_pay));
              $("#gross_pay").val(total);
           });
           
           //$("#gross_pay").val();
         });
      </script>
   </body>
</html>