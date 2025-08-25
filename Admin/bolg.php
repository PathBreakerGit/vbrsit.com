<?php
  session_start();
  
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
        <?php include 'navbar.php';?>
        <!-- End Left Sidebar  -->
        <!-- Page wrapper  -->
        <div class="page-wrapper">
  <div class="container"><div class="row">					<div class="col-sm-12 mt15">						<h1 class="h3 mb-2 text-gray-800">Blog</h1>					</div>				</div>
                <!-- Start Page Content -->
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card"><div class="card-header">Blog</div>
                            <div class="card-body">
                                <div class="form-validation">

                              <?php 
    if(isset($_SESSION['STATUS']))
    {
  ?>
  <h4 style="text-align:center;color:green;"> <?php echo $_SESSION['STATUS'];?></h4>
  <?php 
  unset($_SESSION['STATUS']); 
  }
  ?>      
<form class="form-valide" action="../Admin/Action/upload.php" method="post" enctype="multipart/form-data">
<div class="form-group row">
<label class="col-lg-4 col-form-label" for="val-username">Title <span class="text-danger">*</span></label>
<div class="col-lg-6">
<input type="text" class="form-control" id="val-username" name="title" placeholder="Enter a Title.." required>
                                            </div>
                                        </div>

<div class="form-group row">
<label class="col-lg-4 col-form-label" for="val-suggestions">Description <span class="text-danger">*</span></label>
<div class="col-lg-6">
<textarea class="form-control"   rows="50000" placeholder="What would you like to see?" name="description" required></textarea>
</div>
</div>
<div class="form-group row">
<label class="col-lg-4 col-form-label" for="val-suggestions">Image <span class="text-danger">*</span></label>
<div class="col-lg-6">
    <input type="file" name="image" accept="image/*" required>
</div>
</div>
<div class="form-group row">
<div class="col-lg-8 ml-auto">
<input type="hidden" name="submit" value="add_event">
<button type="submit"  class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>
      
                <!-- End PAge Content -->
            </div>



<?php include 'footer.php';?>
               </body>
            </html>