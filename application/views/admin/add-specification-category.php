<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Specification Category</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Add Specification Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / Add Specification Category
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="specificationCategoryForm">
				<div class="col-md-12">
					<div class="form-group-inner">
						<label>Specification Category Name<span style="color: red">*</span></label>
						<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Specification Category Name','value'=>set_value('name')]);?>
						<span style="color: red" id="name_error"></span>
					</div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<button type="submit" class="btn btn-primary" id="submitBtn">Add Specification Category</button>
					</div>
					<div id="msg"></div>
				</div>
			</form>
		</div>
	</div>

	<?php include('footer.php')?>
	<script>

$(document).ready(function(){

    $("#specificationCategoryForm").submit(function(e){

        e.preventDefault();

        // clear old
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
        $("#submitBtn")
        .prop("disabled", true)
        .html("Saving...");

        $.ajax({

            url:
            "<?=base_url('crud/addspecificationcategory')?>",

            type:"POST",

            data:
            $("#specificationCategoryForm")
            .serialize(),

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#submitBtn")
                .prop("disabled", false)
                .html(
                    "Add Specification Category"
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

                    $("#specificationCategoryForm")[0]
                    .reset();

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

                $("#submitBtn")
                .prop("disabled", false)
                .html(
                    "Add Specification Category"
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