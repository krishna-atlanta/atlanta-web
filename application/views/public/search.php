<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<div class="about-area about-top-area pt-50 pb-50">
			<div class="container">
				<div class="heading-title">
					<h2>Search Results for: <?=html_escape($search_for)?></h2>
					<p align="center">World-leading tracking hardware for aftermarket and OEM applications. From easy track & trace to professional CAN bus data reading, we cover it all.</p>
				</div>
			</div>
		</div>
		
		<div class="product-area pt-10 pb-50">
			<div class="container-fluid">
				<div class="row">
					<?php 
						if(count($search)){
							foreach($search as $pro){
					?>
					<div class="col-md-3">
						<?php
						$image_path = base_url('assets/product_img/'.$pro->image);
						$content = '<div class="inner-box">
							<div class="product-cards">
								<!--<div class="pro-badge">'.$this->fetch->get_username($pro->pro_cat,"product_categories","name").'</div>-->
								<div class="product-tumb">
									<img src="'.$image_path.'" alt="'.$pro->pro_name.'">
								</div>
								<div class="product-details">
									<h4>'.$pro->pro_name.'</h4>
									<ul>'?>
									<?php
										$feat = $this->fetch->fetch_multiple_detail("product_feature","pro_id",$pro->id,"status","1");
										if(isset($feat)){
											foreach($feat as $fea){
												$content.="<li>$fea->feature_name</li>";
											}
										}
									?>
									<?php 
									$content.='</ul>
									<div class="product-bottom-details">
										<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
									</div>
								</div>
							</div>
						</div>';
						$prodname = strtolower(str_replace(" ","--",$pro->pro_name));
								//$prodname = strtolower(str_replace(" ","+",$pro->pro_name));
								echo anchor("product/{$prodname}",$content);
						?>
					</div>
					<?php }} elseif(count($cat_search)){
						foreach($cat_search as $cat){
							$cat_data = $cat->id;
							$product = $this->fetch->fetch_multiple_detail('products','pro_cat',$cat_data,'status','1');
							foreach($product as $pro){
					?>
					<div class="col-md-3">
						<?php
						$image_path = base_url('assets/product_img/'.$pro->image);
						$content = '<div class="inner-box">
							<div class="product-cards">
								<!--<div class="pro-badge">'.$this->fetch->get_username($pro->pro_cat,"product_categories","name").'</div>-->
								<div class="product-tumb">
									<img src="'.$image_path.'" alt="'.$pro->pro_name.'">
								</div>
								<div class="product-details">
									<h4>'.$pro->pro_name.'</h4>
									<ul>'?>
									<?php
										$feat = $this->fetch->fetch_multiple_detail("product_feature","pro_id",$pro->id,"status","1");
										if(isset($feat)){
											foreach($feat as $fea){
												$content.="<li>$fea->feature_name</li>";
											}
										}
									?>
									<?php 
									$content.='</ul>
									<div class="product-bottom-details">
										<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
									</div>
								</div>
							</div>
						</div>';
								//$prodname = strtolower(str_replace(" ","+",$pro->pro_name));
						$prodname = strtolower(str_replace(" ","--",$pro->pro_name));
								echo anchor("product/{$prodname}",$content);
						?>
					</div>
					<?php }}} else{?>
					<div class="col-md-3 col-lg-3 col-sm-12 col-xs-12"><br>
						<h3>No Product found!!!</h3>
					</div>
					<?php }?>
				</div>
			</div>
		</div>
		

       <?php include("footer.php")?>
		
		