<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Wiki Category | Atlanta Systems</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Wiki Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Wiki / View Wiki Category
				</p>
			</div>
		</div>
	</div>
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row  row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                	<div class="row" style="margin-bottom:15px;">
									    <div class="col-md-4 col-md-offset-8">
									        <input type="text" id="subcategorySearch" class="form-control" placeholder="Search Product, Category or Subcategory">
									    </div>
									</div>
                                    <table class="table table-striped" id="subcategoryTable">
                                        <thead>
                                            <tr>
										        <th>ID</th>
										        <th>Category Name</th>
										        <th>Status</th>
										        <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_ordered('sort_order','wiki_category');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
											
                                            <tr data-id="<?=$row->id;?>">
											    <td><?= $i++; ?></td>
											    <td><?= $row->name; ?></td>
												<td>
									                <?php if($row->status == 1): ?>
									                    <span class="label label-success">Active</span>
									                <?php else: ?>
									                    <span class="label label-danger">Deactive</span>
									                <?php endif; ?>
									            </td>

                                        		<td>
                                        			<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fa fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fa fa-eye" aria-hidden="true"></i>';
													?>

												    <button type="button" class="btn btn-xs btn-info move-up" data-id="<?= $row->id; ?>">
												        <i class="fa fa-arrow-up"></i>
												    </button>

												    <button type="button" class="btn btn-xs btn-warning move-down" data-id="<?= $row->id; ?>">
												        <i class="fa fa-arrow-down"></i>
												    </button>

												    <a href="javascript:void(0)" class="pd-setting-ed editWikiCategory" data-id="<?=$row->id;?>" data-name="<?=$row->name;?>" data-status="<?=$row->status;?>" title="Edit"><?=$edit;?></a>
													
													&nbsp;
													<a href="javascript:void(0)" class="pd-setting-ed openDeleteModal" data-id="<?= $row->id; ?>" title="Delete"><?= $trash; ?></a>
												</td>
                                            </tr>
											<?php endforeach;endif;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->

        <div class="modal fade" id="deleteCategoryModal" tabindex="-1" role="dialog">
		    <div class="modal-dialog modal-sm" role="document">
		        <div class="modal-content">

		            <div class="modal-header">
		                <h4 class="modal-title">Delete Wiki Category</h4>
		            </div>

		            <div class="modal-body">
		                <p>Are you sure you want to delete this category?</p>
		                <input type="hidden" id="deleteCategoryId">
		            </div>

		            <div class="modal-footer">
		                <button type="button" class="btn btn-default" data-dismiss="modal">
		                    Cancel
		                </button>

		                <button type="button" class="btn btn-danger" id="confirmDeleteCategory">
		                    <i class="fa fa-trash"></i> Delete
		                </button>
		            </div>

		        </div>
		    </div>
		</div>

		<div class="modal fade" id="responseModal" tabindex="-1" role="dialog">
		    <div class="modal-dialog modal-sm" role="document">
		        <div class="modal-content">

		            <div class="modal-header">
		                <h4 class="modal-title" id="responseModalTitle">Message</h4>
		            </div>

		            <div class="modal-body">
		                <p id="responseModalMessage"></p>
		            </div>

		            <div class="modal-footer">
		                <button type="button" class="btn btn-primary" data-dismiss="modal">
		                    OK
		                </button>
		            </div>

		        </div>
		    </div>
		</div>

		<!-- =========================
		EDIT WIKI CATEGORY MODAL
		========================= -->

		<div class="modal fade" id="editWikiCategoryModal" tabindex="-1">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<!-- header -->
					<div class="modal-header">
						<h4 class="modal-title">Edit Wiki Category</h4>

						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<!-- body -->
					<div class="modal-body">
						<form id="updateWikiCategoryForm">
							<input type="hidden" name="id" id="edit_wiki_id" />

							<!-- category -->
							<div class="form-group">
								<label>
									Wiki Category Name
									<span class="text-danger">*</span>
								</label>

								<input
									type="text"
									name="name"
									id="edit_wiki_name"
									class="form-control"
									placeholder="Enter Wiki Category Name"
								/>

								<span class="text-danger" id="edit_wiki_name_error"> </span>
							</div>

							<!-- status -->
							<div class="form-group">
								<label>Status</label>

								<select class="form-control" name="status" id="edit_wiki_status">
									<option value="1">Active</option>

									<option value="0">Deactive</option>
								</select>
							</div>
						</form>
					</div>

					<!-- footer -->
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

						<button type="button" class="btn btn-primary" id="updateWikiCategoryBtn">Update Category</button>
					</div>
				</div>
			</div>
		</div>


	<?php include('footer.php')?>


	<script>
$(document).ready(function(){

    $('.move-up').click(function(){
        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('crud/updateWikiCategoryOrder'); ?>",
            type: "POST",
            data: {
                id: id,
                direction: 'up'
            },
            dataType: "json",
            success: function(response){
                if(response.status){
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });

    $('.move-down').click(function(){
        let id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('crud/updateWikiCategoryOrder'); ?>",
            type: "POST",
            data: {
                id: id,
                direction: 'down'
            },
            dataType: "json",
            success: function(response){
                if(response.status){
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });

});
</script>

<!----delete ajax-->
<script>
$(document).ready(function(){

    $('.openDeleteModal').click(function(){
        let id = $(this).data('id');

        $('#deleteCategoryId').val(id);
        $('#deleteCategoryModal').modal('show');
    });

    $('#confirmDeleteCategory').click(function(){

        let id = $('#deleteCategoryId').val();
        let deleteBtn = $(this);

        deleteBtn.prop('disabled', true);
        deleteBtn.html('<i class="fa fa-spinner fa-spin"></i> Deleting...');

        $.ajax({
            url: "<?= base_url('crud/wiki_cat_delete'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: "json",
            success: function(response)
			{
			    $('#deleteCategoryModal').modal('hide');

			    if(response.status)
			    {
			        $('a.openDeleteModal[data-id="'+id+'"]')
			            .closest('tr')
			            .fadeOut(500, function(){
			                $(this).remove();
			            });

			        $('#responseModalTitle').text('Success');
			        $('#responseModalMessage').text(response.message);
			        $('#responseModal').modal('show');
			    }
			    else
			    {
			        $('#responseModalTitle').text('Error');
			        $('#responseModalMessage').text(response.message);
			        $('#responseModal').modal('show');
			    }
			},
			error: function(xhr)
			{
			    console.log(xhr.responseText);

			    $('#deleteCategoryModal').modal('hide');

			    $('#responseModalTitle').text('Error');
			    $('#responseModalMessage').text('Something went wrong');
			    $('#responseModal').modal('show');
			},
            complete: function()
            {
                deleteBtn.prop('disabled', false);
                deleteBtn.html('<i class="fa fa-trash"></i> Delete');
            }
        });

    });

});

// =========================
// OPEN EDIT MODAL
// =========================

$(document).on(
    'click',
    '.editWikiCategory',
    function(){

        // get values
        let id =
        $(this).data('id');

        let name =
        $(this).data('name');

        let status =
        $(this).data('status');

        // set values
        $("#edit_wiki_id")
        .val(id);

        $("#edit_wiki_name")
        .val(name);

        $("#edit_wiki_status")
        .val(status);

        // clear errors
        $("#edit_wiki_name_error")
        .html('');

        // open modal
        $("#editWikiCategoryModal")
        .modal('show');

    }
);


// =========================
// UPDATE AJAX
// =========================

$("#updateWikiCategoryBtn")
.click(function(){

    // clear errors
    $("#edit_wiki_name_error")
    .html('');

    // validation
    let name =

    $("#edit_wiki_name")
    .val()
    .trim();

    if(name == ''){

        $("#edit_wiki_name_error")
        .html(
            'Wiki Category Name is required'
        );

        return;
    }

    // button loading
    $(this)
    .prop("disabled", true)
    .html("Updating...");

    // form data
    let formData =

    $("#updateWikiCategoryForm")
    .serialize();

    $.ajax({

        url:
        "<?=base_url(
        'crud/editwikicat'
        )?>/"+$("#edit_wiki_id").val(),

        type:"POST",

        data:formData,

        dataType:"json",

        success:function(response){

            // reset button
            $("#updateWikiCategoryBtn")
            .prop("disabled", false)
            .html("Update Category");

            // success
            if(response.status){

                Swal.fire({

                    icon:'success',

                    title:'Success',

                    text:response.message,

                    timer:1500,

                    showConfirmButton:false

                });

                // current row
let row =

$('tr[data-id="'+
$("#edit_wiki_id").val()
+'"]');

// update category name
row.find('td:eq(1)')
.text(
    $("#edit_wiki_name").val()
);

// update status
let status =

$("#edit_wiki_status").val();

if(status == 1){

    row.find('td:eq(2)')
    .html('Active');

}else{

    row.find('td:eq(2)')
    .html('Deactive');
}

// update edit button data
row.find('.editWikiCategory')
.attr(
    'data-name',
    $("#edit_wiki_name").val()
);

row.find('.editWikiCategory')
.attr(
    'data-status',
    status
);

// close modal
$("#editWikiCategoryModal")
.modal('hide');

                return;
            }

            // error
            Swal.fire({

                icon:'error',

                title:'Error',

                text:response.message

            });

        },

        error:function(xhr){

            console.log(
                xhr.responseText
            );

            $("#updateWikiCategoryBtn")
            .prop("disabled", false)
            .html("Update Category");

            Swal.fire({

                icon:'error',

                title:'Error',

                text:
                'Something went wrong'

            });

        }

    });

});
</script>

<script>
	$('#subcategorySearch').on('keyup', function () {

    let value = $(this).val().toLowerCase();

    $('#subcategoryTable tbody tr').filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });

});
</script>
	
