
<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>

		<?php include("header.php")?>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap/dist/css/jsvectormap.min.css">
		<?=link_tag("assets/css/map-1.css")?>
		<div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel" data-interval="2000">
			<div class="carousel-indicators">
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
				<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
			</div>
			<div class="carousel-inner">
				<div class="carousel-item img-overlay active">
					<img src="<?=base_url("assets/img/banner/adas-dms.jpg")?>" class="d-block w-100" alt="ADAS & DMS Solution">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0">
						<h2>ADAS &amp; DMS</h2>
						<p>Elevating your safety with every drive and every mile</p>
						<div class="banner-btn">
							<?=anchor("trackers/video-telematics","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/vehicle-telematics.jpg")?>" class="d-block w-100" alt="Vehicle Telematics">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0 ">
						<h2>Vehicle Telematics</h2>
						<p>Track, analyze, and optimize your fleet with real-time insights</p>
						<div class="banner-btn">
							<?=anchor("trackers/vehicle-telematics","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/asset-management.jpg")?>" class="d-block w-100" alt="Asset Management">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0">
						<h2>Asset Management</h2>
						<p>Secure your assets, streamline operations, and ensure accuracy</p>
						<div class="banner-btn">
							<?=anchor("trackers/assets-&-personal-telematics","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/ev-telematics.jpg")?>" class="d-block w-100" alt="EV Telematics">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0">
						<h2>EV Telematics</h2>
						<p>Get valuable insights to achieve a sustainable and greener future</p>
						<div class="banner-btn">
							<?=anchor("trackers/electric-vehicle-telematics","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
			</div>
			<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div>
		
		<div class="container pt-50">
			<div class="row justify-content-center">
				<div class="col-md-10">
					<div class="heading-title" style="position: relative;z-index: 101">
						<h2 style="font-size: 50px;text-align: center">Empowering Future Through Cutting-Edge Technology</h2><br>
						<p align="center">Discover the forefront of technological advancement with our innovative IOT solutions, crafted to elevate your business landscape. Our cutting-edge devices are meticulously designed to enhance operational efficiency and security. Embrace the future of technology and unlock new possibilities for your success with us.</p>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-md-12">
					<div class="design">
						<div class="row">
							<div class="col-md-4">
								<div class="bxx">
									<img decoding="async" src="<?=base_url('assets/img/design.jpg')?>" />
									<div class="bxx_content">
										<div class="bxx_title">Design</div>
										<div class="bxx_description">Our state-of-the-art design house excels in idea conceptualization, PCB, and cabinet design. With a brilliant team, we create innovative, end-to-end IoT solutions tailored to your unique requirements, transforming ideas into reality.</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="bxx">
									<img decoding="async" src="<?=base_url('assets/img/create.jpg')?>" />
									<div class="bxx_content">
										<div class="bxx_title">Create</div>
										<div class="bxx_description">At Atlanta Systems, we offer tailored IoT solutions, integrating custom hardware and software to deliver comprehensive end-to-end solutions that address unique customer needs and drive efficiency across various industries.</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="bxx">
									<img decoding="async" src="<?=base_url('assets/img/assist.jpg')?>" />
									<div class="bxx_content">
										<div class="bxx_title">Assist</div>
										<div class="bxx_description">We assist customers by delivering customized IoT solutions and offer dedicated after-market assistance, ensuring seamless deployment, optimization, and safety throughout the lifecycle of our products.</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		

		<div class="case-study-area pt-50">
			<div class="container-fluid p-0">
				<div class="heading-title">
					<h2>Discover Our Range Of Products</h2>
				</div>
				
				
				<div class="tabs--container pt-50">
				<div class="tabs js-tabs">
					<div class="tabs--scrollable">
						<button class="tabs__scroller tabs__scroller--left js-action--scroll-left"><i class="fa fa-chevron-left"></i></button>
						<div class="tabs__toggle-group">
<!--
							<div class="tabs__toggle tabs__toggle--active">
								<?php
									$img ="<img src='assets/img/trackers.png' alt='Images' />";
								?>
								<?=anchor("trackers",$img)?><br>
								<div class="content">
									<h3><?=anchor("trackers","All Trackers")?></h3>
								</div>
							</div>
-->
							<?php
								if(isset($cate)):
									foreach($cate as $cats):
							?>
							<div class="tabs__toggle">
								<?php
									$img ='<img src="assets/product_category/'.$cats->features_img.'" alt="Images" />';
									$quot = ["-"," "];
									$val2 = [".","-"];
									$catname = strtolower(str_replace($quot,$val2,$cats->name));
								?>
								<?=anchor("trackers/{$catname}",$img)?>
								<div class="content">
									<h3><?=anchor("trackers/{$catname}","$cats->name")?></h3>
								</div>
							</div>
							<?php endforeach; else: endif;?>
						</div>
						<button class="tabs__scroller tabs__scroller--right js-action--scroll-right"><i class="fa fa-chevron-right"></i></button>
					</div>
				</div>
			</div>
			<button class="js-action--add-tab" style="display: none">Add Tab</button>
			</div>
		</div>

        <section class="services-area">
            <div class="container">
				<div class="row align-items-center justify-content-center">
					
					<?php
							if(isset($cate)):
									foreach($cate as $cats):
					?>
					<div class="col-md-6">
						<br>
						<?php
							$catname = strtolower($cats->name);
							$content = '<div class="product_box">
							<h3>'.$cats->name.'</h3>
							<p>'.$cats->short_description.'</p>
							<span>Show devices</span>
							<p class="image"><img src="assets/product_category/'.$cats->features_img.'"></p>
							</div>';
							$quot = ["-"," "];
							$val2 = [".","-"];
							$catname = strtolower(str_replace($quot,$val2,$cats->name));
						echo anchor("trackers/{$catname}","$content",["class"=>"pr"]);
						?>
					</div>
					<?php endforeach; else: endif;?>
					<div class="col-md-6">
						<br>
						<?php
							$indoor = '<div class="product_box">
							<h3>Indoor Telematics</h3>
							<p>Indoor telematics solutions provide real-time asset tracking, improved space utilization, and enhanced operational efficiency.</p>
							<span>Show devices</span>
							<p class="image"><img src="assets/product_category/indoor.png"></p>
							</div>';
						echo anchor("indoor-telematics","$indoor",["class"=>"pr"]);
						?>
					</div>
				</div>
            </div>
        </section>

        <section class="work-process-area pt-50 pb-70">
            <div class="container">
                <div class="heading-title">
					<h2>Our Strength</h2>
				</div>
				<div class="row align-items-center justify-content-center">
					<div class="col-md-4 pt-50">
						<div class="half-box">
						  <h2><i class="far fa-dollar-sign"></i> COMPETITIVE PRICING</h2>
						  <div class="content-main">
							  <p>We integrate precision and cost-effectiveness, making competitive pricing a cornerstone of our commitment.</p>
							</div>
						</div>
					</div>
					
                    <div class="col-md-4 pt-50">
						<div class="half-box">
							<h2><i class="far fa-user-tie"></i> CUSTOMER SATISFACTION</h2>
							<div class="content-main">
								<p>Our IoT innovations prioritize customer satisfaction, offering personalized solutions for enhanced user experiences and increased loyalty.</p>
							</div>
						</div>
					</div>
					
					<div class="col-md-4 pt-50">
						<div class="half-box">
						  <h2><i class="fal fa-award"></i> HIGH QUALITY</h2>
						  <div class="content-main">
							  <p>Cutting-edge IoT devices enhance connectivity, providing real-time data for informed decision making and efficiency.</p>
							</div>
						</div>
					</div>
                </div>
				
				<div class="row align-items-center justify-content-center">
					<div class="col-md-4 pt-50">
						<div class="half-box">
						  <h2><i class="fas fa-cogs"></i> FULLY OPTIMIZED</h2>
						  <div class="content-main">
							  <p>Our state-of-the-art optimization seamlessly integrates with GPS technology, enhancing tracking and monitoring capabilities significantly.</p>
							</div>
						</div>
					</div>
					
                    <div class="col-md-4 pt-50">
						<div class="half-box">
							<h2><i class="fal fa-lightbulb-on"></i> CUSTOMER SOLUTION</h2>
							<div class="content-main">
								<p>Our customized solutions empower businesses, offering tailored strategies for increased performance and effectiveness.</p>
							</div>
						</div>
					</div>
					
					<div class="col-md-4 pt-50">
						<div class="half-box">
						  <h2><i class="fas fa-headset"></i> COMPREHENSIVE SUPPORT</h2>
						  <div class="content-main">
							  <p>Providing all-encompassing assistance, guidance, and resources tailored to individual needs for optimal outcomes.</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </section>

        <div class="counter-area d-none d-sm-block d-sm-none d-md-block pt-50 pb-50">
            <div class="container">
				<div class="heading-title">
					<h2>Global Presence</h2>
				</div>
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-8 col-md-8">
<!--                        <div id="bsb-map-1" class="bsb-jvm-zoom-btn"></div>-->
						<div class="map-container">
							<img src="<?=base_url('assets/img/map-back2.png')?>">
							<div class="point india tippy" title="India"></div>
							<div class="point qatar tippy" title="Qatar"></div>
							<div class="point bahrain tippy" title="Bahrain"></div>
							<div class="point kuwait tippy" title="Kuwait"></div>
							<div class="point malaysia tippy" title="Malaysia"></div>
							<div class="point singapore tippy" title="Singapore"></div>
							<div class="point philippines tippy" title="Philippines"></div>
						  </div>
                    </div>
				</div>
				<div class="row align-items-center justify-content-center" id="counter">
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<i class="fal fa-microchip"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">2</b></h3>
								<span>State-of-the-art manufacturing plants</span>
							</div>
						</div>
					</div>
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<i class="fal fa-award"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count"><?php $date = date("Y") - "1994"; echo $date?></b>+</h3>
								<span>Years of<br>expertise</span>
							</div>
						</div>
					</div>
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<i class="fal fa-globe-americas"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">27</b>+</h3>
								<span>Countries<br>served</span>
							</div>
						</div>
					</div>
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<i class="fal fa-trophy-alt"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">20</b>+</h3>
								<span>Awards<br>won</span>
							</div>
						</div>
					</div>
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<center><i class="fal fa-globe-asia"></i></center>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">2</b>M+</h3>
								<span>Devices<br>delivered</span>
							</div>
						</div>
					</div>
					<div class="col-md-2" align="center">
						<div class="counter-another-content">
							<i class="fal fa-chart-network"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">25</b>+</h3>
								<span>States &amp; UTs empanelled across India</span>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>

<!--
        <div class="brand-area pt-50 pb-100">
            <div class="container">
				<div class="heading-title">
					<h2>Proudly Work With</h2>
				</div>
                <div class="brand-slider owl-carousel owl-theme pt-50">
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/delhi-metro.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/delhi-metro.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/delhi-public-school.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/delhi-public-school.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/airtel.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/airtel.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/eicher.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/eicher.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/loconav.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/loconav.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/ranet4u.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/ranet4u.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/tcs.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/tcs.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/tech-mahindra.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/tech-mahindra.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/vodafone.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/vodafone.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/wabco.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/wabco.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                    <div class="brand-item">
                        <img src="<?=base_url('assets/img/associates/wheelseye.svg')?>" class="brand-logo-one" alt="Images" />
                        <img src="<?=base_url('assets/img/associates/wheelseye.svg')?>" class="brand-logo-two" alt="Images" />
                    </div>
                </div>
            </div>
        </div>
-->
		
		<div class="product_catalog pt-20 pb-20">
			<div class="container">
				<div class="row align-items-center justify-content-center">
					<div class="col-md-5">
						<img src="<?=base_url('assets/img/pro-catalog.png')?>">
					</div>
					<div class="col-md-7 catalog_row">
						<h2 class="catalog_heading">Ready to explore our products?</h2>
						<p>Download our catalogue now and start your journey towards smarter, more safer future.</p>
						<a href="javascript:;" data-toggle="modal" data-target=".edit" class="catalog_margin default-btn btn-bg-two border-radius-50 edit">Download</a>
						
<!--						<a href="<?=base_url('assets/brochure/Product Catalogue 2024.pdf')?>" target="_blank" class="catalog_margin default-btn btn-bg-two border-radius-50">Download</a>-->
					</div>
				</div>
			</div>
		</div>
		
		
		<script src="https://cdn.jsdelivr.net/npm/jsvectormap"></script>
		<script src="https://cdn.jsdelivr.net/npm/jsvectormap/dist/maps/world-merc.js"></script>
		<script src="<?=base_url('assets/js/map-1.js')?>"></script>
       <?php include("footer.php")?>
		<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){    
				$('.edits').modal('show'); 
			});
			
			$(".close").click(function(){
				$(".modal").modal('hide');
			});
		});
	 </script>
		<div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="display: block">
<!--                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>-->
						<h4 class="modal-title" id="myModalLabel" style="display: block">Get Atlanta Product Catalogue</h4>
					<span>Note: <span style="color: red">*</span> fields are mandatory</span>
                </div>
					<?=form_open("home/brochure")?>
                		<div class="modal-body">
							<div class="container-fluid">
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Full Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="name" placeholder="Full Name" required>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Email<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="email" placeholder="Email Address" required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<p id="captImg"><?php echo $captchaImg; ?></p>
										<p>Can't read the image? click <a href="javascript:void(0);" class="refreshCaptcha">here</a> to refresh.</p>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Email<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="captcha" placeholder="Captcha" required value=""/>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12" align="center">
										<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
										<button type="submit" class="btn btn-primary" name="send"><span class="glyphicon glyphicon-send"></span> </i> Submit</button>
									</div>
								</div>	
							</div>
						</div>
						<div class="modal-footer">
							<p align="center">Need More help? Our Team would be glad to get in touch with you and help you with your queries.</p><br>
							<center><a href="contact" style="border: 1px solid #dadada;padding: 5px 20px;font-size: 18px !important;">Contact Us</a></center>
						</div>
				<?=form_close()?>
            </div>
        </div>
    </div>