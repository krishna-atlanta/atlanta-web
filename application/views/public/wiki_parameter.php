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
								<h2 style="text-align: left;">E-101 Parameter List</h2>
							</div>
							<hr>
							<h3>System Parameters</h3>
							<table class="table table-bordered tables">
								<tr>
									<td rowspan="2" style="text-align: center"><strong>Type</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Parameters</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Data Type</strong></td>
									<td colspan="4" style="text-align: center"><strong>Range</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Remarks</strong></td>
								</tr>
								<tr>
									<td style="text-align: center"><strong>Min.</strong></td>
									<td style="text-align: center"><strong>Max.</strong></td>
								</tr>
								<tr>
									<td> Data sending Interval</td>
									<td>IGN ON Interval<br>IGN OFF Interval</td>
									<td>Number</td>
									<td>5 Seconds</td>
									<td>24 Hours</td>
									<td colspan="3">Ignition On Control<br>Ignition Off Control
									</td>
								</tr>
								<tr>
									<td>Interval on Distance</td>
									<td>Distance</td>
									<td>Number</td>
									<td>050 meters</td>
									<td>999 kms</td>
									<td colspan="3">Distance for making data</td>
								</tr>
								<tr>
									<td>Odometer settings</td>
									<td>Distance</td>
									<td>Number</td>
									<td>0</td>
									<td>999999</td>
									<td colspan="3">Vehicle Odometer in Kilometers</td>
								</tr>
								<tr>
									<td>Harsh Event</td>
									<td>Speed<br>Speed<br>Angle</td>
									<td>Number</td>
									<td>1</td>
									<td>25<br>25<br>359</td>
									<td colspan="3">Speed in Km/hr for harsh acceleration<br>Speed in Km/hr for harsh braking<br>Angle in Degrees for rash turning</td>
								</tr>
								<tr>
									<td>Overspeed</td>
									<td>Speed</td>
									<td>Number</td>
									<td>1</td>
									<td>359</td>
									<td colspan="3">Overspeed limit in Km/hr</td>
								</tr>
								<tr>
									<td>Security Password</td>
									<td>Password</td>
									<td>Number</td>
									<td>0000</td>
									<td>9999</td>
									<td colspan="3">Password to be set for SMS & GPRS commands</td>
								</tr>
							</table>
							<br>
							<h3>GPRS Parameters</h3>
							<table class="table table-bordered tables">
								<tr>
									<td rowspan="2" style="text-align: center"><strong>Type</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Parameters</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Data Type</strong></td>
									<td colspan="4" style="text-align: center"><strong>Range</strong></td>
									<td rowspan="2" style="text-align: center"><strong>Remarks</strong></td>
								</tr>
								<tr>
									<td style="text-align: center"><strong>Min.</strong></td>
									<td style="text-align: center"><strong>Max.</strong></td>
								</tr>
								<tr>
									<td>Server Settings</td>
									<td>IP<br>PORT</td>
									<td>Text<br>Number</td>
									<td>0</td>
									<td>50 Characters<br>10 Characters</td>
									<td colspan="3">IP/Domain to send data<br>Server Port to Send Data
									</td>
								</tr>
								<tr>
									<td>APN configuration</td>
									<td>APN<br>Username<br>Password</td>
									<td>Text</td>
									<td>0</td>
									<td>30 Characters<br>25 Characters<br>20 Characters</td>
									<td colspan="3">APN from network operator for GPRS<br>Username for APN<br>Password for APN</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		