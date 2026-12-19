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
								<h2 style="text-align: left;"><?=$this->fetch->get_username($wiki_category,"wiki_subcategory","subcategory");?></h2>
							</div>
							<hr>
							
							<?php $content = $this->fetch->fetch_one("wiki_content","pid",$product_id,"wiki_subcategory",$wiki_category);
							if(isset($content)){
								echo $content->discription;
							}
							else{
								
							}
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("wiki-footer.php")?>
		