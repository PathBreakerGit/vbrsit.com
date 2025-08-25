<?php
 include("includes/header.php"); 
 include_once('../config/dbconnection.php');
?>

    <!-- Header Area End -->



    <!-- Breadcrumb Area Start -->

    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url(img/inner-banner.jpg);">

        <div class="container h-100">

            <div class="row h-100 align-items-center">

                <div class="col-12">

                    <div class="breadcrumb-content text-center">

                        <h2 class="page-title">Careers</h2>

                        <nav aria-label="breadcrumb">

                            <ol class="breadcrumb justify-content-center">

                                <li class="breadcrumb-item"><a href="index.html"><i class="icon_house_alt"></i> Home</a></li>

                                <li class="breadcrumb-item active" aria-current="page">Careers</li>

                            </ol>

                        </nav>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Breadcrumb Area End -->

	

	<!--inner Section-->

        <section class="inner-section">

            <div class="container">

			    <div class="row clearfix">

					

					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"> 

						<div class="row clearfix">

							

							<!--Text Column-->

							<div class="text-column col-xl-12 col-lg-12 col-md-12 col-sm-12">

								<div class="inner">

								    

									<div class="text">

										<div class="sec-title">

                                      <h2>Welcome To <span>Our Careers Section.</span></h2>

                                    </div>

										

										<div >

										<p>PLEASE REVIEW THE POSITIONS WE ARE CURRENTLY HIRING FOR AND APPLY TO THE ONES THAT INTEREST YOU.</p>

										

										<table id="customers">

  <tbody>

  <tr>

    <th width="15%">Job Title</th>

    <th width="15%">Location</th>

    <th width="45%">Job Type</th>

	<th width="15%">Date Posted</th>

	<th width="10%">Apply</th>

  </tr>

    <?php 
         $select="select * from careers where status='1'";
         $result=$db->query($select);
         while($row=$result->fetch_assoc())
         {
    ?>
    <tr>

    <td><?php echo $row['title'] ; ?></td>

    <td><?php echo $row['location'] ; ?> </td>

    <td><?php echo $row['key_skills'] ; ?></td>

	<td><?php echo date("d-m-Y", strtotime($row['created_at']));?><!--/*10th Jan 2019*/--></td>

	<td><a href="#careers-form" data-toggle="modal" data-target="#careers-form">Apply</a></td>

  </tr>
    <?php }?>
   
  </tbody>

  </table>

									</div>

									</div>

								</div>

							</div>

					

                      </div>

					</div>

			    </div>

                

            </div>

        </section>



    

    

	<!-- The Modal -->

    <div class="modal fade" id="careers-form">

        <div class="modal-dialog">

            <div class="modal-content">



                <!-- Modal Header -->

                <div class="modal-header">CAREERS<button type="button" class="close" data-dismiss="modal">×</button></div>

                <!-- Modal body -->

					<div class="modal-body">

					 <form action="../action/action.php" method="post" enctype="multipart/form-data" class="ng-pristine ng-valid">

            <div class="form-group">

              <label for="email">Your Full Name:</label>

              <input type="text" class="form-control" id="email" required="" placeholder="Your Full Name" name="name">

            </div>

            <div class="form-group">

              <label for="email">Email Address:</label>

              <input type="email" class="form-control" id="email" required="" placeholder="Enter email" name="email">

            </div>

            <div class="form-group">

              <label for="pwd">Phone:</label>

              <input type="text" class="form-control" id="pwd" required="" placeholder="Enter Phone" name="mobile">

            </div>

            <div class="form-group">

              <label for="pwd">Job Title:</label>

              <input type="text" class="form-control" id="pwd" required="" placeholder="Enter Job Title" name="job_title">

            </div>

            <div class="file-field">

            <div class="btn btn-primary btn-sm float-left">

            <span>Upload_Resume</span>

            <input type="file" required="" name="resume">

            </div>

            </div>

            <input type="submit" name="submit" value="submit" class="btn btn-info btn-lg">

          </form>

                    </div>

               </div>

            </div>

        </div>

    </div>

   

<!-- Main Footer -->

<?php

include("includes/footer.php");		

?>	