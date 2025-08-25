<!--footer-->
	<footer style="display:none;">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 footer-grid-agileits-w3ls text-left">
					<h3>About US</h3>
					<p><?php getshortdescription("titles"); ?></p>
					<div class="read">
						<a href="about.php" class="btn btn-primary read-m">Read More</a>
					</div>
				</div>
				<div class="col-lg-4 footer-grid-agileits-w3ls text-left">

					<div class="tech-btm">
						<h3>Popular Posts</h3>
						<?php getpopularposts("page_hits"); ?>
					</div>
				</div>
				<!-- subscribe -->
				<div class="col-lg-4 subscribe-main footer-grid-agileits-w3ls text-left">
					<h2>Signup to our newsletter</h2>
					<div class="subscribe-main text-left">
							<div class="subscribe-form">
									<form action="#" method="post" class="subscribe_form">
										<input class="form-control" type="email" placeholder="Enter your email..." required="">
										<button type="submit" class="btn btn-primary submit">Submit</button>
									</form>
									<div class="clearfix"> </div>
						   </div>
						<p>We respect your privacy.No spam ever!</p>
					</div>
					<!-- //subscribe -->
				</div>
			</div>
			<!-- footer -->
			<div class="footer-cpy text-center">
				<div class="footer-social">
					<div class="copyrighttop">
						<ul>
							<li class="mx-3">
								<a class="facebook" href="<?php getlinks("links","facebook");?>">
									<i class="fab fa-facebook-f"></i>
									<span>Facebook</span>
								</a>
							</li>
							<li>
								<a class="facebook" href="<?php getlinks("links","twitter");?>">
									<i class="fab fa-twitter"></i>
									<span>Twitter</span>
								</a>
							</li>
							<li class="mx-3">
								<a class="facebook" href="<?php getlinks("links","googleplus");?>">
									<i class="fab fa-google-plus-g"></i>
									<span>Google+</span>
								</a>
							</li>
							<li>
								<a class="facebook" href="<?php getlinks("links","pinterest");?>">
									<i class="fab fa-pinterest-p"></i>
									<span>Pinterest</span>
								</a>
							</li>
						</ul>

					</div>
				</div>
				<div class="w3layouts-agile-copyrightbottom">
					<p>© <?php $current=date("Y"); print_r($current); echo"&nbsp;"; getwebname("titles");?>. All Rights Reserved | Web System by
						<a href="http://www.ronaldngoda.rf.gd">Ronnie +2540708344101</a>
					</p>

				</div>
			</div>
			<!-- //footer -->
		</div>
	</footer>
	
<!-- Main Footer -->
<footer class="main-footer__three">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="footer-widget">
                            <h3>About</h3>
                            <p>VBRS IT Solutions Pvt. Ltd. is a customer-oriented company offering Digital Marketing, 
							Mobile applications, Software Development, Web Development, IT consultant, Testing and 
							Business Development Services in various technologies.<br>
							VBRS IT Solutions was founded in 2012 as a partnership firm and then converted 
							into Private Limited Company in 2014. </p>
                            
                        </div><!-- /.footer-widget -->
                    </div><!-- /.col-md-6 col-lg-3 -->
                    <div class="col-md-6 col-lg-2">
                        <div class="footer-widget">
                            <h3>Services</h3>
                            <ul class="list-unstyled footer-widget__links">
                                <li><a href="digitalmarketing.php">Digital Marketing</a></li>
								<li><a href="web-development.php">Web Development</a></li>
								<li><a href="web-design-mobile.php">Web design& mobile</a></li>
								<li><a href="it-consulting.php">IT Consulting</a></li>
								<li><a href="testing.php">Testing</a></li> 
                            </ul><!-- /.list-unstyled -->
                        </div><!-- /.footer-widget -->
                    </div><!-- /.col-md-6 col-lg-3 -->
					
					 <div class="col-md-6 col-lg-3">
                        <div class="footer-widget">
                            <h3>Solutions</h3>
                            <ul class="list-unstyled footer-widget__links">
                                <li><a href="application-modernization.php">Application Modernization</a></li>
								<li><a href="enterprise-productivity.php">Enterprise Productivity</a></li>
								<li><a href="cloud-infrastructure.php">Cloud Infrastructure</a></li>
								<li><a href="application-security.php">Application Security</a></li>
                            </ul><!-- /.list-unstyled -->
                        </div><!-- /.footer-widget -->
                    </div><!-- /.col-md-6 col-lg-3 -->
					
                    
                    <div class="col-md-6 col-lg-3">
                        <div class="footer-widget">
                            <h3>Contact</h3>
                            <ul class="list-unstyled contact-list">
                                <li><span class="ti-mobile"></span><a href="tel:9705678967">+91 9705 678967</a></li>
                                <li><span class="ti-email"></span><a href="mailto:info@vbrsit.com">info@vbrsit.com</a></li>
                                <li class="address"><span class="ti-location-pin"></span> 
								VBRS IT Solutions
Plot no:467,Gowrishankar Nilayam, Near Hi-tech city,Madhapur,
Hyderabad – 500081, Telangana</li>
                            </ul><!-- /.list-unstyled -->
                        </div><!-- /.footer-widget -->
                    </div><!-- /.col-md-6 col-lg-3 -->
                </div><!-- /.row -->
            </div><!-- /.auto-container -->
			<div class="footer-map"><img src="images/map-bg.png" alt="map"></div>
            <div class="bottom-footer">
                <div class="container">
					<div class="row">
                    <div class="col-md-8 col-lg-8">
                    <div class="left-content">
                        <a href="index.html">
                            <img src="images/logo.png" alt="" style="width: 120px;">
                        </a>
                        <p>Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved. </p>
                    </div><!-- /.left-content -->
					</div>
					<div class="col-md-4 col-lg-4">
                    <ul class="list-unstyled social-links">
                        <li><a href="https://www.facebook.com/Vbrsit/" target="_blank"><span class="ti-facebook"></span></a></li>
                        <li><a href="https://twitter.com/VBRSIT" target="_blank"><span class="ti-twitter"></span></a></li>
                        <li><a href="https://www.linkedin.com/company/vbrsit/" target="_blank"><span class="fa fa-linkedin"></span></a></li>
                        <li><a href="https://in.pinterest.com/vbrsit/" target="_blank"><span class="ti-pinterest"></span></a></li>
                    </ul><!-- /.social-links -->
					</div>
					</div>
                </div><!-- /.auto-container -->
            </div><!-- /.bottom-footer -->
        </footer><!-- /.main-footer__three -->