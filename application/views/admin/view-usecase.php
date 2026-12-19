<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Use Case | Atlanta Systems</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Use Case</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Product / View Use Case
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
                           <button class="btn btn-danger mb-3" id="deleteSelected">Delete Selected</button>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="real_id" data-visible="false">Real ID</th>
												<th data-field="sr_no">ID</th>
                                                <th data-field="title" data-editable="true">Name</th>
                                                <th data-field="product" data-editable="true">Product</th>
                                                <th data-field="category" data-editable="true">Category</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('product_usecase');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr id="row_<?=$row->id;?>">
                                                <td></td>
                                                <td><?=$row->id;?></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->name;?></td>
												<td><?=$this->fetch->get_username($row->product_id,"products","pro_name");?></td>
                                                <td><?=$row->category;?></td>
                                                <td><?php $status = $row->status;
														if($status=='1'):
															echo "Active";
														else:
															echo "Deactive";
														endif;
													?></td>
                                                <td>
													<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fas fa-eye" aria-hidden="true"></i>';
													?>
													
													<?=anchor("crud/usecase_view/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'View']);?>
													
													&nbsp;
													<a href="javascript:void(0)" class="pd-setting-ed delete_single" data-id="<?=$row->id;?>" title="Delete"><?=$trash;?></a>                                        
													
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
	<?php include('footer.php')?>
	<script>

$(document).ready(function(){

    // =========================
    // SINGLE DELETE
    // =========================

    $(document).on(
        'click',
        '.delete_single',
        function(){

            let id =
            $(this).data('id');

            Swal.fire({

                title: 'Are you sure?',

                text:
                "You won't be able to revert this!",

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',

                cancelButtonColor: '#3085d6',

                confirmButtonText:
                'Yes, delete it!'

            }).then((result) => {

                if(result.isConfirmed){

                    $.ajax({

                        url:
                        "<?=base_url('crud/delete_usecase_ajax')?>",

                        type:"POST",

                        data:{ id:id },

                        dataType:"json",

                        success:function(data){

                            if(
                                data.status ==
                                'success'
                            ){

                                $("#row_"+id)
                                .fadeOut();

                                Swal.fire({

                                    icon:'success',

                                    title:'Deleted!',

                                    text:data.message,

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

            confirmButtonText:
            'Yes, delete them!'

        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({

                    url:
                    "<?=base_url('crud/delete_usecase_ajax')?>",

                    type:"POST",

                    data:{ ids:ids },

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

                                text:data.message,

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