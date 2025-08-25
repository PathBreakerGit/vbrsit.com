
 <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900;&family=Roboto:wght@300;400;500" rel="stylesheet">
 <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
<style type="text/css">
body{
	font-family:Nunito+Sans, Roboto;
}
</style>
<?php
include_once('../config/dbconnection.php');
$employee_list = "select e.*, ed.designation_name, dept.department_name from employee_mgnt e, employee_designation ed, employee_departments dept where e.department_id=dept.department_id and e.designation=ed.designation_id and e.employee_id='".$_REQUEST['employee_id']."'";
$result=$db->query($employee_list);
$row=$result->fetch_assoc();

$employee_atten_list = "select es.total_workingdays, ea.no_of_leaves,ea.no_of_absent,ea.total_worked_days from employee_attendance_settings es, employee_attendance ea where es.employee_attendance_id=ea.employee_attendance_id and es.month='".$_REQUEST['month']."' and es.year='".$_REQUEST['year']."' and employee_id='".$row['employee_id']."'";  
$result_attendance1=$db->query($employee_atten_list);
$result_attendance=$result_attendance1->fetch_assoc();

$salary_list = "select * from employee_salary where employee_id='".$_REQUEST['employee_id']."'";
$result_sal=$db->query($salary_list);
$row_sal=$result_sal->fetch_assoc();

$year_basic = $row_sal['gross_amount']/2;
$year_hra = $year_basic * 0.3;
$year_mr = 15000;
$year_ca = 19200;
//$year_sa = ;
$year_pa = 2400;
$year_ta = 3600;
$year_arrears = 0;
$year_variable_pay = 0;
/*$year_gross_pay = ;*/

$month_basic = $year_basic/12;
$month_hra = $year_hra/12;
$month_mr = $year_mr/12;
$month_ca = $year_ca/12;
//$month_sa = ;
$month_pa = $year_pa/12;
$month_ta = $year_ta/12;
$month_arrears = 0;
$month_variable_pay = 0;
$total_gross_pay = 0;
$pf = 0;

//$month_gross_pay = ;*/

$professional_tax = 0;

$earnings = $row_sal['gross_amount'];
$employee_list = "select * from employee_tax where employee_id='".$_REQUEST['employee_id']."'";
$result_e=$db->query($employee_list);
$row_e=$result_e->fetch_assoc();

$hra_yearly = $row_e['monthly_rent'] * 12;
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
$taxable_amount = $tax_amount/12;


$yearly_gross_pay = $year_basic+$year_hra+$year_mr+$year_ca+$year_pa+$year_ta+$year_arrears+$year_variable_pay;
$year_sa  = $row_sal['gross_amount'] - $yearly_gross_pay;
$month_sa = $year_sa / 12;
$total_gross_pay = $month_basic+$month_hra+$month_mr+$month_ca+$month_pa+$month_ta+$month_arrears+$month_variable_pay+$month_sa;


if($total_gross_pay <= 15000) $professional_tax = 0;
if($total_gross_pay > 15000 && $total_gross_pay <= 20000) $professional_tax = 150;
if($total_gross_pay > 20000) $professional_tax = 200;

$gross_deductions = $pf + $taxable_amount + $professional_tax;
$total_net_pay = $total_gross_pay - $gross_deductions;
?>

<html>
<head>
<style>
table{
width: 100%;
border-collapse:collapse;
border: 1px solid black;
}
table td{line-height:25px;padding-left:15px;}
table th{background-color:#405189; color:#fff;}
</style>
<script>
function printDiv() {
    var divContents = document.getElementById("GFG").innerHTML;
    var a = window.open('', '', 'height=500, width=500');
    a.document.write('<html>');
    a.document.write('<body > <h1>Div contents are <br>');
    a.document.write(divContents);
    a.document.write('</body></html>');
    a.document.close();
    a.print();
}
</script>
</head>
<body style="background-color:#f3f3f3">
<div class="container">
	<div style="background: white; padding: 15px; border-radius: 5px; box-shadow: 0px 0px 4px #ccc; margin: 15px;">
	<table border="1">
	<tr height="100px" style="background-color:#9b9b9b;color:#ffffff;text-align:center;font-size:24px; font-weight:600;">
      <td colspan='4'>VBRS IT Solutions Private Limited</td>
   </tr>
   <tr>
      <th>Employee ID:</th>
      <td><?php echo $row['employee_prefix_id'];?></td>
      <th>Name</th>
      <td><?php echo $row['name'];?></td>
   </tr>
   <!-----2 row--->
   <!------3 row---->
   <tr>
      <th>DOB</th>
      <td><?php echo date("d/m/Y", strtotime($row['dob']));?></td>
      <th>Lop Days</th>
      <td><?php echo $result_attendance['no_of_absent'];?></td>
   </tr>
   <!------4 row---->
   <tr>
      <th>PF No.</th>
      <td>26123456</td>
      <th>STD days</th>
      <td><?php echo $result_attendance['no_of_leaves'];?></td>
   </tr>
   <!------5 row---->
   <tr>
      <th>Location</th>
      <td>India</td>
      <th>Working Days</th>
      <td><?php echo $result_attendance['total_worked_days'];?></td>
   </tr>
   <!------6 row---->
   <tr>
      <th>Department</th>
      <td><?php echo $row['department_name'];?></td>
      <th>Designation</th>
      <td><?php echo $row['designation_name'];?></td>
   </tr>
   <tr>
	<td colspan="4">&nbsp;</td>
   </tr>
   <tr>
      <th >Earnings</th>
      <th>Amount</th>
      <th >Deductions</th>
      <th>Amount</th>
   </tr>
   <tr>
      <td>Basic</td>
      <td><?php echo $month_basic;?></td>
      <td>LOP</td>
      <td>0</td>
   </tr>
   <tr>
      <td>House Rent Allowance</td>
      <td><?php echo $month_hra;?></td>
      <td>provident fund</td>
      <td><?php echo $pf;?></td>
   </tr>
   <tr>
      <td>Medical Reimb</td>
      <td><?php echo $month_mr;?></td>
      <td>professional tax</td>
      <td><?php echo $professional_tax;?></td>
   </tr>
   <tr>
      <td>Conveyance All</td>
      <td><?php echo $month_ca;?></td>
      <td>Income tax</td>
      <td><?php echo $taxable_amount;?></td>
   </tr>
   <tr>
      <td>Special allowance</td>
      <td><?php echo $month_sa;?></td>
	  <td rowspan="5"></td>
	  <td rowspan="5"></td>
   </tr>
   <tr>
      <td>Phone Allowance</td>
      <td><?php echo $month_pa;?></td>
   </tr>
   <tr>
      <td>Travel Allowance</td>
      <td><?php echo $month_ta;?></td>
   </tr>
   <tr>
      <td>Salary Arrears</td>
      <td><?php echo $month_arrears;?></td>
   </tr>
   <tr>
      <td>Variable Pay</td>
      <td><?php echo $month_variable_pay;?></td>
   </tr>
   <tr>
      <th>Gross Pay</th>
      <td>Rs.<?php echo number_format($total_gross_pay, 2);?></td>
      <th >Gross Deductions</th>
      <td>Rs.<?php echo number_format($gross_deductions,2);?></td>
   </tr>
   <tr>
      <td></td>
      <td><strong>NET PAY</strong></td>
      <td>Rs.<?php echo number_format($total_net_pay, 2);?></td>
      <td></td>
   </tr>
</table>
</div>
</div>
</body>
</html>
<div align="center"><button onclick="window.print()">Print</button> &nbsp; <a href="https://vbrsit.com/Admin/employee-payslip.php">Back</a></div>