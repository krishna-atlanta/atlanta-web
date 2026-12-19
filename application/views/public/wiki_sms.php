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
								<h2 style="text-align: left;">E-101 First Start <i class="fas fa-angle-right"></i> Quick SMS Configuration</h2>
							</div>
							<hr>
							<h3>Quick SMS Configuration Guide</h3>
							<p style="line-height: 2">The default configuration ensures optimal track quality and efficient data usage. Follow these steps to quickly set up your device via SMS commands.</p>
							
							<div style="padding-left: 30px;">
								<h5>A. Commands to Change Device Configuration</h5>
								<p style="line-height: 2">
									<strong>1. To port the device to a SERVER</strong><br>
									- <strong>Command</strong>: #SERVERCHANGE::IP::PORT;<br>
									- <strong>Example</strong>: #SERVERCHANGE::196.168.175.12::20000;<br>
									- <strong>Description</strong>: This command directs the E101 device to connect to the server specified by the given IP address and port number. In the example, the device will be configured to communicate with the server at IP 196.168.175.12 and port 20000.
								</p>
								<p style="line-height: 2">
									<strong>2. To change the APN settings</strong><br>
									- <strong>Command</strong>: #CONFIG::APN::username::password;<br>
									- <strong>Purpose</strong>: Configures your GPRS account settings.<br>
									Details<br>
									- <strong>APN (Access Point Name)</strong>: Used to access the GPRS gateway provided by your network operator.<br>
									- <strong>Username</strong>: Provided by your network operator (leave blank if not required).<br>
									- <strong>Password</strong>: Provided by your network operator (leave blank if not required).<br>
									- <strong>Example</strong>: For the Idea network, the command would be: #CONFIG::internet::::;&lt;6906&gt;<br>
								</p>
								<br>
								<p style="line-height: 2">
									<strong>3. PPI Configuration</strong><br>
									- <strong>Command</strong>: WEBSTART<xxx/H/M/S>&lt;password&gt;<br>
									- <strong>Purpose</strong>: Start live tracking on the internet. Sends data to the server at specified intervals.<br>
									- <strong>Example</strong>:WEBSTART002M<6906><br><br>
									- <strong>Command</strong>: WEBSTART<xxx/H/M/S>,<yyy/H/M/S>&lt;password&gt;<br>
									- <strong>Purpose</strong>: Start live tracking with different intervals depending on ignition status.<br>
									- <strong>Example</strong>:WEBSTART030S,002M<6906>
								</p>
								<br>
								<h5>B. Commands to Check Device Configuration</h5>
								<p style="line-height: 2">
									<strong>1. To Check the GPRS Status</strong><br>
									- <strong>Command</strong>: GPRSSTATUS&lt;6906&gt;<br>
									- <strong>Purpose</strong>: Retrieves the complete status of the device.
								</p>
								<p>Description of the reply is as follows:</p>
								<table class="table table-bordered tables">
									<tr>
										<td><strong>Entries</strong></td>
										<td><strong>Description</strong></td>
										<td><strong>Remark</strong></td>
									</tr>
									<tr>
										<td>CN:</td>
										<td>Current Network</td>
										<td></td>
									</tr>
									<tr>
										<td>DBTON/OFF</td>
										<td>Distance Based Tracking</td>
										<td>Set distance to be shown here with DBTON</td>
									</tr>
									<tr>
										<td>SOFF</td>
										<td>Sleep Status</td>
										<td>SOFF for SLEEPOFF and SON for SLEEPON</td>
									</tr>
									<tr>
										<td>SS</td>
										<td>GSM Signal Strength</td>
										<td>Should be >10 for proper GPRS comm.</td>
									</tr>
									<tr>
										<td>CC</td>
										<td>Current Configuration</td>
										<td>Currently using APN, UN, PWD</td>
									</tr>
									<tr>
										<td>IP</td>
										<td>Server Address</td>
										<td>Currently using Server details (IP,PORT)</td>
									</tr>
									<tr>
										<td>WTI</td>
										<td>Webtracking Interval</td>
										<td>Web Tracking Interval</td>
									</tr>
									<tr>
										<td>ID</td>
										<td>Device ID</td>
										<td>15 Char Device ID (shows only if enabled)</td>
									</tr>
									<tr>
										<td>GPS</td>
										<td>GPS Availability</td>
										<td>A=Available, V=Void</td>
									</tr>
									<tr>
										<td>SF</td>
										<td>Data Sending Fail</td>
										<td>Shows two fields if duel IP enabled</td>
									</tr>
									<tr>
										<td>CF</td>
										<td>Connection fail with server</td>
										<td>Shows two fields if duel IP enabled</td>
									</tr>
									<tr>
										<td>MU</td>
										<td>Internal memory unsent count</td>
										<td>Shows two fields if duel IP enabled</td>
									</tr>
									<tr>
										<td>PD</td>
										<td>PDP deact error</td>
										<td>Network error occurs normally if APN is wrong</td>
									</tr>
									<tr>
										<td>GMS</td>
										<td>GMS Shift</td>
										<td>330 for India</td>
									</tr>
									<tr>
										<td>LHC</td>
										<td>Location hit count per day</td>
										<td>Customized, client specific</td>
									</tr>
									<tr>
										<td>P:X</td>
										<td>Protocol</td>
										<td>0=DIMTS, 1=ATL (Shows two fields if duel IP enabled)</td>
									</tr>
								</table>
								<br>
								<p style="line-height: 2">
									<strong>2. To Get GPS Details</strong><br>
									Send the command `GETGPS&lt;password&gt;` to the E-101 device.<br>
									- If GPS satellites are unreachable: You will receive the message &quot;GPS NOT FOUND.&quot;<br>
									- If GPS satellites are reachable: You will receive a web link to view the location on a map.<br><br>
									Additionally, you will receive the following information:<br>
									- Speed: Indicates the speed of the vehicle in KPH.<br>
									- Date: The date of the recorded data.<br>
									- Time: The time of the recorded data in IST.<br><br>
									To view the exact location on Google Maps, enter the latitude and longitude coordinates separated by a comma (,) in the search bar at [www.maps.google.com](http://www.maps.google.com). This will show the precise location on the map.
								</p>
								<br>
								<p style="line-height: 2">
									<strong>3.To Check the Status of the System</strong><br>
									Command: SYSSTATUS&lt;6906&gt;<br>
									Response: This command provides important system statuses, including:<br>
									- Main power status<br>
									- Ignition status<br>
									- Immobilizer status<br>
									- A/C status<br>
									- Door <br>
									- Reserved low sense input<br>
									- Odometer (KM)<br>
									- Onboard temperature<br>
									- Internal battery voltage<br><br>
									
									Description of the reply is as follows:
								</p>
								<table class="table table-bordered tables">
									<tr>
										<td>Main Power Status</td>
										<td>MPON</td>
										<td>MPOFF</td>
									</tr>
									<tr>
										<td>Ignition Status</td>
										<td>IGNON</td>
										<td>IGNOFF</td>
									</tr>
									<tr>
										<td>Immobilizer Status</td>
										<td>ARM</td>
										<td>DISARM</td>
									</tr>
									<tr>
										<td>A/C Status</td>
										<td>A/C ON</td>
										<td>A/C OFF</td>
									</tr>
									<tr>
										<td>Door Status</td>
										<td>DOOR OPEN</td>
										<td>DOOR CLOSED</td>
									</tr>
									<tr>
										<td>Reserved low sense input</td>
										<td>LS LOW(R)</td>
										<td>LS HIGH</td>
									</tr>
									<tr>
										<td>No Meaning</td>
										<td>DBON</td>
										<td></td>
									</tr>
									<tr>
										<td>Reserved Field</td>
										<td>DIPOFF</td>
										<td></td>
									</tr>
									<tr>
										<td>Odometer(KM)</td>
										<td>0.00</td>
										<td></td>
									</tr>
									<tr>
										<td>On Board Temp.</td>
										<td>25.6</td>
										<td></td>
									</tr>
									<tr>
										<td>Battery Voltage (Internal)</td>
										<td>4.0</td>
										<td></td>
									</tr>
								</table>
								<br>
								<h5>C. FE<6906>:</h5>
								<p style="line-height: 2">This Command is used to clear the unsent memory data from flash.</p>
								<br>
								<h5>D. FR<6906>:</h5>
								<p style="line-height: 2">This Command is used to set factory default values. After this, all the user configured settings will be erased and factory fitted values will be implemented.</p>
								<br>
									
								<h5>E. Default Configuration Settings</h5>
								<p style="line-height: 2">
									<strong>1. Movement and Ignition Detection</strong><br>
									- Movement Detection: The device detects vehicle movement using the accelerometer.<br>
									- Ignition Detection: The ignition is detected by the vehicle&#39;s power voltage, which should range between 8 and 36 volts.
								</p>
								<br>
								<p style="line-height: 2">
									<strong>2. Device Recording on Movement</strong><br>
									- Recording Conditions: When the vehicle covers a distance of at least 50 meters while in idle mode, the device will begin tracking the movement of the vehicle.<br>
									- Stop Detection: The device will mark the vehicle as stopped if it remains stationary for one continuous minute.
								</p>
								<br>
								<p style="line-height: 2">
									<strong>3. Device Recording on Stop</strong><br>
									- Recording Conditions: If the vehicle remains stationary for one continuous minute, the device will mark it as stopped.(Speed 0kmph and no signal from motion sensors/accelerometer)
								</p>
								<br>
								<p style="line-height: 2">
									<strong>4. Sending Records to Server</strong><br>
									- Data Transmission: Once a record is made, it is sent to the server according to the default settings. Data can be sent based on specific criteria such as set time intervals, alerts, angle changes, and distance traveled.
								</p>
								<br>
								<p style="line-height: 2">
									<strong>5. Synchronization and Updates</strong><br>
									After a successful SMS configuration, the E-101 device will synchronize its time and update the records to the configured server. Users can modify time intervals and default I/O elements using the Atlanta Configurator tool or additional SMS commands. This ensures that the device remains accurate and up-to-date, providing reliable data for monitoring vehicle movement and status.
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		