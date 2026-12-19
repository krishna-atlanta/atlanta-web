<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Role</title>    
    <!-- jQuery -->
    <script src="<?=base_url('admin-assets/js/bootstrap.min.js')?>"></script>
		<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
		<?php include('header.php')?>
	
	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Update Jobs</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home");?> / Manage Admins / Update Role
				</p>
			</div>
		</div>
	</div>

	<div class="container">

		<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
    	<button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
    	<button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>	
	</div>

	<div class="container">
		<div class="row no-gutter row-back">
			<?=form_open_multipart("crud/editroles/{$ress->id}");?>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Name<span style="color: red">*</span></label>
							<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Full Name','value'=>$ress->name]);?>
							<span style="color: red"><?php echo form_error('name');?></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Email Address<span style="color: red">*</span></label>
							<?=form_input(['name'=>'email','class'=>'form-control','placeholder'=>'Enter Email Address','disabled'    => 'disabled','value'=>$ress->username]);?>
							<span style="color: red"><?php echo form_error('email');?></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Password (Optional)</label>
							<?=form_password(['name'=>'pwd','class'=>'form-control','placeholder'=>'Enter Password','value'=>set_value('pwd')]);?>
							<span style="color: red"><?php echo form_error('pwd');?></span>
							<input type="hidden" name="previous_pwd" value="<?=$ress->password?>">
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Confirm Password<span style="color: red">*</span></label>
							<?=form_password(['name'=>'cpwd','class'=>'form-control','placeholder'=>'Enter Confirm Password','value'=>set_value('cpwd')]);?>
							<span style="color: red"><?php echo form_error('cpwd');?></span>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="margin-top: 2%;">
					<div class="basic-login-inner">
						<div class="form-group-inner">
							<label>Roles<span style="color: red">*</span></label>
							<select class="form-control" name="roles" required>
								<?php if($ress->role=="super_admin"){?>
									<option value="super_admin">Super Admin</option>
									<option value="admin">Admin</option>
								<?php } elseif($ress->role=="admin"){?>
									<option value="admin">Admin</option>
									<option value="super_admin">Super Admin</option>
								<?php }?>
							</select>
						</div>
					</div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 3%;">
					<div class="login-social-inner">
						<?= form_submit(['name'=>'submit','value'=>'SAVE','class'=>'btn btn-primary']);?>
					</div>
				</div>
			<?=form_close()?>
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
		var data = {"palettelist":{
			<?php
				$pro = $this->fetch->fetch_all('products');
				if(isset($pro)):
				foreach($pro as $product):
					$out = '"'.$product->id.'":{';
					$wikisubcategory = $this->fetch->fetch_multiple_detail("wiki_subcategory","pid","$product->id","status","1");
						if(isset($wikisubcategory)){
							foreach($wikisubcategory as $wk){
								$out.='"'.$wk->id.'":"'.$wk->subcategory.'",';
							}
						}
						$out.='},';
						echo $out;
				endforeach; endif;
			?>
			
		}}

// Get list of Effects which need the Palette dropdown
var paletteAvailability = $('#palette-color').attr("effect-list");
// Check value when first rendered
var currentVal = $('#led-effect').find(":selected").val();
if (paletteAvailability.indexOf(currentVal) >= 0) {
	// Unhide the Palette dropdown
	$('.palette-selection').removeClass( "hide-control" );
	populatePaletteDropdown(currentVal);
}
else {
	// Hide the Palette dropdown
	$('.palette-selection').addClass( "hide-control" );
}

// Get the selected Effect when the Effects dropdown changes
$('#led-effect').on('change', function() {
	var currentVal = $(this).find(":selected").val();
	if (paletteAvailability.indexOf(currentVal) >= 0) {
		// Unhide the Palette dropdown
		$('.palette-selection').removeClass( "hide-control" );
		populatePaletteDropdown(currentVal);
	}
	else {
		// Hide the Palette dropdown
		$('.palette-selection').addClass( "hide-control" );
	}
});

function populatePaletteDropdown(effectVal) {
	var paletteIndex = 0;
	// Search paletteList data for items to add to dropdown
	$.each(data.palettelist, function(i, v) {
		if (i == effectVal) {
				paletteIndex = i;
				console.log("found ");
        return;
    }
	});
	if(paletteIndex != 0) {
		$('#palette-color').empty();
		$.each(data.palettelist[paletteIndex], function (index, json) {
			$('#palette-color').append($("<option></option>").attr("value", index).text(json));
		});
	}
}
</script>