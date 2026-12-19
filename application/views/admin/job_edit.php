<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Job | Atlanta Systems</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Update Job</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Jobs / Update Job
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="editJobForm">
				<h3>For SEO</h3>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Job Position<span style="color: red">*</span></label>
							<?=form_input(['name'=>'job_position','class'=>'form-control','placeholder'=>'Enter Job Position','value'=>$ress->job_position]);?>
							<span style="color: red" id="job_position_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Work Experience<span style="color: red">*</span></label>
							<?=form_input(['name'=>'work_experience','class'=>'form-control','placeholder'=>'Enter Work Experience','value'=>$ress->work_experience]);?>
							<span style="color: red" id="work_experience_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Qualification<span style="color: red">*</span></label>
							<?=form_input(['name'=>'qualification','class'=>'form-control','placeholder'=>'Enter Qualification','value'=>$ress->qualification]);?>
							<span style="color: red" id="qualification_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Job Location<span style="color: red">*</span></label>
							<?=form_input(['name'=>'location','class'=>'form-control','placeholder'=>'Enter Job Location','value'=>$ress->location]);?>
							<span style="color: red" id="location_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Openings<span style="color: red">*</span></label>
							<?=form_input(['name'=>'openings','class'=>'form-control','placeholder'=>'Enter Openings','value'=>$ress->openings]);?>
							<span style="color: red" id="openings_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Work Experience<span style="color: red">*</span></label>
							<?=form_input(['name'=>'work_experience','class'=>'form-control','placeholder'=>'Enter Work Experience','value'=>$ress->work_experience]);?>
							<span style="color: red" id="work_experience_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Qualification<span style="color: red">*</span></label>
							<?=form_input(['name'=>'qualification','class'=>'form-control','placeholder'=>'Enter Qualification','value'=>$ress->qualification]);?>
							<span style="color: red" id="qualification_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Roles & Responsibilities<span style="color: red">*</span></label>
							<textarea id="summernote1" name="roles"><?=$ress->roles?></textarea>
							<span style="color: red" id="roles_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Requirements<span style="color: red">*</span></label>
							<textarea id="summernote2" name="requirements"><?=$ress->requirements?></textarea>
							<span style="color: red" id="requirements_error"></span>
						</div>
					</div>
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

    $("#editJobForm")
    .submit(function(e){

        e.preventDefault();

        // update ckeditor
        if(typeof CKEDITOR !== 'undefined'){

            for(instance in CKEDITOR.instances){

                CKEDITOR
                .instances[instance]
                .updateElement();

            }
        }

        // clear old errors
        $(".text-danger").html('');

        $("#msg").html('');

        // client validation
        let valid = true;

        let fields = [

            'job_position',
            'work_experience',
            'qualification',
            'location',
            'openings'

        ];

        $.each(
            fields,
            function(index,field){

                let value =
                $(
                    '[name="'+field+'"]'
                )
                .val()
                .trim();

                if(value == ''){

                    $("#" + field + "_error")
                    .html(
                        'This field is required'
                    );

                    valid = false;
                }

            }
        );

        // ckeditor fields
        let roles =
        $('[name="roles"]')
        .val()
        .trim();

        let requirements =
        $('[name="requirements"]')
        .val()
        .trim();

        if(roles == ''){

            $("#roles_error")
            .html(
                'Roles field is required'
            );

            valid = false;
        }

        if(requirements == ''){

            $("#requirements_error")
            .html(
                'Requirements field is required'
            );

            valid = false;
        }

        if(!valid){
            return;
        }

        // loading
        $("#updateBtn")
        .prop("disabled", true)
        .html("Updating...");

        $.ajax({

            url:
            "<?=base_url('crud/editjobs/'.$ress->id)?>",

            type:"POST",

            headers:{
                'X-Requested-With':
                'XMLHttpRequest'
            },

            data:
            $("#editJobForm")
            .serialize(),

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