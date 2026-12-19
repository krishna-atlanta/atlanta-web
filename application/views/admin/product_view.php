<!doctype html>
<html class="no-js" lang="en">
    <head>
        <title>Update Product | Atlanta Systems</title>
        <?php include('header.php')?>
        <style>
            #formMessage {
                margin-top: 15px;
            }

            .alert-success {
                background: #e6f4ea;
                color: #1e7e34;
                padding: 12px;
                border-left: 4px solid #28a745;
                border-radius: 6px;
            }

            .alert-error {
                background: #fdecea;
                color: #c82333;
                padding: 12px;
                border-left: 4px solid #dc3545;
                border-radius: 6px;
            }

            .alert-box {
                padding: 10px;
                margin-top: 10px;
                border-radius: 5px;
            }

            .alert-box.success {
                background: #d4edda;
                color: #155724;
            }

            .alert-box.error {
                background: #f8d7da;
                color: #721c24;
            }

            .spec-row {
                cursor: move;
                background: #f9f9f9;
                padding: 10px;
                margin-bottom: 8px;
                border-radius: 5px;
            }

            .sortable-placeholder {
                height: 60px;
                background: #ddd;
                border: 2px dashed #aaa;
            }

            .alert-success {
                background: #d4edda;
                color: #155724;
                padding: 10px;
                border-radius: 5px;
            }

            .alert-error {
                background: #f8d7da;
                color: #721c24;
                padding: 10px;
                border-radius: 5px;
            }
            .p-2{
                padding-top: 1%;
            }
            .mb-2{
                margin-top: 0.5%;
            }
            .mb-3{
                margin-bottom: 1%;
            }
        </style>
        <!-- jQuery -->
        <script src="<?=base_url('admin-assets/js/bootstrap.min.js')?>"></script>
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

        <?=link_tag('admin/texteditor/res/style.css')?>
        <?=link_tag('admin/texteditor/richtexteditor/rte_theme_default.css')?>

        <div class="content container">
            <div class="row">
                <div class="col-md-6">
                    <h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Update Product</h4>
                </div>
                <div class="col-md-6">
                    <p align="right"><?=anchor("admin/home","Home")?> / Manage Product / Update Product</p>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row no-gutter row-back">
                <!-- ====== FORM START ====== -->
                <form id="editProductForm" enctype="multipart/form-data">
                    <h3>For SEO</h3>

                    <div class="col-md-6">
                        <div class="form-group-inner">
                            <label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
                            <?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
                            <span style="color: red"><?php echo form_error('title');?></span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-inner">
                            <label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
                            <textarea class="form-control" name="meta_description" style="height: 40px" placeholder="Enter Meta Description"><?=$ress->meta_description?></textarea>
                            <span style="color: red"><?php echo form_error('meta_description');?></span>
                        </div>
                    </div>

                    <h3 style="margin-top: 10%">For Front End</h3>

                    <div class="col-md-6">
                        <div class="form-group-inner">
                            <label>Product Name<span style="color: red">*</span></label>
                            <?=form_input(['name'=>'pro_name','class'=>'form-control','placeholder'=>'Enter Product Name','value'=>$ress->pro_name]);?>
                            <span style="color: red"><?php echo form_error('pro_name');?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-inner">
                            <label>Product Category<span style="color: red">*</span></label>
                            <select name="pro_cat" class="form-control" required>
                                <option value="<?=$ress->pro_cat?>"><?=$this->fetch->get_username($ress->pro_cat,"product_categories","name");?></option>
                                <?php
                                    $cat = $this->fetch->fetch_all('product_categories');
                                    if(isset($cat)):
                                    foreach($cat as $pro_cat):
                                ?>
                                <option value="<?=$pro_cat->id;?>"><?=$pro_cat->name;?></option>
                                <?php endforeach; endif;?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6" style="margin-top: 2%;">
                        <div class="form-group-inner">
                            <label>Product Technology<span style="color: red">*</span></label>
                            <select name="pro_tech" class="form-control" required>
                                <?php if($ress->pro_tech=="2G"):?>
                                <option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
                                <option value="4G">4G</option>
                                <option value="NA">NA</option>

                                <?php elseif($ress->pro_tech=="4G"):?>
                                <option value="2G">2G</option>
                                <option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
                                <option value="NA">NA</option>

                                <?php else:?>
                                <option value="2G">2G</option>
                                <option value="4G">4G</option>
                                <option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
                                <?php endif;?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6" style="margin-top: 2%;">
                        <div class="form-group-inner">
                            <label>Product Category Type</label>
                            <input type="text" class="form-control" value="<?=$ress->type?>" name="type">
                        </div>
                    </div>

                    <div class="col-md-12" style="margin-top: 2%;">
                        <div class="form-group-inner">
                            <label>Description<span style="color: red">*</span></label>
                            <textarea class="form-control" name="description"><?=$ress->description?></textarea>
                        </div>
                    </div>

                    <!-- ===== FILES ===== -->
                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
                        <label>Brochure (Only PDF) <a href="<?=base_url('assets/brochure/'.$ress->brochure)?>" target="_blank">View File</a></label><br>
                        <input type="file" name="brochure" class="form-control" accept="application/pdf">
                        <input type="hidden" name="brochure_value" value="<?=$ress->brochure?>">
                    </div>
                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
                        <label>User Manual (Only PDF) <a href="<?=base_url('assets/manual/'.$ress->user_manual)?>" target="_blank">View File</a></label><br>
                        <input type="file" name="user_manual" class="form-control" accept="application/pdf">
                        <input type="hidden" name="usermanual_value" value="<?=$ress->user_manual?>">
                    </div>
                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
                        <label>Wiring Scheme (Only PDF) <a href="<?=base_url('assets/wiring/'.$ress->wiring_scheme)?>" target="_blank">View File</a></label><br>
                        <input type="hidden" name="wiring_upload" value="<?=$ress->wiring_scheme?>">
                        <input type="file" name="wiring" class="form-control" accept="application/pdf">
                    </div>
                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6" style="margin-top: 2%;">
                        <label>Driver <a href="<?=base_url('assets/driver/'.$ress->driver)?>" target="_blank">View File</a></label><br>
                        <input type="hidden" name="driver_upload" value="<?=$ress->driver?>">
                        <input type="file" name="driver" class="form-control" accept="application/zip">
                    </div>

                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-12" style="margin-top: 2%;">
                        <label>Product Main Image</label><br>
                        <input type="file" name="main_img" class="form-control" accept="image/*">   
                    </div>
                    <div class="col-md-2 col-lg-2 col-sm-2 col-xs-12" style="margin-top: 2%;">
                        <img src="<?=base_url('assets/product_img/'.$ress->image)?>" style="width: 100px">
                        <input type="hidden" name="main_img_value" value="<?=$ress->image?>">   
                    </div>

                    <div class="col-md-4 col-lg-4 col-sm-4 col-xs-12" style="margin-top: 2%;">
                        <?php if(!empty($img)){
                                $i = 1; $j = 1;
                                foreach($img as $pro_img){
                        ?>
                        <label>3D Images <a href="<?=base_url('assets/product_img/'.$pro_img->pro_img)?>" target="_blank">View File</a></label><br>
                        <input type="hidden" value="<?=$pro_img->id?>" name="pro_img_id[]">
                        <input type="hidden" value="<?=$pro_img->pro_img?>" name="pro_img2[]">
                        <input type="file" name="pro_img[]" class="form-control" accept="image/*">
                        <?php } } else{ ?>
                        <label>3D Images</label><br>
                        <input type="file" name="add_pro_img[]" class="form-control" multiple accept="image/*"> 
                        <?php }?>
                    </div>

                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-12" style="margin-top: 2%;">
                        <label>Position</label><br>
                        <input type="text" name="position" class="form-control" placeholder="<?=$this->fetch->last_id("products","position");?>">  
                    </div>
                    
                    <div class="col-md-4 col-lg-4 col-sm-4 col-xs-6" style="margin-top: 2%;">
                        <label>Video Url</label><br>
                        <input type="text" name="video_url" class="form-control" value="<?=$ress->video_url?>" placeholder="Youtube video url">
                    </div>
                    
                    <div class="col-md-4 col-lg-4 col-sm-4 col-xs-12" style="margin-top: 2%;">
                        <label>Global Product</label><br>
                        <select class="form-control" name="global" required>
                            <?php 
                                $global = $this->fetch->fetch_multiple_groupby("product_specification","product_id",$ress->id,"status","1","product_id");
                               
                               if(isset($global)){
                                   foreach($global as $glob){
                                    if($glob->globally=='1'):
                            ?>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                            <?php else: ?>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                            <?php endif; }
                               } else{ }?>
                        </select>   
                    </div>

                    <div class="col-md-4 col-lg-4 col-sm-4 col-xs-12" style="margin-top: 2%;">
                        <label>Status</label><br>
                        <select class="form-control" name="status" required>
                            <?php 
                                $status = $this->fetch->fetch_multiple_groupby("product_specification","product_id",$ress->id,"status","1","product_id");
                               
                               if(isset($status)){
                                   foreach($status as $st){
                                    if($st->status=='1'):
                            ?>
                            <option value="1">Active</option>
                            <option value="0">Deactive</option>
                            <?php else: ?>
                            <option value="0">Deactive</option>
                            <option value="1">Active</option>
                            <?php endif; }
                               } else{ }?>
                        </select>   
                    </div>

                    <!-- ===== FEATURES ===== -->

                    <div class="col-md-12" style="margin-top: 2%;">
                        <h4>Product Features 
                            <?php if(count($features)){?>
                            ( <a onClick="showHideDiv2('divMsg2')">Edit Product Features Click Here</a> )
                            <?php } else{ }?>
                        </h4>
                    </div>
                    <div class="col-md-12" style="margin-top: 2%;">
                        <div id="divMsg2" style="display: none">
                            <?php if(isset($features)):
                                    $i = 1; $j = 1;
                                    foreach($features as $feature):
                            ?><br>
                            <div class="row feature-row" id="feature-<?=$feature->id;?>">
                                <div class="col-md-3 col-sm-3 col-xs-12">
                                    <label><?=$i++;?>. Feature Name</label><br>
                                    <input type="hidden" name="feature_id[]" value="<?=$feature->id?>">
                                    <input type="text" name="feature_name[]" class="form-control" placeholder="Enter Feature Name" value="<?=$feature->feature_name?>">
                                </div>
                                <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
                                    <label>Feature Description</label>
                                    <textarea name="feature_descriptions[]" class="form-control"><?=$feature->feature_description?></textarea>
                                </div>
                                <div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
                                    <label>Feature Image</label>
                                    <input type="file" name="fimage[]" class="form-control" accept="image/*">
                                </div>  
                                <div class="col-md-2 col-lg-2 col-sm-2">
                                    <img src="<?=base_url('assets/product_feature/'.$feature->image)?>" style="width:150px">
                                    <input type="hidden" name="image_value[]" value="<?=$feature->image?>">
                                </div>
                                <div class="col-md-1 col-lg-1">
                                    <a href="javascript:void(0);" class="delete-feature" data-id="<?=$feature->id;?>" data-product="<?=$ress->id;?>"><i class="fas fa-trash text-danger"></i></a>
                                    <!-- <?=anchor("crud/delete_feature/{$feature->id}/{$ress->id}","<i class='fas fa-trash text-danger'></i>");?> -->
                                </div>
                            </div>
                            <?php endforeach; endif;?>
                        </div>
                        <div id="TextBoxContainer2"></div><br>
                        <button id="btnAdd2" type="button" data-toggle="tooltip" data-original-title="Add More Features" style="border: none;padding: 10px;background: #262647;color: #fff;"><i class="fa fa-plus"></i> Add More Features</button>
                    </div>

                    <!-- ===== SPECIFICATION (DRAG ENABLED) ===== -->

                    <div class="col-md-12" style="margin-top: 5%">
                        <h4>Product Specification</h4>

                        <div id="sortableSpecs">
                            <?php if(isset($spec)): foreach($spec as $specs): ?>

                            <div class="row spec-row" id="spec-<?=$specs->id?>">
                                <input type="hidden" name="ordering[]" class="order-input" />
                                <input type="hidden" name="specs_id[]" value="<?=$specs->id?>" />

                                <div class="col-md-3">
                                    <select name="spec_cat_id[]" class="form-control">
                                        <option value="<?=$specs->spec_id?>">
                                            <?=$this->fetch->get_username($specs->spec_id,"specification_category","name");?>
                                        </option>
                                        <?php
                                            $spec_cat = $this->fetch->fetch_all('specification_category');
                                            if(isset($spec_cat)):
                                            foreach($spec_cat as $spec_cats):
                                        ?>
                                        <option value="<?=$spec_cats->id;?>"><?=$spec_cats->name;?></option>
                                        <?php endforeach; endif;?>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <select name="spec_filter_id[]" class="form-control">
                                        <option value="<?=$specs->filter_id?>">
                                            <?=$this->fetch->get_username($specs->filter_id,"filter_table","name");?>
                                        </option>
                                        <?php
                                            $filter_cat = $this->fetch->fetch_all('filter_table');
                                            if(isset($filter_cat)):
                                            foreach($filter_cat as $filter_cats):
                                        ?>

                                        <option value="<?=$filter_cats->id;?>"><?=$filter_cats->name;?></option>
                                        <?php endforeach; endif;?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="specs_name[]" class="form-control" value="<?=$specs->name?>"/>
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="specs_value[]" class="form-control" value="<?=$specs->value?>"/>
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger delete-spec" data-id="<?=$specs->id?>">X</button>
                                </div>
                            </div>

                            <?php endforeach; endif; ?>
                        </div>
                        <!-- ===== ADD MORE SPEC (UNCHANGED SYSTEM) ===== -->
                        <div id="specGroupContainer"></div>

                        <button type="button" id="addGroup" class="btn btn-primary" style="margin-bottom: 3%">
                            + Add Specification
                        </button>
                    <br>
                    </div>
                    <!-- ===== MESSAGE ===== -->
                    <div class="col-md-12" style="margin-top: 2%">
                        <div id="formMessage"></div>
                    </div>

                    <!-- ===== SUBMIT ===== -->
                    <div class="col-md-12" style="margin-top: 2%">
                        <button type="submit" id="saveBtn" class="btn btn-primary btn-block">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php include('footer.php')?>

        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

        <script>
            $(document).ready(function () {
                /* ===== DRAG & DROP ===== */
                $("#sortableSpecs").sortable({
                    items: ".spec-row",
                    placeholder: "sortable-placeholder",
                    update: updateOrder,
                });

                function updateOrder() {
                    $(".spec-row").each(function (index) {
                        $(this).find(".order-input").val(index);
                    });
                }
                updateOrder();

                /* ===== REMOVE ROW ===== */
                $(document).on("click", ".removeRow", function () {
                    $(this).closest(".spec-row").remove();
                    updateOrder();
                });
            });
        </script>

        <script>

            var existingSpecs = <?=json_encode($grouped_specs ?? [])?>;
            var specCategories = <?=json_encode($spec_cat ?? [])?>;
            var filterCategories = <?=json_encode($filter_cat ?? [])?>;

            $(document).ready(function(){

            let groupIndex = 0;

            /* ================= BUILD OPTIONS ================= */
            function buildOptions(data){
                let html = '<option value="">Select</option>';
                data.forEach(item=>{
                    html += `<option value="${item.id}">${item.name}</option>`;
                });
                return html;
            }

            /* ================= CREATE ROW ================= */
            function createRow(gIndex, name="", value="", filter=""){
                let row = `
                <div class="spec-item row mb-2">

                    <div class="col-md-3">
                        <select name="spec[${gIndex}][filter_id][]" class="form-control">
                            ${buildOptions(filterCategories)}
                        </select>
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="spec[${gIndex}][name][]" class="form-control" value="${name}">
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="spec[${gIndex}][value][]" class="form-control" value="${value}">
                    </div>

                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger removeRow">X</button>
                    </div>

                </div>`;

                let r = $(row);
                r.find("select").val(filter);
                return r;
            }

            /* ================= CREATE GROUP ================= */
            function createGroup(spec_id){
                let html = `
                <div class="spec-group border p-2 mb-3" data-group="${groupIndex}">

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <select name="spec[${groupIndex}][spec_id]" class="form-control">
                                ${buildOptions(specCategories)}
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-success addRow">+ Row</button>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger removeGroup">Delete</button>
                        </div>
                    </div>

                    <div class="group-items"></div>

                </div>`;

                let el = $(html);
                el.find("select").val(spec_id);

                groupIndex++;
                return el;
            }

            /* ================= LOAD EXISTING ================= */
            if(existingSpecs){
                Object.keys(existingSpecs).forEach(spec_id=>{

                    let group = createGroup(spec_id);

                    existingSpecs[spec_id].forEach(item=>{
                        let row = createRow(group.data("group"), item.name, item.value, item.filter_id);
                        group.find(".group-items").append(row);
                    });

                    $("#specGroupContainer").append(group);
                });
            }

            /* ================= ADD GROUP ================= */
            $("#addGroup").click(function(){
                $("#specGroupContainer").append(createGroup());
                initSortable();
            });

            /* ================= ADD ROW ================= */
            $(document).on("click",".addRow",function(){
                let group = $(this).closest(".spec-group");
                let gIndex = group.data("group");

                group.find(".group-items").append(createRow(gIndex));
                initSortable();
            });

            /* ================= REMOVE ================= */
            $(document).on("click",".removeRow",function(){
                $(this).closest(".spec-item").remove();
            });

            $(document).on("click",".removeGroup",function(){
                $(this).closest(".spec-group").remove();
            });

            /* ================= DRAG ================= */
            function initSortable(){
                $(".group-items").sortable({
                    items: ".spec-item",
                    placeholder: "sortable-placeholder"
                });

                $("#specGroupContainer").sortable({
                    items: ".spec-group",
                    placeholder: "sortable-placeholder"
                });
            }
            initSortable();

            /* ================= AJAX SUBMIT ================= */
            $("#editProductForm").submit(function(e){
                e.preventDefault();

                let btn = $("#saveBtn");
                btn.prop("disabled", true).html("Saving...");

                let formData = new FormData(this);

                $.ajax({
                    url: "<?=base_url('crud/editproduct/'.$ress->id)?>",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(res){

                        let data;
                        try {
                            data = JSON.parse(res);
                        } catch(e){
                            console.log(res);
                            return;
                        }

                        // 🔥 FORCE REMOVE OLD ALERTS
                        $(".alert-success, .alert-error").remove();

                        let html = data.status 
                            ? '<div class="alert-success">'+data.message+'</div>'
                            : '<div class="alert-error">'+data.message+'</div>';

                        // 🔥 FORCE APPEND ONLY HERE
                        $("#formMessage").html(html);

                        btn.prop("disabled", false).text("Save Product");
                    },

                    error: function(xhr){
                        console.log(xhr.responseText);

                        $("#formMessage").html('<div class="alert-error">Server Error</div>');
                        btn.prop("disabled", false).text("Save Product");
                    }
                });
            });

            });
        </script>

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
                return '<div class="row">\
                    <div class="col-md-3">\
                        <label>Feature Name</label>\
                        <input type="text" name="feature_name[]" class="form-control">\
                    </div>\
                    <div class="col-md-3">\
                        <label>Feature Description</label>\
                        <textarea name="feature_descriptions[]" class="form-control"></textarea>\
                    </div>\
                    <div class="col-md-3">\
                        <label>Feature Image</label>\
                        <input type="file" name="fimage[]" class="form-control">\
                    </div>\
                    <div class="col-md-2">\
                        <label>Delete</label><br>\
                        <button type="button" class="btn btn-danger remove2">X</button>\
                    </div>\
                </div><br>';
            }
        </script>

        <script>

            //feature
            function showHideDiv2(ele2) {
                var srcElement2 = document.getElementById(ele2);
                if (srcElement2 != null) {
                    if (srcElement2.style.display == "block") {
                        srcElement2.style.display = "none";
                    } else {
                        srcElement2.style.display = "block";
                    }
                    return false;
                }
            }
        </script>

        <!----feature delete--->
        <script>
            $(document).on("click", ".delete-feature", function () {
                let id = $(this).data("id");
                let product_id = $(this).data("product");
                let el = $(this);

                if (confirm("Delete this feature?")) {
                    $.ajax({
                        url: "<?=base_url('crud/delete_feature_ajax');?>",
                        type: "POST",
                        data: {
                            id: id,
                            product_id: product_id
                        },
                        success: function (res) {
                            if (res.trim() === "success") {
                                $("#feature-" + id).fadeOut(300, function() {
                                    $(this).remove();
                                });
                            } else {
                                alert("Delete failed");
                            }
                        }
                    });
                }
            });
        </script>

        <!------delete specs---->
        <script>
            $(document).on("click", ".delete-spec", function () {
            let id = $(this).data("id");
            let el = $(this);

            if (confirm("Delete this specification?")) {
                $.ajax({
                    url: "<?=base_url('crud/delete_spec_ajax');?>",
                    type: "POST",
                    data: { id: id },
                    success: function (res) {
                        if (res.trim() === "success") {
                            $("#spec-" + id).fadeOut(300, function() {
                                $(this).remove();
                            });
                        } else {
                            alert("Delete failed");
                        }
                    }
                });
            }
        });
        </script>
    </head>
</html>