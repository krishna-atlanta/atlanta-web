<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Jobs</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Add Jobs</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Jobs / Add Jobs
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="addJobForm">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Job Position<span style="color: red">*</span></label>
							<?=form_input(['name'=>'job_position','class'=>'form-control','placeholder'=>'Enter Job Position','value'=>set_value('job_position')]);?>
							<span style="color: red" id="job_position_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Work Experience<span style="color: red">*</span></label>
							<?=form_input(['name'=>'work_experience','class'=>'form-control','placeholder'=>'Enter Work Experience','value'=>set_value('work_experience')]);?>
							<span style="color: red" id="work_experience_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Qualification<span style="color: red">*</span></label>
							<?=form_input(['name'=>'qualification','class'=>'form-control','placeholder'=>'Enter Qualification','value'=>set_value('qualification')]);?>
							<span style="color: red" id="qualification_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Job Location<span style="color: red">*</span></label>
							<?=form_input(['name'=>'location','class'=>'form-control','placeholder'=>'Enter Job Location','value'=>set_value('location')]);?>
							<span style="color: red" id="location_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Openings<span style="color: red">*</span></label>
							<?=form_input(['name'=>'openings','class'=>'form-control','placeholder'=>'Enter Openings','value'=>set_value('openings')]);?>
							<span style="color: red" id="openings_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Roles & Responsibilities<span style="color: red">*</span></label>
							<textarea id="summernote1" name="roles"><?=set_value('roles')?></textarea>
							<span style="color: red" id="roles_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Requirements<span style="color: red">*</span></label>
							<textarea id="summernote2" name="requirements"><?=set_value('requirements')?></textarea>
							<span style="color: red" id="requirements_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<button type="submit" class="btn btn-primary" id="submitBtn">Add Job</button>
					</div>
					<div id="msg"></div>
				</div>
			</form>
		</div>
	</div>

	
	<?php include('footer.php')?>

	<script>

$(document).ready(function(){

    $("#addJobForm")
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

		// normal inputs
		$("input[name='job_position'],\
		input[name='work_experience'],\
		input[name='qualification'],\
		input[name='location'],\
		input[name='openings']")
		.each(function(){

			let name =
			$(this).attr('name');

			if($(this).val().trim() == ''){

				$("#" + name + "_error")
				.html('This field is required');

				valid = false;
			}
		});

		// ckeditor fields
		let roles =
		$("textarea[name='roles']")
		.val()
		.trim();

		let requirements =
		$("textarea[name='requirements']")
		.val()
		.trim();

		if(roles == ''){

			$("#roles_error")
			.html('Roles field is required');

			valid = false;
		}

		if(requirements == ''){

			$("#requirements_error")
			.html('Requirements field is required');

			valid = false;
		}

		if(!valid){
			return;
		}

        // loading
        $("#submitBtn")
        .prop("disabled", true)
        .html("Saving...");

        $.ajax({

            url:
            "<?=base_url('crud/addjobs')?>",

            type:"POST",

            headers:{
                'X-Requested-With':
                'XMLHttpRequest'
            },

            data:
            $("#addJobForm").serialize(),

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#submitBtn")
                .prop("disabled", false)
                .html("Add Job");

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

                    $("#addJobForm")[0]
                    .reset();

                    // reset editors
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
                            .setData('');
                        }
                    }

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

                $("#submitBtn")
                .prop("disabled", false)
                .html("Add Job");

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


	<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
	<script>
function createNewEditor(targetElement) {
  var element = document.createElement("textarea");
  $(element)
    .addClass(".editor1")
    .appendTo(targetElement);
  return CKEDITOR.replace(element);
}

$(document).ready(function() {
  $(".editor1").each(function(_, ckeditor) {
    CKEDITOR.replace(ckeditor);
  });

  $(".chapter-video").each(function(_, chapterVideo) {
    var chapterVideoInput = $(chapterVideo).find(".file-input");
    var chapterFileUploadName = $(chapterVideo).find(".upload-file-name");
    $(chapterVideoInput).on("change", function(e) {
      var filesLength = e.target.files.length;
      if (filesLength) {
        $(chapterFileUploadName)
          .find("span")
          .text(e.target.files[0].name);
      }
    });
  });
  $(".add-chapter-para").each(function(_, addParaBtn) {
    var addTo = $(addParaBtn).data("add-to");
    $(addParaBtn).on("click", function() {
      createNewEditor(addTo);
    });
  });
  
  $(".delete-editor").on("click", function() {
    var editorsList = Object.keys(CKEDITOR.instances);
    var editorElement = $(".editor");
    editorsList.forEach(function(_, i) {
      if (i === editorsList.length - 1) {
        CKEDITOR.instances[editorsList[i]].destroy();
        $(editorElement[i]).remove();
      }
    });
  });
});

	</script>
	
	