<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Users</title>
    <style>
    	#table .btn{
    		color: #ffffff !important;
    	}
		.badge{
			background: #1e7600 !important;
		}
    </style>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Users</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Users / View Users
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<?php $for_err = $this->session->flashdata('feedback');
			$for_class = $this->session->flashdata('feedback_class');
			if($for_err):
		?>
				<div class="alert alert-dismissible <?=$for_class?>">
	  			<button type="button" class="close" data-dismiss="alert">&times;</button>
	  		<?=$for_err;?>
				</div>
		<?php endif;?>
	</div>
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <div class="mb-3">
										<button type="button" class="btn btn-danger" id="deleteSelected">Delete Selected</button>
									</div>
                                     <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
                                       <thead>
                                            <tr>
                                               <th data-field="state" data-checkbox="true"></th>
												<th data-field="sr_no">S.No</th>
                                                <th data-field="real_id">User ID</th>
                                                <th data-field="name" data-editable="true">Name</th>
                                                <th data-field="email" data-editable="true">Email</th>
                                                <th data-field="phone" data-editable="true">Phone</th>
                                                <th data-field="verified" data-editable="true">OTP Verified</th>
                                                <th data-field="approval" data-editable="true">Approval</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

											<?php

											$ress = $this->fetch->fetch_all('users');
											if(count($ress)):
												$i=1;
												foreach($ress as $row):
											?>

											<tr id="row_<?=$row->id;?>">
												<td></td>
												<td><?=$i++;?></td>
                                                <td><?=$row->id;?></td>

												<!-- NAME -->
												<td>
													<?=$row->name;?>
												</td>

												<!-- EMAIL -->
												<td>
													<?=$row->email;?>
												</td>

												<!-- PHONE -->
												<td>
													<?=$row->phone;?>
												</td>

												<!-- VERIFIED -->
												<td>

													<?php

													if($row->is_verified=="1"){

														echo
														'<span class="badge badge-success">
														Verified
														</span>';

													}else{

														echo
														'<span class="badge badge-danger">
														Not Verified
														</span>';
													}

													?>

												</td>

												<!-- APPROVAL -->
												<td id="status_<?=$row->id;?>">

													<?php

													if($row->status=="1"){

														echo
														'<span class="btn btn-success btn-sm">
														Approved
														</span>';

													}elseif($row->status=="2"){

														echo
														'<span class="btn btn-danger btn-sm">
														Rejected
														</span>';

													}else{

													?>
														<button type="button" class="btn btn-success btn-sm approve_user" data-id="<?=$row->id;?>">Approve</button>

														<button type="button" class="btn btn-danger btn-sm reject_user" data-id="<?=$row->id;?>">Reject</button>

													<?php } ?>

												</td>

												<!-- ACTION -->
												<td>
													<button type="button" class="btn btn-danger btn-sm delete_single" data-id="<?=$row->id;?>"><i class="fas fa-trash"></i></button>
												</td>

											</tr>

											<?php endforeach; endif; ?>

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
	
	
	
	<?php include('footer.php')?>

	<script>

$(document).ready(function(){


    // =====================
    // APPROVE USER
    // =====================

    $(document).on(
        'click',
        '.approve_user',
        function(){

            let id =
            $(this).data('id');

            $.ajax({

                url:
                "<?=base_url(
                'admin/approve_user_ajax'
                );?>",

                type:"POST",

                data:{id:id},

                dataType:"json",

                success:function(data){

                    if(
                        data.status ==
                        'success'
                    ){

                        $("#status_"+id)
                        .html(

                            '<span class="btn btn-success btn-sm">'+
                            'Approved'+
                            '</span>'

                        );

                        Swal.fire({

                            icon:'success',

                            title:'Approved',

                            text:
                            'User approved successfully',

                            timer:1500,

                            showConfirmButton:false

                        });

                    }

                }

            });

        }
    );




    // =====================
    // REJECT USER
    // =====================

    $(document).on(
        'click',
        '.reject_user',
        function(){

            let id =
            $(this).data('id');

            $.ajax({

                url:
                "<?=base_url(
                'admin/reject_user_ajax'
                );?>",

                type:"POST",

                data:{id:id},

                dataType:"json",

                success:function(data){

                    if(
                        data.status ==
                        'success'
                    ){

                        $("#status_"+id)
                        .html(

                            '<span class="btn btn-danger btn-sm">'+
                            'Rejected'+
                            '</span>'

                        );

                        Swal.fire({

                            icon:'success',

                            title:'Rejected',

                            text:
                            'User rejected successfully',

                            timer:1500,

                            showConfirmButton:false

                        });

                    }

                }

            });

        }
    );




    // =====================
    // SINGLE DELETE
    // =====================

    $(document).on('click','.delete_single',function(){

            let id =
            $(this).data('id');

            Swal.fire({

                title:'Delete user?',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#d33'

            }).then((result)=>{

                if(result.isConfirmed){

                    $.ajax({

                        url:
                        "<?=base_url('crud/delete_single_record');?>",

                        type:"POST",

                        data:{

                            id:id,

                            table:'users'

                        },

                        dataType:"json",

                        success:function(data){

							if(data.status == 'success'){

								$("#row_"+id).fadeOut();

								Swal.fire({

										icon:'success',

										title:'Deleted!',

										text:
										'User deleted successfully',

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




    // =====================
    // MULTIPLE DELETE
    // =====================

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
						'users'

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

</script>
	