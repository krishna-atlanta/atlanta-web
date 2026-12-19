<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Edit Specification Category</title>
	<?php include('header.php')?>
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Edit Specification Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / Edit Specification Category
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="updateSpecificationCategoryForm">
				<div class="col-md-9">
					<label>Specification Category Name<span style="color: red">*</span></label>
					<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Specification Category Name','value'=>$ress->name]);?>
					<span style="color: red" id="name_error"></span>
				</div>

				<div class="col-md-3">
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
						<button type="submit" class="btn btn-primary" id="updateBtn">Update Specification Category</button>
					</div>
					<div id="msg"></div>
				</div>
			</form>
		</div>
	</div>

	<?php include('footer.php')?>
	<script>

$(document).ready(function(){

    $("#updateSpecificationCategoryForm")
    .submit(function(e){

        e.preventDefault();

        // clear old errors
        $(".text-danger").html('');

        $("#msg").html('');

        // client validation
        let name = $("input[name='name']")
        .val()
        .trim();

        if(name == ''){

            $("#name_error")
            .html(
                'Specification Category Name is required'
            );

            return;
        }

        // loading
        $("#updateBtn")
        .prop("disabled", true)
        .html("Updating...");

        $.ajax({

            url:
            "<?=base_url('crud/specification_category_update/'.$ress->id)?>",

            type:"POST",

            data:
            $("#updateSpecificationCategoryForm")
            .serialize(),

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#updateBtn")
                .prop("disabled", false)
                .html(
                    "Update Specification Category"
                );

                // validation errors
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
                .html(
                    "Update Specification Category"
                );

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