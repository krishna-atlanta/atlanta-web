<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Wiki Category | Atlanta Systems</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Update Wiki Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Wiki / Update Wiki Category
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back"><br>

			<form id="editWikiCategoryForm" style="padding:0 30px;">

			    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			        <div class="form-group-inner">
			            <label>
			                Wiki Category Name
			                <span style="color:red">*</span>
			            </label>

			            <input type="text"
			                   name="name"
			                   class="form-control"
			                   placeholder="Enter Wiki Category Name"
			                   value="<?= $ress->name; ?>">
			        </div>
			    </div>

			    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			        <label>Status</label>
			        <select class="form-control" name="status">
			            <?php if($ress->status == '1'): ?>
			                <option value="1">Active</option>
			                <option value="0">Deactive</option>
			            <?php else: ?>
			                <option value="0">Deactive</option>
			                <option value="1">Active</option>
			            <?php endif; ?>
			        </select>
			    </div>

			    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:3%;">
			        <div class="login-social-inner">
			            <button type="submit" class="btn btn-primary">
			                SAVE
			            </button>
						<div id="responseMsg" style="margin-bottom:15px;"></div>
			        </div>
			    </div>

			</form>
		</div>
	</div>

	<?php include('footer.php')?>
	<!--- update--->
	<script>
$(document).ready(function () {

    $('#editWikiCategoryForm').on('submit', function (e) {
        e.preventDefault();

        let submitBtn = $(this).find('button[type="submit"]');

        $.ajax({
            url: "<?= base_url('crud/editwikicat/'.$ress->id); ?>",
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
                submitBtn.html('SAVE');
            }
        });
    });

});
</script>

<!----order rearrange-->
	<script>
$(document).ready(function(){

    $('.move-up').click(function(){
        let id = $(this).data('id');
        updateOrder(id, 'up');
    });

    $('.move-down').click(function(){
        let id = $(this).data('id');
        updateOrder(id, 'down');
    });

    function updateOrder(id, direction)
    {
        $.ajax({
            url: "<?= base_url('crud/updateWikiCategoryOrder'); ?>",
            type: "POST",
            data: {
                id: id,
                direction: direction
            },
            dataType: "json",
            success: function(response)
            {
                if(response.status)
                {
                    location.reload();
                }
                else
                {
                    alert(response.message);
                }
            },
            error: function()
            {
                alert('Something went wrong');
            }
        });
    }

});
</script>