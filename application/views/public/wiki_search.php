<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>
		<section class="product-list">
  <?php
    if(isset($search) && !empty($search)){
      $hasData = false; // Flag to check if any product has valid details

      foreach($search as $s){
        $wc = $this->fetch->fetch_multiple_groupby('wiki_subcategory','pid',$s->id,'status','1','wiki_category');

        if(isset($wc) && !empty($wc)){
          $hasData = true; // Found at least one product with details
  ?>
          <div class="product-card">
            <h3><?=$s->title;?></h3>
            <?php
              $link = $this->fetch->get_username($s->id,"products","pro_name");
              $prodname = strtolower(str_replace(" ","--",$link));
            ?>
            <a href="<?=base_url('product/'.$prodname)?>" target="_blank" class="product-link">
              <?=base_url('product/'.$prodname)?>
            </a>

            <div class="product-actions">
              <?php 
                foreach($wc as $ws){
                  $category_name = $this->fetch->get_username($ws->wiki_category,"wiki_category","name");
                  echo anchor(
                    "wiki/wiki_table/{$s->id}/{$ws->wiki_category}",
                    $category_name,
                    ["class" => "btn-link"]
                  );
                }
              ?>
            </div>
          </div>
  <?php
        }
      }

      // If no product had details
      if(!$hasData){
        echo "<p class='no-detail-msg'>No detail found.....</p>";
      }

    } else {
      echo "<p class='no-detail-msg'>No detail found.....</p>";
    }
  ?>
</section>


    <?php include("footer.php")?>
		