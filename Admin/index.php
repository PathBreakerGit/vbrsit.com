<!DOCTYPE html>
<html lang="en" class="custBgColor">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- Tell the browser to be responsive to screen width -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- Favicon icon -->
      <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
      <title>VBRSIT-Admin</title>
      <!-- Bootstrap Core CSS -->
      <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="css/helper.css" rel="stylesheet">
      <link href="css/style.css" rel="stylesheet">
      <link href="css/sb-admin-2.css" rel="stylesheet">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:** -->
      <!--[if lt IE 9]>
      <script src="https:**oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https:**oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="fix-header fix-sidebar bg-gradient-primary">
      <!-- Preloader - style you can find in spinners.css -->
      <div class="preloader">
         <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
         </svg>
      </div>
      <!-- Main wrapper  -->
      <div id="main-wrapper">
         <div class="unix-login">
            <div class="container">
               <!-- Outer Row -->        
               <div class="row justify-content-center">
                  <div class="col-xl-12 col-lg-12 col-md-9">
                     <div class="card o-hidden border-0 shadow-lg my-5 p0">
                        <div class="card-body p-0">
                           <!-- Nested Row within Card Body -->                        
                           <div class="row">
                              <div class="col-lg-7 d-none d-lg-block custDesign">
								<div class="row">
									<div class="col-lg-12"><img src="https://vbrsit.com/img/logo.png" style="width:150px;  margin: 10px;"></div>
								</div>
								<div class="row">
									<div class="col-lg-12 text-center"><img src="images/all-in-one-login-img.png" style="width:350px; margin: 30px 0;"></div>
								</div>
							  </div>
                              <div class="col-lg-5">
                                 <div class="p-5">
                                    <div class="text-center">
                                       <h1 class="h4 text-gray-900 mb-4">Welcome To VBRS IT Solutions</h1>
                                       <?php if(isset($_SESSION['LOGIN_MSG'])){?>											
                                       <div class="m-b text-sm">												<?php echo $_SESSION['LOGIN_MSG'];?>                                            </div>
                                       <?php unset($_SESSION['LOGIN_MSG']);}?>										                                    
                                    </div>
                                    <form class="user" action="../Admin/Action/action.php" method="post">
                                       <div class="form-group">											<input type="email" name="email" class="form-control form-control-user" aria-describedby="emailHelp" placeholder="Enter Email Address...">                                                                                    </div>
                                       <div class="form-group">												<input type="password" name="password" class="form-control form-control-user" placeholder="Password">                                        </div>
                                       <div class="form-group">
                                          <div class="custom-control custom-checkbox small">                                                <input type="checkbox" class="custom-control-input" id="customCheck">                                                <label class="custom-control-label" for="customCheck">Remember                                                    Me</label>                                            </div>
                                       </div>
                                       <button type="submit" name="login" class="btn btn-primary btn-user btn-block">Sign in</button>                                    
                                    </form>
                                    <hr>
                                    <div class="text-center">                                        <a class="small" href="javascript:void(0);">Forgot Password?</a>                                    </div>
                                    <div class="text-center">                                        <a class="small" href="javascript:void(0);">Create an Account!</a>                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- End Wrapper -->
      <!-- All Jquery -->
      <script src="js/lib/jquery/jquery.min.js"></script>
      <!-- Bootstrap tether Core JavaScript -->
      <script src="js/lib/bootstrap/js/popper.min.js"></script>
      <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
      <!-- slimscrollbar scrollbar JavaScript -->
      <script src="js/jquery.slimscroll.js"></script>
      <!--Menu sidebar -->
      <script src="js/sidebarmenu.js"></script>
      <!--stickey kit -->
      <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
      <!--Custom JavaScript -->
      <script src="js/custom.min.js"></script>
   </body>
</html>