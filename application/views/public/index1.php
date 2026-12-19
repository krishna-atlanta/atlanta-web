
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
						<h2>ADAS</h2>
						<p>Deliver Connected Experiences with Innovative Offerings for the Future of Driving</p>
						<div class="banner-btn">
							<?=anchor("trackers/video-telematics","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/vehicle-telematics.jpg")?>" class="d-block w-100" alt="Vehicle Telematics">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0 ">
						<h2>Vehicle Telematics</h2>
						<p>Enhance Fleet Efficiency with our Vehicle Telematics Solutions</p>
						<div class="banner-btn">
							<?=anchor("trackers","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/asset-management.jpg")?>" class="d-block w-100" alt="Asset Management">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0">
						<h2>Asset Management</h2>
						<p>Unlocking Value Through Strategic Asset Management</p>
						<div class="banner-btn">
							<?=anchor("trackers/assets-&-personal","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
						</div>
					</div>
				</div>
				<div class="carousel-item img-overlay">
					<img src="<?=base_url("assets/img/banner/ev-telematics.jpg")?>" class="d-block w-100" alt="EV Telematics">
					<div class="banner-item-content carousel-caption d-flex flex-column h-100 bottom-0">
						<h2>EV Telematics</h2>
						<p>Optimizing performance, safety, and efficiency through advanced data analytics.</p>
						<div class="banner-btn">
							<?=anchor("trackers/electric-vehicle","Learn More <i class='far fa-chevron-right'></i>",["class"=>"default-btn btn-bg-two border-radius-50"])?>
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

        <div class="about-area pb-50 pt-50">
            <div class="container">
<!--
				<div class="heading-title">
					<h2>Advancing Your Company To Excel</h2>
				</div>
-->
				<div class="row align-items-center justify-content-center">
					<div class="col-md-3 pt-50">
						<img src="<?=base_url('assets/img/design.png')?>">
						<h2 class="subheading"><i class="fas fa-pencil-ruler"></i> Design</h2>
						<p class="description-p">Our comprehensive approach to design, from PCBs to cabinets, reflects our commitment to delivering high-quality GPS device. By integrating cutting-edge technology with meticulous design practices, we ensure that our products not only meet but exceed customer expectations in terms of performance, durability, and user-friendliness.</p>
					</div>
					<div class="col-md-1"></div>
					<div class="col-md-3 pt-50">
						<img src="<?=base_url('assets/img/create.png')?>">
						<h2 class="subheading"><i class="fas fa-tools"></i> Create</h2>
						<p class="description-p">Utilizing state-of-the-art SMT lines and advanced quality control tools, Atlanta operates a cutting-edge production facility capable of monthly production in the hundreds of thousands. We strictly adhere to industry standards, implementing meticulous processes and rigorous post-manufacturing checks to ensure every product meets our high standards.</p>
					</div>
					<div class="col-md-1"></div>
					<div class="col-md-3 pt-50">
						<img src="<?=base_url('assets/img/assist.png')?>">
						<h2 class="subheading"><i class="fas fa-user-headset"></i> Assist</h2>
						<p class="description-p">At Atlanta, we are committed to promptly addressing partner inquiries with transparency and efficiency. We recognize the direct correlation between partner satisfaction and the long-term success of our business. With a dedicated team focused on resolving issues, we strive to deliver exceptional experiences for OEMs, overseas partners, and all clients.</p>
					</div>
				</div>
            </div>
        </div>
		
		<div class="case-study-area">
			<div class="container-fluid p-0">
				<div class="heading-title">
					<h2>Discover Our Range Of Products</h2>
				</div>
				<div class="tabs--container pt-50">
				<div class="tabs js-tabs">
					<div class="tabs--scrollable">
						<button class="tabs__scroller tabs__scroller--left js-action--scroll-left"><i class="fa fa-chevron-left"></i></button>
						<div class="tabs__toggle-group">
							<div class="tabs__toggle tabs__toggle--active">
								<?php
									$img ="<img src='assets/img/trackers.png' alt='Images' />";
								?>
								<?=anchor("trackers",$img)?><br>
								<div class="content">
									<h3><?=anchor("trackers","All Trackers")?></h3>
								</div>
							</div>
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

        <section class="services-area pb-50">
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
							<span>Show More Devices</span>
							<p class="image"><img src="assets/product_category/'.$cats->features_img.'"></p>
							</div>';
							$quot = ["-"," "];
							$val2 = [".","-"];
							$catname = strtolower(str_replace($quot,$val2,$cats->name));
						echo anchor("trackers/{$catname}","$content");
						?>
					</div>
					<?php endforeach; else: endif;?>
				</div>
            </div>
        </section>

        <section class="work-process-area pt-50 pb-70">
            <div class="container">
                <div class="heading-title">
					<h2>What We Strive For</h2>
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
                <div class="row align-items-center justify-content-center" id="counter">
					<div class="col-lg-2 col-md-2"></div>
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
					<div class="col-lg-2 col-md-2"></div>
					<div class="col-md-4" align="center">
						<div class="counter-another-content">
                            <center><i class="fal fa-globe-asia"></i></center>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">27</b>+</h3>
								<span>Export Zones</span>
							</div>
                        </div>
					</div>
					<div class="col-md-4" align="center">
						<div class="counter-another-content">
                            <i class="fal fa-truck-container"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">1</b>M+</h3>
								<span>Devices Delivered</span>
							</div>
                        </div>
					</div>
					<div class="col-md-4" align="center">
						<div class="counter-another-content">
                            <i class="fal fa-award"></i>
							<div class="milestone-counter">
								<h3 class="highlight"><span></span><b class="stat-count">29</b>+</h3>
								<span>Years of Experience</span>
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
						<a href="<?=base_url('assets/brochure/Product Catalogue 2024.pdf')?>" target="_blank" class="catalog_margin default-btn btn-bg-two border-radius-50">Download</a>
					</div>
				</div>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/jsvectormap"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap/dist/maps/world-merc.js"></script>
<script src="<?=base_url('assets/js/map-1.js')?>"></script>
       <?php include("footer.php")?>
		