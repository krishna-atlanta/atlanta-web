<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<div class="about-area about-top-area" style="background: #F4F4F4">
            <div class="container-fluid">
				<div class="row align-items-center">
					<div class="col-md-6" style="padding-left: 0;">
						<img src="<?=base_url('assets/img/career/banner.webp')?>" alt="Career">
					</div>
					<div class="col-md-6" style="padding: 20px 30px 0">
						<div class="heading-title">
							<h2 style="text-align: left;">Ready to Join Us?</h2>
						</div>
						<p align="left">Be a part of our team that&#39;s changing the world, one innovation at a time. Together, we&#39;ll shape the future of Technology – Are you in?</p>
<!--						<img src="<?=base_url('assets/img/career/banner.webp')?>" alt="Atlanta Career">-->
						<div class="actions">
							<a href="#opening" class="btncta normal-cta edit" style="border-color: #1A1A1A; color: #1a1a1a;text-transform: capitalize">
								Explore Career Path
							</a>
						</div>
					</div>
				</div>
            </div>
        </div>
		
		<section class="pt-100 pb-100">
			<div class="container-fluid">
				<div class="row align-items-center justify-content-center">
					<div class="col-md-3">
						<img src="<?=base_url('assets/img/career/atlanta-favicon.webp')?>">
					</div>
					<div class="col-md-1"></div>
					<div class="col-md-5">
						<div class="career_boxx">
							<div class="heading-title">
								<h2 style="text-align: left;">Why Work With Us?</h2>
							</div><br>
							<h4>Innovation at the Core</h4>
							<p>Our commitment to innovation drives us to create cutting-edge products that shape the future of connectivity and location-based services. Join us, and be part of a team that&#39;s pushing the boundaries of technology</p><br>
							<h4>Collaborative Environment</h4>
							<p>We believe in the power of teamwork. Our collaborative environment encourages creativity, fosters open communication, and values each team member&#39;s input. Together, we achieve more and build solutions that make a difference.</p><br>
							<h4>Career Growth and Development</h4>
							<p>Your growth is our priority. We provide continuous learning opportunities through training programs, workshops, and mentorship. We support your professional journey and help you reach your career goals.</p>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		
		<div class="container-fluid pt-50 pb-50" style="background:#F1F1F1">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-8 heading-title"> 
        				<h2 style="text-align: left;">COME, JOIN INDIA'S FASTEST GROWING IOT SOLUTION COMPANY</h2><br>
						<p>At Atlanta Systems, we&#39;re on a mission to shape the future by helping our customers realize their missions and nurturing our people&#39;s dreams. We&#39;re not just a company; we&#39;re a community of passionate individuals driven by a shared purpose: to innovate, to push boundaries, and to solve complex business problems.<br><br>
						We offer more than just a job; we offer a challenging and rewarding experience where every day brings new opportunities for growth and achievement.<br><br>
						Join us in creating a world where possibilities are limitless, and dreams become reality. If you&#39;re ready to make an impact, to unleash your potential, and to be part of something extraordinary, Atlanta Systems is the place for you</p>
					</div>
					<div class="col-md-4">
						<img src="<?=base_url('assets/img/career/career-image.webp')?>" style="width: 100%;" alt="why you join with us">
					</div>
				</div>
			</div>
		</div>
		
		<div class="container-fluid pt-50 pb-50" id="opening">
			<div class="container">
				<div class="row">
					<div class="col-md-12 heading-title"> 
        				<h2 align="center">Job <span>Openings</span></h2>
					</div>
				</div>
				<br>
				<div class="row">
					<link rel="stylesheet" href="https://static.zohocdn.com/recruit/embed_careers_site/css/v1.1/embed_jobs.css" type="text/css">
<div class="embed_jobs_head embed_jobs_with_style_3">
<div class="embed_jobs_head2">
<div class="embed_jobs_head3">
<div id="rec_job_listing_div"> </div>
<script type="text/javascript" src="https://static.zohocdn.com/recruit/embed_careers_site/javascript/v1.1/embed_jobs.js"></script>
<script type="text/javascript">
rec_embed_js.load({
widget_id:"rec_job_listing_div",
page_name:"Careers",
source:"CareerSite",
site:"https://atlantasys.zohorecruit.com",
brand_color:"#6875E2",
empty_job_msg:"No current Openings"
});
</script>
</div>
</div>
</div>
					<div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
						<table class="table table-striped career_table">
							<?php if(count($careers)):
									foreach($careers as $job):
							?>
							<tr>
								<td class="job_position align-middle"><?=$job->job_position?></td>
								<td class="align-middle"><i class="fas fa-map-marker-alt"></i> <?=$job->location?></td>
								<td class="align-middle"><?=anchor("detail/career-detail/{$job->id}","APPLY NOW",["class"=>"career-btn"])?></td>
							</tr>
							<?php endforeach; else:?>
							<tr>
								<td colspan="2"><h4 style="font-weight: 700" align="center">Sorry! There is no any vaccancy. Check again later</h4></td>
							</tr>
							<?php endif;?>
						</table>
					</div>	
				</div>
			</div>
		</div>

       <?php include("footer.php")?>
		