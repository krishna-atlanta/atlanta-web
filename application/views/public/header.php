<meta http-equiv="Permissions-Policy" content="geolocation=(self)">
<?php
if (!empty($_GET['newsletter_msg'])) {
	if ($_GET['newsletter_msg'] === 'already') {
?>
    <script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "You are already subscribed to our newsletter.";
		    modal.show();
		});
	</script>
<?php
    }
    if ($_GET['newsletter_msg'] === 'captcha') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Please verify that you are not a robot.";
		    modal.show();
		});
	</script>	
<?php
	}
	if ($_GET['newsletter_msg'] === 'captcha-failed') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Captcha verification failed. Please try again.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'success') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Thank you for subscribing to our newsletter! You’ve successfully joined our community. Stay tuned for the latest updates and exciting news. We look forward to keeping you informed!";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'error') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "We’re sorry, but we could not process your subscription right now. Please try again later.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'brochure_success') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Thank you for your request! A download link for the product catalog has been sent to your email. Please check your inbox (and spam folder, just in case) to access the link. If you have any questions or need further assistance, don't hesitate to reach out!";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'brochure_failed') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "We’re sorry, but we couldn’t send the email right now. Please try again in a while.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'validation_failed' && !empty($_GET['msg'])) {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "<?=$_GET['msg']?>";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'career_success') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Thank you for applying to Atlanta Systems; we appreciate your interest and will review your application shortly!";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'career_failed') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "We’re sorry, but we could not submit your application right now. Please try again later.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'spam-content') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Your message appears to contain blocked or spam content. If this is a mistake, please rephrase and try again.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'partner_success') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Thank you for your interest in partnering with us! Our team will review your request and get back to you shortly.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'partner_failed') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "We’re sorry, but we could not send your partnership request right now. Please try again later.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'quotation_success') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Your quotation request has been received. Our representative will contact you soon.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'quotation_error') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "We’re sorry, but we could not send your enquiry right now. Please try again later.";
		    modal.show();
		});
	</script>
<?php
	}
	if ($_GET['newsletter_msg'] === 'privacy_error') {
?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
		    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
		    document.getElementById('modalMessage').innerText = "Please agree to the Privacy Policy to proceed.";
		    modal.show();
		});
	</script>
<?php
	}
}
?>

<?php  $currentURL = current_url();?>
		<meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<?=link_tag("assets/css/style.css")?>
		
		<!-- Icons -->
		<link rel="icon" href="<?=base_url('assets/img/favicon-32x32.png')?>" sizes="32x32" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-64x64.png')?>" sizes="64x64" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-128x128.png')?>" sizes="128x128" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-512x512.png')?>" sizes="512x512" />
		<link rel="apple-touch-icon" href="<?=base_url('assets/img/favicon-128x128.png')?>" />

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>
		<div class="floating-form" id="contact_form">
			<div class="contact-opener">Let's Connect</div>
			<div class="floating-form-inner">
			<div class="floating-form-heading">Please Contact Us</div>
			<?=form_open("email_send/contact")?>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<input type="text" class="form-control" name="name" placeholder="Full Name*">
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<input type="text" class="form-control" name="contact" placeholder="Phone No.*">
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<input type="text" class="form-control" name="email" placeholder="Email Address*">
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<textarea class="form-control" name="message" placeholder="Leave us a message*"></textarea>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<div class="g-recaptcha" id="recaptcha_form1"></div>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12" align="right">
						<button type="submit" id="submitBtn" class="btn btn-primary"><span class="glyphicon glyphicon-send"></span> </i> Submit</button>
					</div>
				</div>	
			<?=form_close()?>
			</div>

			<?php if (!empty($_GET['contact_msg'])) {
					if ($_GET['contact_msg'] === 'success') {
			?>
				    <script>
						document.addEventListener("DOMContentLoaded", function () {
						    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
						    document.getElementById('modalMessage').innerText = "Thank you for reaching out to us! We’ll get back to you shortly.";
						    modal.show();
						});
					</script>
			<?php
					}
					if ($_GET['contact_msg'] === 'error') {
			?>
				    <script>
						document.addEventListener("DOMContentLoaded", function () {
						    var modal = new bootstrap.Modal(document.getElementById('responseModal'));
						    document.getElementById('modalMessage').innerText = "We’re sorry, but we could not send your enquiry right now. Please try again later.";
						    modal.show();
						});
					</script>
			<?php
					}
				}
			?>

		</div>
        <header class="navbar-area" style="border-bottom: 1px solid #eee;">
            <div class="mobile-nav">
                <a href="<?=base_url()?>" class="logo" aria-label="Atlanta Systems">
                    <img src="<?=base_url('assets/img/logo.svg')?>" class="logo-one" alt="Atlanta Systems Logo" loading="lazy" />
                    <img src="<?=base_url('assets/img/logo.svg')?>" class="logo-two" alt="Atlanta Systems Logo Two" loading="lazy" />
                </a>
                <div class="mobile-menu-toggle" onclick="openDrawer()">
				    <i class="fas fa-bars"></i>
				</div>
            </div>

            <div class="main-nav">
                <div class="container-fluid">
					<nav class="navbar navbar-expand-md navbar-light" aria-label="Primary">
                        <a class="navbar-brand" href="<?=base_url()?>">
                            <img src="<?=base_url('assets/img/logo.svg')?>" class="logo-one" alt="Logo" />
                            <img src="<?=base_url('assets/img/logo.svg')?>" class="logo-two" alt="Logo" />
                        </a>
                        <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
								<li class="nav-item">
									<?php 
									$hic='';
									if($currentURL==base_url()){ $hic = 'active';}
									$homeicon = '<i class="fas fa-home-alt"></i>';
									?>
									
                                    <?=anchor("","$homeicon",["class"=>"nav-link"." $hic"])?>
                                </li>
								
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link <?php if($currentURL==base_url("gps-tracking-company") || $currentURL==base_url("career") || $currentURL==base_url("partner-with-us") || $currentURL==base_url("contact") || $currentURL==base_url("media")){ echo "active";}?>">
                                        Discover Atlanta
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$date = date('Y') - '1994';
													$about = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/about.png')."' alt='About Us' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>About Us<br><span class='product_menu_description'>From inception to industry leaders, our ".$date."-year journey in ICT / IoT solutions is a testament to our passion and innovation.</span></p>
														</div>
													</div>";
													echo anchor("gps-tracking-company",$about);
													?>
												</li>
												<li><?php
													$career = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/career.png')."' alt='Career' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Career<br><span class='product_menu_description'>Be a part of our team that's changing the world, one innovation at a time.</span></p>
														</div>
													</div>";
													echo anchor("career",$career);
													?>
												</li>
<!--
												<li><?php
													$media = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/gallery.png')."' alt='Media &amp; Gallery' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Media &amp; Gallery<br><span class='product_menu_description'>Explore our involvement and active participation in networking events.</span></p>
														</div>
													</div>";
													echo anchor("#",$media);
													?>
												</li>
-->
											</div>
											<div class="col-md-6">
												<li><?php
													$partner = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/partner.png')."' alt='Partner With Us' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Partner With Us<br><span class='product_menu_description'>Discover the future of connectivity and operational excellence with Atlanta’s premier GPS tracking and IoT solutions.</span></p>
														</div>
													</div>";
													echo anchor("partner-with-us",$partner);
													?>
												</li>
												<li><?php
													$contact = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/contact.png')."' alt='Contact' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Contact<br><span class='product_menu_description'>Get in touch with us and let us know how we can help you.</span></p>
														</div>
													</div>";
													echo anchor("contact",$contact);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
                                <li class="nav-item megamenu">
                                    <a href="#" class="nav-link <?php if($currentURL==base_url("trackers/vehicle-telematics") || $currentURL==base_url("trackers/electric-vehicle-telematics") || $currentURL==base_url("trackers/indoor-telematics") || $currentURL==base_url("trackers/assets-&-personal-telematics") || $currentURL==base_url("trackers/indoor-telematics") || $currentURL==base_url("trackers/video-telematics") || $currentURL==base_url("trackers/obd-telematics") || $currentURL==base_url("trackers/iot-sensors") || $currentURL==base_url("trackers/taxi-gps-meter")){ echo "active";}?>">
                                        Products
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$vehicle = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/vehicle-tracker.png')."' alt='Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Vehicle Telematics<br><span class='product_menu_description'>Vehicle telematics enhances fleet management through real-time tracking, fuel efficiency, and driver safety insights.</span></p>
														</div>
													</div>";
													echo anchor("trackers/vehicle-telematics",$vehicle);
													?>
												</li>
												<!-- <li><?php
													$evehicle = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/ev-tracker.png')."' alt='Electric Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Electric Vehicle Telematics<br><span class='product_menu_description'>Electric vehicle telematics optimizes charging, monitors performance, and enhances fleet management for sustainability.</span></p>
														</div>
													</div>";
													echo anchor("trackers/electric-vehicle-telematics",$evehicle);
													?>
												</li> -->
												<li><?php
													$ais = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/indoor.png')."' alt='Indoor Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Indoor Telematics<br><span class='product_menu_description'>Indoor telematics solutions provide real-time asset tracking, improved space utilization, and enhanced operational efficiency.</span></p>
														</div>
													</div>";
													echo anchor("trackers/indoor-telematics",$ais);
													?>
												</li>
												<li><?php
													$asset = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/asset.png')."' alt='Assets & Personal Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Assets & Personal Telematics<br><span class='product_menu_description'>Asset and personal telematics ensure real-time tracking, security, and management of valuable resources effectively.</span></p>
														</div>
													</div>";
													echo anchor("trackers/assets-&-personal-telematics",$asset);
													?>
												</li>
												<li><?php
													$obd = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/obd-tracker.png')."' alt='OBD Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>OBD Telematics<br><span class='product_menu_description'>OBD telematics offers vehicle diagnostics, performance monitoring, and real-time data for improved fleet management.</span></p>
														</div>
													</div>";
													echo anchor("trackers/obd-telematics",$obd);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$adas = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/adas.png')."' alt='Video Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Video Telematics<br><span class='product_menu_description'>ADAS and DMS enhance vehicle safety, providing real-time alerts and monitoring for improved driver awareness.</span></p>
														</div>
													</div>";
													echo anchor("trackers/video-telematics",$adas);
													?>
												</li>
												<li><?php
													$sensor = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/iot-sensors.png')."' alt='IoT Sensors' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>IoT Sensors<br><span class='product_menu_description'>IoT sensors enable real-time data collection, improving monitoring, automation, and decision-making across industries.</span></p>
														</div>
													</div>";
													echo anchor("trackers/iot-sensors",$sensor);
													?>
												</li>
												<li><?php
													$taxi = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/taxi.png')."' alt='Taxi GPS Meter' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Taxi GPS Meter<br><span class='product_menu_description'>GPS taxi meters provide accurate fare calculations, real-time tracking, and enhanced passenger safety features.</span></p>
														</div>
													</div>";
													echo anchor("trackers/taxi-gps-meter",$taxi);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link <?php if($currentURL==base_url("vehicle-telematics") || $currentURL==base_url("adas")  || $currentURL==base_url("school-solution") || $currentURL==base_url("parking-solution") || $currentURL==base_url("smart-city-solution")){ echo "active";}?>">
                                        Solutions
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$vehiclet = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/vehicle-tracker.png')."' alt='Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Vehicle Telematics<br><span class='product_menu_description'>Discover how vehicle telematics, integrating telecommunications and information systems, revolutionizes fleet management with real-time data.</span></p>
														</div>
													</div>";
													echo anchor("vehicle-telematics",$vehiclet);
													?>
												</li>
												<li><?php
													$adass = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/adas.png')."' alt='Video Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Video Telematics<br><span class='product_menu_description'>Explore the pivotal role of Advanced Driver Assistance Systems (ADAS) in elevating modern vehicle safety.</span></p>
														</div>
													</div>";
													echo anchor("adas",$adass);
													?>
												</li>
												<li><?php
													$school = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/school.png')."' alt='School Buddy Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>School Buddy Solution<br><span class='product_menu_description'>Our school transport solution ensures safe and efficient transportation for students.</span></p>
														</div>
													</div>";
													echo anchor("school-solution",$school);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$parking = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/parking.png')."' alt='Parking Management' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Parking Management<br><span class='product_menu_description'>Turning a parking challenge into an opportunity, our solution redefines service, protection, and intent.</span></p>
														</div>
													</div>";
													echo anchor("parking-solution",$parking);
													?>
												</li>
<!--
												<li><?php
													$consignment = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/asset.png')."' alt='Safe Consignment Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Safe Consignment Solution<br><span class='product_menu_description'>An IOT based Electro-Mechanical locking solution with inbuilt bluetooth designed to facilitate prevention of theft in container trucks.</span></p>
														</div>
													</div>";
													echo anchor("safe-consignment",$consignment);
													?>
												</li>
-->
												<li><?php
													$smartcity = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/smart-city.png')."' alt='Smart City Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Smart City Solution<br><span class='product_menu_description'>Smart-city technologies hold vast, untapped potential to elevate the quality of urban life significantly.</span></p>
														</div>
													</div>";
													echo anchor("smart-city-solution",$smartcity);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
								<?php ?>
								
                                <li class="nav-item">
									<?php 
									$bll='';
									if($currentURL==base_url('gps-device-for-tracking-blogs')){ $bll = 'active';}?>
                                    <?=anchor("gps-device-for-tracking-blogs","Blogs",["class"=>"nav-link"." $bll"])?>
                                </li>
								
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link <?php if($currentURL==base_url("contacts") || $currentURL==base_url("faq")){ echo "active";}?>">
                                        Support
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$supp = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/support.png')."' alt='Customer Support' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Customer Support<br><span class='product_menu_description'>Atlanta offers global advisory and support resources at every step of your journey.</span></p>
														</div>
													</div>";
													echo anchor("contact#support",$supp);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$faq = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/faq.png')."' alt='FAQ' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>FAQ<br><span class='product_menu_description'>Find answers to common inquiries here. Quick, clear, helpful responses.</span></p>
														</div>
													</div>";
													echo anchor("#",$faq);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
                            </ul>
                            <div class="nav-side d-display">
                                <div class="nav-side-item">
                                    <div class="search-box">
                                        <i class="far fa-search"></i>
                                    </div>
                                </div>
<!--
                                <div class="nav-side-item">
                                    <div class="get-btn">
                                        <a href="https://www.atlantacrm.com" class="default-btn btn-bg-two border-radius-50" target="_blank">Login <i class="bx bx-chevron-right"></i></a>
                                    </div>
                                </div>
-->
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="side-nav-responsive">
                <div class="container-max">
                    <div class="dot-menu">
                        <div class="circle-inner">
                            <div class="in-circle circle-one"></div>
                            <div class="in-circle circle-two"></div>
                            <div class="in-circle circle-three"></div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="side-nav-inner">
                            <div class="side-nav justify-content-center align-items-center">
                                <div class="side-nav-item nav-side">
                                    <div class="search-box">
                                        <i class="bx bx-search"></i>
                                    </div>
                                    <div class="get-btn">
										<?=anchor("#","Login",["class"=>"default-btn btn-bg-two border-radius-50"])?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="mobileDrawer" class="mobile-drawer">
    <div class="drawer-header">
        <img src="<?=base_url('assets/img/logo.svg')?>" alt="Atlanta Systems">
        <span onclick="closeDrawer()">✕</span>
    </div>

    <ul class="drawer-menu">
        <li><?=anchor("", "Home")?></li>
        <li><?=anchor("gps-tracking-company", "About Us")?></li>
        <li><?=anchor("trackers/vehicle-telematics", "Products")?></li>
        <li><?=anchor("vehicle-telematics", "Solutions")?></li>
        <li><?=anchor("gps-device-for-tracking-blogs", "Blogs")?></li>
        <li><?=anchor("contact", "Contact")?></li>
    </ul>
</div>

<div id="drawerOverlay" class="drawer-overlay" onclick="closeDrawer()"></div>

        </header>
        <div class="search-overlay">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="search-layer"></div>
                    <div class="search-layer"></div>
                    <div class="search-layer"></div>
                    <div class="search-close">
                        <span class="search-close-line"></span>
                        <span class="search-close-line"></span>
                    </div>
                    <div class="search-form">
					    <?= form_open("search/product", ['id'=>'searchForm']) ?>
					        <input type="text" class="input-search" id="searchBox" name="search" placeholder="Search here..." autocomplete="off" />
					        <button type="submit"><i class="fas fa-search"></i></button>
					    <?= form_close(); ?>

					    <div id="liveResults" class="live-results"></div>
					</div>
                </div>
            </div>
        </div>