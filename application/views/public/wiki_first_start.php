<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>
		<?php include("wiki_nav.php")?>
		<div class="about-area pt-10 pb-50">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h3 class="wiki_h3">E-101 First Start</h3>
						<hr>
						<p>1. <?=anchor("wiki_sim","How to insert Micro-SIM card");?></p>
						<p>2. <?=anchor("wiki_pinout","Pinout");?></p>
						<p>3. <?=anchor("wiki_quick_guide","Quick Start Guide");?></p>
						<p>3. <?=anchor("wiki_atlanta_configurator","Configuration Procedures");?></p>
						<p>3. <?=anchor("wiki_sms","Quick SMS Configuration Guide");?></p>
						<p>4. <?=anchor("wiki_mounting","Mounting Recommendations");?></p>			
						<p>5. <?=anchor("wiki_installation","Installation Photos");?></p>
						<p>6. <?=anchor("wiki_safety","Safety Information");?></p>
						<hr>
						<p>Category: <?=anchor("","Essential Tracking Device");?><br>
							External Link: <?=anchor("","http://[::1]/new-atl/product/e-101");?>
						</p>
						<hr>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		