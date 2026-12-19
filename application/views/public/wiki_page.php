<?php if(!$this->session->userdata('logged_in')){ ?>
<script>
window.location.href = "<?= base_url('auth/index') ?>";
</script>
<?php exit; } ?>
<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title><?=$this->fetch->get_username($product_id,"products","title");?> | Atlanta Telematics Wiki</title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>	
		<div class="about-area pt-10 pb-50 wiki-page-section">
			<div class="container">
				<div class="row align-content-center">
					<div class="col-md-4"></div>
					<div class="col-md-8">
						<h1 class="main-page-heading main-page-heading-2"><?=$this->fetch->get_username($product_id,"products","pro_name")?></h1>
					</div>
					<div class="col-md-4">
						<div class="heading-title">
							<center><img src="<?=base_url('assets/product_img/'.$this->fetch->get_username($product_id,"products","image"))?>"></center>
						</div>
					</div>
					<div class="col-md-8">
						<div class="heading-title">
							
							<p style="text-align: left;"><?=$this->fetch->get_username($product_id,"products","description");?></p>
							<hr>
						</div>
						<div class="row align-items-center" id="download">
							<?php
								$wc = $this->fetch->fetch_multiple_groupby('wiki_subcategory','pid',$product_id,'status','1','wiki_category');
								if(isset($wc)){
									foreach($wc as $ws){
							?>
							<div class="col-md-3">
								<p class="wiki_product_title"><?=anchor("wiki/wiki_table/{$product_id}/{$ws->wiki_category}",$this->fetch->get_username($ws->wiki_category,"wiki_category","name"));?></p>
							</div>
							<?php }} else{ }?>
						</div>
					</div>
				</div>
				<br>
				<hr>
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="heading-title">
							<h1 class="main-page-heading main-page-heading-2">Downloads</h1>
						</div>
					</div>
				</div>
				<br>
				<div class="row wiki-download">
					<div class="col-md-3">
						<a href="<?=base_url('assets/product_img/'.$this->fetch->get_username($product_id,"products","image"))?>" target="_blank">
							<h2><i class="far fa-images"></i></h2>
							<p class="product_menu_name" style="margin-bottom: 0">Promotional Images</p>
						</a>
					</div>
					<div class="col-md-3">
						<a href="<?=base_url('assets/brochure/'.$this->fetch->get_username($product_id,"products","brochure"))?>" target="_blank">
							<h2><i class="far fa-file-alt"></i></h2>
							<p class="product_menu_name" style="margin-bottom: 0">Technical Specification</p>
						</a>
					</div>
					<div class="col-md-3">
						<a href="<?=base_url('assets/manual/'.$this->fetch->get_username($product_id,"products","user_manual"))?>" target="_blank">
							<h2><i class="far fa-file-alt"></i></h2>
							<p class="product_menu_name" style="margin-bottom: 0">Technical Manual</p>
						</a>
					</div>
					<div class="col-md-3">
						<a href="<?=base_url('assets/wiring/'.$this->fetch->get_username($product_id,"products","wiring_scheme"))?>" target="_blank">
							<h2><i class="far fa-file-alt"></i></h2>
							<p class="product_menu_name" style="margin-bottom: 0">Wiring Diagram</p>
						</a>
					</div>
				</div>
				<br>
				<hr>
				<br>
				<div class="row">
					<div class="col-md-6">
							Category: <?php $catid = $this->fetch->get_username($product_id,"products","pro_cat");
							echo $this->fetch->get_username($catid,"product_categories","name");
						?>
					</div>
					<div class="col-md-6" align="right">
						<?php
							$link = $this->fetch->get_username($product_id,"products","pro_name");
							$prodname = strtolower(str_replace(" ","--",$link));
						?>
							External Link: <?=anchor("product/{$prodname}",base_url('product/'.$prodname),["target"=>"_blank"]);?>
					</div>
				</div>
			</div>
		</div>
       <?php include("wiki-footer.php")?>

	   <script>
		window.addEventListener("pageshow", function (event) {

			// browser cache/back button detect
			if (event.persisted || window.performance.navigation.type === 2) {

				// reload page from server
				window.location.reload();
			}
		});
		</script>
		