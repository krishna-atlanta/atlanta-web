<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Add Wiki Subcategory | Atlanta Systems</title>
	<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Add Wiki Subcategory</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Wiki / Add Wiki Subcategory
				</p>
			</div>
		</div>
	</div>


	<div class="container">
		<div class="row no-gutter row-back"><br>
			<form id="wikiSubcategoryForm">
			    <div class="row">

			        <div class="col-md-4">
			            <div class="form-group">
			                <label>Select Product</label>
			                <select name="product_id" class="form-control" required>
			                    <option value="">Select Product</option>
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

			        <div class="col-md-4">
			            <div class="form-group">
			                <label>Select Wiki Category</label>
			                <select name="wiki_category_id" class="form-control" required>
			                    <option value="">Select Wiki Category</option>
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

			    <hr>

			    <div id="subcategoryWrapper">

			        <div class="subcategoryRow row" style="margin-bottom:10px;">
			            <div class="col-md-10">
			                <input type="text" name="subcategory_name[]" class="form-control" placeholder="Enter Subcategory Name">
			            </div>
			            <div class="col-md-2">
			                <button type="button" class="btn btn-danger removeRow" style="display:none;">
			                    Remove
			                </button>
			            </div>
			        </div>

			    </div>

			    <div class="row" style="margin-top:15px;">
			        <div class="col-md-12">
			            <button type="button" class="btn btn-info" id="addMoreSubcategory">
			                <i class="fa fa-plus"></i> Add More
			            </button>

			            <button type="submit" class="btn btn-primary" id="saveSubcategoryBtn">
			                Save All
			            </button>
			        </div>
			    </div>

			    <div id="responseMsg" style="margin-bottom:15px;"></div>

			</form>
		</div>
	</div>

	<?php include('footer.php')?>

	
	<script>
		
		//feature
		$(function () {
			$("#btnAdd2").bind("click", function () {
				var div = $("<span />");
				div.html(GetDynamicTextBox2(""));
				$("#TextBoxContainer2").append(div);
			});
			$("body").on("click", ".remove2", function () {
				$(this).closest("span").remove();
			});
		});
		
		function GetDynamicTextBox2(value) {
			return '<div class="row"><div class="col-lg-3 col-md-3 col-sm-3 col-xs-12"><div class="basic-login-inner"><div class="form-group-inner"><label>Select Product<span style="color: red">*</span></label><select class="form-control" name="product[]" required><option value="">Select Product</option><?php $pro=$this->fetch->fetch_all('products');if(isset($pro)):foreach($pro as $product):?><option value="<?=$product->id;?>"><?=$product->pro_name;?></option><?php endforeach;endif;?></select></div></div></div><div class="col-lg-3 col-md-3 col-sm-3 col-xs-12"><div class="basic-login-inner"><div class="form-group-inner"><label>Select Wiki Category<span style="color: red">*</span></label><select class="form-control" name="category[]" required><option value="">Select Wiki Category</option><?php $wc=$this->fetch->fetch_all('wiki_category');if(isset($wc)):foreach($wc as $wcs):?><option value="<?=$wcs->id;?>"><?=$wcs->name;?></option><?php endforeach;endif;?></select></div></div></div><div class="col-lg-3 col-md-3 col-sm-3 col-xs-12"><div class="basic-login-inner"><div class="form-group-inner"><label>Wiki Sub Category Name<span style="color: red">*</span></label><input type="text" class="form-control" name="name[]" placeholder="Enter Wiki Sub Category Name" required></div></div></div><div class="col-md-2 col-lg-2 col-sm-2 col-xs-2"><br><button type="button" class="btn btn-danger remove"><i class="fa fa-trash"></i></button></div></div><br>'
		}
	</script>


	<script>
		$(document).ready(function(){
			$('#addMoreSubcategory').click(function(){

        let html = `
            <div class="subcategoryRow row" style="margin-bottom:10px; margin-top:10px;">
                <div class="col-md-10">
                    <input type="text" name="subcategory_name[]" class="form-control" placeholder="Enter Subcategory Name">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removeRow">
                        Remove
                    </button>
                </div>
            </div>
        `;

        $('#subcategoryWrapper').append(html);
    });

    $(document).on('click', '.removeRow', function(){
        $(this).closest('.subcategoryRow').remove();
    });

    $('#wikiSubcategoryForm').submit(function(e){
        e.preventDefault();

        let submitBtn = $('#saveSubcategoryBtn');

        $.ajax({
            url: "<?= base_url('crud/addWikiSubcategoryBulk'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            beforeSend: function(){
                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Saving...');
            },

            success: function(response){

                if(response.status)
                {
                    $('#responseMsg').html(`
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            ${response.message}
                        </div>
                    `);

                    $('#wikiSubcategoryForm')[0].reset();

                    $('#subcategoryWrapper').html(`
                        <div class="subcategoryRow row" style="margin-bottom:10px;">
                            <div class="col-md-10">
                                <input type="text" name="subcategory_name[]" class="form-control" placeholder="Enter Subcategory Name">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger removeRow" style="display:none;">
                                    Remove
                                </button>
                            </div>
                        </div>
                    `);
                }
                else
                {
                    $('#responseMsg').html(`
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            ${response.message}
                        </div>
                    `);
                }
            },

            error: function(xhr){
                console.log(xhr.responseText);

                $('#responseMsg').html(`
                    <div class="alert alert-danger">
                        Something went wrong
                    </div>
                `);
            },

            complete: function(){
                submitBtn.prop('disabled', false);
                submitBtn.html('Save All');
            }
        });
    });

});
</script>
        