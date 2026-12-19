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
								<h2 style="text-align: left;">E-101 Product Change Notifications</h2>
								<p>Product change notifications (PCN) is the way of informing customers of upcoming changes related to Teltonika products. This includes outward appearance adjustments, hardware improvements, firmware changes, changes to package contents, etc. This page stores information regarding changes to the FMC800 tracking device. Below you will find a list of both upcoming and already implemented changes sorted from newest to oldest (top to bottom).</p>
								<br>
								<h3>2024.05.13: Base firmware update</h3>
								<p>We would like to inform you about the base firmware update for E-101 starting from June, 2024. New production firmware version will be 03.29.00.Rev.18</p>
								
								<table class="table table-bordered tables">
									<tr>
										<td colspan="2"><strong>Change description</strong></td>
									</tr>
									<tr>
										<td>Change type</td>
										<td>Firmware update</td>
									</tr>
									<tr>
										<td>Detailed description</td>
										<td>Key improvements from last production firmware are listed in errata: E-101 firmware errata<br>Old Version: 03.29.00.Rev.13; New Version: 03.29.00.Rev.18
										</td>
									</tr>
									<tr>
										<td>Change reasons</td>
										<td>E-101 base firmware version update</td>
									</tr>
									<tr>
										<td>Product release date</td>
										<td>2024 June</td>
									</tr>
								</table>
								
								<br>
								
								<table class="table table-bordered tables">
									<tr>
										<td colspan="3"><strong>Affected Products</strong></td>
									</tr>
									<tr>
										<td>Model</td>
										<td>Affected order codes</td>
										<td>Order code changes</td>
									</tr>
									<tr>
										<td>E-101</td>
										<td>All order codes</td>
										<td>New firmware version</td>
									</tr>
								</table>
								
								<br>
								
								<table class="table table-bordered tables">
									<tr>
										<td colspan="3"><strong>Change Impact</strong></td>
									</tr>
									<tr>
										<td>Risk assessment</td>
										<td>Client's special firmware versions or order codes with special firmware will not be updated to latest base firmware automatically. During the transition period clients might receive devices with previous Firmware version used in manufacture.</td>
									</tr>
									<tr>
										<td>Suggested implementation plan</td>
										<td>If you are using special firmware version and would like an upgrade to new features of latest base firmware, please contact your Teltonika sales manager.</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		