<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Wiki Subcategory | Atlanta Systems</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Update Wiki Subcategory</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Wiki / Update Wiki Subcategory
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row no-gutter row-back"><br>
			<form id="editWikiSubcategoryForm">
			    <div class="row">

			        <div class="col-lg-6 col-md-6 col-sm-6">
			            <div class="form-group">
			                <label>Select Product <span style="color:red">*</span></label>
			                <select name="product_id" class="form-control">
			                    <option value="<?=$ress->pid?>"><?=$this->fetch->get_username($ress->pid,"products","pro_name");?></option>
								<?php
									$pro = $this->fetch->fetch_all('products');
									if(isset($pro)):
									foreach($pro as $product):
								?>
								<option value="<?=$product->id;?>"><?=$product->pro_name;?></option>
								<?php endforeach; endif;?>
			                </select>
			            </div>
			        </div>

			        <div class="col-lg-6 col-md-6 col-sm-6">
			            <div class="form-group">
			                <label>Select Wiki Category <span style="color:red">*</span></label>
			                <select name="wiki_category_id" class="form-control">
			                    <option value="<?=$ress->wiki_category?>"><?=$this->fetch->get_username($ress->wiki_category,"wiki_category","name");?></option>
								<?php
									$wc = $this->fetch->fetch_all('wiki_category');
									if(isset($wc)):
									foreach($wc as $wcs):
								?>
								<option value="<?=$wcs->id;?>"><?=$wcs->name;?></option>
								<?php endforeach; endif;?>
			                </select>
			            </div>
			        </div>

			    </div>

			    <div class="row" style="margin-top:20px;">
			        <div class="col-lg-6 col-md-6 col-sm-6">
			            <div class="form-group">
			                <label>Subcategory Name <span style="color:red">*</span></label>
			                <?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Wiki Sub Category Name','value'=>$ress->subcategory]);?>
			            </div>
			        </div>

			        <div class="col-lg-6 col-md-6 col-sm-6">
			            <div class="form-group">
			                <label>Status <span style="color:red">*</span></label>
			                <select name="status" class="form-control">
			                    <option value="1" <?= ($ress->status == 1) ? 'selected' : ''; ?>>Active</option>
			                    <option value="0" <?= ($ress->status == 0) ? 'selected' : ''; ?>>Deactive</option>
			                </select>
			            </div>
			        </div>
			    </div>

			    <div class="row" style="margin-top:20px;">
			        <div class="col-lg-12">
			            <button type="submit" class="btn btn-primary" id="updateSubcategoryBtn">
			                Update Wiki Subcategory
			            </button>
			        </div>
			    </div>
			    <div class="row">
				    <div class="col-lg-12">
				        <div id="responseMsg"></div>
				    </div>
				</div>

			</form>
		</div>
	</div>

	<?php include('footer.php')?>

	<script>
$(document).ready(function () {

    $('#editWikiSubcategoryForm').on('submit', function (e) {
        e.preventDefault();

        let submitBtn = $(this).find('button[type="submit"]');

        $.ajax({
            url: "<?= base_url('crud/editwikisubcat/'.$ress->id); ?>",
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