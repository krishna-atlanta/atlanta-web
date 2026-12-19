<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<style>
			
		</style>
		
		<?php include("header.php")?>
        <section class="blog-banner">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-9" style="padding-left: 0">
					<div style="background-image: url(<?=base_url('assets/img/blog/'.$blogs->banner_img)?>);" class="section post_hero_sectioninside_page wf-section">
						<div class="wrapper">
							<div class="post_hero_content">
								<div class="badge"><?=$blogs->category;?></div>
								<h1 class="post-heading"><?=$blogs->title;?></h1>
								<div class="post-info">
									<div class="post-info-block">
										<img src="<?=base_url('assets/img/date.svg')?>" loading="lazy" alt="Date" class="mini-icon" />
										<div class="mini-date">July 20, 2023</div>
									</div>
									<div class="post-info-block">
										<div class="divider-small"></div>
										<img src="<?=base_url('assets/img/time.svg')?>" loading="lazy" alt="Duration" class="mini-icon" />
										<div class="mini-date">3 min read</div>
									</div>
								</div>
							</div>
						</div>
						<article class="post-_hero_gradient"></article>
					</div>

				</div>
				<div class="col-md-3 hidden-xs hidden-sm"><br>
					<h3>Related Posts</h3>
					<?php
						$cat = $this->fetch->latest_product("DESC","category",$blogs->category,"status","1","5","blog");
							if(isset($cat)):
								foreach($cat as $c):
									$quot = ["-"," ","/","?","'"];
									$val2 = ["+","-","*","@","’"];
									$blg = strtolower(str_replace($quot,$val2,$c->title));
									$content_img = base_url('assets/img/blog/'.$c->banner_img);
								 	$content = "<table>
										<tr>
											<td><img src='$content_img' alt='$c->title'></td>
											<td>&nbsp;</td>
											<td><p class='blog-p'>$c->title<br><i class='fal fa-calendar-alt'></i> $c->date</p></td>
										</tr>
									</table>";
					?>
					<hr>
					<div class="other-blog">
						<?=anchor("blog/{$blg}",$content);?>
					</div>
					<?php endforeach; else: endif;?>
				</div>
			</div>
		</div>
	</section>
		
		<div class="container-fluid short_description pt-50 pb-50">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<p><?=$blogs->short_description;?></p>
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-md-12">
					<h2>Table of Content</h2>
					<?=$blogs->table_of_content?>
				</div>
			</div>
			<br>
			<div class="row blog-detail">
				<div class="col-md-12">
					<?=$blogs->description;?>
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-md-12">
					<img src="<?=base_url('assets/img/blog/'.$blogs->img)?>" alt="<?=$blogs->title;?>" class="blg-img">
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-md-12">
					<h2>Benefits</h2>
					<?=$blogs->benefits?><br>
					<h2>Why Atlanta</h2>
					<?=$blogs->why_atlanta?>
				</div>
			</div><br><br>
			<div class="row blog-share">
				<div class="col-md-12">
					<h4>LIKE THIS STORY</h4>
					<h5>Share it with friends!</h5>
					<a href="http://www.facebook.com/share.php?u?u=<?=current_url()?>" target="_blank" class="share facebook"><i class="fab fa-facebook-f"></i></a>
					
					<a href="http://www.linkedin.com/shareArticle?mini=true&url=<?=current_url()?>&title=<?=$blogs->title;?>" class="share linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
					
					<a href="http://twitter.com/intent/tweet?status=<?=current_url()?>" class="share twitter" target="_blank"><i class="fab fa-twitter"></i></a>
					
					<a href="http:////www.pinterest.com/pin/create/button/?url=<?=current_url()?>" class="share pinterest" target="_blank"><i class="fab fa-pinterest-p"></i></a>
				</div>
			</div>
		</div>
	</div>

       <?php include("footer.php")?>
		