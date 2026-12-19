<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Jobs</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Jobs</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Jobs / View Jobs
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
                                                <th data-field="job_position" data-editable="true">Job Position</th>
                                                <th data-field="location" data-editable="true">Location</th>
                                                <th data-field="work_experience" data-editable="true">Work Experience</th>
                                                <th data-field="qualification" data-editable="true">Qualification</th>
                                                <th data-field="openings" data-editable="true">Openings</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('career');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr id="row_<?=$row->id;?>">
                                                <td></td>
                                                <td><?=$row->id;?></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->job_position;?></td>
                                                <td><?=$row->location;?></td>
                                                <td><?=$row->work_experience;?></td>
                                                <td><?=$row->qualification;?></td>
                                                <td><?=$row->openings;?></td>
                                                <td>
													<?php $status = $row->status;
														if($status=='1'){
															echo "Active";
														}
														else{
															echo "Disable";
														}
													?>
												</td>
                                                <td>
													<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													?>
													
													<?=anchor("crud/job_update/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'Edit']);?>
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
                        "<?=base_url('crud/delete_single_record')?>",

                        type:"POST",

                        data:{

                            id:id,

                            table:'career'

                        },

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

                                    text:
                                    'Record deleted successfully',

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
                    "<?=base_url('crud/delete_multiple_records')?>",

                    type:"POST",

                    data:{

                        ids:ids,

                        table:'career'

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