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
                <!-- Start Page Content -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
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
                                                <th>ACTIVATE/DEACTIVATE</th>
                                                <th>EDIT</th>
                                                <th>DELETE</th>
                                            </tr>
                                        </thead>
                                       
                                        <tbody>
                                              <?php   
                              include_once('../config/dbconnection.php');
                             if(isset($_POST['Search']))
                                {
                                    $searchq=$_POST['search'];
                                    $searchq=preg_replace("#[^0-9a-z]#i","",$searchq);

                                    
                                    $query="SELECT * FROM `careers` where id like'%$searchq%' or title like '%$searchq%'";
                                    /*$select="SELECT * FROM `applied_user`ORDER BY id DESC LIMIT $start_from, $limit";*/
                                   $result=$db->query($query);
                                    $count=mysqli_num_rows($result);




                                   /* $row=mysqli_fetch_assoc($result);

                                    print_r($row);*/
                                    if($count==0)
                                        {
                                            
                                            /*echo'There is no search result';*/
                                            echo '<script type="text/javascript">'; 
                                            echo 'alert("There is no search Record(Enter Valid Details)");'; 
                                            echo 'window.location.href = "../Admin/careers-Report.php";';
                                            echo '</script>';
                                           
                                        }
                                        else{
                                        
                                                        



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
    <td><?php echo "<a class='fa fa-edit' href='edit.php?id=".$row['ID']."'></a>";; ?></td>
    <td><?php echo "<a class='fa fa-trash' href='delete.php?id=".$row['ID']."'></a>"; ?></td>

                                            </tr>
                                            <?php
                                        }
                                        }
                                           }                                 ?>
                                        </tbody>
                                    </table>
                                        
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