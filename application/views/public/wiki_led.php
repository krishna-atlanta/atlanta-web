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
								<h2 style="text-align: left;">E-101 LED Behaviour Description</h2>
							</div>
							<hr>
							<p>The E-101 device is equipped with a series of LED indicators that provide vital information about its operational status. Understanding these indicators is essential for effective monitoring and troubleshooting. Below is a detailed explanation of the LED statuses related to charging, network registration, and GPS lock:</p>
							OR
							<p>Understanding the LED status indicators on E-101 device is crucial for monitoring its performance and connectivity. The E-101 device features three primary LEDs, each signifying different operational states: charging status, GSM network registration, and GPS lock. By interpreting these LEDs, users can quickly ascertain the current status of their device, ensuring it is functioning correctly and optimally connected.</p>
							<h3>LED Indications</h3>
							<table class="table table-bordered tables">
								<tr>
									<td align="center"><strong>LED Indicator</strong></td>
									<td align="center"><strong>Color</strong></td>
									<td align="center"><strong>Status Description</strong></td>
									<td align="center"><strong>LED Behavior</strong></td>
									<td align="center"><strong>Explanation</strong></td>
								</tr>
								<tr>
									<td rowspan="2">Charging</td>
									<td rowspan="2">Red &amp; Green</td>
									<td rowspan="2">Indicates the charging status of the device</td>
									<td>Red ON: Device is charging.</td>
									<td>When the red LED is illuminated, the device is currently in the process of charging.</td>
								</tr>
								<tr>
									<td>Green ON: Device is fully charged</td>
									<td>When the green LED is illuminated, the device has been fully charged.</td>
								</tr>
								<tr>
									<td rowspan="3">GSM</td>
									<td rowspan="3">Green</td>
									<td rowspan="3">Indicates the network registration status</td>
									<td>OFF: The device is off or the switch is off.</td>
									<td>The device is powered off, or the switch is turned off.</td>
								</tr>
								<tr>
									<td>ON: Out of network coverage area.</td>
									<td>The device is turned on but not within range of a network.</td>
								</tr>
								<tr>
									<td>Blinking every second: In network.</td>
									<td>The device is successfully registered and connected to a network.</td>
								</tr>
								<tr>
									<td rowspan="2">GPS</td>
									<td rowspan="2">Blue</td>
									<td rowspan="2">Indicates the GPS lock status</td>
									<td>OFF: GPS not fixed</td>
									<td>The device is unable to establish a GPS fix.</td>
								</tr>
								<tr>
									<td>Blinking every second: GPS fix</td>
									<td>The device has successfully obtained a GPS fix and is tracking accurately.</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		