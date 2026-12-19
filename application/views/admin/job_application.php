<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Job Applications</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4><button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> View Job Applications</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Jobs / View Job Applications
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
                                    	<button type="button" class="btn btn-danger" id="deleteSelected">Delete Selected</button>
	                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
	                                        <thead>
	                                            <tr>
	                                                <th data-field="state" data-checkbox="true"></th>
													<th data-field="real_id" data-visible="false">Real ID</th>
													<th data-field="sr_no">ID</th>
	                                                <th data-field="job_position" data-editable="true">Job Position</th>
	                                                <th data-field="full_name" data-editable="true">Full Name</th>
	                                                <th data-field="email" data-editable="true">Email</th>
	                                                <th data-field="phone" data-editable="true">Phone</th>
	                                                <th data-field="qualification" data-editable="true">Qualification</th>
	                                                <th data-field="experience" data-editable="true">Experience</th>
	                                                <th data-field="about" data-editable="true">About</th>
	                                                <th data-field="date" data-editable="true">Date</th>
	                                                <th data-field="resume">Resume</th>
	                                                <th data-field="action">Action</th>
	                                            </tr>
	                                        </thead>
	                                        <tbody>
												<?php $ress = $this->fetch->fetch_all_latest('career_form');
													  if(count($ress)):
														$i=1;
														 foreach($ress as $row):
												?>
	                                            <tr id="row_<?=$row->id;?>">
	                                                <td></td>
                                                	<td><?=$row->id;?></td>
	                                                <td><?=$i++;?></td>
	                                                <td><?=$row->job_position;?></td>
	                                                <td><?=$row->fname." ".$row->lname;?></td>
	                                                <td><?=$row->email;?></td>
	                                                <td><?=$row->contact;?></td>
	                                                <td><?=$row->qualification;?></td>
	                                                <td><?=$row->experience;?></td>
	                                                <td><?=$row->about;?></td>
	                                                <td><?=$row->date;?></td>
													<td><a href="<?=base_url('uploads/'.$row->resume)?>" target="_blank">View Resume</a></td>
													<td>
														<?php													
															$trash='<i class="fas fa-trash" aria-hidden="true"></i>';
														?>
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

    // =====================
    // SELECT ALL
    // =====================

    $(document).on(
        'click',
        '#select_all',
        function(){

            $('.checkbox')
            .prop(
                'checked',
                this.checked
            );
        }
    );

    // =====================
    // SINGLE DELETE
    // =====================

    $(document).on(
        'click',
        '.delete_single',
        function(){

            let id =
            $(this).data('id');

            Swal.fire({

                title: 'Are you sure?',

                text:
                "This application will be deleted!",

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
                        "<?=base_url('crud/delete_job_application_ajax')?>",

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

                                    title:'Deleted',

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

				ids.push(row.real_id);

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
            "Selected applications will be deleted!",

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
                    "<?=base_url('crud/delete_job_application_ajax')?>",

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

                                title:'Deleted',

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
	