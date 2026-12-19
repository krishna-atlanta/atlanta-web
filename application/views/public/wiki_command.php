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
								<h2 style="text-align: left;">E-101 SMS/GPRS Commands List</h2>
							</div>
							<hr>
							<p>The E-101 device is a versatile communication tool designed to receive commands via GPRS (General Packet Radio Service) and SMS (Short Message Service). GPRS enables the device to maintain a continuous internet connection for real-time data transmission and command reception, making it ideal for remote monitoring and control applications. SMS provides a reliable alternative for sending commands when GPRS connectivity is unavailable or limited.<r>
							All commands are case sensitive.<br>
							Difference between SMS & GPRS Commands is that SMS commands do not make use of the internet service and are sent using SMS recharges, but GPRS command are sent using Internet data. Another difference lies in their syntax/architecture. But their working & flow of execution of task is as same as SMS commands’. Clients can make use of the FOTAWEB platform which is an additional feature provided by the company for easy and fast configuration of devices on which these GPRS commands can be sent.</p>
								
							<table class="table table-bordered tables">
								<tr>
									<th>Category</th>
									<th>Command</th>
									<th>Description</th>
									<th>Example</th>
								</tr>
								<tr>
									<td>Server Settings</td>
									<td>#SERVERCHANGE::IP::PORT;</td>
									<td>Point the device to a server with specified IP and port.</td>
									<td>#SERVERCHANGE::196.168.175.12::20000;</td>
								</tr>
								<tr>
									<td rowspan="2">GPRS/APN Settings</td>
									<td>#CONFIG?&lt;password&gt;</td>
									<td>Check the APN configuration of the device. Responds with saved GPRS APN, username, and password.</td>
									<td>#CONFIG?&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>#CONFIG::APN::username::password;</td>
									<td>Configure GPRS account with APN, username, and password provided by network operator.</td>
									<td>#CONFIG::internet::::;&lt;6906&gt;</td>
								</tr>
								<tr>
									<td rowspan="2">Odometer Configuration</td>
									<td>SETODO::12345;&lt;password&gt;</td>
									<td>Calibrate the odometer with the present reading.</td>
									<td>SETODO::12345;&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>SETODO?&lt;password&gt;</td>
									<td>Get the present odometer reading.</td>
									<td>SETODO?&lt;6906&gt;</td>
								</tr>
								<tr>
									<td rowspan="3">Harsh Event Configuration</td>
									<td>HT::HA::HB::angle;</td>
									<td>Sets the threshold angle for harsh turns, braking, and acceleration.</td>
									<td>HT::30::25::15;</td>
								</tr>
								<tr>
									<td>HT?</td>
									<td>Inquires the set angle threshold for harsh events.</td>
									<td>HT?</td>
								</tr>
								<tr>
									<td>HT--;</td>
									<td>Removes the set angle threshold.</td>
									<td>HT--;</td>
								</tr>
								<tr>
									<td rowspan="3">Overspeed Alert</td>
									<td>SPEED?&lt;password&gt;</td>
									<td>Inquires the set speed threshold for overspeeding.</td>
									<td>SPEED?&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>SPEED::--;&lt;password&gt;</td>
									<td>Removes the set speed threshold for <br>overspeeding.</td>
									<td>SPEED::--;&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>SPEED::XXX;&lt;password&gt;</td>
									<td>Sets the speed threshold for overspeeding <br>in KMPH.</td>
									<td>SPEED::100;&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>GMT Shift</td>
									<td>GMT::xxxxx;</td>
									<td>Set the GMT drift value in minutes.</td>
									<td>GMT::330;</td>
								</tr>
								<tr>
									<td>Password Change</td>
									<td>PW::NewPassword;&lt;DefaultPassword&gt;</td>
									<td>Change the default password to a custom one. Password should be a four-digit number.</td>
									<td>PW::1234;&lt;6906&gt;</td>
								</tr>
								<tr>
									<td rowspan="2">Vehicle Immobilizer Settings</td>
									<td>ARM&lt;password&gt;</td>
									<td>Activate ARM mode. Starts monitoring the vehicle and cuts ignition.</td>
									<td>ARM&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>DISARM&lt;password&gt;</td>
									<td>Deactivate ARM mode. Stops monitoring the vehicle and starts ignition.</td>
									<td>DISARM&lt;6906&gt;</td>
								</tr>
								<tr>
									<td rowspan="2">PPI Configuration</td>
									<td>WEBSTART&lt;xxx/H/M/S&gt;&lt;password&gt;</td>
									<td>Start live tracking on the internet. Sends data to the server at specified intervals.</td>
									<td>WEBSTART002M&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>WEBSTART&lt;xxx/H/M/S&gt;,&lt;yyy/H/M/S&gt;&lt;password&gt;</td>
									<td>Start live tracking with different intervals depending on ignition status.</td>
									<td>WEBSTART030S,002M&lt;6906&gt;</td>
								</tr>
								<tr>
									<td rowspan="2">Distance Based Tracking</td>
									<td>DBT&lt;xxxM/K&gt;&lt;password&gt;</td>
									<td>Enable distance-based tracking. Sends data to the server after covering the set distance and on deviation from normal course.</td>
									<td>DBT500M&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>SDBT&lt;password&gt;</td>
									<td>Stop distance and angle-based tracking.</td>
									<td>SDBT&lt;6906&gt;</td>
								</tr>
							</table>
							<br>
							<h3>Check Device Configuration</h3>
							<table class="table table-bordered tables">
								<tr>
									<th>Category</th>
									<th>Command</th>
									<th>Description</th>
									<th>Example</th>
								</tr>
								<tr>
									<td>GPRS Status</td>
									<td>GPRSSTATUS&lt;password&gt;</td>
									<td>Get the complete GPRS status of the device.</td>
									<td>GPRSSTATUS&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>GPS Details</td>
									<td>GETGPS&lt;password&gt;</td>
									<td>Get GPS details. Responds with GPS location link if satellites are reachable.</td>
									<td>GETGPS&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>System Status</td>
									<td>SYSSTATUS&lt;password&gt;</td>
									<td>Check the system status including power, ignition, immobilizer, A/C, door status, odometer, temperature, and battery voltage.</td>
									<td>SYSSTATUS&lt;6906&gt;</td>
								</tr>
								
							</table>
							<br>
							<h3>Memory and Factory Settings</h3>
							<table class="table table-bordered tables">
								<tr>
									<th>Category</th>
									<th>Command</th>
									<th>Description</th>
									<th>Example</th>
								</tr>
								<tr>
									<td>Clear Memory</td>
									<td>FE&lt;password&gt;</td>
									<td>Clears unsent memory data from flash.</td>
									<td>FE&lt;6906&gt;</td>
								</tr>
								<tr>
									<td>Factory Reset</td>
									<td>FR&lt;password&gt;</td>
									<td>Resets the device to factory default values.</td>
									<td>FR&lt;6906&gt;</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		