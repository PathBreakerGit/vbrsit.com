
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
             <?php  include_once('../config/dbconnection.php');?>
        </div>
        <!-- End header header -->
        <!-- Left Sidebar  -->
        <?php include 'navbar.php';?>
        <!-- End Left Sidebar  -->
        <!-- Page wrapper  -->
        <div class="page-wrapper">
            <!-- Bread crumb -->

            <!-- End Bread crumb -->
            <!-- Container fluid  -->
            <div class="container-fluid">
				<div class="row">
					<div class="col-sm-12 mt15">
						<h1 class="h3 mb-2 text-gray-800">Dashboard</h1>
					</div>
				</div>
                <!-- Start Page Content -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card p-30 card-border-bottom-one">
                            <div class="media">
                                <div class="media-left meida media-middle">
                                    <span><i class="fa fa-user-plus f-s-40 DashboardIconGray"></i></span>
                                </div>
                                <div class="media-body media-text-right">
																<?php
 $query="SELECT * FROM `applied_user` where id";

 $result=$db->query($query);
$count=mysqli_num_rows($result);
?>
                                    <h2><?php echo $count;?></h2>
                                    <p class="m-b-0">Total Employee </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-30 card-border-bottom-two">
                            <div class="media">
                                <div class="media-left meida media-middle">
                                    <span><i class="fa fa-bolt f-s-40 DashboardIconGray"></i></span>
                                </div>
                                <div class="media-body media-text-right"><?php
 $query="SELECT * FROM `careers` where id";

 $result=$db->query($query);
$count=mysqli_num_rows($result);
?>
                                    <h2><?php echo $count;?></h2>
                                    <p class="m-b-0">Total Careers </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-30 card-border-bottom-three">
                            <div class="media">
                                <div class="media-left meida media-middle">
								<span><i class="fa fa-user-circle-o f-s-40 DashboardIconGray"></i></span>
                                    
                                </div>
                                <div class="media-body media-text-right"><?php
 $query="SELECT * FROM `applied_user` where id";

 $result=$db->query($query);
$count=mysqli_num_rows($result);
?>
                                    <h2><?php echo $count;?></h2>
                                    <p class="m-b-0">Total Apply Job's</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-30 card-border-bottom-four">
                            <div class="media">
                                <div class="media-left meida media-middle">
                                    <span><i class="fa fa-bold f-s-40 DashboardIconGray"></i></span>
                                </div>
                                <div class="media-body media-text-right">
								
								<?php
 $query="SELECT * FROM `bolg` where id";

 $result=$db->query($query);
$count=mysqli_num_rows($result);
?>
                                    <h2><?php echo $count;?></h2>
									<p class="m-b-0">Total Bolg's</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row bg-white m-l-0 m-r-0 box-shadow ">

                   
                    <!-- column -->

                    <!-- column -->
                  
                </div>
                

                <div class="row">
					<div class="col-lg-12">
						<div class="row">
						
						<!-- /# column -->
						<div class="col-lg-12">
							<div class="card">
								<div class="card-body">
									<div class="year-calendar"></div>
								</div>
							</div>
						</div>


						</div>
					</div>

				  
                </div>


                <!-- End PAge Content -->
            </div>
         <?php include 'footer.php';?>   
</body>

</html>