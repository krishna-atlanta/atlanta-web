<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
		<?php include("header.php")?>
		<div class="about-area about-top-area pt-50 pb-50">
			<div class="container">
				<div class="heading-title">
					<h2>Our Products</h2>
					<p align="center">World-leading tracking hardware for aftermarket and OEM applications. From easy track &amp; trace to professional CAN bus data reading, we cover it all.</p>
				</div>
			</div>
<!--
			<div class="tabs--container pt-50">
				<div class="tabs js-tabs">
					<div class="tabs--scrollable">
						<button class="tabs__scroller tabs__scroller--left js-action--scroll-left"><i class="fa fa-chevron-left"></i></button>
						<div class="tabs__toggle-group">
							<div class="tabs__toggle tabs__toggle--active">
								<?php
									$path = base_url("assets/img/trackers.png");
									$img ='<img src="'.$path.'" alt="Images" />';
								?>
								<?=anchor("trackers",$img)?><br>
								<div class="content">
									<h3><?=anchor("trackers","Trackers")?></h3>
								</div>
							</div>
							<?php
								if(isset($cate)):
									foreach($cate as $cats):
							?>
							<div class="tabs__toggle">
								<?php
									$img_path = base_url("assets/product_category/$cats->features_img");
									$img ='<img src="'.$img_path.'" alt="Images" />';
									$quot = ["-"," "];
									$val2 = [".","-"];
									$catname = strtolower(str_replace($quot,$val2,$cats->name));
								?>
								<?=anchor("trackers/{$catname}",$img)?>
								<div class="content">
									<h3><?=anchor("trackers/{$catname}","$cats->name")?></h3>
								</div>
							</div>
							<?php endforeach; else: endif;?>
						</div>
						<button class="tabs__scroller tabs__scroller--right js-action--scroll-right"><i class="fa fa-chevron-right"></i></button>
					</div>
				</div>
			</div>
			<button class="js-action--add-tab" style="display: none">Add Tab</button>
-->
			<style>
				.active a{
					color: #FFFFFF !important;
					background: #1d2250;
					padding: 5px 20px;
					border-radius: 5px;
				}
			</style>
			<br>
			<div class="list-design">
				<div class="cata-sub-nav" align="center">
					<div class="nav-prev arrow" style="display: none;"><i class="fas fa-chevron-left"></i></div>
					<ul>
						<li class="active"><?=anchor("trackers","All Trackers",["class"=>"nav-item"]);?></li>
						<?php
							if(isset($categ)){
								foreach($categ as $catt){
									$cuname = strtolower($catt->name);
									$quot = ["-"," "];
									$val2 = [".","-"];
									$curname = str_replace($quot,$val2,$cuname);
						?>
							<li class="active-<?=$catt->id?>"><?=anchor("trackers/{$curname}",$catt->name)?></li>
						<?php }}?>
					</ul>
					<div class="nav-next next-arrow" style=""><i class="fas fa-chevron-right"></i></div>
				</div>
			</div>
		</div>
		
		<div class="product-area pt-10 pb-50">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-9">
						<div class="heading-title">
							<h2 style="text-align: left;">All Trackers 
							<!--<small style="font-size: 15px">(<?=$counts?> Products)</small>--></h2>
							<p>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications. We constantly upgrade our existing products and launch new ones to meet the expectations of our customers. If you do not find a product that can meet your requirements, please contact us as we might have a solution available.</p>
						</div>
						
						<div align="center" id="pagination_link"></div>
						<br /><br /><br />
						<div class="row filter_data"></div>
					</div>
					<div class="col-md-3 filter-hide">
						<h3 class="filter-h3"><i class="fas fa-filter"></i> Filter</h3>
						<hr>
						
						<div class="accordion" id="accordionStayOpen"> 
							<div class="accordion-item"> 
								<h2 class="accordion-header" idk="panelsStayOpen-headingOne"> 
									<button class="accordion-button accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#connectivity"> 
										Connectivity 
									</button> 
									
								</h2> 
								<div id="connectivity" class="accordion-collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector connectivity" value="2G Band"> 2G Band</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector connectivity" value="4G Band"> 4G Band</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector connectivity" value="4G LTE Cat M1 Band"> 4G LTE Cat M1 Band</label>
										</div> 
									</div> 
								</div> 
							</div> 
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#interface"> Interface
									</button>
								</h2>
								<div id="interface" class="accordion-collapse collapse">
									<div class="accordion-body"> 
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Digital Input"> Digital Input</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Digital Output"> Digital Output</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Analog Input"> Analog Input</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Impulse Input"> Impulse Input</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Negative Input"> Negative Input</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="1-Wire"> 1-Wire</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="RS232"> RS232</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="RS485"> RS485</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Uart"> Uart</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="Can"> Can</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector interface" value="K-Line"> K-Line</label>
										</div> 
									</div> 
								</div> 
							</div> 
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#power"> 
										Power 
									</button> 
								</h2> 
								<div id="power" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector power" value="8-36V DC"> 8-36V DC</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector power" value="8-55V DC"> 8-55V DC</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector power" value="9-90V DC"> 9-90V DC</label>
										</div> 
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#bluetooth"> 
										Bluetooth 
									</button> 
								</h2> 
								<div id="bluetooth" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector bluetooth" value="BT 4.0"> BT 4.0</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector bluetooth" value="BLE 5.0"> BLE 5.0</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#connector"> 
										Connector Type 
									</button> 
								</h2> 
								<div id="connector" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector connector" value="Wired"> Wired</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector connector" value="Plug-in"> Plug-in</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#sim"> 
										SIM 
									</button> 
								</h2> 
								<div id="sim" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector sim" value="Plastic SIM"> Plastic SIM</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector sim" value="Micro SIM"> Micro SIM</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector sim" value="eSIM"> eSIM</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#ingress"> 
										Ingress Protection 
									</button> 
								</h2> 
								<div id="ingress" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP30"> IP30</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP41"> IP41</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP54"> IP54</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP65"> IP65</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP67"> IP67</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector ingress" value="IP68"> IP68</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#battery"> 
										Battery 
									</button> 
								</h2> 
								<div id="battery" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="120mAh Li-Po 3.7V"> 120mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="170mAh Li-Po 3.7V"> 170mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="250mAh Li-Po 3.7V"> 250mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="300mAh Li-Po 3.7V"> 300mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="500mAh Li-Po 3.7V"> 500mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="1000mAh Li-Po 3.7V"> 1000mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="2600mAh Li-Po 3.7V"> 2600mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="5000mAh Li-Po 3.7V"> 5000mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="10000mAh Li-Po 3.7V"> 10000mAh Li-Po 3.7V</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector battery" value="19000mAh Li-Po 3.7V"> 19000mAh Li-Po 3.7V</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#antenna"> 
										Antennas 
									</button> 
								</h2> 
								<div id="antenna" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector antenna" value="GNSS Antenna"> GNSS Antenna</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector antenna" value="GSM Antenna"> GSM Antenna</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector antenna" value="LTE Antenna"> LTE Antenna</label>
										</div>
									</div> 
								</div> 
							</div>
							
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-headingTwo"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#memory"> 
										Memory 
									</button> 
								</h2> 
								<div id="memory" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="6,000 Log Packets"> 6,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="10,000 Log Packets"> 10,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="12,000 Log Packets"> 12,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="25,000 Log Packets"> 25,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="40,000 Log Packets"> 40,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="50,000 Log Packets"> 50,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="80,000 Log Packets"> 80,000 Log Packets</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="32Mb"> 32Mb</label>
										</div>
										<div class="list-group-item checkbox"> 
											<label><input type="checkbox" class="common_selector memory" value="16GB SD Card & 4MB Flash"> 16GB SD Card &amp; 4MB Flash</label>
										</div>
									</div> 
								</div> 
							</div>
						</div> 
						
					</div>
				</div>
			</div>
		</div>
		
		<style>
			#loading
			{
				text-align:center; 
				background: url('<?php echo base_url(); ?>assets/img/loader.gif') no-repeat center; 
				height: 150px;
			}
		</style>
		
		<script>
			$(document).ready(function(){

				filter_data(1);

				function filter_data(page)
				{
					$('.filter_data').html('<div id="loading" style="" ></div>');
					var action = 'fetch_data';
					//var page = 1;
					var connectivity = get_filter('connectivity');
					var interface = get_filter('interface');
					var power = get_filter('power');
					var bluetooth = get_filter('bluetooth');
					var connector = get_filter('connector');
					var sim = get_filter('sim');
					var ingress = get_filter('ingress');
					var battery = get_filter('battery');
					var antenna = get_filter('antenna');
					var memory = get_filter('memory');
					var defaultt = <?=$active?>;
					$.ajax({
						url:"<?php echo base_url(); ?>home/fetch_data/"+page,
						method:"POST",
						dataType:"JSON",
						data:{action:action, connectivity:connectivity, interface:interface, power:power, bluetooth:bluetooth, connector:connector, sim:sim, ingress:ingress, battery:battery, antenna:antenna, memory:memory, defaultt:defaultt},
						success:function(data)
						{
							$('.filter_data').html(data.product_list);
							$('#pagination_link').html(data.pagination_link);
						}
					})
				}

				function get_filter(class_name)
				{
					var filter = [];
					$('.'+class_name+':checked').each(function(){
						filter.push($(this).val());
					});
					return filter;
				}

				$(document).on("click", ".pagination li a", function(event){
					event.preventDefault();
					var page = $(this).data("ci-pagination-page");
					filter_data(page);
				});

				$('.common_selector').click(function(){
					filter_data(1);
				});



			});
		</script>
		
		<div id="chatbutton">
			<button class="chat"><a href="javascript:;" class="edit" data-toggle="modal" data-target=".edits"><i class="fas fa-filter"></i></a></button>
		</div>
		
		<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){    
				$('.edits').modal('show'); 
			});

			$(".close").click(function(){
				$(".modal").modal('hide');
			});
		});
	</script>
	<div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="max-width: 700px;">
		<div class="modal-content" style="padding: 10px 25px">
			<p align="right" style="margin-bottom: 0">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="border: none;font-size: 26px;">&times;</button></p>
			<div class="heading-title">
				<h2 style="text-align: left;">Filters</h2>
			</div><br>
			<div class="list-group">
				<h5>Connectivity</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector connectivity" value="2G Band"> 2G Band</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector connectivity" value="4G Band"> 4G Band</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector connectivity" value="4G LTE Cat M1 Band"> 4G LTE Cat M1 Band</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Interface</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Digital Input"> Digital Input</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Digital Output"> Digital Output</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Analog Input"> Analog Input</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Impulse Input"> Impulse Input</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Negative Input"> Negative Input</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="1-Wire"> 1-Wire</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="RS232"> RS232</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="RS485"> RS485</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Uart"> Uart</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="Can"> Can</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector interface" value="K-Line"> K-Line</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Power</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector power" value="8-36V DC"> 8-36V DC</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector power" value="8-55V DC"> 8-55V DC</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector power" value="9-90V DC"> 9-90V DC</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Bluetooth</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector bluetooth" value="BT 4.0"> BT 4.0</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector bluetooth" value="BLE 5.0"> BLE 5.0</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Connector Type</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector connector" value="Wired"> Wired</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector connector" value="Plug-in"> Plug-in</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>SIM</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector sim" value="Plastic SIM"> Plastic SIM</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector sim" value="Micro SIM"> Micro SIM</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector sim" value="eSIM"> eSIM</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Ingress Protection</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP30"> IP30</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP41"> IP41</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP54"> IP54</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP65"> IP65</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP67"> IP67</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP68"> IP68</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector ingress" value="IP69"> IP69</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Battery</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="120mAh Li-Poly 3.7V"> 120mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="170mAh Li-Poly 3.7V"> 170mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="250mAh Li-Poly 3.7V"> 250mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="300mAh Li-Poly 3.7V"> 300mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="500mAh Li-Poly 3.7V"> 500mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="1000mAh Li-Poly 3.7V"> 1000mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="2600mAh Li-Poly 3.7V"> 2600mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="5000mAh Li-Poly 3.7V"> 5000mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="10000mAh Li-Poly 3.7V"> 10000mAh Li-Poly 3.7V</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector battery" value="19000mAh Li-Poly 3.7V"> 19000mAh Li-Poly 3.7V</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Antennas</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector antenna" value="Internal GNSS"> Internal GNSS</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector antenna" value="External GNSS"> External GNSS</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector antenna" value="Internal GSM"> Internal GSM</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector antenna" value="External GSM"> External GSM</label>
				</div>
			</div>
			<br>
			<div class="list-group">
				<h5>Memory</h5>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="6,000 Log Packets"> 6,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="10,000 Log Packets"> 10,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="12,000 Log Packets"> 12,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="27,000 Log Packets"> 27,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="40,000 Log Packets"> 40,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="50,000 Log Packets"> 50,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="80,000 Log Packets"> 80,000 Log Packets</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="32Mb"> 32Mb</label>
				</div>
				<div class="list-group-item checkbox"> 
					<label><input type="checkbox" class="common_selector memory" value="16GB SD Card & 4MB Flash"> 16GB SD Card &amp; 4MB Flash</label>
				</div>
			</div>
			<center><button type="button" class="close apply-close" data-dismiss="modal" aria-hidden="true">APPLY</button></center>
		</div>
	</div>
</div>
       <?php include("footer.php")?>
		
		