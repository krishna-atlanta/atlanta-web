<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Use Case</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Use Case</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / View Use Case
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="editUsecaseForm" enctype="multipart/form-data" style="padding:0 30px;">
				<h3>For SEO</h3>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
							<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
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
				<div class="col-md-4">
					<div class="form-group-inner">
						<label>Select Product<span style="color: red">*</span></label>
						<select name="pro_name" class="form-control">
							<option value="<?=$ress->product_id?>"><?=$this->fetch->get_username($ress->product_id,"products","pro_name");?></option>
							<?php
								$cat = $this->fetch->fetch_all('products');
								if(isset($cat)):
								foreach($cat as $pro_cat):
							?>
							<option value="<?=$pro_cat->id;?>"><?=$pro_cat->pro_name;?></option>
							<?php endforeach; endif;?>
						</select>
						<span style="color: red" id="pro_name_error"></span>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group-inner">
						<label>Name<span style="color: red">*</span></label>
						<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Name','value'=>$ress->name]);?>
						<span style="color: red" id="name_error"></span>
					</div>
				</div>

				<div class="col-md-4">
					<div class="form-group-inner">
						<label>Category<span style="color: red">*</span></label>
						<select class="form-control" name="category">
							<option value="<?=$ress->category?>"><?=$ress->category?></option>
							<option value="Fleet Telematics">Fleet Telematics</option>
							<option value="Logistics & Delivery Services">Logistics &amp; Delivery Services</option>
							<option value="Car Sharing, Rental & Leasing">Car Sharing, Rental &amp; Leasing</option>
							<option value="E-Mobility Management">E-Mobility Management</option>
							<option value="Utility & Emergency Transport">Utility &amp; Emergency Transport</option>
							<option value="Agriculture, Construction & Mining">Agriculture, Construction &amp; Mining</option>
							<option value="Assets & Personal">Assets &amp; Personal</option>
							<option value="Driver Safety">Driver Safety</option>
						</select>
						<span style="color: red" id="category_error"></span>
					</div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Introduction(Upto 60 Words)<span style="color: red">*</span></label>
							<textarea class="form-control" name="introduction"><?=$ress->introduction?></textarea>
							<span style="color: red" id="introduction_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Challenge<span style="color: red">*</span></label>
							<textarea id="summernote2" name="challenge"><?=$ress->challenge?></textarea>
							<span style="color: red" id="challenge_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Solution<span style="color: red">*</span></label>
							<textarea id="summernote3" name="solution"><?=$ress->solution?></textarea>
							<span style="color: red" id="solution_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Benefits<span style="color: red">*</span></label>
							<textarea id="summernote4" name="benefits"><?=$ress->benefits?></textarea>
							<span style="color: red" id="benefits_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Why Atlanta<span style="color: red">*</span></label>
							<textarea id="summernote5" name="why"><?=$ress->why?></textarea>
							<span style="color: red" id="why_error"></span>
						</div>
					</div>
				</div>

				<div class="col-md-6 col-lg-6 col-sm-6 col-xs-6" style="margin-top: 2%;">
					<label>Banner Images</label><br>
					<input type="file" name="banner_img" class="form-control" accept="image/*">
					<input type="hidden" name="bimg" value="<?=$ress->banner_img?>">
					<img src="<?=base_url('assets/use_cases/'.$ress->banner_img)?>" style="width: 100px">
					<span style="color: red" id="banner_img_error"></span>
				</div>

				<div class="col-md-6 col-lg-6 col-sm-6 col-xs-6" style="margin-top: 2%;">
					<label>Image</label><br>
					<input type="file" name="img" class="form-control" accept="image/*">
					<input type="hidden" name="img2" value="<?=$ress->img?>">
					<img src="<?=base_url('assets/use_cases/'.$ress->img)?>" style="width: 100px">
					<span style="color: red" id="img_error"></span>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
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
						<button type="submit" class="btn btn-primary" id="updateBtn">SAVE</button>
					</div>
					<div id="msg"></div>
				</div>
			</form>
		</div>
	</div>

	
	<?php include('footer.php')?>

	<script>

$(document).ready(function(){

    $("#editUsecaseForm")
    .submit(function(e){

        e.preventDefault();

        // clear old errors
        $(".text-danger").html('');

        $("#msg").html('');

        // loading
        $("#updateBtn")
        .prop("disabled", true)
        .html("Updating...");

        let formData =
        new FormData(this);

        $.ajax({

            url:
            "<?=base_url('crud/editusecase/'.$ress->id)?>",

            type:"POST",

            headers:{
                'X-Requested-With':
                'XMLHttpRequest'
            },

            data:formData,

            processData:false,

            contentType:false,

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#updateBtn")
                .prop("disabled", false)
                .html("SAVE");

                // validation error
                if(
                    data.status ==
                    'validation_error'
                ){

                    $.each(
                        data.errors,
                        function(key,value){

                            $("#" + key + "_error")
                            .html(value);

                        }
                    );

                    return;
                }

                // success
                if(data.status == 'success'){

                    $("#msg").html(

                        '<div class="alert alert-success">'+
                        data.message+
                        '</div>'
                    );

                    Swal.fire({

                        icon:'success',

                        title:'Success',

                        text:data.message,

                        timer:1500,

                        showConfirmButton:false

                    });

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

                console.log(
                    xhr.responseText
                );

                $("#updateBtn")
                .prop("disabled", false)
                .html("SAVE");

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