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
			<circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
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
                <!-- Start Page Content -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div style="align:right;"><a href="add-employee.php">Employee TDS</a></div>
                                <div class="table-responsive m-t-40">
                                    <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Employee ID</th>
                                                <th>Employee Name</th>
                                                <th>Gross Income</th>
                                                <th>Monthly Rent</th>
                                                <th>Section 80C</th>
                                                <th>Section 80CCD (1B)</th>
                                                <th>Section 80D</th>
                                                <th>Section 80DD</th>
                                                <th>Section 80E</th>
                                                <th>Section 80EEB</th>
                                                <th>Section 80G</th>
                                                <th>Section 80U</th>
                                               <th> Annual interest payable / paid</th>
<th>Additional benefit under Section 80EE</th>
<th>Section 80EEA</th>
<th>Travel Allowance</th>
<th>Voluntary PF Contribution</th>
                                                <th>Taxable Income</th>
                                                <th>Total Tax</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           <?php 
                                            include_once('../config/dbconnection.php');
                                             $limit =3;  
                                             if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
                                             $start_from = ($page-1) * $limit;  
                                             
                                             $select="SELECT *,employee_salary.gross_amount FROM `employee_mgnt` LEFT JOIN employee_salary on employee_salary.employee_id=employee_mgnt.employee_id ORDER BY employee_mgnt.employee_id ASC LIMIT $start_from, $limit";
                                             $result=$db->query($select);
                                             $i=1;
                                                while($row=$result->fetch_assoc())
                                                    {
                                                    if($row['gross_amount'] <=0){
                                                        $taxable_income = 0;
                                                        $tax_amount = 0;
                                                    }else{
                                                    $employee_list = "select * from employee_tax where employee_id='".$row['employee_id']."'";
                                                    $result_e=$db->query($employee_list);
                                                    $row_e=$result_e->fetch_assoc();
                                                    $earnings = $row['gross_amount'];
                                                    $hra_yearly = ($row_e['monthly_rent'] * 12);
                                                    $pf_tax  = (200 * 12);
                                                    $hra = ($hra_yearly + $pf_tax);
                                                    $standard_deduction = 50000;
                                                    $other_deductions = ($row_e['section_80c'] + $row_e['section_80ccd'] + $row_e['section_80d'] + $row_e['section_80dd'] + $row_e['section_80e'] + $row_e['section_80eeb'] + $row_e['section_80g'] + $row_e['section_80u'] + $row_e['annual_interest'] + $row_e['additional_benefit'] + $row_e['section_80eea'] + $row_e['leave_allowance']);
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
                                                    }
                                           ?>
                                            <tr>
                                                <td><?php echo $row['employee_prefix_id'] ; ?></td>
                                                <td><?php echo $row['name'] ; ?></td>
                                                 <td><?php echo money_format('%!i',$row['gross_amount']);?></td>
                                                 
                                                 <td><?php echo money_format('%!i',$row_e['monthly_rent']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80c']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80cc']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80d']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80dd']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80e']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80eeb']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80g']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80u']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['annual_interest']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['additional_benefit']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['section_80eea']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['leave_allowance']);?></td>
                                                 <td><?php echo money_format('%!i',$row_e['voluntary_amount']);?></td>
                                                 
                                                <td><?php echo money_format('%!i',$taxable_income);?></td>
                                                <td><?php echo money_format('%!i',$tax_amount);?></td>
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