<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Blog | Atlanta Systems</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Update Blog</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Blog / Update Blog
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="editBlogForm" method="POST" enctype="multipart/form-data">
				<h3>For SEO</h3>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
							<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title,'maxlength'=>'60']);?>
							<span style="color: red" id="title_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
							<?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>$ress->meta_description]);?>
							<span style="color: red" id="meta_description_error"></span>
						</div>
					</div>
				</div>
				
				<h3 style="margin-top: 10%;">For Front End</h3>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Heading<span style="color: red">*</span></label>
							<?=form_input(['name'=>'heading','class'=>'form-control','placeholder'=>'Enter Blog Heading','value'=>$ress->heading]);?>
							<span style="color: red" id="heading_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Category<span style="color: red">*</span></label>
							<select class="form-control" name="category">
								<option value="<?=$ress->category?>"><?=$ress->category?></option>
								<option value="GPS Fleet Tracking">GPS Fleet Tracking</option>
								<option value="IOT">IOT</option>
								<option value="Fleet Management">Fleet Management</option>
								<option value="Fleet Optimization">Fleet Optimization</option>
								<option value="Fuel Management">Fuel Management</option>
								<option value="EV Vehicles">EV Vehicles</option>
								<option value="Solutions">Solutions</option>
								<option value="ADAS">ADAS</option>
								<option value="Asset Tracking">Asset Tracking</option>
								<option value="Personal Tracking">Personal Tracking</option>
							</select>
							<span style="color: red" id="category_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Short Description(Upto 160 Character)<span style="color: red">*</span></label>
							<textarea class="form-control" name="short_description"><?=$ress->short_description?></textarea>
							<span style="color: red" id="short_description_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Table of Content<span style="color: red">*</span></label>
							<textarea class="summernote6" name="table_of_content"><?=$ress->table_of_content?></textarea>
							<span style="color: red" id="table_of_content_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Blog Description<span style="color: red">*</span></label>
							<textarea id="summernote3" name="description"><?=$ress->description?></textarea>
							<span style="color: red" id="description_error"></span>
						</div>
					</div>
				</div>

				<div class="col-md-8 col-lg-8 col-sm-8 col-xs-8" style="margin-top: 2%;">
					<label>Image</label><br>
					<input type="hidden" name="img2" value="<?=$ress->img?>">
					<input type="file" name="img" class="form-control" accept="image/*">
					<span style="color: red" id="img_error"></span>
				</div>

				<div class="col-md-4 col-lg-4 col-sm-4 col-xs-4" style="margin-top: 2%;">
					<label>Uploaded Image</label><br>
					<img src="<?=base_url('assets/img/blog/'.$ress->img)?>" style="width: 100px">	
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Benefits</label>
							<textarea id="summernote4" name="benefits"><?=$ress->benefits?></textarea>
							<span style="color: red" id="benefits_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Why Atlanta</label>
							<textarea id="summernote5" name="why_atlanta"><?=$ress->why_atlanta?></textarea>
							<span style="color: red" id="why_atlanta_error"></span>
						</div>
					</div>
				</div>

				<div class="col-md-6 col-lg-6 col-sm-6 col-xs-6" style="margin-top: 2%;">
					<label>Banner Images<span style="color: red">*</span></label><br>
					<input type="file" name="banner_img" class="form-control" accept="image/*">	
					<input type="hidden" name="bimg" value="<?=$ress->banner_img?>">
					<span style="color: red" id="banner_img_error"></span>
				</div>

				<div class="col-md-3 col-lg-3 col-sm-3 col-xs-3" style="margin-top: 2%;">
					<label>Uploaded Banner Images<span style="color: red">*</span></label><br>
					<img src="<?=base_url('assets/img/blog/'.$ress->banner_img)?>" style="width: 100px">
				</div>

				<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-top: 2%;">
					<label>Status</label>
					<select class="form-control" name="status">
						<?php $status = $ress->status;
							if($status=='1'):
						?>
						<option value="1">Active</option>
						<option value="0">Deactive</option>
						<?php else: ?>
						<option value="0">Deactive</option>
						<option value="1">Active</option>
						<?php endif;?>
					</select>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<button type="submit" class="btn btn-primary" id="updateBlogBtn">Save</button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<?php include('footer.php')?>

	<script>

$(document).ready(function(){

    $("#editBlogForm").on(
        'submit',
        function(e){

            e.preventDefault();

            // clear errors
            $(".text-danger").html('');

            // button loading
            $("#updateBlogBtn")
            .prop("disabled", true)
            .html("Please Wait...");

            // CKEDITOR update
            if(
                typeof CKEDITOR
                !== 'undefined'
            ){

                for(
                    instance in
                    CKEDITOR.instances
                ){

                    CKEDITOR
                    .instances[instance]
                    .updateElement();
                }
            }

            // form data
            let formData =
            new FormData(this);

            $.ajax({

                url:
                "<?=base_url(
                'crud/editblog/'.$ress->id
                );?>",

                type:"POST",

                data:formData,

                processData:false,

                contentType:false,

                dataType:"json",

                success:function(data){

                    // reset button
                    $("#updateBlogBtn")
                    .prop("disabled", false)
                    .html("Save");

                    // validation
                    if(
                        data.status ==
                        'validation_error'
                    ){

                        $.each(

                            data.errors,

                            function(key,val){

                                $("#"+key+"_error")
                                .html(val);

                            }

                        );

                        return;
                    }

                    // success
                    if(
                        data.status ==
                        'success'
                    ){

                        Swal.fire({

                            icon:'success',

                            title:'Success',

                            text:data.message,

                            timer:2000,

                            showConfirmButton:false

                        });

                        return;
                    }

                    // error
                    Swal.fire({

                        icon:'error',

                        title:'Error',

                        text:data.message

                    });

                },

                error:function(xhr){

                    $("#updateBlogBtn")
                    .prop("disabled", false)
                    .html("Save");

                    console.log(
                        xhr.responseText
                    );

                    Swal.fire({

                        icon:'error',

                        title:'Error',

                        text:
                        'Something went wrong'

                    });

                }

            });

        }
    );

});

</script>