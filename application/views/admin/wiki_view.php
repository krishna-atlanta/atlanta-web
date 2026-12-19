<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Update Wiki | Atlanta Systems</title>

    
    <!-- jQuery -->
    <script src="<?=base_url('admin-assets/js/bootstrap.min.js')?>"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <style>
            .cke_maximized {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                height: 100% !important;
                z-index: 99999 !important;
            }
        </style>
    <?php include('header.php')?>
    
    <div class="content container">
        <div class="row">
            <div class="col-md-6">
                <h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Update Wiki</h4>
            </div>
            <div class="col-md-6">
                <p align="right">
                    <?=anchor("admin/home","Home")?> / Manage Wiki / Update Wiki
                </p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row no-gutter row-back">
            <form id="editWikiForm" autocomplete="off">
                <h3>For SEO</h3>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
                            <?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
                            <span style="color: red"><?php echo form_error('title');?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
                            <?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>$ress->meta_description]);?>
                            <span style="color: red"><?php echo form_error('meta_description');?></span>
                        </div>
                    </div>
                </div>
                
                <h3 style="margin-top: 10%;">For Front End</h3>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Select Product<span style="color: red">*</span></label>
                            <select class="selectdata form-control" name="product" id="productSelect" required>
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
                </div>
                
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Select Wiki Category<span style="color: red">*</span></label>
                            <select class="form-control" name="category" id="categorySelect" required>
                                <option value="<?=$ress->wiki_category?>"><?=$this->fetch->get_username($ress->wiki_category,"wiki_category","name");?></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Select Wiki Sub Category<span style="color: red">*</span></label>
                            <select class="form-control" name="subcategory" id="subcategorySelect" required>

                            <option value="<?=$ress->wiki_subcategory?>"><?=$this->fetch->get_username($ress->wiki_subcategory,"wiki_subcategory","subcategory");?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 2%;">
                    <div class="basic-login-inner">
                        <div class="form-group-inner">
                            <label>Description<span style="color: red">*</span></label>
                            <textarea class="editor1" name="description"><?=$ress->discription?></textarea>
                            <?php echo form_error('description');?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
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
                        <?= form_submit(['name'=>'submit','value'=>'SAVE','class'=>'btn btn-primary']);?>
                    </div>
                    <br>
                    <div id="responseMsg" style="margin-top:15px;"></div>
                </div>
            <?=form_close()?>
        </div>
    </div>

    
    <?php include('footer.php')?>


    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

    <!---wiki category and wiki subcategory selection jquery-->
    <script>
        $(document).ready(function(){

            $('#productSelect').change(function(){

                let product_id = $(this).val();

                $('#categorySelect').html('<option value="">Loading...</option>');
                $('#subcategorySelect').html('<option value="">Select Wiki Sub Category</option>');

                $.ajax({
                    url: "<?= base_url('crud/getWikiCategoryByProduct'); ?>",
                    type: "POST",
                    data: {
                        product_id: product_id
                    },
                    dataType: "json",
                    success: function(response){

                        let html = '<option value="">Select Wiki Category</option>';

                        $.each(response, function(index, row){
                            html += `<option value="${row.id}">${row.name}</option>`;
                        });

                        $('#categorySelect').html(html);
                    }
                });
            });

            $('#categorySelect').change(function(){

                let product_id = $('#productSelect').val();
                let category_id = $(this).val();

                $('#subcategorySelect').html('<option value="">Loading...</option>');

                $.ajax({
                    url: "<?= base_url('crud/getWikiSubcategoryByProductCategory'); ?>",
                    type: "POST",
                    data: {
                        product_id: product_id,
                        category_id: category_id
                    },
                    dataType: "json",
                    success: function(response){

                        let html = '<option value="">Select Wiki Sub Category</option>';

                        $.each(response, function(index, row){
                            html += `<option value="${row.id}">${row.subcategory}</option>`;
                        });

                        $('#subcategorySelect').html(html);
                    }
                });
            });

            $('#editWikiForm').submit(function(e){
                e.preventDefault();

                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }

                let submitBtn = $(this).find('button[type="submit"], input[type="submit"]');

                $.ajax({
                    url: "<?= base_url('crud/editwiki/'.$ress->id); ?>",
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "json",

                    beforeSend: function(){

                        submitBtn.prop('disabled', true);
                        submitBtn.val('Processing...');
                        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');

                        $('#responseMsg').html(`
                            <div class="alert alert-info alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                Please wait, your request is being processed...
                            </div>
                        `);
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
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                Something went wrong. Please try again.
                            </div>
                        `);
                    },

                    complete: function(){
                        submitBtn.prop('disabled', false);
                        submitBtn.val('SAVE');
                        submitBtn.html('SAVE');
                    }
                });

            });

        });
    </script>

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