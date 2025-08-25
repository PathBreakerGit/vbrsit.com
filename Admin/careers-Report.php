<!DOCTYPE html>
<html lang="en">

<head>
   <?php include 'header.php';?>
   <style type="text/css">
       .body {
    font-family: Arial;
}

* {
    box-sizing: border-box;
}

form.example input[type=text] {
    padding: 10px;
    font-size: 17px;
    border: 1px solid #1976d2;
    float: left;
    width: 75%;
    background: white;
}

form.example button {
    float: left;

    width: 20%;
    padding: 10px;
    background: #1976d2;
    color: white;
    font-size: 19px;
    border: 1px solid #1976d2;
    border-left: none;
    cursor: pointer;
    flood-color: white;
}

form.example button:hover {
    background: #0b7dda;
}

form.example::after {
    content: "";
    clear: both;
    display: table;
}
</style>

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
			<div class="row">
					<div class="col-sm-12 mt15">
						<h1 class="h3 mb-2 text-gray-800">Careers Report</h1>
					</div>
				</div>
                <!-- Start Page Content -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
							<div class="card-header">Careers Report</div>
                            <div class="card-body">
                                   <?php include("searchbox2.php");?>
                                <div class="table-responsive m-t-40">
                                    <table class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Job Title</th>
                                                <th>KEY SKILLS</th>
                                                <th>DESCRIPTION</th>
                                                <th>CREATED_AT</th>
                                                <th>UPDATED_AT</th>
                                                <th>STATUS</th>
                                                <th>ACTIVATE / DEACTIVATE</th>
                                                <th>EDIT</th>
                                                <th>DELETE</th>
                                            </tr>
                                        </thead>
                                       
                                        <tbody>

    <?php
     $limit =3;  
  if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
    $start_from = ($page-1) * $limit;  
    include_once('../config/dbconnection.php');
    $select="SELECT * FROM `careers` ORDER BY id ASC LIMIT $start_from, $limit";
     $result=$db->query($select);
     $i=1;
     while($row=$result->fetch_assoc())
     {


    ?>
         <tr>
    <td><?php echo $row['ID'] ; ?></td>
    <td><?php echo $row['title'] ; ?></td>
    <td><?php echo $row['key_skills'] ; ?></td>
    <td><?php echo $row['description'] ; ?></td>
    <td><?php echo $row['created_at'] ; ?></td>
    <td><?php echo $row['updated_at'] ; ?></td>
    <td><?php echo $row['status'] ; ?></td>
    <td><?php  if($row['status']==1){ echo "<a  class='fa fa-times' href='activate.php?ID=".$row['ID']."'></a>";}else{echo "<a class='fa fa-check' href='activate.php?ID=".$row['ID']."'></a>";}  ?></td>
    <td><?php echo "<a class='fa fa-edit' href='careers-edit.php?id=".$row['ID']."'></a>";; ?></td>
    <td><?php echo "<a class='fa fa-trash' href='delete.php?id=".$row['ID']."'></a>"; ?></td>

                                            </tr>
                                            <?php
                                        }
                                        
                                        ?>
                                        </tbody>
                                    </table>
                                     <?php  
                                        $sql = "SELECT COUNT(id) FROM careers";  
                                        $rs_result =$db->query($sql);  
                                        $row =mysqli_fetch_array($rs_result);  
                                        $total_records = $row[0];  
                                        $total_pages = ceil($total_records / $limit); 
                                        $pagLink = "<div class='container'>"; 
                                        $pagLink = "<div class='pagination'>";


                for ($i=1; $i<=$total_pages; $i++) {  
                    $pagLink .= "<li><a href='careers-Report.php?page=".$i."'>".$i."</a></li>";  
                                        };  
                                        echo $pagLink . "</ul>";  
                                        ?>&nbsp;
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