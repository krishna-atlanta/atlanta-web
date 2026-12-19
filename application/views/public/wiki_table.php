<?php if(!$this->session->userdata('logged_in')){ ?>
<script>
window.location.href = "<?= base_url('auth/index') ?>";
</script>
<?php exit; } ?>
<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
				<?=link_tag('assets/css/wiki_style.css')?>
				<?php include("wiki_header.php")?>

				<div class="mobile-menu" onclick="openMobileSidebar()" id="mobileMenu">
				☰
				</div>

				<div class="desktop-toggle" id="toggle">
				❮
				</div>

				<div class="overlay" id="overlay" onclick="closeMobileSidebar()"></div>

				<div class="wrapper" id="section">
					<aside class="sidebar" id="sidebar">
						 <!-- Mobile Close Button -->
				    <div class="sidebar-close" onclick="closeMobileSidebar()">
				        ✕
				    </div>
						<h2 class="sidebar-title">Topic Overview</h2>
						<ul>
						<?php
							$wc = $this->fetch->fetch_multiple_detail2('wiki_subcategory','pid',$product_id,'wiki_category',$wiki_category,'status','1');
								if(isset($wc)){
									$i=1;
									foreach($wc as $ws){
										$j=$i++;
						?>
									<li><a href="javascript:void(0)" onclick="goToSection('<?=$ws->id?>')"><?=$ws->subcategory?></a></li>
						<?php }}?>
						</ul>
					</aside>

					<div class="content">
						<h1 class="main-page-heading"><?=$this->fetch->get_username($product_id,"products","pro_name")?> <?=$this->fetch->get_username($wiki_category,"wiki_category","name")?></h1>
						<?php
					    // get subcategories in the order you already fetched above
					    $wc = $this->fetch->fetch_multiple_detail2('wiki_subcategory','pid',$product_id,'wiki_category',$wiki_category,'status','1');

					    if (isset($wc) && !empty($wc)) {
					        foreach ($wc as $idx => $ws) {
					            // fetch content for this specific subcategory (keeps content aligned to the Topic Overview order)
					            $contents = $this->fetch->fetch_multiple_detail2(
					                "wiki_content",
					                "pid", $product_id,
					                "wiki_category", $wiki_category,
					                "wiki_subcategory", $ws->id
					            );
					            // heading uses the subcategory id so the overview anchor #id will match
					            $num = $idx + 1;
					            echo "<section class='doc-section' id='{$ws->id}'>";
					            echo "<h3>" . htmlspecialchars($ws->subcategory) . "</h3>";
					            echo "<div class='divider'></div>";

					            if (isset($contents) && !empty($contents)) {
					                // if multiple content rows exist for the same subcategory, show them in the DB order
					                foreach ($contents as $cont) {
					                    // assuming description contains HTML; echo as-is. If it's plain text, use nl2br(htmlspecialchars(...))
					                    echo $cont->discription;
					                }
					            } else {
					                echo "<p><em>No content for this topic yet.</em></p>";
					            }

					            echo "</section>";
					        }
					    } else {
					        echo "<p>No subcategories available.</p>";
					    }
					?>
					</div>
				</div>

  			<script>
			    let sidebar = document.getElementById("sidebar");
			    let wrapper = document.getElementById("section");
			    let toggle = document.getElementById("toggle");

			    let open = true;

			    /* DESKTOP TOGGLE */
			    toggle.addEventListener("click", function () {
			        if (open) {
			            sidebar.classList.add("hide");
			            wrapper.classList.add("expand");
			            toggle.classList.add("move");
			            toggle.innerHTML = "❯";
			            open = false;
			        } else {
			            sidebar.classList.remove("hide");
			            wrapper.classList.remove("expand");
			            toggle.classList.remove("move");
			            toggle.innerHTML = "❮";
			            open = true;
			        }
			    });

			    /* HIDE TOGGLE AFTER CONTENT END */
			    window.addEventListener("scroll", function () {
			        let rect = wrapper.getBoundingClientRect();

			        if (rect.bottom <= window.innerHeight) {
			            toggle.classList.add("hide-scroll");
			        } else {
			            toggle.classList.remove("hide-scroll");
			        }
			    });

			    /* MOBILE */
			    function openMobileSidebar(){

						sidebar.classList.add("active");

						document.getElementById("overlay").classList.add("show");

						/* hide hamburger */
						document.getElementById("mobileMenu").classList.add("hide");

					}

			    function closeMobileSidebar() {
			        sidebar.classList.remove("active");

							document.getElementById("overlay").classList.remove("show");

							/* show hamburger again */
							document.getElementById("mobileMenu").classList.remove("hide");
			    }

			    /* SECTION JUMP + MOBILE SIDEBAR AUTO CLOSE */
			    function goToSection(id) {
			        document.getElementById(id).scrollIntoView({
			            behavior: "smooth",
			            block: "start",
			        });

			        if (window.innerWidth <= 768) {
			            setTimeout(function () {
			                closeMobileSidebar();
			            }, 300);
			        }
			    }
			</script>

		
		<div class="about-area pt-10 pb-50">
			<div class="container">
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
       <div class="overlay" onclick="toggleSidebar()"></div>

	   <script>
		window.addEventListener("pageshow", function (event) {

			// browser cache/back button detect
			if (event.persisted || window.performance.navigation.type === 2) {

				// reload page from server
				window.location.reload();
			}
		});
		</script>
		