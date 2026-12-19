<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Wiki Category | Atlanta Systems</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Add Wiki Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Wiki / Add Wiki Category
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<?php
		$for_err   = $this->session->userdata('feedback');
		$for_class = $this->session->userdata('feedback_class');

		if($for_err):
		?>
		    <div class="alert alert-dismissible <?= $for_class; ?>">
		        <button type="button" class="close" data-dismiss="alert">&times;</button>
		        <?= $for_err; ?>
		    </div>
		<?php
		$this->session->unset_userdata('feedback');
		$this->session->unset_userdata('feedback_class');
		endif;
		?>
	</div>

	<div class="container">
		<div class="row no-gutter row-back"><br>
			<form id="wikiCategoryForm">
			    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			        <div class="form-group-inner">
			            <label>Wiki Category Name<span style="color:red">*</span></label>

			            <input type="text" name="name" class="form-control" placeholder="Enter Wiki Category Name">
			        </div>
			    </div>

			    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="margin-top:2.5%;">
			        <div class="login-social-inner">
			            <button type="submit" class="btn btn-primary">
			                Add Wiki Category
			            </button>

						<div id="responseMsg" style="margin-top:10px;"></div>
			        </div>
			    </div>
			</form>
		</div>
	</div>

	<?php include('footer.php')?>

	<script>
$(document).ready(function () {

    $('#wikiCategoryForm').on('submit', function (e) {
        e.preventDefault();

        let submitBtn = $(this).find('button[type="submit"]');

        $.ajax({
            url: "<?= base_url('crud/addwikicategory'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            beforeSend: function () {

                submitBtn.prop('disabled', true);

                submitBtn.html(`
                    <i class="fa fa-spinner fa-spin"></i> Processing...
                `);

                $('#responseMsg').html(`
                    <div class="alert alert-info alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Please wait, your request is being processed...
                    </div>
                `);
            },
            success: function (response) {

                if (response.status == true) {

                    $('#responseMsg').html(`
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            ${response.message}
                        </div>
                    `);

                    $('#wikiCategoryForm')[0].reset();

                } else {

                    $('#responseMsg').html(`
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            ${response.message}
                        </div>
                    `);
                }
            },
            error: function () {
                $('#responseMsg').html(`
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Something went wrong. Please try again.
                    </div>
                `);
            },
            complete: function () {

                submitBtn.prop('disabled', false);

                submitBtn.html(`
                    Add Wiki Category
                `);
            }
        });
    });

});
</script>