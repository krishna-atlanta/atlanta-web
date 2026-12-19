<div class="product-area pt-10 pb-50"
     data-category-id="<?= (int)$active ?>"
     data-category-slug="<?= isset($slug) ? htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') : (isset($para) ? htmlspecialchars($para, ENT_QUOTES, 'UTF-8') : '') ?>">
			<div class="container-fluid">
				<div class="row">
					<?php
						if($active=='9' || $active=='18'){
					?>
						<div class="col-md-12">
							<div class="row filter_data gx-5 gy-5"></div>
						</div>
					<?php
						}
					else{
					?>
					<div class="col-md-9">
						<div class="row filter_data gx-5 gy-5"></div>
						<div align="center" id="pagination_link"></div>
						
					</div>
					<div class="col-md-3 filter-hide">
						<div class="d-flex justify-content-between align-items-center mt-2">
					        <h3 class="filter-h3 mb-0">
					            <i class="fas fa-filter"></i> Filter
					        </h3>
					        <button type="button"
					                class="btn btn-sm btn-outline-secondary"
					                id="toggle-all-filters">
					            Expand all
					        </button>
					    </div>
						<hr>
						<div class="accordion" id="accordionStayOpen"> 
							<?php
								$headervalue = $this->fetch->fetch_filter_specification('product_specification','cat_id',$active,'status','1','filter_id','filter_id','ASC');
									if(isset($headervalue)){
										foreach($headervalue as $head){
											$name = $this->fetch->get_username($head->filter_id,'filter_table','name');
											$nameid = strtolower(str_replace(' ','',$name));
							?>
							<div class="accordion-item"> 
								<h2 class="accordion-header" id="panelsStayOpen-heading<?=$head->filter_id?>"> 
									<button class="accordion-button collapsed accordion-heading" type="button" data-bs-toggle="collapse" data-bs-target="#<?=$nameid?>"> 
										<?=$name?> 
									</button> 
								</h2> 
								<div id="<?=$nameid?>" class="accordion-collapse collapse"> 
									<div class="accordion-body">
										<?php
											if($head->filter_id=='1' || $head->filter_id=='2' || $head->filter_id=='8'){

											$filter = $this->fetch->fetch_filter("product_specification",$head->filter_id,$active,"name");
											if(isset($filter)){
												foreach($filter as $fit){
										?>
											<div class="list-group-item checkbox"> 
												<label><input type="checkbox" class="common_selector <?=$nameid?>" value="<?=$fit->name?>"> <?=$fit->name?></label>
											</div>
										<?php }} }
											else{

											$filters = $this->fetch->fetch_filter("product_specification",$head->filter_id,$active,"value");
											if(isset($filters)){
												foreach($filters as $fitt){
										?>
											<div class="list-group-item checkbox"> 
												<label><input type="checkbox" class="common_selector <?=$nameid?>" value="<?=$fitt->value?>"> <?=$fitt->value?></label>
											</div>

										<?php } }}?>
									</div> 
								</div> 
							</div> 

							<?php }} ?>
						</div> 
						
					</div>
					<?php }?>
				</div>
			</div>
		</div>

