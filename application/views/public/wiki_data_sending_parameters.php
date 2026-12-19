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
								<h2 style="text-align: left;" id="1">E-101 Atlanta Data Sending Parameters ID</h2>
								<hr>
								<p>Document updated according firmware ATL.Ver.03.29.00 and newer.<br>
									ATL AVL ID's consist of these parameters groups:</p>
								<br>
								<h3 id="1">Permanent I/O Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>239</td>
										<td>Ignition</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>1</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – Ignition Off<br>
											1 – Ignition On</td>
										<td>E-101, LC-100, TC-100</td>
									</tr>
									<tr>
										<td>240</td>
										<td>Movement</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>1</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – Movement Off<br>
											1 – Movement On</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>80</td>
										<td>Data Mode</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>5</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – Home On Stop<br>
											1 – Home On Moving<br>
											2 – Roaming On Stop<br>
											3 – Roaming On Moving<br>
											4 – Unknown On Stop<br>
											5 – Unknown On Moving</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
								</table>
								<br>
								<h3 id="2">Eventual I/O Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>155</td>
										<td>Geofence zone 01</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>3</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – target left zone<br>
											1 – target entered zone<br>
											2 – over speeding end<br>
											3 – over speeding start</td>
										<td>E-101, LC-100, TC-100</td>
									</tr>
									<tr>
										<td>156</td>
										<td>Geofence zone 02</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>3</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – target left zone<br>
											1 – target entered zone<br>
											2 – over speeding end<br>
											3 – over speeding start</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>157</td>
										<td>Geofence zone 03</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>3</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – target left zone<br>
											1 – target entered zone<br>
											2 – over speeding end<br>
											3 – over speeding start</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
								</table>
								<br>
								<h3 id="3">OBD Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>256</td>
										<td>VIN</td>
										<td>17</td>
										<td>ASCII</td>
										<td>0</td>
										<td>0xff</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">VIN number</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>30</td>
										<td>Number of DTC</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>255</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">Number of DTC</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>31</td>
										<td>Engine Load</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>100</td>
										<td>-</td>
										<td>%</td>
										<td class="tab_des">Calculated engine load value</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>32</td>
										<td>Coolant Temperature</td>
										<td>1</td>
										<td>Signed</td>
										<td>-128</td>
										<td>127</td>
										<td>-</td>
										<td>°C</td>
										<td class="tab_des">Engine coolant temperature</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
								</table>
								<br>
								<h3 id="4">OBD OEM Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>389</td>
										<td>OBD OEM Total Mileage</td>
										<td>4</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>0xffffffff</td>
										<td>-</td>
										<td>KM</td>
										<td class="tab_des">Total mileage received by requesting vehicle specific PID</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>390</td>
										<td>OBD OEM Fuel Level</td>
										<td>4</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>0xffffffff</td>
										<td>0.1</td>
										<td>l</td>
										<td class="tab_des">Fuel level in litres received by requesting vehicle specific PID</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>402</td>
										<td>OEM Distance Until Service</td>
										<td>4</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>0xffffffff</td>
										<td>-</td>
										<td>km</td>
										<td class="tab_des">Distance till next service received by requesting vehicle specific PID</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>410</td>
										<td>OEM Battery charge state</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>1</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">0 – Not charging<br>1 – Charging</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
								</table>
								<br>
								<h3 id="5">BLE Sensors I/O Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>385</td>
										<td>Beacon</td>
										<td>Variable</td>
										<td>HEX</td>
										<td>0</td>
										<td>1024</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">List of Beacon IDs</td>
										<td>EL-100,EL-400,L-400,EL-440</td>
									</tr>
									<tr>
										<td>548</td>
										<td>Advanced BLE Beacon data</td>
										<td>1024</td>
										<td>HEX</td>
										<td>0</td>
										<td>1024</td>
										<td>-</td>
										<td>-</td>
										<td class="tab_des">List of Beacon Ids and their data when advanced Beacon mode is selected</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>25</td>
										<td>BLE Temperature #1</td>
										<td>2</td>
										<td>Signed</td>
										<td>-4000</td>
										<td>12500</td>
										<td>0.01*</td>
										<td>°C</td>
										<td class="tab_des">Degrees ( °C ), -40 - +125;<br>
											Error codes:<br>
											4000 - abnormal sensor state<br>
											3000 - sensor not found<br>
											2000 - failed sensor data parsing<br>
											From firmware version 03.28.00 and up:<br>
											32767 - sensor not found<br>
											32766 - failed sensor data parsing<br>
											32765 - abnormal sensor state</td>
										<td>EL-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>26</td>
										<td>BLE Temperature #2</td>
										<td>2</td>
										<td>Signed</td>
										<td>-4000</td>
										<td>12500</td>
										<td>0.01*</td>
										<td>°C</td>
										<td class="tab_des">Degrees ( °C ), -40 - +125;<br>
											Error codes:<br>
											4000 - abnormal sensor state<br>
											3000 - sensor not found<br>
											2000 - failed sensor data parsing<br>
											From firmware version 03.28.00 and up:<br>
											32767 - sensor not found<br>
											32766 - failed sensor data parsing<br>
											32765 - abnormal sensor state</td>
										<td>EL-100, G-100, G-400, L-100, L-400</td>
									</tr>
								</table>
								<br>
								<h3 id="6">CAN Adapters I/O Elements</h3>
								<table class="table table-bordered">
									<tr>
										<td rowspan="2" style="font-weight:600">Property ID In AVL Packet</td>
										<td rowspan="2" style="font-weight:600">Property Name</td>
										<td rowspan="2" style="font-weight:600">Bytes</td>
										<td rowspan="2" style="font-weight:600">Type</td>
										<td colspan="2" style="font-weight:600">Value Range</td>
										<td rowspan="2" style="font-weight:600">Multiplier</td>
										<td rowspan="2" style="font-weight:600">Units</td>
										<td rowspan="2" style="font-weight:600">Description</td>
										<td rowspan="2" style="font-weight:600">HW Support</td>
									</tr>
									<tr>
										<td style="font-weight:600">Min</td>
										<td style="font-weight:600">Max</td>
									</tr>
									<tr>
										<td>81</td>
										<td>Vehicle Speed</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>255</td>
										<td>-</td>
										<td>km/h</td>
										<td class="tab_des">Vehicle Speed</td>
										<td>EL-100,EL-400,L-400,EL-440</td>
									</tr>
									<tr>
										<td>82</td>
										<td>Accelerator Pedal Position</td>
										<td>1</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>102</td>
										<td>-</td>
										<td>%</td>
										<td class="tab_des">Value in percentages</td>
										<td>LC-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>83</td>
										<td>Fuel Consumed</td>
										<td>4</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>2147483647</td>
										<td>0.1</td>
										<td>l</td>
										<td class="tab_des">Value in liters</td>
										<td>EL-100, G-100, G-400, L-100, L-400</td>
									</tr>
									<tr>
										<td>84</td>
										<td>Fuel Level</td>
										<td>2</td>
										<td>Unsigned</td>
										<td>0</td>
										<td>65535</td>
										<td>0.1</td>
										<td>l</td>
										<td class="tab_des">Value in liters</td>
										<td>FL-100, FL-400, TC-100</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		