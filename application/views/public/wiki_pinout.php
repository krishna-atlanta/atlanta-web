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
								<h2 style="text-align: left;">E-101 First Start <i class="fas fa-angle-right"></i> Pinout</h2>
							</div>
							<hr>
							<h3>Pinout</h3>
							<table class="table table-striped">
								<tr>
									<td>PIN NUMBER</td>
									<td>PIN NAME</td>
									<td>DESCRIPTION</td>
								</tr>
								<tr>
									<td>1</td>
									<td><span class="text-danger">VCC</span> (8-36)V DC (+)</td>
									<td>Power supply (8-36) V DC (+).</td>
								</tr>
								<tr>
									<td>2</td>
									<td><strong>GND</strong> (-)</td>
									<td>Ground.</td>
								</tr>
								<tr>
									<td>3</td>
									<td>DIN 1</td>
									<td>Digital Input, Channel 1: Reserved for Ignition Input</td>
								</tr>
								<tr>
									<td>4</td>
									<td>DOUT 1</td>
									<td>Digital Output, Channel 1: Reserved for Open Drain</td>
								</tr>
							</table>
							<br>
							
						</div>
					</div>
					<div class="col-md-6">
						<center><img src="<?=base_url('assets/wiki/e-101 wiring-diagram.png')?>" alt="" style="width: 600px"></center>
						<h4 align="center">Wiring Diagram of E-101 Device</h4>
					</div>
					<div class="col-md-6">
						<center><img src="<?=base_url('assets/wiki/e-101 wiring-diagram2.png')?>" alt="" style="width: 600px"></center>
						<h4 align="center">Wiring Diagram of E-101 Device With Connector</h4>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		