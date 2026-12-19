<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Product</title>
	<?php include('header.php')?>
	<?=link_tag('admin/texteditor/res/style.css')?>
	<?=link_tag('admin/texteditor/richtexteditor/rte_theme_default.css')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Add Product</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / Add Product
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<?php $for_err = $this->session->flashdata('feedback');
			$for_class = $this->session->flashdata('feedback_class');
			if($for_err):
		?>
				<div class="alert alert-dismissible <?=$for_class?>">
	  			<button type="button" class="close" data-dismiss="alert">&times;</button>
	  		<?=$for_err;?>
				</div>
		<?php endif;?>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<?=form_open_multipart('crud/addproduct');?>
				<h3>For SEO</h3>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
						<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>set_value('title')]);?>
						<span style="color: red"><?php echo form_error('title');?></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
						<textarea class="form-control" name="meta_description" style="height: 40px" placeholder="Enter Meta Description"><?=set_value('meta_description')?></textarea>
						<span style="color: red"><?php echo form_error('meta_description');?></span>
					</div>
				</div>

				<h3 style="margin-top: 10%;">For Front End</h3>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Product Name<span style="color: red">*</span></label>
						<?=form_input(['name'=>'pro_name','class'=>'form-control','placeholder'=>'Enter Product Name','value'=>set_value('pro_name')]);?>
						<span style="color: red"><?php echo form_error('pro_name');?></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Product Category<span style="color: red">*</span></label>
						<select name="pro_cat" class="form-control" required>
							<option value="">Please Select Product Category</option>
							<?php
								$cat = $this->fetch->fetch_all('product_categories');
								if(isset($cat)):
								foreach($cat as $pro_cat):
							?>
							<option value="<?=$pro_cat->id;?>"><?=$pro_cat->name;?></option>
							<?php endforeach; endif;?>
						</select>
					</div>
				</div>

				<div class="col-md-6" style="margin-top: 2%;">
					<div class="form-group-inner">
						<label>Product Technology<span style="color: red">*</span></label>
						<select name="pro_tech" class="form-control" required>
							<option value="">Please Select Product Technology</option>
							<option value="2G Band">2G Band</option>
							<option value="4G Band">4G Band</option>
							<option value="4G LTE Cat M1 Band">4G LTE Cat M1 Band</option>
						</select>
					</div>
				</div>
				<div class="col-md-6" style="margin-top: 2%;">
					<div class="form-group-inner">
						<label>Product Category Type</label>
						<?=form_input(['name'=>'type','class'=>'form-control','placeholder'=>'Enter Product Category Type','value'=>set_value('pro_name')]);?>
						<span style="color: red"><?php echo form_error('type');?>
					</div>
				</div>

				<div class="col-md-12" style="margin-top: 2%;">
					<div class="form-group-inner">
						<label>Description<span style="color: red">*</span></label>
						<textarea class="form-control" name="description" style="width: 100%"></textarea>
					</div>
				</div>
				
				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
					<label>Upload Brochure (Only PDF)</label><br>
					<input type="file" name="brochure" class="form-control" accept="application/pdf">
				</div>
				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
					<label>Upload User Manual (Only PDF)</label><br>
					<input type="file" name="user_manual" class="form-control" accept="application/pdf">
				</div>
				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
					<label>Wiring Scheme (Only PDF)</label><br>
					<input type="file" name="wiring" class="form-control" accept="application/pdf">
				</div>
				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
					<label>Driver</label><br>
					<input type="file" name="driver" class="form-control" accept="application/zip">
				</div>

				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12" style="margin-top: 2%;">
					<label>Product Main Image</label><br>
					<input type="file" name="main_img" class="form-control" multiple accept="image/*">	
				</div>
				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12" style="margin-top: 2%;">
					<label>Product Other Images</label><br>
					<input type="file" name="pro_img[]" class="form-control" multiple accept="image/*">	
				</div>
				<div class="col-md-2 col-lg-2 col-sm-2 col-xs-6" style="margin-top: 2%;">
					<label>Video Url</label><br>
					<input type="text" name="video_url" class="form-control" value="<?=set_value('video_url')?>" placeholder="Youtube video url">
				</div>
				<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12" style="margin-top: 2%;">
					<label>Position</label><br>
					<input type="text" name="position" class="form-control" placeholder="<?=$this->fetch->last_id("products","position");?>">	
				</div>
				<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12" style="margin-top: 2%;">
					<label>Global Product</label><br>
					<select class="form-control" name="global" required>
						<option value="">Please Select</option>
						<option value="1">Yes</option>
						<option value="0">No</option>
					</select>	
				</div>

				<div class="col-md-12" style="margin-top: 2%;">
					<h3>Add Features</h3>
				</div>

				<div class="col-lg-12" style="margin-top: 2%;">
					<div class="row">
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
							<label>Feature Name</label>
							<input type="text" name="feature_name[]" class="form-control" placeholder="Enter Feature Name">
						</div>
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
							<label>Feature Description</label>
							<input type="text" name="feature_description[]" class="form-control" placeholder="Enter Short Description">
						</div>
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
							<label>Feature Image</label>
							<input type="file" name="image[]" class="form-control">
						</div>	
					</div><br>
					<div id="TextBoxContainer2"></div>
					<button id="btnAdd2" type="button" data-toggle="tooltip" data-original-title="Add More Features" style="border: none;padding: 10px;background: #262647;color: #fff;"><i class="fa fa-plus"></i> Add More Features</button>
				</div>

				<div class="col-md-12" style="margin-top: 2%;">
					<h3>Add Specifications</h3>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="row">
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
							<label>Specification Category</label>
							<select class="form-control" name="spec_id[]">
								<option value="">Please Select Specification Category</option>
								<?php
									$spec_cat = $this->fetch->fetch_all('specification_category');
									if(isset($spec_cat)):
									foreach($spec_cat as $spec_cats):
								?>
								<option value="<?=$spec_cats->id;?>"><?=$spec_cats->name;?></option>
								<?php endforeach; endif;?>
							</select>
						</div>
						<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
							<label>Filter Category</label>
							<select class="form-control" name="filter_id[]">
								<option value="">Please Select Filter Category</option>
								<?php
									$filter_cat = $this->fetch->fetch_all('filter_table');
									if(isset($filter_cat)):
									foreach($filter_cat as $filter_cats):
								?>
								<option value="<?=$filter_cats->id;?>"><?=$filter_cats->name;?></option>
								<?php endforeach; endif;?>
							</select>
						</div>
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
							<label>Specification Name</label>
							<input type="text" name="spec_name[]" class="form-control" placeholder="Enter Specification Name">
						</div>
						<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
							<label>Specification Value</label>
							<input type="text" name="spec_value[]" class="form-control" placeholder="Enter Specification Value">
						</div>	
					</div><br>
					<div id="TextBoxContainer"></div>
					<button id="btnAdd" type="button" class="button-self" data-toggle="tooltip" data-original-title="Add More Use Cases" style="border: none;padding: 10px;background: #262647;color: #fff;"><i class="fa fa-plus"></i> Add More Specifications</button>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<?= form_submit(['name'=>'submit','value'=>'Add Product','class'=>'btn btn-primary btn-block']);?>
					</div>
				</div>
			<?=form_close();?>
		</div>
	</div>
	
	<?php include('footer.php')?>
	<script type="text/javascript" src="<?=base_url('admin/texteditor/richtexteditor/rte.js')?>"></script>
	<script>RTE_DefaultConfig.url_base='<?=base_url("admin/texteditor/richtexteditor")?>'</script>
	<script type="text/javascript" src="<?=base_url('admin/texteditor/richtexteditor/plugins/all_plugins.js')?>"></script>
	
	<script>
		var editor1 = new RichTextEditor("#div_editor1");
	</script>
	
	
	<script>
		$(function () {
			$("#btnAdd").bind("click", function () {
				var div = $("<span />");
				div.html(GetDynamicTextBox(""));
				$("#TextBoxContainer").append(div);
			});
			$("body").on("click", ".remove", function () {
				$(this).closest("span").remove();
			});
		});
		
		function GetDynamicTextBox(value) {
			return '<div class="row"><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Category</label><select class="form-control" name="spec_id[]"><option value="">Please Select Specification Category</option><?php $spec_cat = $this->fetch->fetch_all('specification_category'); if(isset($spec_cat)): foreach($spec_cat as $spec_cats): ?><option value="<?=$spec_cats->id;?>"><?=$spec_cats->name;?></option><?php endforeach; endif;?></select></div><div class="col-md-2 col-lg-2 col-sm-2 col-xs-12"><label>Filter Category</label><select class="form-control" name="filter_id[]"><option value="">Please Select Filter Category</option><?php $filter_cat = $this->fetch->fetch_all('filter_table'); if(isset($filter_cat)): foreach($filter_cat as $filter_cats): ?><option value="<?=$filter_cats->id;?>"><?=$filter_cats->name;?></option> <?php endforeach; endif;?></select></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Name</label><input type="text" name="spec_name[]" class="form-control" placeholder="Enter Specification Name"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Value</label><input type="text" name="spec_value[]" class="form-control" placeholder="Enter Specification Value"></div><div class="col-md-1 col-lg-1 col-sm-1 col-xs-1"><label>Delete</label><button type="button" class="btn btn-danger remove"><i class="fa fa-trash"></i></button></div></div><br>'
		}	
		
		//feature
		$(function () {
			$("#btnAdd2").bind("click", function () {
				var div = $("<span />");
				div.html(GetDynamicTextBox2(""));
				$("#TextBoxContainer2").append(div);
			});
			$("body").on("click", ".remove2", function () {
				$(this).closest("span").remove();
			});
		});
		
		function GetDynamicTextBox2(value) {
			return '<div class="row"><div class="col-md-3 col-lg-3 col-sm-3 col-xs-3"><label>Feature Name</label><input type="text" name="feature_name[]" class="form-control" placeholder="Enter Feature Name"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-3"><label>Feature Description</label><input type="text" name="feature_description[]" class="form-control" placeholder="Enter Feature Short Description" onclick="myFunction()"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-6"><label>Feature Image</label><input type="file" name="image[]" class="form-control"></div>	<div class="col-md-2 col-lg-2 col-sm-2 col-xs-2"><label>Delete</label><br><button type="button" class="btn btn-danger remove2"><i class="fa fa-trash"></i></button></div></div><br>'
		}
	</script>
	<script>
		$('.extra-fields-customer').click(function() {
  $('.customer_records').clone().appendTo('.customer_records_dynamic');
  $('.customer_records_dynamic .customer_records').addClass('single remove');
  $('.single .extra-fields-customer').remove();
  $('.single').append('<a href="#" class="remove-field btn-remove-customer">Remove Fields</a>');
  $('.customer_records_dynamic > .single').attr("class", "remove");

  $('.customer_records_dynamic input').each(function() {
    var count = 0;
    var fieldname = $(this).attr("name");
    $(this).attr('name', fieldname + count);
    count++;
  });

});

$(document).on('click', '.remove-field', function(e) {
  $(this).parent('.remove').remove();
  e.preventDefault();
});	
		
		$(document).ready(function() {
  $('#summernote').summernote();
});
	</script>