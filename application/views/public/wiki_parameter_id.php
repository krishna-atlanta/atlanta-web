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
						<h3 class="wiki_h3">E-101 Atlanta Data Sending Parameters ID</h3>
						<hr>
						<p>1. <?=anchor("wiki_data_sending_parameters#1","Permanent I/O elements");?></p>
						<p>2. <?=anchor("wiki_data_sending_parameters#2","Eventual I/O elements");?></p>
						<p>3. <?=anchor("wiki_data_sending_parameters#3","OBD Elements");?></p>
						<p>3. <?=anchor("wiki_data_sending_parameters#4","OBD OEM Elements");?></p>
						<p>3. <?=anchor("wiki_data_sending_parameters#5","BLE Sensors I/O Elements");?></p>
						<p>3. <?=anchor("wiki_data_sending_parameters#6","CAN Adapters ELements");?></p>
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
		