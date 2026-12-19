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
								<h2 style="text-align: left;" id="1">E-101 Firmware Errata</h2>
								<hr>
								<h3>Introduction</h3>
								<p>We are always improving our devices performance, stability and reliability. That’s why Atlanta is one of the leading GNSS trackers manufacturers in the world.<br>This document describes E-101, LC100, CW100 &amp; some other model platform devices firmware versions.</p>
								<br>
								<h3 id="2">Firmware Versioning</h3>
								<p>
									• Structure: <strong>X1-01-01-ATL</strong>
								</p>
								<span><strong>• Syntax description</strong></span>
								<ul>
									<li>X1 : Model Name</li>									
									<li>01: H/W Version</li>
									<li>01-ATL: S/W Version</li>
								</ul>
								<p>e.g X1 denotes E-101 Model.</p>
								<br>
								<h3 id="3">Firmware Versions</h3>
								<table class="table table-bordered tables">
									<tr>
										<td>S.No</td>
										<td>Hardware Version</td>
										<td>MAPPED H/W VERSION</td>
									</tr>
									<tr>
										<td>1</td>
										<td>9.5.1</td>
										<td>[ 04 ]</td>
									</tr>
									<tr>
										<td>2</td>
										<td>9.5.5</td>
										<td>[ 06 ]</td>
									</tr>
									<tr>
										<td>3</td>
										<td>9.5.6</td>
										<td>[ 07 ]</td>
									</tr>
									<tr>
										<td>4</td>
										<td>9.5.7</td>
										<td>[ 05 ]</td>
									</tr>
									<tr>
										<td>5</td>
										<td>9.5.8</td>
										<td>[ 03 ]</td>
									</tr>
									<tr>
										<td>6</td>
										<td>10.4</td>
										<td>[ 08 ]</td>
									</tr>
									<tr>
										<td>7</td>
										<td>10.4.1</td>
										<td>[ 09 ]</td>
									</tr>
									<tr>
										<td>8</td>
										<td>10.4.2</td>
										<td>[ 02 ]</td>
									</tr>
									<tr>
										<td>9</td>
										<td>10.4.3</td>
										<td>[ 01 ]</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		