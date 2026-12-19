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
							<div class="heading-title" id="1">
								<h2 style="text-align: left;">E-101 Atlanta Configurator Tool</h2>
								<p>This Section is an explanation of the configuration of the device using the ATLANTA CONFURATION tool. When device comes out of the production, it is installed with the factory settings. But ATLANTA gives the option of changing the configuration of the device to its valuable Clients and Customers. With the help of ATLANTA Configuration tool, one can change the configuration according to their needs. The process for changing the configuration is as follows:</p>
								<br>
								<h3 id="2">I) Driver Installation Process</h3>
								<ol>
									<li><a href="#">Please download COM Port Drivers</a>.</li>
									<li>Open the downloaded zip file.</li>
									<li>Extract the Zip file and open the extracted folder.</li>
									<li>Locate the <strong>silabser.inf</strong> file &amp; right click on the file.</li>
									<li>Click <strong>install</strong> in driver installation window.</li>
									<li>You will get a confirmation prompt window saying <strong>“The Operation Completed Successfully”</strong>.</li>
								</ol>
								<br>
								<h3 id="3">II) Installation of Atlanta Configurator Tool</h3>
								<ol>
									<li>Download the configurator tool .zip file from <a href="#">here</a>.</li>
									<li>Extract the .zip file and open the folder.</li>
									<li>Locate the setup.exe (Application) file. Open the file by double clicking on it.</li>
									<li>An application install window will open.</li>
									<li>Choose <strong>INSTALL</strong> option in that window.</li>
									<li>The tool will be installed instantly in the system and Configurator tool will be launched.<br>Now you can use Atlanta Configurator Tool.</li>
								</ol>
								<br>
								<h3 id="4">III) Connecting the Device to Your Computer</h3>
								<p style="line-height:2"><strong>1. Power Up the Device:</strong><br>- Insert SIM & Switch on the device<br>- Connect the E-101 device to a DC power supply with a voltage range of 8-36 V using the provided power cable.<br>
								- Ensure that the LED indicators on the device start blinking, confirming that the device is powered up. Refer to the E-101 LED Status guide for more details.</p>
								<p style="line-height:2"><strong>2. Connect the Device:</strong><br>- Use the custom programming/configuration cable to connect the E-101 device to your computer.<br>- You may need to install USB drivers to establish a proper connection. Refer to the “<strong>Driver Installation Process</strong>” guide for instructions.<br>
								- Ensure that the LED indicators on the device start blinking, confirming that the device is powered up. Refer to the E-101 LED Status guide for more details.</p>
								<p style="line-height:2"><strong>3. Ready for Use:</strong><br>- Once the device is connected and the drivers are installed, you are ready to use the E-101 device with your computer.</p>


								<br>
								<h5>IV) Configuration Installation</h5>
								<p style="line-height: 2">Initially, the E-101 device is set with default factory settings. To customize these settings to meet your specific needs, you will need to use the ATLANTA Configurator software.</p>

								<h6>Configuration Process</h6>
								<p style="line-height: 2"><strong>1. Obtain the Configurator Tool:</strong><br>Download the latest version of the E-101 Configurator software from the provided link. This tool is compatible with Microsoft Windows operating systems and requires the MS .NET Framework. Ensure that you have the correct version of the .NET Framework installed on your system.</p>
								<br>
								<p style="line-height: 2"><strong>2. MS .NET Framework Requirements:</strong></p>
								<table class="table table-bordered tables">
									<tr>
										<td><strong>Operating system</strong></td>
										<td><strong>MS .NET Framework version</strong></td>
										<td><strong>Version</strong></td>
										<td><strong>Link</strong></td>
									</tr>
									<tr>
										<td>Windows 8<br>Windows 10<br>Windows 11</td>
										<td>MS .NET Framework 4.0 &amp; above</td>
										<td>32 &amp; 64 bit</td>
										<td><a href="https://dotnet.microsoft.com/en-us/download/dotnet-framework/net462" target="_blank">.NET Framework</a></td>
									</tr>
								</table>
								<br>
								<img src="<?=base_url('assets/wiki/configurator.jpg')?>" alt="">
								<br><br>
								<p style="line-height: 2"><strong>3. Launch the Configurator Tool:</strong><br>Open the ATLANTA Configurator software. Begin the configuration process by clicking the <strong>“Get Port”</strong> button to identify and select the correct COM Port.</p>
								<br>
								<p style="line-height: 2"><strong>4. Configure Device Settings:</strong><br>After establishing a connection with the Configurator tool, you can adjust various settings according to your preferences. These include, but are not limited to, Server IP and Port Number, Web Start A &amp; B, Sleep Time, and other parameters. For detailed information on these settings, refer to the configuration guide.</p>
								<br>
								<p style="line-height: 2"><strong>5. Save and Upload Configuration:</strong><br>Once you have made the necessary adjustments, you can upload the new configurations to the device by clicking the <strong>“SEND CONFIGURATION”</strong> button. You can also save the configuration file for future use by clicking the <strong>“SAVE CONFIGURATION”</strong> button. The main functionalities of the tool are as follows:</p>
								<p>
									1. <strong>Load Configuration</strong> – loads configuration from the PC from an already saved file.<br>
									2. <strong>Save Configuration</strong> – saves configuration to the PC.<br>
									3. <strong>Send Configuration</strong> – Uploads configuration to the device.<br>
									4. <strong>Get Port</strong> – Check on which the PORT the device is connected<br>
									5. <strong>Connect &amp; Disconnect</strong> – Used to connect and disconnect the device to the configuration tool via COM Ports.<br>
									6. <strong>Reset</strong> – Deletes all the recently entered configuration in the tool.
								</p>
								<br>
								<p style="line-height: 2"><strong>6. Important Configuration Sections:</strong><br>The most important sections of the configurator tool include Server IP and GPRS settings. These settings allow you to configure the server address and APN (Access Point Name) for the device.</p>
								<br>
								<p style="line-height: 2"><strong>The ATLANTA Configurator tool also supports the creation of “Update Configuration” files for the FOTAWEB portal. This feature enables you to update multiple devices simultaneously with a single click, leveraging OTA (Over-the-Air) technology. This wireless updating method eliminates the need for manual connections to each device, saving both time and resources. Access the FOTAWEB portal through the provided link to utilize this feature.</strong></p>
								<br>
								
								<h5 id="5">V) Steps to Use the software:</h5>
								<ul>
									<li>Open the software from start menu or from installed location.</li>
									<li>Once software is running connect the device to PC using USB cable to Configuration cable.</li>
									<li>Power on the device.</li>
									<li>Fill in the required parameters like server IP and Port. If a parameter is not relevant or you don’t want to configure that parameter then leave that parameter text box blank.</li>
									<li>Once all the required parameters are filled then click on <strong>Get Port</strong> button.</li>
									<li>Now from the drop down list choose the appropriate COM Port created by your device.</li>
									<li>Now Click <strong>Connect</strong> button. It should pop up a message indicating that device is connected properly. Click OK on that pop up window.</li>
									<li>Now once the parameters filled into appropriate text fields then click on <strong>Send Configuration</strong> button.</li>
									<li>Now device should be configured with the parameters and a pop up window will appear as below indicating that Parameters Set Successfully.</li>
								</ul>
								<br>
								<h5 id="6">VI) Description of Parameters:</h5>
								<p>Descriptions of parameters used in the GUI application are as follows</p>
								<ol>
									<li><strong>SERVER IP*:-</strong>This parameter is used to set server IP and It should have maximum 15 character string.<br><strong>For example:-</strong> 49.50.68.155</li>
									<li><strong>PORT NO*:-</strong>This parameter is used the device to set Port No. It should be of maximum 5 digit length.<br><strong>For example:-</strong> 34000</li>
									<li><strong>PROTOCOL*:-</strong> This parameter is used to set the Protocol (0 or 1) for device.</li>
									<li><strong>WEB START A*:-</strong> This parameter is used to set the active web tracking interval. It should be maximum 3 digit length .To stop the active web tracking interval it should be set at 000.<br><strong>For example:-</strong>Web Start A:-XXXS/M/H Active<br>
									• xxx means digits from 000-999<br>
									• D means DAYS (the system will accept from 1 to 365 days, it will reject less than 1 day or more than 365 days<br>
									• H means HOURS (the system will accept from 1 to 24 hours, it will reject less than 1 hour or more than 24 hours)<br>
									• M means MINUTES (the system will accept from 1 to 60 minutes, it will reject less than 1 minute or more than 60 minutes)<br>
									• S means SECONDS(the system will only accept WEBSTART030S, it will reject any other value)
									</li>
									<li><strong>WEB START 2 P:</strong>This parameter is used to set the Inactive tracking interval or switching purpose.It should be of maximum 3 digits.<br>Web Start2 P:-XXXS/M/H 0/1/2 P 0-NS,1-MS,2IS<br>
									• xxx means digits from 000-999<br>
									• D means DAYS (the system will accept from 1 to 365 days, it will reject less than 1 day or more than 365 days<br>
									• H means HOURS (the system will accept from 1 to 24 hours, it will reject less than 1 hour or more than 24 hours)<br>
									• M means MINUTES (the system will accept from 1 to 60 minutes, it will reject less than 1 minute or more than 60 minutes)<br>
									• S means SECONDS (the system will only accept WEBSTART030S, it will reject any other value)<br>
									• 0 means No Switching<br>
									• 1 means Main Power Base Switching<br>
									• 2 means Ignition Base Sense<br>
										<strong>For example:-</strong>030S2, in this field set the in active interval as 030 seconds and switching would be enabled based on IGNITION ON/OFF
									</li>
									<li><strong>SMS LIMIT:-</strong> It will set the number of SMS send by tracker for one month. It should have maximum length 4 digits. To stop SMS Limit it should be set on 0000</li>
									<li><strong>SLEEP TIME:-</strong> To set the sleep interval and enable sleep mode. It should have maximum length 5 digits. Set the interval 00000 to disable the sleep mode</li>
									<li><strong>GMT SHIFT:-</strong> To add your local time in device, add the shift value in seconds in this field. It should have maximum length 5 digits. To set the device on GMT and value as 0000.</li>
									<li><strong>PASSWORD*:-</strong> This command is used to set the password in device.It should be maximum length 4 digits.<br>Default password is 6906. If you don’t want to change this, leave the field blank</li>
									<li><strong>LOC FETECH:-</strong> This parameter is used to set the location fetch.<br>
										• 0 means to set the disable location fetching property<br>
										• 1 means to set the enable location fetching property
									</li>
									<li><strong>TRAC TYPE:-</strong> This parameter is used to set the Tracking type of the device. Normal mode is continuous tracking, where the device is always connected to server.<br>
										• 0 means to set the device slow tracking interval, it is acknowledgment based tracking<br>
										• 1 means to set the device fast tracking interval, here the device will close connection after sending every packet
									</li>
									<li><strong>ODOMETER*:-</strong> This command is used to set the odometer value using configuration software. The value must be set in between 0.00 to 999999.00</li>
									<li><strong>AUTO CONFIGURE:-</strong> It is used to set the auto configure mode in the device, where the device will set the APN automatically for major network operators like IDEA, AIRTEL, AIRCEL, VODAFONE etc….<br>
										• 0 means to set the disable auto configuration property<br>
										• 1 means to set the enable auto configuration property
									</li>
									<li><strong>APN*:-</strong> (APN means Access Point Name)which is used to set to GPRS gateway provided by network operator. It should be maximum length 24 characters. It will be different for different operators.
									</li>
									<li><strong>USERNAME*:-</strong> It is used to set GPRS account, username is provided by your network operator or else leave it blank.It should be of maximum length 24 characters. It will be different for different operators.
									</li>
									<li><strong>PASSWORD*:-</strong> It is used to set GPRS account, password is provided by your by network operator or else leave it blank. It should be of maximum length 24 characters. It will be different for different operators.
									</li>
									<li><strong>PNS1,PNS2,PNS3orPNS4:-</strong> PNS means (personal number stored) This command is used to set the controlling no to the device.<br>For example:- PNS1:- ++91XXXXXXXXXX(To set the enable with alert)<br>PNS2:- -+91XXXXXXXXXXTo set the disable with alert)
									</li>
									<li><strong>TRAC START:-</strong> This command is used to start SMS based tracking of vehicle. To stop the tracking of vehicle it should be set to 000M.<br>
										For example:- Trac START:-XXXM/H/D<br>
										• D means DAYS (the system will accept from 1 to 365 days, it will reject less than 1 day or more than 365 days<br>
										• H means HOURS (the system will accept from 1 to 24 hours, it will reject less than 1 hour or more than 24 hours)<br>
										• M means MINUTES (the system will accept from 1 to 60 minutes, it will reject less than 1 minute or more than 60 minutes)
									</li>
									<li><strong>SYS START:-</strong> This command is used to store a mobile number to the device, for getting SMS alerts from device.<br>+91XXXXXXXX --this command will add number 91XXXXXXXX , now the device will send alert on this number<br>-91XXXXXXXX --this command will remove the number 91XXXXXXXX for device
									</li>
									<li><strong>DIST TRACK*:-</strong> This command is used to set the distance for distance based tracking in the device.<br>
									• K means kilometer (to set the value in kilometers i.e 001K it means the device distance tracking at 1 kilometer)<br>
									• M means meter (to set the value in meter i.e 001M it means the device distance tracking at 1 meter)
									</li>
									<li><strong>MCAD:-</strong> MCAD means missed call ARM-DISARM.It is used to set ARM-DISARM property through miss call.<br>
										• 0 means to set the disable missed call ARM-DISARM property<br>
										• 1 means to set the enable missed call ARM-DISARM property.
									</li>
									<li><strong>COMMON ALERT:-</strong> It is used to enable or disable the common alert to the device.<br>
										• 0 means to set the disable missed call Common alert property<br>
										• 1 means to set the enable missed call Common alert property.
									</li>
									<li><strong>IGN.ALERT:-</strong> This command is used to enable or disable the ignition alert to the device.<br>
										• 0 means to set the disable ignition alert property<br>
										• 1 means to set the enable ignition alert property.
									</li>
									<li><strong>SEN.ALERT:-</strong> This command is used to set the sense alert enable or disable to the device.<br>
										• 0 means to set the disable sense alert property<br>
										• 1 means to set the enable sense alert property.
									</li>
									<li><strong>FUEL ALERT:-</strong> This command is used to enable or disable the fuel alert to the device.<br>
										• 0 means to set the disable fuel alert property<br>
										• 1 means to set the enable fuel alert property.
									</li>
									<li><strong>JERK ALERT:-</strong> This command is used to enable or disable JERK alert to the device.<br>
										• 0 means to set the disable JERK alert property<br>
										• 1 means to set the enable JERK alert property.
									</li>
									<li><strong>TOW.ALERT:-</strong> This command is used to enable or disable the TOW alert to the device.<br>
										• 0 means to set the disable TOW.alert property<br>
										• 1 means to set the enable TOW.alert property.
									</li>
									<li><strong>ARM*:-</strong> This command is used to set the ARM mode or DISARM mode to the device.<br>
										• 0 means to set the DISARM MODE activate.<br>
										• 1 means to set the ARM MODE activate.
									</li>
									<li><strong>SPEED ALERT*:-</strong> This command is used to set the Speed alert the device. It should be of maximum length 3 digits.</li>
								</ol>
								<br>
								<h5 id="7">VII) User Define:</h5>
								<ol>
									<li>If you want to configure multiple devices with same parameters then you can save those parameters using Save Configuration button.</li>
									<li>To load those parameters again Click on Load Configuration and navigate to the path where you saved that configuration file and select that file. All the required parameters will get automatically uploaded.</li>
								</ol><br>
								<p><strong>To know the exact COM Port created by your device, follow the below steps.</strong></p>
								<ul>
									<li>Right click on computer icon of desktop in Windows PC and then click Manage.</li>
									<li>It will open a new window with title Computer Management.</li>
									<li>Click Device Manger from left navigation pane.</li>
									<li>Expand the COM Port drop down list.</li>
								</ul>
								<br>
								<img src="<?=base_url('assets/wiki/com_port.png')?>" alt="" style="width: 450px">
								<br>
								<ul>
									<li>The image shows COM 6 as the current device's COM Port, but this can vary depending on the system’s port.</li>
									<li>If no COM Port is created or COM Port is showing any yellow mark then it is indicating an error with the device driver. To overcome this issue make sure that drivers are installed properly and try to reconnect the device.</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		