<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Wiki | Atlanta Systems</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Wiki</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / View Wiki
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
                                    <table class="table table-striped" id="wikiTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Product Name</th>
                                                <th>Wiki Category Name</th>
                                                <th>Wiki Sub Category Name</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_ordered('sort_order','wiki_content');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
											
                                            <tr>
                                                <td><?=$i++;?></td>
                                                <td><?=$this->fetch->get_username($row->pid,"products","pro_name");?></td>
                                                <td><?=$this->fetch->get_username($row->wiki_category,"wiki_category","name");?></td>
                                                <td><?=$this->fetch->get_username($row->wiki_subcategory,"wiki_subcategory","subcategory");?></td>
                                                <td><?= ($row->status == '1') ? 'Active' : 'Deactive'; ?></td>
                                                <td>
													<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fa fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fa fa-eye" aria-hidden="true"></i>';
													?>
													<button type="button" class="btn btn-xs btn-info move-up" data-id="<?= $row->id; ?>"><i class="fa fa-arrow-up"></i></button>

													<button type="button" class="btn btn-xs btn-warning move-down" data-id="<?= $row->id; ?>"><i class="fa fa-arrow-down"></i></button>
													
													<?=anchor("crud/wiki_view/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'View']);?>
													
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
		                <h4 class="modal-title">Delete Wiki</h4>
		            </div>

		            <div class="modal-body">
		                <p>Are you sure you want to delete this wiki?</p>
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
	<?php include('footer.php')?>

	<!----search bar-->
	<script>
		$('#subcategorySearch').on('keyup', function () {

		    let value = $(this).val().toLowerCase();

		    $('#wikiTable tbody tr').filter(function () {
		        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
		    });

		});
	</script>

	<!---reordering-->
	<script>
		$(document).ready(function(){

		    $('.move-up').click(function(){
		        let id = $(this).data('id');

		        $.ajax({
		            url: "<?= base_url('crud/updateWikiOrder'); ?>",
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
		            url: "<?= base_url('crud/updateWikiOrder'); ?>",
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
		            url: "<?= base_url('crud/wiki_delete'); ?>",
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
					    $('#responseModalMessage').text(xhr.responseText);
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
	</script>