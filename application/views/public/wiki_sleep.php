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
						<div class="wiki_bx_right">
							<div class="heading-title">
								<h2 style="text-align: left;">E-101 Sleep Mode</h2>
							</div>
							<hr>
							<p>There are 1 sleep mode: GPS Sleep</p>
							<h3>Video Demonstration</h3>
							<iframe width="560" height="315" src="https://www.youtube.com/embed/7UqbP_RTM0w" title="Teltonika FMB power saving modes" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
							<br><br>
							<h3>2. GPS Sleep Mode</h3>
							<p>E-101 is able to go into GPS sleep mode if such mode is enabled.<br>b
							Sleep mode timeout starts counting when the device is in STOP mode. After timeout is reached and all conditions for GPS sleep mode are met, the device goes into sleep mode.<br><br>
							When in sleep mode, E-101 turns the GPS &amp; GSM module off and continues making new periodic records. As a result power usage decreases, in turn saving vehicle battery.<br><br>E-101 will enter GPS sleep mode if ALL of these conditions are met:</p>
							<ul>
								<li>E-101 is configured to work in GPS Sleep mode and sleep timeout is reached;</li>
								<li>Ignition (configured ignition source) is off;</li>
								<li>There are no SMS messages being received.</li>
							</ul>
							<p>E-101 exits GPS sleep mode if ONE of following conditions is true:</p>
							<ul>
								<li>Ignition (configured ignition source) is turned on.</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		