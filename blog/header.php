<!--Header-->
<header style="display:none;">
		<div class="top-bar_sub_w3layouts container-fluid">
			<div class="row">
				<div class="col-md-4 logo text-left">
					<a class="navbar-brand" href="index.php">
						<i class="fab fa-linode"></i> <?php getwebname("titles"); ?></a>
				</div>
				<div class="col-md-4 top-forms text-center mt-lg-3 mt-md-1 mt-0">
					<span>Welcome Back!</span>
					<span class="mx-lg-4 mx-md-2  mx-1">
						<a href="blogadmin/index.php">
							<i class="fas fa-lock"></i> <strong>Sign In</strong></a>
					</span>
					<span>
						<a href="blogadmin/membership_signup.php">
							<i class="far fa-user"></i> <strong>Register</strong></a>
					</span>
				</div>
				<div class="col-md-4 log-icons text-right">

					<ul class="social_list1 mt-3">

						<li>
							<a href="<?php getlinks("links","facebook");?>" class="facebook1 mx-2" >
								<i class="fab fa-facebook-f"></i>

							</a>
						</li>
						<li>
							<a href="<?php getlinks("links","twitter");?>" class="twitter2">
								<i class="fab fa-twitter"></i>

							</a>
						</li>
						<li>
							<a href="<?php getlinks("links","dribble");?>" class="dribble3 mx-2">
								<i class="fab fa-dribbble"></i>
							</a>
						</li>
						<li>
							<a href="<?php getlinks("links","pinterest");?>" class="pin">
								<i class="fab fa-pinterest-p"></i>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>

			<div class="header_top" id="home">
				<nav class="navbar navbar-expand-lg navbar-light bg-light">
					<button class="navbar-toggler navbar-toggler-right mx-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
						aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
				   </button>


					<div class="collapse navbar-collapse" id="navbarSupportedContent">
						<ul class="navbar-nav mr-auto">
							<li class="nav-item active">
								<a class="nav-link" href="index.php">Home
									<span class="sr-only">(current)</span>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="about.php">About</a>
							</li>
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
								    aria-expanded="false">
									Categories
								</a>
								<div class="dropdown-menu" aria-labelledby="navbarDropdown">
									<a class="dropdown-item" href="#"></a>
									<?php getcategoriesmenu("blog_categories"); ?>
								</div>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="contact.php">Contact</a>
							</li>

						</ul>
							<form action="search.php" method="post" class="form-inline my-2 my-lg-0 header-search" name="form">
								<input class="form-control mr-sm-2" type="search" placeholder="Search here..." required="yes" type="text" name="search[keyword]">
								<button class="btn btn1 my-2 my-sm-0" type="submit" name="submit"><i class="fas fa-search"></i></button>
							</form>
		
						

					</div>
				</nav>

			</div>
	</header>
	<!--//header-->
	
	<!-- Top Search Form Area -->
    <div class="top-search-area">
        <div class="modal fade" id="searchModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <!-- Close -->
                        <button type="button" class="btn close-btn" data-dismiss="modal"><i class="ti-close"></i></button>
                        <!-- Form -->
                        <form action="index.html" method="post">
                            <input type="search" name="top-search-bar" class="form-control" placeholder="Search and hit enter...">
                            <button type="submit">Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	<!-- Sticky Area Start -->
	<div class="sticky-container">
	<ul class="sticky-left">
		<li class="phone">
			<i class="fa fa-phone" aria-hidden="true"></i>
			<p><a href="tel:+91 9705 678967" target="_blank">Call Us on<br>+91 9705 678967</a></p>
		</li>
		<li class="envelope">
			<i class="fa fa-envelope" aria-hidden="true"></i>
			<p><a href="mailto:info@vbrsit.com" target="_blank">Mail Us on<br>info@vbrsit.com</a></p>
		</li>
		<li class="whatsapp">
			<i class="fa fa-whatsapp" aria-hidden="true"></i>
			<p><a href="https://api.whatsapp.com/send?phone=+919705678967&amp;text=Hello,%20I%20Want%20to%20discus%20with%20you%20regarding%20a%20project.." target="_blank">Whatsapp Us on<br>+91 9705678967</a></p>
		</li>
		
	</ul>
	</div>

    <!-- Header Area Start -->
    <header class="header-area">
	    <!-- Topbar Area Start -->
			<div class="topbar-area style2">
			   <div class="container">
				   <div class="row y-middle">
					   <div class="col-lg-8">
						   <ul class="topbar-contact">
							   <li>
								   <span class="ti-email"></span> <a href="mailto:info@vbrsit.com">info@vbrsit.com</a>
							   </li>
							   <li>
								   <span class="ti-mobile"></span> <a href="tel:+919705678967"> +91 9705 678967</a>
							   </li>
							   <li>
								   <span class="ti-location-pin"></span> Hyderabad
							   </li>
						   </ul>
					   </div>
					   <div class="col-lg-4 text-right">
						   <div class="toolbar-sl-share">
							   <ul>
									<!--<li class="opening"> <em><i class="flaticon-clock"></i> 08:00am-6:00pm</em> </li>-->
									<li><a href="https://www.facebook.com/Vbrsit/" target="_blank"><i class="fa fa-facebook"></i></a></li>
									<li><a href="https://twitter.com/VBRSIT" target="_blank"><i class="fa fa-twitter"></i></a></li>
									<li><a href="https://www.linkedin.com/company/vbrsit/" target="_blank"><i class="fa fa fa-linkedin"></i></a></li>
									<li><a href="https://in.pinterest.com/vbrsit/" target="_blank"><i class="fa fa-pinterest-p"></i></a></li>
									
							   </ul>
						   </div>
					   </div>
				   </div>
			   </div>
		   </div>
        <!-- Topbar Area End -->
					
        <!-- Main Header Start -->
        <div class="main-header-area">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Classy Menu -->
                    <nav class="classy-navbar justify-content-between" id="alimeNav">

                        <!-- Logo -->
                        <a class="nav-brand" href="index.php"><img src="./images/logo.png" alt="VBRS IT Solutions" class="logo"></a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">
                            <!-- Menu Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>
                            <!-- Nav Start -->
                            <div class="classynav">
                                <ul id="nav">
                                    <li class="active"><a href="index.php">Home</a></li>
									<li><a href="about-us.php">About us</a></li>
                                    <li><a href="services.php">Services</a>
                                        <ul class="dropdown">
                                            <li><a href="digitalmarketing.php">Digital Marketing</a></li>
											<li><a href="web-development.php">Web Development</a></li>
                                            <li><a href="web-design-mobile.php">web design& mobile</a></li>
											<li><a href="it-consulting.php">IT consulting</a></li>
                                            <li><a href="testing.php">Testing</a></li>  
                                        </ul>
                                    </li>
									<li><a href="solutions.php">Solutions</a>
                                        <ul class="dropdown">
                                            <li><a href="application-modernization.php">Application Modernization</a></li>
                                            <li><a href="enterprise-productivity.php">Enterprise Productivity</a></li>
                                            <li><a href="cloud-infrastructure.php">Cloud Infrastructure</a></li>
											<li><a href="application-security.php">Application Security</a></li>										
                                        </ul>
                                    </li>
                                    <li><a href="careers.php">Careers</a></li>
									<li><a href="blog.php">Blog</a></li>
                                    <li><a href="contact-us.php">Contact us</a></li>
                                </ul>

                                <!-- Search Icon -->
                                <!--<div class="search-icon" data-toggle="modal" data-target="#searchModal"><i class="ti-search"></i></div>-->
                            </div>
                            <!-- Nav End -->
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Header Area End -->