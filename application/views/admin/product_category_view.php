<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Edit Product Category</title>
	<style>
		.text-danger{
			color:#ff0000;
			font-size:12px;
		}
	</style>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Edit Product Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / Edit Product Category
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="updateCategoryForm" enctype="multipart/form-data">
				<h3>For SEO</h3>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
						<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
						<span class="text-danger" id="title_error"></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
						<textarea class="form-control" name="meta_description" style="height: 40px" placeholder="Enter Meta Description"><?=$ress->meta_description?></textarea>
						<span class="text-danger" id="meta_description_error"></span>
					</div>
				</div>
				
				<h3 style="margin-top: 10%;">For Front End</h3>
				<div class="col-md-6">
					<div class="form-group-inner">
						<label>Product Category Name<span style="color: red">*</span></label>
						<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Product Category Name','value'=>$ress->name]);?>
						<span class="text-danger" id="name_error"></span>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group-inner">
						<label>Category Image</label>
						<input type="file" name="features_img" class="form-control" accept="image/*">
						<input type="hidden" name="featureimg" value="<?=$ress->features_img?>">
						<span class="text-danger" id="features_img_error"></span>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group-inner">
						<label>Uploaded Category Image</label>
						<img src="<?=base_url('assets/product_category/'.$ress->features_img)?>" style="width: 100px">
					</div>
				</div>

				<div class="col-md-9" style="margin-top: 3%;">
					<div class="form-group-inner">
						<label>Short Description<span style="color: red">*</span></label>
						<textarea class="form-control" name="short_description" style="height: 40px" placeholder="Enter Short Description"><?=$ress->short_description?></textarea>
						<span class="text-danger" id="short_description_error"></span>
					</div>
				</div>

				<div class="col-md-3" style="margin-top: 3%;">
					<label>Status</label>
					<select class="form-control" name="status">
						<?php
							$status = $ress->status;
							if($status=="1"){
						?>
						<option value="1" selected>Active</option>
						<option value="0">Inactive</option>
						<?php } else{?>
						<option value="0" selected>Inactive</option>
						<option value="1">Active</option>
						<?php }?>
					</select>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<button type="submit" class="btn btn-primary" id="updateBtn">Update Category</button>
					</div>
					<div id="msg"></div>
				</div>
			</form>
		</div>
	</div>

	<?php include('footer.php')?>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

	<script>

$(document).ready(function(){

    $("#updateCategoryForm").submit(function(e){

        e.preventDefault();

        // clear old errors
        $(".text-danger").html('');

        $("#msg").html('');

        // form data
        let formData = new FormData(this);

        // loading
        $("#updateBtn")
        .prop("disabled", true)
        .html("Updating...");

        $.ajax({

            url:
            "<?=base_url('crud/product_category_update/'.$ress->id)?>",

            type:"POST",

            data:formData,

            processData:false,

            contentType:false,

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#updateBtn")
                .prop("disabled", false)
                .html("Update Category");

                // validation errors
                if(data.status == 'validation_error'){

                    $.each(data.errors,function(key,value){

                        $("#" + key + "_error")
                        .html(value);

                    });

                    return;
                }

                // success
                if(data.status == 'success'){

                    $("#msg").html(

                        '<div class="alert alert-success">'+
                        data.message+
                        '</div>'
                    );

                    return;
                }

                // other error
                $("#msg").html(

                    '<div class="alert alert-danger">'+
                    data.message+
                    '</div>'
                );
            },

            error:function(xhr){

                console.log(xhr.responseText);

                $("#updateBtn")
                .prop("disabled", false)
                .html("Update Category");

                $("#msg").html(

                    '<div class="alert alert-danger">'+
                    'Something went wrong'+
                    '</div>'
                );
            }

        });

    });

});

</script>