<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<div class="about-area about-top-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h1 class="self-h2" align="center" style="margin-bottom: 0">STAY UPTO DATE</h1>
					<p align="center">Get regular insights into the telematics industry with our 	latest blogs, podcasts and webinars.</p>
				</div>
            </div>
        </div>
		
		<div class="container-fluid pt-50 pb-50">
		<div class="container">
			<div class="row">
				<?php
					if(isset($blogsall)):
						foreach($blogsall as $blogdetail):
				?>
				<div class="col-md-4">
					<div class="blog-box">
						<img src="<?=base_url('assets/img/blog/'.$blogdetail->img)?>" alt="<?=$blogdetail->title?>" title="<?=$blogdetail->title?>"><br>
						<p><?=$blogdetail->date;?></p>
						<h3 class="blog-title"><?=$blogdetail->title;?></h3>
						<?php 
							$quot = ["-"," ","/","?","'"];
							$val2 = ["+","-","*","@","’"];
							$blg = strtolower(str_replace($quot,$val2,$blogdetail->title));
						?>
						<?=anchor("blog/{$blg}",'Read More <i class="fas fa-angle-double-right"></i>')?>
<!--						<a href="blog/<?=$blogdetail->title?>">Read More</a>-->
					</div>
				</div>
				<?php endforeach; endif;?>
			</div>
		</div>
	</div>

       <?php include("footer.php")?>
		