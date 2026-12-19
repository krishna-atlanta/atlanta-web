<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>

		<div class="about-area about-top-area pb-10 pt-50">
            <div class="container">
				<div class="row about-top pt-10">
					<div class="col-md-12">
						<p align="center" style="font-size: 19px"><strong>Welcome to Atlanta Wiki!</strong><br>Here you will find all technical information resources related to Atlanta products.</p>
					</div>
				</div>
				<hr>
            </div>
        </div>

		<?php
$CI =& get_instance();
?>
		
		<div class="container-fluid pt-10 pb-50">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-12">
				<?php
					$last_category_id = null;
					$displayed_products = [];

					if(!empty($products)):
					    foreach($products as $prod):
					        // Skip product if already displayed
					        if(in_array($prod->product_id, $displayed_products)) continue;

					        // Check if new category
					        if($last_category_id !== $prod->category_id):
					            // Close previous ul if exists
					            if($last_category_id !== null) echo '</ul>';

								
					            // Display category info
					            echo '<h4 class="wiki_product_heading">' . $prod->category_name . '</h4>';
					            echo '<p>' . $prod->short_description . '</p>';
					            echo '<ul class="wiki_ul">';

					            $last_category_id = $prod->category_id;
					        endif;

					        // Display product
							?>

							<?php if($CI->session->userdata('logged_in')): ?>

								<li class="wiki_product_title">
									<?=anchor(
										"wiki_pages/wiki_page/{$prod->product_id}",
										$prod->pro_name
									)?>
								</li>

							<?php else: ?>

								<li class="wiki_product_title">

									<a href="<?=base_url('auth/set_redirect/wiki_page/'.$prod->product_id.'/1')?>">

										<?=$prod->pro_name?>

									</a>

								</li>

							<?php endif; 


					        // Mark product as displayed **after showing it, regardless of login**
					        $displayed_products[] = $prod->product_id;

					    endforeach;
					    echo '</ul>'; // close last category ul
					else:
					    echo '<p>No products found.</p>';
					endif;
					?>

				</div>
			</div>
			
			</div>
		</div>

       <?php include("wiki-footer.php")?>
		