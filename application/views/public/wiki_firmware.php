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
						<h3 class="wiki_h3">E-101 Firmware Errata</h3>
						<hr>
						<p>1. <?=anchor("wiki_firmware_intro#1","Introduction");?></p>
						<p>2. <?=anchor("wiki_firmware_intro#2","Firmware Versioning");?></p>
						<p>3. <?=anchor("wiki_firmware_intro#3","Firmware Versions");?></p>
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
		