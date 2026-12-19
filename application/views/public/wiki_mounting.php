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
								<h2 style="text-align: left;">E-101 First Start <i class="fas fa-angle-right"></i> Mounting Recommendations</h2>
							</div>
							<hr>
							<h5>1. Connecting Wires</h5>
							<p style="line-height: 2">
								- <strong>Secure Placement</strong>: Ensure that wires are securely fastened to stable, immovable parts of the vehicle. This prevents them from becoming loose or moving around, which could cause damage or malfunction.<br>
								- <strong>Avoid Heat and Movement</strong>: Keep wires away from sources of heat and moving components within the vehicle. Heat can degrade insulation and cause electrical issues, while movement can lead to wear and eventual failure of the wires.<br>
								- <strong>Insulation Protection</strong>: It&#39;s crucial that wires have proper insulation throughout their length. If any factory-provided insulation is removed during installation, replace it with suitable insulation material to prevent electrical shorts or other hazards.<br>
								- <strong>Environmental Protection</strong>: If wires are installed in exterior locations or areas prone to heat, humidity, or dirt, additional protective measures should be taken. This includes ensuring the wires are well-isolated and securely fastened to prevent exposure to elements that could compromise their integrity.
							</p>
							<br>
							<h5>2. Connecting Power Source</h5>
							<p style="line-height: 2">
								- <strong>Power Retention During Sleep Mode</strong>: After the car&#39;s computer enters sleep mode, certain circuits may still have power for a period (typically 5 to 30 minutes). This residual power can affect how devices connected to the car&#39;s electrical system operate and should be considered during installation.<br>
								- <strong>Voltage Stability</strong>: Always measure the voltage after connecting devices to ensure it remains stable and within safe operating limits. Fluctuations in voltage can affect the performance and longevity of connected electrical components.<br>
								- <strong>Fuse Box Connection</strong>: It&#39;s recommended to connect devices to the main power cable within the fuse box. This ensures a reliable and regulated power supply, as the fuse box manages electrical distribution and rotection throughout the vehicle.
							</p>
							<br>
							<h5>3. Connecting Ignition Wire</h5>
							<p style="line-height: 2">
								- <strong>Verification of Ignition Wire</strong>: Verify that the wire chosen for ignition connection maintains power consistently, especially after starting the engine. This ensures that connected devices receive power only when the ignition is on, preventing drain on the battery during engine off periods.<br>
								- <strong>Differentiating from ACC Wire</strong>: An ignition wire differs from an accessory (ACC) wire, which typically powers vehicle electronics in the first key position without starting the engine. Carefully identify and use the correct wire to ensure devices operate as intended.<br>
								- <strong>Power Availability Check</strong>: Confirm that power remains available on the ignition wire even when other vehicle accessories are turned off. This ensures uninterrupted operation of connected devices without relying on transient power sources.
							</p>
							<br>
							<h5>4. Connecting Ground Wire</h5>
							<p>- <strong>Proper Grounding Location</strong>: Connect the ground wire securely to the vehicle frame or to metal components directly fixed to the frame. The vehicle frame serves as a reliable ground point, ensuring stable electrical grounding for connected devices.<br>
							- <strong>Bolting and Loop Connection</strong>: When attaching the ground wire with a bolt, ensure that the loop at the end of the wire securely fastens to the designated grounding point. This prevents loose connections that could lead to electrical instability or malfunction.<br>
							- <strong>Surface Preparation</strong>: To enhance conductivity and ensure a solid ground connection, remove any paint or coatings from the contact area where the ground wire attaches to the vehicle frame. This improves the electrical contact and reduces the risk of poor grounding affecting device performance.</p>
							<br>
							<center><img src="<?=base_url('assets/wiki/relay.png')?>" alt="" style="width: 600px"></center><br>
							<h6>Relay Wiring Diagram Explanation</h6>
							<p style="line-height: 2">
								To properly connect the relay for your device, follow these detailed instructions:<br>
								<strong>1. Pin 85</strong><br>
								Connect the wire on pin 85 pin with the power source. Ensure that the power supply voltage matches the voltage requirements of your vehicle.<br><br>
								
								<strong>2. Pin 87A (Normally Closed) and Pin 30 (Common Connection)</strong><br>
								- Pin 30: You need to cut the vehicle’s ignition wire and connect one end to Pin 87A and connect ignition sense wire of the device.<br>
								- Pin 87A: Connect it to the ACC (Accessory), Vehicles/ Key Switch wire of your vehicle.<br><br>
								
								<strong>3. Pin 86</strong><br>Connect this pin to the device&#39;s ignition control wire. This wire controls the relay’s switching based on the ignition status.<br><br>
								
								By following these connections, you ensure that the relay is correctly wired to manage the ignition and power supply for your device, allowing for proper operation and control.
							</p>
							<br>
							<h5>NOTE: Power Supply Connection Guidelines</h5>
							<p style="line-height: 2">
								<strong>Optimal Connection Point</strong><br>
								When connecting the power supply for the E-101 device, it is crucial to select a point with very low impedance on the vehicle&#39;s onboard network. Such points are typically found at the battery terminals of the car. This ensures stable voltage supply and minimizes the risk of electrical interference.<br><br>
								<strong>Recommended Connection Methods</strong><br>
								<strong>1. Direct Battery Terminal Connection:</strong> It is highly recommended to connect the E-101&#39;s power wires (GND and POWER) directly to the battery terminals. This direct connection provides a reliable and stable power source for the device.<br>
								<strong>2. Fuse Box Connection</strong>: Alternatively, you can connect the wires to the main POWER cable inside the vehicle&#39;s fuse box. Ensure that the fuse box is connected to the vehicle&#39;s computer power supply. This method also provides a controlled power supply environment.<br><br>
								<strong>Ground Connection Considerations</strong><br>
								- <strong>GND Wire Connection</strong>: The GND wire must be connected to a designated point specifically designed for connecting vehicle computer grounds. Avoid arbitrary grounding to the car&#39;s mass, as this can introduce unpredictable static and dynamic potentials, potentially leading to unstable operation or failure of the E-101 device.<br><br>
								By adhering to these detailed connection guidelines, you can ensure the proper and reliable operation of the E-101 device within your vehicle&#39;s electrical system. Always prioritize stable connections and avoid any practices that could compromise the device&#39;s performance or safety.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		