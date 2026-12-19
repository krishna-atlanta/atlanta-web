<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		
		<section class="product_banner  pt-50 pb-50">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-12">
						<h2 class="self-h2"><?=$careers->job_position?></h2>
						<p><i class="fas fa-map-marker-alt"></i> <?=$careers->location?></p>
						<p class="product_description">
							No. Of Openings: <?=$careers->openings?><br>
							Work Experience: <?=$careers->work_experience?><br>
							Qualification: <?=$careers->qualification?>
						</p>
						<h4>Roles &amp; Responsibility</h4>
						<?=$careers->roles?><br>
						
						<h4>Requirements</h4>
						<?=$careers->requirements?>
						<br>
						<a href="javascript:;" class="product-btn hidden-lg hidden-md edit"  data-toggle="modal" data-target=".edits" data-name="<?=$careers->job_position?>" >Apply Now</a>
					</div>
				</div>
			</div>
		</section>

       <?php include("footer.php")?>
		<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){   
				var name = $(this).data('name');   
				$('.edits').modal('show'); 
				$('input#name').val(name);  
			});
			
			$(".close").click(function(){
            $(".modal").modal('hide');
        });
		});
	 </script>
	
	<!-- Edit Modal-->
    <div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <center>
						<h4 class="modal-title" id="myModalLabel">Apply Online</h4>
					</center>
					<span>Note: <span style="color: red">*</span> fields are mandatory</span>
                </div>
					<?=form_open_multipart("email_send/sendCareer", ['id' => 'career_form'])?>
                		<div class="modal-body">
							<div class="container-fluid">
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Apply For</strong></label>
										<input type="text" class="form-control" id="name" name="job_position">
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>First Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="fname" placeholder="First Name">
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Last Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="lname" placeholder="Last Name">
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Email<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="email" placeholder="Email Address">
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Contact Number<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="contact" placeholder="Contact Number">
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Highest Qualification<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="qualification" placeholder="Highest Qualification">
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Experience<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="experience" placeholder="Experience">
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Write Something about yourself<span style="color: red">*</span></strong></label>
										<textarea class="form-control" name="description"></textarea>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Upload Resume (Only doc & PDF)<span style="color: red">*</span></strong></label>
										<input type="file" class="form-control" accept=".doc,.docx,application/msword,application/pdf" name="resume">
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12 col-sm-12">
								<div class="g-recaptcha" id="recaptcha_form6"></div>
							</div>
						</div>
						<br>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>

							<button type="submit" class="btn btn-success" id="career_btn"><span class="glyphicon glyphicon-send"></span> </i> Apply</button>
						</div>
				<?=form_close()?>
            </div>
        </div>
    </div>
<!-- /.modal -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("career_form");
    if (!form) return;

    const submitBtn = document.getElementById("career_btn");

    function clearErrors() {
        form.querySelectorAll(".error-text").forEach(el => el.remove());
    }

    function showError(element, message) {
        const error = document.createElement("div");
        error.className = "error-text";
        error.style.color = "red";
        error.style.fontSize = "12px";
        error.innerText = message;
        element.closest(".col-md-6, .col-md-12").appendChild(error);
    }

    function validEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validPhone(phone) {
        return /^[0-9]{10}$/.test(phone);
    }

    function validFile(file) {
        return [
            "application/pdf",
            "application/msword",
            "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
        ].includes(file.type);
    }

    form.addEventListener("submit", function (e) {

        e.preventDefault(); // 🔥 page refresh STOP
        clearErrors();

        let valid = true;

        const fname = form.querySelector('[name="fname"]');
        const lname = form.querySelector('[name="lname"]');
        const email = form.querySelector('[name="email"]');
        const contact = form.querySelector('[name="contact"]');
        const qualification = form.querySelector('[name="qualification"]');
        const experience = form.querySelector('[name="experience"]');
        const description = form.querySelector('[name="description"]');
        const resume = form.querySelector('[name="resume"]');

        if (fname.value.trim().length < 2) { showError(fname,"First name required"); valid=false; }
        if (lname.value.trim().length < 2) { showError(lname,"Last name required"); valid=false; }
        if (!validEmail(email.value.trim())) { showError(email,"Valid email required"); valid=false; }
        if (!validPhone(contact.value.trim())) { showError(contact,"10 digit number required"); valid=false; }
        if (qualification.value.trim().length < 2) { showError(qualification,"Qualification required"); valid=false; }
        if (experience.value.trim().length < 1) { showError(experience,"Experience required"); valid=false; }
        if (description.value.trim().length < 10) { showError(description,"Minimum 10 characters"); valid=false; }

        if (!resume.files.length) {
            showError(resume,"Upload resume");
            valid=false;
        } else if (!validFile(resume.files[0])) {
            showError(resume,"Only PDF / DOC / DOCX allowed");
            valid=false;
        }

        if (grecaptcha.getResponse(captchaWidgets.form6) === "") {
            showError(document.getElementById("recaptcha_form6"),"Verify captcha");
            valid=false;
        }

        // ❌ invalid → STOP
        if (!valid) return;

        // ✅ valid → submit
        submitBtn.disabled = true;
        submitBtn.innerHTML = "Applying...";
        form.submit();
    });

});
</script>

