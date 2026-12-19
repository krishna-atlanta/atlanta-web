<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Specification Category</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Specification Category</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / View Specification Category
				</p>
			</div>
		</div>
	</div>

	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
									<button class="btn btn-danger mb-3" id="deleteSelected">Delete Selected</button>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="real_id" data-visible="false">Real ID</th>
												<th data-field="sr_no">ID</th>
                                                <th data-field="name" data-editable="true">Name</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="row_created" data-editable="true">Row Created</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('specification_category');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr id="row_<?=$row->id;?>">
                                                <td></td>
                                                <td><?=$row->id;?></td>
												<td><?=$i++;?></td>
                                                <td><?=$row->name;?></td>	
                                                <td>
													<?php $status = $row->status;
														if($status==="1"){
															echo "Active";
														}
														else{
															echo "Inactive";
														}
													?>
												</td>
												
                                                <td><?=$row->row_created;?></td>
                                                <td>
													<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fa fa-eye" aria-hidden="true"></i>';
													?>
													
													<a href="javascript:void(0)" class="pd-setting-ed editSpecificationCategory" data-id="<?=$row->id;?>" data-name="<?=$row->name;?>" data-status="<?=$row->status;?>" title="Edit"><?=$edit;?></a>
													
													&nbsp;
													<a href="javascript:void(0)" class="pd-setting-ed delete_single" data-id="<?=$row->id;?>" title="Delete" style="color: red;"><?=$trash;?></a>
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

		<!-- =========================
		EDIT MODAL
		========================= -->

		<div class="modal fade" id="editSpecificationCategoryModal" tabindex="-1">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<!-- header -->
					<div class="modal-header">
						<h4 class="modal-title">Edit Specification Category</h4>

						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<!-- body -->
					<div class="modal-body">
						<form id="editSpecificationCategoryForm">
							<input type="hidden" name="id" id="edit_id" />

							<!-- name -->
							<div class="form-group">
								<label>
									Specification Category Name
									<span class="text-danger">*</span>
								</label>

								<input
									type="text"
									name="name"
									id="edit_name"
									class="form-control"
									placeholder="Enter Specification Category Name"
								/>

								<span class="text-danger" id="edit_name_error"> </span>
							</div>

							<!-- status -->
							<div class="form-group">
								<label>Status</label>

								<select class="form-control" name="status" id="edit_status">
									<option value="1">Active</option>

									<option value="0">Inactive</option>
								</select>
							</div>
						</form>
					</div>

					<!-- footer -->
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

						<button type="button" class="btn btn-primary" id="updateSpecificationCategoryBtn">
							Update Category
						</button>
					</div>
				</div>
			</div>
		</div>
	
	<?php include('footer.php')?>
	<script>

$(document).ready(function(){

    // =========================
    // SINGLE DELETE
    // =========================

    $(document).on('click','.delete_single',function(){

        let id = $(this).data('id');

        Swal.fire({

            title: 'Are you sure?',

            text:
            "You won't be able to revert this!",

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            cancelButtonColor: '#3085d6',

            confirmButtonText: 'Yes, delete it!'

        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({

                    url:
                    "<?=base_url('crud/delete_single_record')?>",

                    type:"POST",

                    data:{

                        id:id,

                        table:
                        'specification_category'

                    },

                    dataType:"json",

                    success:function(data){

                        if(data.status == 'success'){

                            $("#row_"+id).fadeOut();

                            Swal.fire({

									icon:'success',

									title:'Deleted!',

									text:
									'Record deleted successfully',

									timer:1500,

									showConfirmButton:false

								});

							}
						else{

							Swal.fire({

								icon:'error',

								title:'Error',

								text:data.message

							});
						}
					},

					error:function(){

						Swal.fire({

							icon:'error',

							title:'Error',

							text:
							'Something went wrong'

						});
					}
				});
			}
		});
	}
);

    // =========================
    // MULTIPLE DELETE
    // =========================

    $("#deleteSelected").click(function(){

		let rows = $("#table")
		.bootstrapTable(
			'getSelections'
		);

		let ids = [];

		$.each(
			rows,
			function(index,row){

				ids.push(
					row.real_id
				);

			}
		);

		// no selection
		if(ids.length <= 0){

			Swal.fire({

				icon:'warning',

				title:'Warning',

				text:
				'Please select records'

			});

			return;
		}

		// confirm
		Swal.fire({

			title: 'Are you sure?',

			text:
			"Selected records will be deleted!",

			icon: 'warning',

			showCancelButton: true,

			confirmButtonColor: '#d33',

			cancelButtonColor: '#3085d6',

			confirmButtonText: 'Yes, delete them!'

		}).then((result) => {

			if(result.isConfirmed){

				$.ajax({

					url:
					"<?=base_url('crud/delete_multiple_records')?>",

					type:"POST",

					data:{

						ids:ids,

						table:
						'specification_category'

					},

					dataType:"json",

					success:function(data){

						if(
							data.status ==
							'success'
						){

							$.each(
								ids,
								function(key,id){

									$("#row_"+id)
									.fadeOut();

								}
							);

							Swal.fire({

								icon:'success',

								title:'Deleted!',

								text:
								'Selected records deleted successfully',

								timer:1500,

								showConfirmButton:false

							});

						}else{

							Swal.fire({

								icon:'error',

								title:'Error',

								text:data.message

							});
						}
					},

					error:function(){

						Swal.fire({

							icon:'error',

							title:'Error',

							text:
							'Something went wrong'

						});
					}
				});
			}
		});
	});

});

// =========================
// OPEN EDIT MODAL
// =========================

$(document).on(
    'click',
    '.editSpecificationCategory',
    function(){

        // get values
        let id =
        $(this).data('id');

        let name =
        $(this).data('name');

        let status =
        $(this).data('status');

        // set values
        $("#edit_id")
        .val(id);

        $("#edit_name")
        .val(name);

        $("#edit_status")
        .val(status);

        // clear errors
        $("#edit_name_error")
        .html('');

        // open modal
        $("#editSpecificationCategoryModal")
        .modal('show');

    }
);


// =========================
// UPDATE AJAX
// =========================

$("#updateSpecificationCategoryBtn")
.click(function(){

    // clear errors
    $("#edit_name_error")
    .html('');

    // form data
    let formData =

    $("#editSpecificationCategoryForm")
    .serialize();

    // button loading
    $(this)
    .prop("disabled", true)
    .html("Updating...");

    $.ajax({

        url:
        "<?=base_url(
        'crud/specification_category_update'
        )?>/"+$("#edit_id").val(),

        type:"POST",

        data:formData,

        dataType:"json",

        success:function(data){

            // reset button
            $("#updateSpecificationCategoryBtn")
            .prop("disabled", false)
            .html("Update Category");

            // validation error
            if(
                data.status ==
                'validation_error'
            ){

                if(data.errors.name){

                    $("#edit_name_error")
                    .html(
                        data.errors.name
                    );
                }

                return;
            }

            // success
            if(
                data.status ==
                'success'
            ){

                Swal.fire({

                    icon:'success',

                    title:'Success',

                    text:data.message,

                    timer:1500,

                    showConfirmButton:false

                });

                // close modal
                $("#editSpecificationCategoryModal")
                .modal('hide');

                // reload page
                setTimeout(function(){

                    location.reload();

                },1500);

                return;
            }

            // error
            Swal.fire({

                icon:'error',

                title:'Error',

                text:data.message

            });

        },

        error:function(xhr){

            console.log(
                xhr.responseText
            );

            $("#updateSpecificationCategoryBtn")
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
	
	
	
	
	
	
 	
	