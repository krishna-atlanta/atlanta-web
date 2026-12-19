<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Blog</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Add Blog</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Blog / Add Blog
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<form id="addBlogForm" method="POST" enctype="multipart/form-data">
				<h3>For SEO</h3>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
							<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>set_value('title')]);?>
							<span style="color: red" id="title_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
							<?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>set_value('meta_description')]);?>
							<span style="color: red" id="meta_description_error"></span>
						</div>
					</div>
				</div>
				
				<h3 style="margin-top: 10%;">For Front End</h3>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Heading<span style="color: red">*</span></label>
							<?=form_input(['name'=>'heading','class'=>'form-control','placeholder'=>'Enter Blog Heading','value'=>set_value('heading')]);?>
							<span style="color: red" id="heading_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Category<span style="color: red">*</span></label>
							<select class="form-control" name="category">
								<option value="">Please Select</option>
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
							<textarea class="form-control" name="short_description"><?=set_value('short_description')?></textarea>
							<span style="color: red" id="short_description_error"></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Table of Content<span style="color: red">*</span></label>
							<textarea class="summernote6" name="table_of_content"><?=set_value('table_of_content')?></textarea>
							<span style="color: red" id="table_of_content_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Blog Description<span style="color: red">*</span></label>
							<textarea id="summernote3" name="description"><?=set_value('description')?></textarea>
							<span style="color: red" id="description_error"></span>
						</div>
					</div>
				</div>

				<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" style="margin-top: 2%;">
						<label>Image</label><br>
						<input type="file" name="img" class="form-control" accept="image/*">
						<span class="text-danger" id="img_error"></span>	
					</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Benefits</label>
							<textarea id="summernote4" name="benefits"><?=set_value('benefits')?></textarea>
							<span style="color: red" id="benefits_error"></span>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Why Atlanta</label>
							<textarea id="summernote5" name="why_atlanta"><?=set_value('why_atlanta')?></textarea>
							<span style="color: red" id="why_atlanta_error"></span>
						</div>
					</div>
				</div>

				<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<label>Banner Images<span style="color: red">*</span></label><br>
					<input type="file" name="banner_img" class="form-control" accept="image/*">	
					<span class="text-danger" id="banner_img_error"></span>	
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<button type="submit" class="btn btn-primary" id="blogBtn">Add Blog</button>
					</div>
				</div>
			</form>
		</div>
	</div>

	
	<?php include('footer.php')?>


	<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
	<script>
		/*
 * Included Jquery
 */
/*
https://drive.google.com/uc?export=view&id=1MAcF2ydw_b_9ZNhBpnw03euC1GhSULmW
*/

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

<script>

$(document).ready(function(){

    // =========================
    // ADD BLOG AJAX
    // =========================

    $("#addBlogForm").on(
        'submit',
        function(e){

            e.preventDefault();

            // clear errors
            $(".text-danger").html('');

            // loading
            $("#blogBtn")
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
                'crud/addblog'
                );?>",

                type:"POST",

                data:formData,

                processData:false,

                contentType:false,

                dataType:"json",

                success:function(data){

                    // reset button
                    $("#blogBtn")
                    .prop("disabled", false)
                    .html("Add Blog");

                    // =====================
                    // VALIDATION ERRORS
                    // =====================

                    if(
                        data.status ===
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

                    // =====================
                    // SUCCESS
                    // =====================

                    if(
                        data.status ===
                        'success'
                    ){

                        Swal.fire({

                            icon:'success',

                            title:'Success',

                            text:data.message,

                            timer:2000,

                            showConfirmButton:false

                        });

                        // reset form
                        $("#addBlogForm")[0]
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

                    // =====================
                    // ERROR
                    // =====================

                    Swal.fire({

                        icon:'error',

                        title:'Error',

                        text:data.message

                    });

                },

                error:function(xhr){

                    $("#blogBtn")
                    .prop("disabled", false)
                    .html("Add Blog");

                    console.log(xhr.responseText);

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